# Proposal & Pricing Consolidated Rules

Consolidated operating rules distilled from `software-tailor-skills` pinned at `afd0b74` (2025-10-30): `03-software-pricing-calculator`, `07-proposal-contract-generator`, `08-client-onboarding-workflow`, `09-software-demonstration-script`, and `10-maintenance-support-packages`.

## Core Workflow Rules

- Stay in `/ask` mode while gathering inputs, calculating pricing, and drafting deliverables. Switch to `/code` only when the user confirms saving artifacts to disk.
- End every step that requires user inputs, approvals, or choices at its `[STOP]` gate.
- Present a recommended default for every menu, while allowing the user to pick any option or skip steps.
- Resolve all bracketed placeholders from current project context before presenting final drafts.

## Pricing & Packaging Rules

- Formula: `Price = (Estimated Hours x $150 to $250/hr) + Value Multiplier`, grounded in time savings, revenue protection, growth upside, and SaaS comparison.
- Complexity bands: Simple ($5K to $10K, 20 to 40 hrs), Medium ($10K to $20K, 50 to 100 hrs), Complex ($20K to $40K, 100 to 200 hrs), Enterprise ($40K to $100K+, 200+ hrs).
- Anchor high: present three tiers (Core System, Complete Solution recommended, Premium Package) and compare total investment against costs the client already pays.
- Standard payment schedule: 50% deposit at signing, 25% at MVP milestone, 25% at final delivery and training. Alternatives: 100% upfront with 10% discount, 60/40 split for projects under $15K, or monthly installments with a 20% installment premium.
- Walk away red flags: work before contract signing, spec work or revenue share only deals, payment terms beyond 90 days, unrealistic deadlines, or dismissal of custom build value.

## Proposal, Demo, & Onboarding Rules

- Proposals cover seven sections in order: Executive Summary, Problem Statement, Proposed Solution, Deliverables, Timeline and Milestones, Investment, and Next Steps.
- Simple contracts cover eight essentials: Parties, Scope, Timeline, Payment, IP Ownership after final payment, Termination, Scope Changes, and 30 day bug fix warranty.
- Demos follow the five act structure (Setup, Transformation, Wow Moment, Business Impact, Close), use realistic data, narrate actions, pause after wow moments, and let the client drive a short action.
- Onboarding runs from Day 1 welcome email through Days 2 to 3 questionnaire, Days 4 to 5 kickoff meeting (60 min), Day 6 requirements sign off, and Friday weekly progress emails with screenshots.

## Maintenance Package Rules

- Monthly support pricing targets 5% to 10% of the original project fee.
- Standard three tier ladder: Basic (4 hour bug fix SLA, 2 hours/month updates, email M to F), Professional recommended (2 hour SLA, 5 hours/month updates, phone and email, quarterly strategy call, monitoring), and Premium (1 hour SLA, 10 hours/month updates, dedicated chat channel, monthly planning, priority development).
- Present packages during final delivery training and follow up 30 days after launch if the client started on hourly ad hoc support.

## Source Freshness

- Upstream repository: `software-tailor-skills`
- Pinned commit: `afd0b74` (2025-10-30)
- Distilled skills: `03-software-pricing-calculator`, `07-proposal-contract-generator`, `08-client-onboarding-workflow`, `09-software-demonstration-script`, `10-maintenance-support-packages`
- When updating this pack from a newer upstream commit, refresh the affected steps, templates, and pin record together.
