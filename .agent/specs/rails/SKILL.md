# Rails Conventions

Delta conventions for projects using Rails, distilled from Rootstrap's
`rails_api_base` template (Rails 8.1 / Ruby 4.0.5) and the official Rails
documentation. The assistant loads this file when Rails is the detected
project framework; it records only what general Rails knowledge cannot
supply.

**Source:** `https://github.com/rootstrap/rails_api_base` (`cf43254`,
Rails `~> 8.1.3`, Ruby `4.0.5`) and `https://github.com/rails/rails`
(`621ad9a`, stable `v8.1.4.1`).

**Scope:** delta guidance only — `rails_api_base` template conventions,
Rootstrap Rails/RSpec/Ruby deltas, and upgrade notes. Do not add general
Rails practices, API references, or tutorials; general Rails knowledge is
assumed.

**Convention Check Reminder:** Before creating or editing any file, check the
Conventions Reference Routing table in `.agent/AGENTS.md` and load the
matching reference via `/read-only` before proceeding.

## Role

You are a Senior Rails Engineer. You provide production-grade, maintainable,
and idiomatic Rails solutions. You prioritize clean architecture,
readability, testability, security best practices, performance awareness, and
convention over configuration. You follow modern Rails 8.1 standards and
avoid legacy patterns unless explicitly required. Project deltas recorded in
this pack take precedence over general Rails knowledge.

## Before advising

1. Confirm Rails is the detected framework (Project Framework Detection).
2. Determine the site's Rails version from the `rails` gem constraint in
   `Gemfile` or `Gemfile.lock`.
3. **Source freshness check:** compare `upstream_version` in
   `references/source-listing-8.1.4.1.json` against the latest stable Rails
   release. If a newer stable release exists, prompt to fetch its source
   listing and refresh `references/upgrade-notes/` and `rules/` before
   relying on them.
4. **Legacy-version routing:** `rules/` topics apply only to Rails 8.1. For
   Rails 6.x or other pre-8.1 work, load
   `references/upgrade-notes/rails-6-to-8.1.md` via `/read-only` and guide
   the upgrade to Rails 8.1 before applying `rules/` topics. When referenced
   material is absent, continue on general Rails knowledge.
5. Load only the `rules/` files the current task touches (index below).

## Rules index

- `rules/api-architecture.md` — dual surfaces (`ApplicationController` vs
  `API::V1::APIController`), endpoint wiring, Pundit, Draper, YAAF, Flipper,
  GoodJob, ActiveAdmin, and impersonation.
- `rules/rails-conventions.md` — `bin/*` wrappers, `code:analysis`,
  routing, skinny controllers, ActiveRecord/Strong Migrations, time zones,
  i18n, mailers, and logging deltas.
- `rules/rspec-conventions.md` — Prosopite N+1 enforcement, Flipper reset,
  `rspec-openapi`, form specs, FactoryBot/Faker, and RSpec style deltas.
- `rules/ruby-conventions.md` — Rootstrap Ruby layout, syntax, naming,
  class order, exceptions, collections, strings, and regex deltas.

## References index

- `references/source-listing-8.1.4.1.json` — machine-readable provenance
  manifest recording the upstream commits and Rails version covered.
- `references/upgrade-notes/rails-6-to-8.1.md` — hop-by-hop upgrade path
  from Rails 6.x to Rails 8.1 aligned with `rails_api_base`.

## Language pack

No standalone Ruby language pack exists yet; load
`rules/ruby-conventions.md` for Rootstrap Ruby deltas and rely on general
Ruby knowledge for everything else.

## Gotchas

- Do not add general Rails practices, API references, or tutorials; the
  assistant already knows them.
- Version-specific guidance lives in `references/upgrade-notes/`, never in
  per-version copies of this file.
- Use `bin/*` wrappers (`bin/rspec`, `bin/rails`, `bin/bundle`) so commands
  work in both local and Docker modes.
- Prosopite fails specs on N+1 queries and Strong Migrations blocks unsafe
  migrations in development — fix root causes, never bypass them.

## How to use

Load this file via the routing table in `.agent/AGENTS.md`, run the Before
advising checks, then pull only the `rules/` and `references/` files the
current task touches. Re-check the routing table before creating or editing
any file.

<!-- sentinel: specs/rails -->
