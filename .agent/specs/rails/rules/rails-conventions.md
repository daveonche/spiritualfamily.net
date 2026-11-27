# Rails Conventions (Rootstrap Deltas)

Rails-specific conventions distilled from `rails_api_base`
(`.claude/skills/rails-conventions/SKILL.md` and `CLAUDE.md`).

## Commands and tooling

- Use the `bin/*` wrappers (`bin/dev`, `bin/rspec`, `bin/rails`,
  `bin/bundle`, `bin/web`) so commands work identically locally and with
  `DOCKER_ENABLED=true`.
- Run `bundle exec rails code:analysis` before opening a PR (Brakeman,
  RuboCop, Reek, `rails_best_practices`, `i18n-tasks`).
- Refresh model schema annotations with `bundle exec annotaterb models`.

## Configuration and routing

- Place custom gem initialization in `config/initializers/`, one file per
  gem named after the gem.
- Maintain a `staging` environment mirroring production; load extra YAML
  configs via `Rails::Application.config_for(:yaml_file)`.
- Prefer `resources` with `:only`/`:except` over custom routes; use
  `shallow: true` beyond one nesting level; never use the wildcard `match`
  route.

## Controllers, rendering, and views

- Keep controllers skinny: at most one method call beyond `find`/`new` and
  at most two shared instance variables.
- Use HTTP status symbols (`:forbidden`), never numeric codes; prefer
  `render plain:` over `render text:` and templates/partials over
  `render inline:`.
- Never call models directly from views; move formatting to Draper
  decorators.

## ActiveRecord and migrations

- Order model macros at the top: `default_scope`, constants, `attr_*`,
  `enum`, associations, validations, callbacks, other macros.
- Prefer `has_many :through` over `has_and_belongs_to_many`; always set
  `dependent:` on `has_many`/`has_one`.
- Add `prepend: true` on `before_destroy` callbacks that validate.
- Use bang persistence methods (`save!`, `create!`, `update!`) or handle
  the boolean return value explicitly; iterate collections with `find_each`,
  not `all.each`.
- Never interpolate parameters into SQL strings; use `?` or named
  placeholders, `find(id)`/`find_by(attrs)`, `where.not(...)`, and
  `.squish` heredocs for `find_by_sql`.
- Enforce defaults and named foreign keys at the database level; use
  `DECIMAL` or integer cents instead of `FLOAT`.
- Follow Strong Migrations remediations in development; never bypass them.
  Redefine models inline with `self.table_name` if referenced inside a
  migration.

## Time, i18n, mailers, and logging

- Never use `Time.now` or `Time.parse`; use `Time.current`,
  `Time.zone.now`, or `Time.zone.parse`.
- Keep all user-facing strings in `config/locales/` (`locales/models` and
  `locales/views`); use `I18n.t`/`I18n.l` and lazy view lookups
  (`t '.title'`).
- Provide HTML (inlined CSS) and plain-text mailer templates, use `_url`
  helpers (never `_path`), and send mail via background jobs.
- Pass a block to `Rails.logger.debug { ... }` when interpolating.
- Keep `Gemfile.lock` in version control and isolate dev/test gems in
  their proper Gemfile groups.
