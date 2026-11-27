# Expo Animation and Gestures

Distilled from `expo/skills` (`plugins/expo/skills/expo-animation/SKILL.md`).

## Gate and Hard Rules

- **Frequency gate**: Do not animate 100+ times/day actions (tab switches use `animation: 'none'`, keyboard toggles, scrolling, settings toggles). Keep tens-of-times/day feedback under 150ms. Reserve delight for rare/first-time states.
- **Purpose gate**: Name one purpose (`feedback`, `spatial consistency`, `state indication`, `preventing a jarring change`, `explanation`, or `delight`); if none applies, do not animate.
- **Reanimated, not core `Animated`**: Use `react-native-reanimated` + `react-native-worklets` + `react-native-gesture-handler`; never `PanResponder` or core `Animated` for gesture-driven motion.
- **Reduced motion ships with the animation**: Support `useReducedMotion()` / `ReduceMotion.System` (keep opacity/color state cues, drop translation/scale/parallax/overshoot).
- **Verify on device**: Judge feel on a release build on the slowest supported device, not Expo Go or simulator.

## Tool and Property Selection

- Pick the cheapest tool that fits: Reanimated CSS transitions (`transitionProperty`) for state-driven changes; CSS animations for loops/mount; layout animations (`entering`/`exiting`/`itemLayoutAnimation`) for mount/reflow; `useSharedValue` + `Gesture` + `useAnimatedStyle` only for continuous/gesture/scroll-driven motion; native stack options, `presentation: 'formSheet'`, `NativeTabs`, and `react-native-keyboard-controller` for platform chrome.
- Animate `transform` and `opacity` only (layout props re-run Yoga every frame; exception: absolutely positioned childless elements).
- Never animate from `scale(0)` (use `scale(0.9–0.97)` + `opacity: 0`), never animate `BlurView` intensity or Android `elevation` (crossfade a static layer instead).

## Springs, Easing, and UI Thread Discipline

- Use springs for gesture-driven motion with Apple's designer params (`{ duration: 400, dampingRatio: 1 }` default settle; `dampingRatio: 0.8, velocity` for drag snap/sheets; add `overshootClamping: true` at hard edges).
- Never use `Easing.in` on UI; use `cubicBezier(0.23, 1, 0.32, 1)` for Reanimated CSS styles and `Easing.bezier(0.23, 1, 0.32, 1)` for `withTiming` (raw `'cubic-bezier(...)'` strings are rejected in Reanimated 4).
- Never call `setState` or `scheduleOnRN` per frame in `onUpdate`/scroll handlers (`scheduleOnRN` replaces deprecated `runOnJS`; call it in `onEnd` or threshold `useAnimatedReaction`).
- Use `.get()` / `.set()` instead of `.value` for React Compiler compatibility, and never read/write shared values during render.
- Pair haptics (`expo-haptics`) on the same frame as the visual, one per user action, never as the only feedback.
