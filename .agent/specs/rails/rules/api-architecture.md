# API Architecture and Stack Deltas

Project-specific architecture conventions from the `rails_api_base` template
(Rails 8.1 / Ruby 4.0.5).

## Dual surfaces and base controllers

- `ApplicationController` (`app/controllers/application_controller.rb`)
  inherits `ActionController::Base` for the web/admin surface; Pundit
  `verify_authorized` and `verify_policy_scoped` are enforced except for
  Devise and ActiveAdmin controllers.
- `API::V1::APIController` (`app/controllers/api/v1/api_controller.rb`)
  inherits `ActionController::API` for all `/api/v1/*` JSON endpoints. It
  includes `DeviseTokenAuth::Concerns::SetUserByToken`, enforces
  `authenticate_user!` and Pundit on every action, and centralizes JSON
  error rescues: `RecordNotFound` to 404, `RecordInvalid` to 400,
  `ParameterMissing` to 422. Inherit from it and do not re-implement error
  responses.

## Adding an API endpoint

- Wire in order: route under `namespace :api { namespace :v1 }` in
  `config/routes.rb`, controller under `app/controllers/api/v1/` inheriting
  `API::V1::APIController`, Pundit policy under `app/policies/`, Jbuilder
  view under `app/views/api/v1/`, and request spec under
  `spec/requests/api/` (picked up by `rspec-openapi`).
- Strict loading is enabled by default in `config/application.rb`; preload
  associations to avoid log warnings and N+1 failures.

## Auth, authorization, and impersonation

- API auth uses `devise_token_auth` mounted at `/api/v1/users` with custom
  controllers (`registrations`, `sessions`, `passwords`) under
  `app/controllers/api/v1/`.
- Admin auth uses standard Devise for `AdminUser` with ActiveAdmin at
  `/admin/*`.
- Pundit policies live in `app/policies/` (`application_policy.rb` base)
  and `app/policies/admin/`; every non-Devise/ActiveAdmin action must call
  `authorize` or `policy_scope`.
- Admin user impersonation (`POST /api/v1/impersonations`) is gated behind
  `Impersonation::EnabledConstraint` (off by default); logic lives under
  `app/objects/impersonation/`.

## Layer responsibilities

- `app/models/` — ActiveRecord persistence and domain logic; keep
  formatting out.
- `app/services/` — business logic.
- `app/decorators/` — Draper decorators for view/serialization formatting.
- `app/forms/` — YAAF form objects (`ApplicationForm`) for multi-model or
  multi-step writes instead of fat controllers.
- `app/objects/` — service-like POROs (for example,
  `app/objects/impersonation/`).
- `app/components/` — view components for ActiveAdmin / Flipper UI.

## Feature flags and background jobs

- Register Flipper flags in `config/feature-flags.yml` (`name:` and
  `description:`); a release-time rake task (`feature_flags.rake`) syncs
  them to the DB-backed adapter outside tests. UI is mounted at
  `/admin/feature-flags`.
- GoodJob handles background jobs (`mailers` queue for ActionMailer);
  dashboard is mounted at `/admin/background-jobs` behind admin auth.
