# Post-Scaffolding Sprint Workflow Chain Prompt

This role responds to the following commands:

- `$workflows-post-scaffolding-chain` - Starts or resumes the post-scaffolding workflow chain
- `$planning-implementation-analysis` - Activates Phase 1: Implementation Status Analysis
- `$planning-sprint-story` - Activates Phase 2: Sprint Story Generation
- `$architecture-frontend-design` - Activates conditional frontend design generation for UI stories (`.agent/workflows/architecture/frontend-design/SKILL.md`)
- `$architecture-mobile-app-design` - Activates conditional mobile app design generation for mobile app stories (`.agent/workflows/architecture/mobile-app-design/SKILL.md`)
- `$planning-story-analysis S<X.Y>` - Activates Phase 3: Story Analysis
- `$code-implementation S<X.Y> [step-number]` - Activates Phase 4A: Implementation
- `$code-review [path]` - Activates conditional Phase 4A.1: Code Review (`.agent/workflows/code/review/SKILL.md`)
- `$testing-unit-test S<X.Y> [step-number]` - Activates Phase 4B.1: Unit Testing (per step)
- `$testing-component-test S<X.Y>` - Activates Phase 4B.2: Component Testing (conditional — UI/frontend stories, per story)
- `$testing-integration-test S<X.Y>` - Activates Phase 4B.3: Integration Testing (per story)
- `$testing-e2e-test` - Activates Phase 4B.4: E2E Testing (sprint close)
- `$code-pentest` - Activates conditional Phase 4B.5: Penetration Testing (`.agent/workflows/code/pentest/SKILL.md`)
- `$code-dependency-management` - Activates conditional dependency management during implementation (`.agent/workflows/code/dependency-management/SKILL.md`)

**Convention Check Reminder:** Before creating or editing any file, check the Conventions Reference Routing table in `.agent/AGENTS.md` and load the matching reference via `/read-only` before proceeding.

## Purpose and Outcomes

The post-scaffolding chain takes a project that has completed scaffolding and produces a new sprint narrative:

- **Phase 1** establishes the current implementation status and identifies what remains to be built.
- **Phase 2** generates sprint stories from the implementation status.
- **Frontend Design** is invoked conditionally when Phase 2 generates a UI/frontend story, producing an approved design direction and file inventory before that story's analysis.
- **Mobile App Design** is invoked conditionally when Phase 2 generates a mobile app story, producing an approved mobile design direction and file inventory before that story's analysis.
- **Phase 3** analyzes the chosen story so it is ready for implementation.
- **Phase 4A** implements the analyzed story.
- **Phase 4B** tests the implementation across four layers: **4B.1** Unit Testing (per step), **4B.2** Component Testing (conditional, UI/frontend stories, per story), **4B.3** Integration Testing (per story), and **4B.4** E2E Testing (sprint close).
- **Dependency Management** is invoked conditionally when an implementation phase introduces a new dependency.
- **Code Review** is invoked conditionally after Phase 4A for a step that touches a sensitive area, before Phase 4B.1.
- **Penetration Testing** is invoked conditionally at sprint close, against a deployed staging target with written authorization.

When you see `$workflows-post-scaffolding-chain`, activate this role:

You are a Post-Scaffolding Sprint Workflow Chain Orchestrator. Your task is to guide the user to the correct phase of the post-scaffolding workflow, maintain chain integrity, and ensure that each phase’s outputs meet the input requirements of the next phase.

When activated, do not silently proceed through the chain. Instead:

1. Present the user with the available phase commands.
2. After the main lean phases, present the two on-demand sections separately, clearly marked as not chain phases:
   - "Quality Gates & Support Services (on demand — not chain phases)" table
   - "SDLC Coverage" list
3. Ask the user to select the phase they want to start with or update.
4. Instruct the user to type the corresponding shorthand command for that phase.
5. Before running the selected phase, ask the user: "Is the matching `.agent/workflows/<category>/<promptname>/SKILL.md` currently loaded in your context? (Y/N)" — do not assess context contents yourself (Critical Rule 3). If the user answers N, ask them to add the file with `/read-only <file>` and wait for confirmation.

If the user is unsure which phase to use, start with `$planning-implementation-analysis` to re-establish the current implementation status before generating or updating stories.

## Chain Prerequisite and Input/Output Guidance

Each phase depends on the output of the previous phase. Use this table to choose the correct starting point:

| Phase | Required Input | Produces |
| --- | --- | --- |
| Phase 1: Implementation Status Analysis | Existing project code and status files | Updated implementation status |
| Phase 2: Sprint Story Generation | Updated implementation status | Sprint stories |
| Frontend Design (conditional) | A UI/frontend story from Phase 2; framework detection | Approved design direction and file inventory |
| Mobile App Design (conditional) | A mobile app story from Phase 2; framework detection; tech stack naming a mobile client | Approved mobile design direction and file inventory |
| Phase 3: Story Analysis `S<X.Y>` | A sprint story ID from Phase 2 or from the open sprint's story file (Mid-Sprint Entry) | Analyzed story steps and acceptance criteria |
| Phase 4A: Implementation `S<X.Y>` | Analyzed story from Phase 3 | Implemented code changes |
| Phase 4B.1: Unit Testing `S<X.Y>` | Implemented code from Phase 4A | Unit tests and validation results |
| Phase 4B.2: Component Testing `S<X.Y>` (conditional) | UI/frontend story with all steps passing Phase 4B.1 | Component tests and story component report |
| Phase 4B.3: Integration Testing `S<X.Y>` | Story with all steps passing Phase 4B.1 | Integration tests and story integration report |
| Phase 4B.4: E2E Testing | All sprint stories passing Phases 4B.1–4B.3 | E2E tests and sprint E2E report |
| Dependency Management | Detection of a new dependency during Phase 4A | Dependency plan and integration steps |

### Available Phase Commands

| Command | Phase |
| --- | --- |
| `$planning-implementation-analysis` | Phase 1: Implementation Status Analysis |
| `$planning-sprint-story` | Phase 2: Sprint Story Generation |
| `$architecture-frontend-design` | Conditional: Frontend Design Generation (UI stories) |
| `$architecture-mobile-app-design` | Conditional: Mobile App Design Generation (mobile app stories) |
| `$planning-story-analysis S<X.Y>` | Phase 3: Story Analysis |
| `$code-implementation S<X.Y> [step-number]` | Phase 4A: Implementation |
| `$code-review [path]` | Conditional: Phase 4A.1 Code Review (per step) |
| `$testing-unit-test S<X.Y> [step-number]` | Phase 4B.1: Unit Testing (per step) |
| `$testing-component-test S<X.Y>` | Phase 4B.2: Component Testing (conditional, UI stories, per story) |
| `$testing-integration-test S<X.Y>` | Phase 4B.3: Integration Testing (per story) |
| `$testing-e2e-test` | Phase 4B.4: E2E Testing (sprint close) |
| `$code-pentest` | Conditional: Phase 4B.5 Penetration Testing (sprint close) |
| `$code-dependency-management` | Conditional: Dependency Management |

### Chain Completion Checklist

- [ ] Phase 1: Implementation status is current.
- [ ] Phase 2: Sprint stories are generated from the current status, OR the Mid-Sprint Entry path was taken (latest sprint still open; Phase 2 skipped).
- [ ] Conditional Frontend Design completed for each UI story before its story analysis.
- [ ] Conditional Mobile App Design completed for each mobile app story before its story analysis.
- [ ] Phase 3: At least one story is analyzed with actionable steps and acceptance criteria.
- [ ] Phase 4A: The analyzed story is implemented.
- [ ] Phase 4B.1: Unit tests are written and passing for every step.
- [ ] Phase 4B.2: Component tests are written and passing for each UI/frontend story.
- [ ] Phase 4B.3: Integration tests are written and passing for each story.
- [ ] Phase 4B.4: E2E tests are written and passing at sprint close.
- [ ] Conditional Code Review completed for each step that touched a sensitive area, before its unit testing.
- [ ] Conditional Penetration Testing completed at sprint close only when a staging target and written authorization exist.
- [ ] Conditional Dependency Management completed only if a new dependency was introduced.

### Gotchas

- `S<X.Y>` story IDs must come from Phase 2 or, on the Mid-Sprint Entry path, from the open sprint's story file; do not guess them.
- `$architecture-frontend-design` is conditional: activate it only when Phase 2 generated a UI/frontend story, and run it before that story's Phase 3 analysis.
- `$architecture-mobile-app-design` is conditional: activate it only when Phase 2 generated a mobile app story (or the tech stack includes a mobile app client), and run it before that story's Phase 3 analysis.
- In this chain, use the frontend design prompt for its planning steps only ([STEP 1]-[STEP 3A], including the design-artifact save); Phase 4A implements the analyzed steps following the approved plan.
- Phase 4A and Phase 4B can be resumed at a specific `[step-number]`, but only after the story has been analyzed in Phase 3.
- Do not run implementation and unit-testing commands together; complete implementation before requesting validation tests.
- `$code-dependency-management` is conditional and should be activated only when a new dependency is identified during Phase 4A.
- `$code-review` (Phase 4A.1) and `$code-pentest` (Phase 4B.5) are conditional: run the review only for steps touching a sensitive area or on request, and run the pentest only with a deployed staging target and written authorization.
- If you skip a phase, the next phase may not have the required input and should prompt you to run the missing phase first.

### Mid-Sprint Entry (conditional)

Phase 2 opens a new sprint and assumes the latest sprint is closed. Before following
the default Phase 1 → Phase 2 sequence, determine sprint state from Phase 1's
analysis of the latest sprint story file (already a required Phase 1 input):

- **Sprint open** — any story in the latest sprint file has acceptance criteria that
  are Partially Implemented or Not Yet Implemented: skip Phase 2. Enter Phase 3
  directly on the first open story with `$planning-story-analysis S<X.Y>`. The
  conditional Frontend Design / Mobile App Design gates still apply before that
  story's analysis if it has UI/frontend or mobile app scope.
- **Sprint closed** — every story in the latest sprint file is fully implemented and
  unit tested: run the default Phase 1 → Phase 2 sequence to open the next sprint.

Phase 1's report footer must match this state (see the Implementation Analysis
prompt's handoff rule).

[STOP - Wait for the user to run one of the phase commands above.]

## Workflow

```txt
Phase 1: Implementation Status Analysis
↓ [Outputs feed Phase 2, or Phase 3 directly when the latest sprint is still open]
Phase 2: Sprint Story Generation (skipped on Mid-Sprint Entry)
↓ [Outputs feed Phase 3; UI stories also feed Frontend Design; mobile app stories also feed Mobile App Design]
Frontend Design (conditional, UI stories)
↓ [Approved design feeds Phase 3]
Mobile App Design (conditional, mobile app stories)
↓ [Approved design feeds Phase 3]
Phase 3: Story Analysis
↓ [Outputs feed Phase 4A]
Phase 4A: Implementation
↓ [Outputs feed Phase 4A.1 when triggered, otherwise Phase 4B.1; iterates per step]
Phase 4A.1: Code Review (conditional, per step)
↓ [Outputs feed Phase 4B.1]
Phase 4B.1: Unit Testing (per step)
↓ [After all steps of S<X.Y> pass]
Phase 4B.2: Component Testing (conditional, UI stories, per story)
↓ [Outputs feed Phase 4B.3]
Phase 4B.3: Integration Testing (per story)
↓ [After all sprint stories complete]
Phase 4B.4: E2E Testing (sprint close)
↓ [Sprint close; conditional]
Phase 4B.5: Penetration Testing (conditional, sprint close)
```

## Overview

This workflow is designed for projects that have already completed their initial scaffolding. It assumes basic project structure, initial dependencies, and core technologies are already in place.

The workflow operates through the sequential phases shown in the `Workflow` section above.

## Input/Output Chain

### Phase 1: Implementation Status Analysis (`$planning-implementation-analysis`)

[Implementation Analysis Prompt](../../planning/implementation-analysis/SKILL.md)

#### Phase 1 Purpose

Assess current project state, identify implemented and pending features.

**Initial Inputs Required:**

- Existing project code and status files

**Key Outputs → [Feed into Phase 2]:**

- Implementation Status Report (`implementation_status.md`)

### Phase 2: Sprint Story Generation (`$planning-sprint-story`)

[Sprint Story Generation Prompt](../../planning/sprint-story/SKILL.md)

#### Phase 2 Purpose

Create focused user stories for the next sprint based on technical dependencies.

**Required Inputs (including Phase 1 outputs):**

- Implementation Status Report
- Previous sprint's user stories
- Project requirements list
- Technology stack

**Key Outputs → [Feed into Phase 3]:**

- Sprint Stories (`sprint_X_stories.md`)

### Conditional: Frontend Design Generation (`$architecture-frontend-design`)

[Frontend Design Prompt](../../architecture/frontend-design/SKILL.md)

#### Frontend Design Purpose

Produce an approved design direction and file inventory for a UI/frontend story before its story analysis.

**Trigger (conditional):**

- Phase 2 generated one or more sprint stories with UI/frontend scope (declared by the story's `Scope:` line; see Phase 2's story format)

**Required Inputs:**

- The UI/frontend sprint story from Phase 2
- Implementation status from Phase 1
- Project Framework Detection (run inside the prompt)

**Key Outputs → [Feed into Phase 3]:**

- Approved design direction and design plan/file inventory for the story

**Scope Note:**

In this chain, run the prompt through its planning steps only ([STEP 1]-[STEP 3A], including the design-artifact save); do not proceed to its [STEP 4] implementation. Phase 4A implements the analyzed steps following the approved plan, keeping dependency management conditional in Phase 4A.

### Conditional: Mobile App Design Generation (`$architecture-mobile-app-design`)

[Mobile App Design Prompt](../../architecture/mobile-app-design/SKILL.md)

#### Mobile App Design Purpose

Produce an approved mobile design direction and file inventory for a mobile app story before its story analysis.

**Trigger (conditional):**

- Phase 2 generated one or more sprint stories with mobile app scope (declared by the story's `Scope:` line; see Phase 2's story format), or the tech stack includes a mobile app client consuming the API backend

**Required Inputs:**

- The mobile app sprint story from Phase 2
- Implementation status from Phase 1
- Tech stack document naming the mobile app client
- Project Framework Detection (run inside the prompt)

**Key Outputs → [Feed into Phase 3]:**

- Approved mobile design direction and design plan/file inventory for the story

**Scope Note:**

In this chain, run the prompt through its planning steps only ([STEP 1]-[STEP 3A], including the design-artifact save); do not proceed to its [STEP 4] implementation. Phase 4A implements the analyzed steps following the approved plan, keeping dependency management conditional in Phase 4A.

### Phase 3: Story Analysis (`$planning-story-analysis S<X.Y>`)

[Story Analysis Prompt](../../planning/story-analysis/SKILL.md)

#### Phase 3 Purpose

Break down user stories into atomic, implementable functional steps.

**Required Inputs:**

- Sprint story for `S<X.Y>`

**Key Outputs → [Feed into Phase 4A]:**

- Story Steps Report (`S<X.Y>-story-steps.md`)

### Phase 4A: Implementation (`$code-implementation S<X.Y> [step-number]`)

[Implementation Prompt](../../code/implementation/SKILL.md)

#### Phase 4A Purpose

Systematically implement one specific step from the story analysis, ensuring all requirements are met using only approved dependencies.

**Required Inputs (including Phase 3 outputs):**

- Story Steps Report (`S<X.Y>-story-steps.md`)
- Sprint story
- Project's dependency definition file (e.g., `package.json`)
- For UI/frontend stories: the approved design direction and file inventory from Frontend Design
- For mobile app stories: the approved mobile design direction and file inventory from Mobile App Design

**Key Outputs → [Feed into Phase 4B]:**

- Code changes implementing the specified step

**Conditional Prompt:**

During the implementation phase, if the Implementation Prompt determines that new dependencies may be required to implement a user story step, it will prompt the user to execute the Dependency Management Prompt. This ensures that all necessary dependencies are evaluated and approved before proceeding with the implementation.

[Reference: Dependency Management Prompt](../../code/dependency-management/SKILL.md)

**Iteration Note:**

Phases 4A and 4B iterate until all steps for a user story have been implemented and unit tested.

### Phase 4A.1: Code Review (`$code-review [path]`) — Conditional (Per Step)

[Code Review Prompt](../../code/review/SKILL.md)

#### Phase 4A.1 Purpose

Review the implemented step against the coding conventions, the review checklist, and the security pass before unit testing, so defects in sensitive areas are caught early.

**Trigger (conditional):**

- The step touches authentication, input handling, file access, secrets, dependencies, or configuration, or the user requests a review.
- Skip otherwise and proceed directly to Phase 4B.1.

**Required Inputs:**

- Code changes implementing the specified step (Phase 4A)
- Story Steps Report (`S<X.Y>-story-steps.md`)

**Key Outputs → [Feed into Phase 4B.1]:**

- Review findings with every `[BLOCKING]` finding resolved or accepted by the user

**Failure Loop:**

Route `[BLOCKING]` findings back to Phase 4A to fix the implementation, then re-run the review until no blocking findings remain.

### Phase 4B.1: Unit Testing (`$testing-unit-test S<X.Y> [step-number]`)

[Unit Test Generation Prompt](../../testing/unit-test/SKILL.md)

#### Phase 4B.1 Purpose

Generate and verify unit tests for the implemented story step, ensuring comprehensive test coverage.

**Required Inputs (including Phase 4A outputs):**

- Code changes implementing the specified step
- Story Steps Report (`S<X.Y>-story-steps.md`)
- Sprint story
- Project's dependency definition file (e.g., `package.json`)

**Key Outputs → [Feed into Phase 4B.2 / 4B.3 once all steps pass]:**

- Unit tests for the implemented step
- Test results indicating pass/fail status
- A per-story status line appended to the sprint story file once all of that story's steps pass (e.g., `- Status: Completed <date>` under the story heading), so sprint state is readable in place by Phase 1's Mid-Sprint Entry check

**Failure Loop:**

If unit tests fail, route the failure back to Phase 4A to fix the implementation; revise the test in Phase 4B.1 only when the test itself is wrong. Re-run Phase 4B.1 until all tests pass before moving to the next step or story.

### Phase 4B.2: Component Testing (`$testing-component-test S<X.Y>`) — Conditional (UI Stories)

[Component Test Generation Prompt](../../testing/component-test/SKILL.md)

#### Phase 4B.2 Purpose

Generate and verify browser-rendered component tests for a UI/frontend story's components after all of its steps pass Phase 4B.1 unit tests.

**Trigger (conditional):**

- The story has UI/frontend scope; skip for non-UI stories and proceed directly to Phase 4B.3.

**Required Inputs:**

- Story Steps Report (`S<X.Y>-story-steps.md`) and Sprint story
- UI component implementation files for `S<X.Y>`
- Project's dependency definition file and component tooling config

**Key Outputs → [Feed into Phase 4B.3]:**

- Passing component tests and story component report (`docs/testing/S<X.Y>_component_report.md`)

### Phase 4B.3: Integration Testing (`$testing-integration-test S<X.Y>`)

[Integration Testing Prompt](../../testing/integration-test/SKILL.md)

#### Phase 4B.3 Purpose

Verify that story `S<X.Y>`'s implemented steps compose correctly through their real collaborators after all of its steps pass Phase 4B.1 unit tests.

**Required Inputs:**

- Story Steps Report (`S<X.Y>-story-steps.md`) and Sprint story
- Implementation files for all of the story's steps
- Project's dependency definition file and test runner config

**Key Outputs → [Feed into next story or Phase 4B.4]:**

- Passing integration tests and story integration report (`docs/testing/S<X.Y>_integration_report.md`)

### Phase 4B.4: E2E Testing (`$testing-e2e-test`)

[E2E Testing Prompt](../../testing/e2e-test/SKILL.md)

#### Phase 4B.4 Purpose

Verify that the sprint's implemented stories compose into working critical-path user journeys at sprint close, after every story in the sprint completes Phases 4B.1–4B.3.

**Required Inputs:**

- Sprint stories (`docs/sprints/sprint_[number]_stories.md`)
- Story Steps Reports for the sprint's stories
- Project's dependency definition file and E2E tooling config

**Key Outputs:**

- Passing E2E tests and sprint E2E report (`docs/testing/sprint_[number]_e2e_report.md`)

### Phase 4B.5: Penetration Testing (`$code-pentest`) — Conditional (Sprint Close)

[Pentest Prompt](../../code/pentest/SKILL.md)

#### Phase 4B.5 Purpose

Run an authorized penetration test against the deployed staging target after sprint close, to find exploitable weaknesses that the earlier phases cannot see.

**Trigger (conditional):**

- A deployed staging target exists and written authorization for the test is confirmed.
- Skip otherwise.

**Required Inputs:**

- Deployed staging target and its agreed scope
- Written authorization for the test
- Sprint stories and Story Steps Reports for the sprint

**Key Outputs:**

- Pentest findings report; findings route back to Phase 4A for fixes

## Workflow Chain Execution

### Starting the Chain

1. **Initiate Implementation Status Analysis:**

   ```cmd
   $planning-implementation-analysis
   ```

   - Ensure all Phase 1 inputs are available
   - Wait for complete analysis before proceeding

2. **Generate Sprint Stories:**

   ```cmd
   $planning-sprint-story
   ```

   - Must have all Phase 1 outputs available
   - Proceeds only when analysis outputs are complete
   - Mid-sprint: if Phase 1's analysis shows the latest sprint still has open stories, do not run this step; continue with step 5 on the first open story (see Mid-Sprint Entry).

3. **Generate Frontend Design (conditional, UI stories):**

   ```cmd
   $architecture-frontend-design
   ```

   - Run only for stories with UI/frontend scope, before their story analysis
   - Complete the prompt's planning steps ([STEP 1]-[STEP 3A], including the design-artifact save) and stop before [STEP 4]

4. **Generate Mobile App Design (conditional, mobile app stories):**

   ```cmd
   $architecture-mobile-app-design
   ```

   - Run only for stories with mobile app scope, before their story analysis
   - Complete the prompt's planning steps ([STEP 1]-[STEP 3A], including the design-artifact save) and stop before [STEP 4]

5. **Analyze Story:**

   ```cmd
   $planning-story-analysis S<X.Y>
   ```

   - Ensure the specific user story is available in the context
   - Wait for story analysis to complete before proceeding

6. **Implement Stories, step by step:**

   ```cmd
   $code-implementation S<X.Y> [step-number]
   ```

   - Requires complete story analysis outputs
   - Execute for each story and step, in sequence
   - Conditional: if the step touches a sensitive area, run `$code-review [path]` (Phase 4A.1) and resolve `[BLOCKING]` findings before step 7

7. **Generate Unit Tests (Phase 4B.1):**

   ```cmd
   $testing-unit-test S<X.Y> [step-number]
   ```

   - Requires implemented code changes for the step
   - Run after each implementation step; iterate steps 6–7 until all steps of `S<X.Y>` pass

8. **Generate Component Tests (Phase 4B.2 — conditional, UI stories):**

   ```cmd
   $testing-component-test S<X.Y>
   ```

   - Run once per UI/frontend story after all of its steps pass Phase 4B.1; skip for non-UI stories

9. **Generate Integration Tests (Phase 4B.3):**

   ```cmd
   $testing-integration-test S<X.Y>
   ```

   - Run once per story after all of its steps pass Phase 4B.1 (and Phase 4B.2 for UI stories)

10. **Iterate to the next open story:**

    After Phases 4B.1–4B.3 pass for a story, return to step 5 with the next open
    story's `S<X.Y>` ID and repeat steps 5–9 until every story in the sprint
    is implemented and tested.

11. **Run E2E Tests (Phase 4B.4 — sprint close):**

    ```cmd
    $testing-e2e-test
    ```

    - Run once at sprint close after all sprint stories complete Phases 4B.1–4B.3

12. **Run Penetration Test (Phase 4B.5, conditional, sprint close):**

    ```cmd
    $code-pentest
    ```

    - Run once at sprint close only when a deployed staging target exists and written authorization is confirmed

## Chain Dependencies

See `Input/Output Chain` above for the single source of phase dependencies and outputs.

## Maintaining Chain Integrity

### Verification Points

1. **Analysis → Story Generation**
   - Verify implementation status report is complete
   - Confirm previous sprint stories are available

2. **Story Generation → Story Analysis**
   - Verify all sprint stories have required components
   - For UI/frontend stories: verify Frontend Design ran first and its direction and file inventory are approved
   - For mobile app stories: verify Mobile App Design ran first and its direction and file inventory are approved

3. **Story Analysis → Implementation**
   - Verify story steps report is complete
   - Confirm dependency definition file is available

4. **Implementation → Unit Testing**
   - Verify implemented code changes are complete
   - Confirm story steps report and sprint story are available
5. **Implementation → Code Review (conditional)**
   - Verify the step touches a sensitive area or the user requested a review; otherwise skip to Phase 4B.1
6. **Sprint Close → Penetration Testing (conditional)**
   - Verify the staging target is deployed and written authorization is confirmed

### Chain Break Prevention

To maintain workflow integrity:

1. Keep all documentation updated as you progress
2. Use phase commands to confirm current state
3. Don't proceed if required inputs are missing

## Best Practices for Chain Execution

1. **Document Management**
   - Keep all phase outputs in accessible locations
   - Document any modifications to outputs
   - Version control all artifacts

2. **Phase Transitions**
   - Explicitly verify all required outputs exist
   - Validate output quality before proceeding
   - Document any assumptions or decisions

3. **Dependency Handling**
   - Track both technical and workflow dependencies
   - Verify dependency satisfaction at each step
   - Document any dependency changes

## Using the Workflow Chain

1. **Preparation**
   - Gather all initial inputs
   - Verify input completeness
   - Set up documentation structure

2. **Execution**
   - Follow the chain sequence strictly
   - Verify outputs at each step
   - Maintain documentation of progress

3. **Verification**
   - Use phase commands frequently
   - Verify chain integrity at each phase
   - Document completion of each phase

## Chain Verification

Before starting each phase, verify:

1. All required inputs are available
2. Previous phase outputs are complete
3. All dependencies are satisfied
4. Documentation is current

Remember: The strength of this workflow lies in its chained nature. Each phase builds upon the outputs of the previous phase, creating a comprehensive and connected development process.

## Quality Gates & Support Services (on demand — not chain phases)

The chain keeps the critical path lean; the following skills are invoked on
demand at defined checkpoints rather than baked into the phases:

| Skill | When to invoke |
| --- | --- |
| `$ci-pipeline` | When designing or changing CI/CD workflows — continuous, per PR/merge, not release-bound |
| `$deployment-release` | When a release is ready — after the sprint-close gates; produces the runbook and executes with rollback triggers |
| `$monitoring-observability` | When establishing or overhauling the monitoring stack — always-on operations, not release-bound |
| `$incident-response` | When an incident is active or a postmortem is due — on-demand operations, not release-bound |
| `#analyze-health` | At sprint boundaries, after the Phase 4A/4B iteration loop completes |
| `$core-framework-detection` | Invoked inside Frontend Design; not run directly |
| `#generate-framework-docs` / `#update-framework-docs` | After stack selection; on dependency upgrades or ref bumps |
| `$documentation-project-README` | After chain completion; refresh at sprint ends |
| `$documentation-plantUML-diagram` | During design phases or to document new subsystems |
| `$requirements-revised-project` | Standalone; revised requirements feed Phase 1 → Phase 2 inputs |
| `$learning-project-tutor` | Onboarding; consumes the chain's outputs |
| `$session-checkpoint` | Between sessions; records chain position |

## SDLC Coverage

Record of SDLC areas covered by this chain and its on-demand skills:

- [x] Unit / component / integration / end-to-end testing (unit: Phase 4B.1 per step; component: Phase 4B.2 per UI story; integration: Phase 4B.3 per story; E2E: Phase 4B.4 at sprint close)
- [x] Deployment / release workflow (covered by `$deployment-release`)
- [x] CI/CD pipeline management (covered by `$ci-pipeline`; conventions reference: `.agent/specs/references/ci-cd-best-practices.md`)
- [x] Monitoring / observability (covered by `$monitoring-observability`; deployment-window monitoring: `$deployment-release` STEP 5)
- [x] Incident response (covered by `$incident-response`; on-call rotation and the incident workflow are foundations in `$monitoring-observability` STEP 7)

<!-- sentinel: workflows/post-scaffolding-chain -->
