# Proposal & Pricing Workflow Prompt Metadata

## AI Assistant Compatibility

- Tested With:
  - Aider
  - LLM: Gemini 4 Neon
- Potential Compatible Assistants:
  - Other Claude models
  - GitHub Copilot (with modifications)

## SDLC Phase

- Phase: Pre Project & Client Engagement
- Sub-Phase: Proposal, Pricing, Demo, Onboarding, and Support Planning
- Workflow: Staged Client Engagement Kit Generation

## Complexity Rating

- Complexity: Medium
- Cognitive Load: Medium
- Technical Depth: Combines business value estimation, commercial structuring, and software delivery scoping

## Usage Guidelines

- Prerequisite: Project idea, problem statement, or client discovery notes
- Requires:
  - Client workflow pain points and rough team metrics (when available)
  - Estimated build complexity or feature list
- Uses progressive disclosure: core `SKILL.md` plus `references/gotchas.md`, `references/templates.md`, and `references/rules.md`
- Upstream source: distilled from `software-tailor-skills` pinned at `afd0b74` (2025-10-30), covering skills 03, 07, 08, 09, and 10

## Prompt Characteristics

- Input Driven: Yes
- State Dependent: Yes
- Requires Contextual Awareness: Medium
- Command Driven: Yes (`$planning-proposal-pricing`, `$planning-proposal-pricing-status`)

## Best Practices

- Anchor pricing in measurable client value (time saved, revenue protected, and growth enabled) rather than hourly billing alone
- Present three anchored tiers with a clear recommended middle option
- Gate each deliverable with user review before moving to the next step

## Potential Challenges

- Missing client business metrics forcing rough assumptions
- Scope creep if deliverables and acceptance criteria stay vague
- Treating contract templates as final legal advice without local review
- Reference files falling out of sync with core `SKILL.md`

## Recommended Mitigation Strategies

- Ask explicitly for missing metrics at Step 1 and label any assumption clearly
- Require concrete deliverables, acceptance criteria, and a change request clause in Step 3
- Include a legal review reminder whenever a contract template is drafted
- Load references on demand and review them whenever the core workflow changes

## Version

- Current Version: 1.0.0
- Last Updated: 2026-12-05
- Stability: Experimental
