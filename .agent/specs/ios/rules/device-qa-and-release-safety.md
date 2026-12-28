# Real Device QA and Release Safety

Distilled from upstream `gstack` (`ios-qa`, `ios-fix`, `ios-clean`).
Apply these rules when testing on physical iOS hardware, fixing device
bugs, or guarding Release builds against debug instrumentation.

## Reproduce before fixing

- Capture a reproducible state snapshot and screenshot before editing
  Swift source for a bug fix.
- Trace from the affected screen to the view model, data flow, and state
  mutation before applying the smallest possible fix.
- Verify the fix on device against the captured state and add a
  regression test that skips cleanly when no device is connected.
- If the bug visibly persists after a fix, revert the change, return to
  root cause analysis and try the next root cause. With none left to
  try, stop and report the current best hypothesis to the user.

## Build isolation and Release guards

- Preserve installed production and TestFlight builds. When a separate
  QA build is needed, use an isolated bundle identifier and
  nonproduction entitlements.
- Gate debug only SwiftPM dependencies with
  `.when(configuration: .debug)` and wrap debug wiring in `#if DEBUG`.
- Verify Release builds with `swift build -c release` and inspect the
  built binary with `nm -j` to confirm debug symbols are absent.

## Real device known limits (iOS 26)

- In process synthesized touches do not reach SwiftUI `DragGesture`
  views (such as a `Canvas`). Expose debug input handlers under
  `#if DEBUG` or cover those flows with XCUITest.
- Scroll actions only move an enclosing `UIScrollView`; they do not
  replace custom drag or pan gestures.
- The in process SwiftUI accessibility tree may omit labels and
  identifiers on iOS 26; fall back to screenshots or XCUITest.
