# Ruby Conventions (Rootstrap Deltas)

Ruby style conventions distilled from `rails_api_base`
(`.claude/skills/ruby-conventions/SKILL.md`), enforced by RuboCop and Reek.

## Layout and syntax

- UTF-8, Unix line endings, 2-space indentation, max 100 chars per line,
  `# frozen_string_literal: true` at top of files.
- Ban `and`/`or` keywords (use `&&`/`||`), `for` loops (use iterators),
  `unless` with `else`, and nested ternaries.
- Use guard clauses over nested conditionals and `next` over `if` in
  loops; avoid explicit `return` and `self.` when unnecessary.
- Prefer `map`/`select`/`find`/`reduce`/`size` over
  `collect`/`find_all`/`detect`/`inject`/`length`/`count`; use `flat_map`
  and `reverse_each`.
- Omit outer `{}` on trailing options hashes and internal DSL calls; use
  `{ ... }` for single-line blocks and `do ... end` for multi-line blocks.

## Naming and classes

- Use `snake_case` for methods/vars/files, `CamelCase` for classes/modules
  (uppercase acronyms like `XMLParser`), `SCREAMING_SNAKE_CASE` for
  constants.
- Predicate methods end with `?` without `is_`/`can_`/`does_` prefixes;
  bang methods (`!`) exist only alongside a safe counterpart.
- Class layout order: `extend`/`include`, inner classes, constants,
  `attr_*`, macros, public class methods (`def self.method`),
  `initialize`, public instance methods, `protected`, `private`.
- Avoid class variables (`@@var`); prefer composition over inheritance and
  small methods (~10 LOC, 3–4 params max, max 3 nesting levels).

## Exceptions, collections, strings, and regexes

- Use `raise SomeException, 'message'`; never `rescue Exception` (use
  `rescue StandardError => e` or bare `rescue => e`); never `return` from
  `ensure`.
- Use `[]`/`{}`, `%w[...]`/`%i[...]`, `Hash#key?`, `Hash#each_key`,
  `Hash#fetch`, and `Hash#values_at`.
- Prefer single quotes when not interpolating, `String#<<` for building
  large strings, and `<<~END` squiggly heredocs.
- Use `\A`/`\z` for full-string regex boundaries, `Regexp.last_match(n)`
  over `$1`, and `public_send` over `send`.
