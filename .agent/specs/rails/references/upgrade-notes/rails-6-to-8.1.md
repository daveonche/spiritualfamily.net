# Upgrading Rails 6 to Rails 8.1 (`rails_api_base` Baseline)

Use this guide when a project is on Rails 6.x (or any pre-8.1 version)
before applying the Rails 8.1 rules in `.agent/specs/rails/rules/`.

## Upgrade strategy

Upgrade one minor version at a time — never jump directly from Rails 6 to
Rails 8.1:

1. `6.0` -> `6.1`
2. `6.1` -> `7.0`
3. `7.0` -> `7.1`
4. `7.1` -> `7.2`
5. `7.2` -> `8.0`
6. `8.0` -> `8.1` (target `~> 8.1.3` / `8.1.4.1` on Ruby `4.0.5`)

## Per-hop checklist

At each minor version hop:

1. Consult the official `upgrading_ruby_on_rails.md` guide from
   `https://github.com/rails/rails/blob/main/guides/source/upgrading_ruby_on_rails.md`
   for the exact hop's breaking changes and deprecations.
2. Update the `rails` gem constraint in `Gemfile`, align Ruby version
   compatibility, and run `bundle update rails`.
3. Run `bin/rails app:update` and review every diff carefully.
4. Keep `config.load_defaults` at the previous version while resolving
   deprecations via `config/initializers/new_framework_defaults_*.rb`,
   then flip `config.load_defaults` to the new version once green.
5. Run the full test suite (`bin/rspec .`) and `bundle exec rails
   code:analysis` before advancing to the next hop.

## Template alignment checkpoints (`rails_api_base`)

When aligning an upgraded Rails 6 app with the `rails_api_base` Rails 8.1
template:

- **Autoloader**: complete the migration from `:classic` to Zeitwerk
  (mandatory in Rails 7.0+).
- **Strict loading and N+1**: enable strict loading and Prosopite in specs
  after resolving existing N+1 queries.
- **Background jobs**: migrate legacy Sidekiq/DelayedJob queues if
  adopting GoodJob (`mailers` queue, `/admin/background-jobs`).
- **Pagination and forms**: align with Pagy (`~> 43.6`), YAAF (`~> 3.1`),
  Draper (`~> 4.0`), Pundit (`~> 2.5`), and `devise_token_auth` (`~> 1.2`).
- **API docs and linting**: move API specs under `spec/requests/api/` for
  `rspec-openapi` and adopt `annotaterb` (`~> 4.24.0`), `strong_migrations`,
  RuboCop, Reek, Brakeman, `rails_best_practices`, and `i18n-tasks`.
