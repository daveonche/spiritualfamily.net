# Debug Bridge Regeneration

Regenerate the generated debug bridge after the app's observable state
changes, after a toolchain upgrade, or after a generator marker moves.
Distilled from upstream gstack `ios-sync` (VERSION 1.106.5.0); launcher
commands and daemon paths stay upstream. Load this rule before any
regeneration task.

## When to regenerate

1. New observable classes or properties need accessor coverage.
2. The upstream tool version changed and carries fixes the bridge needs.
3. A snapshot marker comment moved to a different field.

## Detect the installed version first

1. Read the version marker the install step wrote into the app's
   generated bridge directory. A missing marker means the install is an
   unknown old version.
2. Read the upstream tool version.
3. If both versions match and no new observable classes were added, exit
   early with "already up to date".

## Regenerate

Run the deterministic regenerator once, pointing it at the app source
directory to scan and at the local bridge package the app links in debug
builds.

The regenerator:

- Removes only the known obsolete generated files from a former flat
  layout before emitting the current accessor.
- Accepts file scope observable classes and JSON native field types:
  scalars, arrays, String keyed dictionaries, and Optionals.
- Rejects custom types, implicitly unwrapped Optionals, nested observable
  classes, and duplicate snapshot keys before it writes anything.
- Writes a completion marker when it finishes.
- Caches on a composite key (Swift version, generator revision, lockfile,
  source content, platform triple). When all match, regeneration does
  nothing and finishes fast.

## Keep generated and handwritten code apart

- Generated bridge files are regenerated from upstream templates. Never
  hand edit them.
- App specific wiring stays in the app target.
- Pass the regenerator the narrow app source directory. It excludes the
  generated bridge sources from its own scan.

## Mark fields for snapshots

- Put the standalone `// @Snapshotable` marker comment immediately above
  each field that should be snapshotted.
- Use a writable instance property with an explicit JSON native type, an
  internal or public setter, and a key unique across models.
- An unchanged schema hash after adding new observables usually means no
  field carries the marker; codegen excludes unmarked state correctly.

## Verify

1. The Swift build succeeds against the app's package.
2. The app scheme builds.
3. The app relaunches on the device and the bridge connects and rotates
   its token.
4. The state snapshot endpoint returns the new accessor schema hash.

## Failure modes

| Symptom | Action |
| :--- | :--- |
| Swift compile fails after regeneration | Revert with `git restore`, then surface the compile error to the user. |
| Regenerator reports an invalid marked declaration | Use a file scope observable class and a writable instance property with an explicit JSON native type, internal or public setter, and a unique key; otherwise remove the marker. |
| Schema hash unchanged after adding new observables | No field has the marker comment. Add it above each field that should be snapshotted. |
| Regenerator sees generated bridge sources | Pass the narrow app source directory; the regenerator excludes the generated bridge on its own. |
