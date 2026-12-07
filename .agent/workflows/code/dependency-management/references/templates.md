# Dependency Management Templates

## Workflow Progress Checklist

- [ ] Step 1: Verify context items
- [ ] Step 2: Story analysis
- [ ] Step 3: Evaluate each new dependency
- [ ] Step 4: Review complete analysis
- [ ] Step 5: Generate documentation and dependency file updates
- [ ] Step 6: Choose report location and execute updates

## Step 1 Findings Template

```text
I have found in the context (per quote scan):
✓ Sprint stories in [filename]
✓ Dependency file [filename] showing current dependencies:
  [List of current dependencies with exact versions]
These existing dependencies are treated as fixed requirements.
```

## Step 2 Analysis Template

```text
Story: S<X.Y> - [Story Title]
Existing Dependencies (fixed requirements):
- [list from dependency file with exact versions]
Additional Functionality Needed:
- [list capabilities not covered by existing dependencies]
Potential New Dependencies Needed:
- [list only if existing dependencies cannot provide required functionality]
- None required (if existing dependencies cover all needs)
```

## Step 3 Evidence Commands

- JavaScript/npm: `npm view <package>@<version> peerDependencies dependencies engines`
- Python/pip: `pip index versions <package>` and `pip show <package>`
- Ruby/Bundler: `gem dependency <package> -v <version>` and `bundle lock --add-platform`
- Java/Maven: `mvn dependency:get -Dartifact=<group>:<artifact>:<version>` or inspect `pom.xml`
- Java/Gradle: `gradle dependencyInsight --dependency <package>`

## Step 3 Dependency Analysis Template

```text
Library: [name]
Exact Version: [x.y.z]  # MUST be exact version, never ranges
Purpose: [specific functionality needed]
Why Needed: [why existing dependencies cannot provide this functionality]

Compatibility with Existing Stack:
- Runtime Environment:
  • Compatible with current [runtime] version ✓
  • No additional platform requirements ✓
- Compatibility with Fixed Dependencies:
  • [existing-lib] [exact-version]: Compatible ✓
  • [existing-lib] [exact-version]: Compatible ✓
  [verify against ALL existing dependencies]
- Required Peer Dependencies:
  • Can be satisfied by existing [lib] [exact-version] ✓
  • Additional peer [lib] [exact-version] needed ✓

Version Selection Rationale:
- Selected [x.y.z] because: [specific compatibility reasons]
- Tested versions: [list versions tried]
- Rejected versions: [list with compatibility issues]
```

## Step 5 Documentation Report Template

```markdown
# Dependency Report S<X.Y>

## Core Framework/Runtime Dependencies
[List main framework/runtime dependencies and versions from dependency file]

## Story-Specific Dependencies
[List any NEW dependencies added for this story]

## Other Relevant Dependencies
[List other existing dependencies that may be relevant]

All versions are locked and verified compatible.
```

## Step 5 Dependency File Updates

For each dependency file found in the project, use the matching format and lockfile command.

### JavaScript/npm (`package.json`)

```json
"dependencies": {
  "<new-package>": "<exact-version>"
}
```

Run `npm install <new-package>@<exact-version>` (or update `package-lock.json` with `npm install --package-lock-only`).

### Python/pip (`requirements.txt` or `pyproject.toml`)

```text
<new-package>==<exact-version>
```

or

```toml
[project]
dependencies = [
    "<new-package>==<exact-version>",
]
```

Run `pip install <new-package>==<exact-version>` (and lock with the project's tooling).

### Ruby/Bundler (`Gemfile`)

```ruby
gem '<new-package>', '<exact-version>'
```

Run `bundle install` and commit `Gemfile.lock`.

### Java/Maven (`pom.xml`)

```xml
<dependency>
  <groupId>...</groupId>
  <artifactId>...</artifactId>
  <version><exact-version></version>
</dependency>
```

### Java/Gradle (`build.gradle` or `build.gradle.kts`)

```groovy
implementation 'group:artifact:<exact-version>'
```

### Other Project Types

Use the project's existing dependency format and lockfile conventions, preserving exact versions and committing lockfiles.

## Status Output Template

```text
Dependency Management Progress:
✓ Completed: [list completed steps]
⧖ Current: [current step and what's needed to proceed]
☐ Remaining: [list uncompleted steps]

Use #manage-dependencies S<X.Y> (or $code-dependency-management S<X.Y>) to continue
```
