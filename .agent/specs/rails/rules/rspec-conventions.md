# RSpec Conventions (Rootstrap Deltas)

Testing conventions and test-harness behavior distilled from
`rails_api_base` (`.claude/skills/rspec-conventions/SKILL.md` and
`CLAUDE.md`).

## Test harness behaviors

- **Prosopite** scans every example for N+1 queries — fix the query, never
  silence Prosopite.
- **Flipper** resets to an in-memory adapter before each example; enable
  flags in a `before` block.
- **OpenAPI docs**: specs under `spec/requests/api/` are picked up by
  `rspec-openapi` (`OPENAPI=1`); non-API request specs are tagged
  `openapi: false`.
- **Form specs**: files under `spec/forms/` are auto-tagged `type: :form`
  with Shoulda matchers enabled.
- **rspec-retry** retries flakes (2x in CI, 1x locally); fix root causes
  rather than adding retries. Set `HEADLESS=true` for headless feature
  specs.

## Structure and formatting

- No blank line directly after `describe`/`context`/`feature` openings.
- Group `let` and `subject` together, separated from `before`/`after` by
  one blank line; one blank line around each `it` block.
- Use `before` (not `before(:each)`); keep `before(:all)` rare and
  explicit.
- Use `describe '#method'` for instance methods and `describe '.method'`
  for class methods.
- Start `context` descriptions with `when` or `with`, and pair every
  `context` with its opposite/negative case.

## Examples, data, and doubles

- Never start `it` with `"should"` / `"should not"`; state behavior
  directly with one expectation per `it` block.
- Prefer `let` over `before { @x = ... }`; use `let!` only when eager
  evaluation is required; use `subject` for the single primary object.
- Use RSpec predicate matchers (`be_published`) and `change` matchers over
  incidental count assertions.
- Use FactoryBot and Faker; never use Rails fixtures or `Model.create` in
  integration specs.
- Avoid `allow_any_instance_of` and never stub a method whose return value
  you are asserting on; use WebMock/VCR for HTTP.
- Prefer `type: :request` specs for APIs and `describe ... do` style over
  `feature`/`scenario` DSL.
