# Architecture Design Templates

Load this file at `[STEP 2]`, `[STEP 3]`, and `[STEP 4]`.

## Context Verification Template (`[STEP 1]`)

```text
I have found in the context:
✓/✗ Requirements in [filename]
✓/✗ Tech stack in [filename]
```

## Scope Confirmation Template (`[STEP 2]`)

```text
SCAFFOLDING SCOPE LIMITS:
This design will ONLY include:
1. Core structural decisions that are hard to change later
2. Minimum components needed for basic functionality
3. Critical architectural patterns and relationships
4. Essential cross-cutting concerns
5. Core integration patterns and realistic failure modes

It will NOT include:
1. Detailed implementations
2. Future feature designs
3. Business logic specifics
4. Optional enhancements
5. Development tooling setup

Please review and confirm this scope:
- Request clarification if needed
- Suggest modifications if needed
- Or reply 'proceed' to continue
```

## Two Shapes & Core Decisions Template (`[STEP 3]`)

```text
Core Architectural Decisions:

1. Two Shapes Compared (Design-Twice)
   - Shape A: [Name — state ownership, responsibility split, boundary placement]
     - Interface depth: [what complexity it hides behind what public surface]
     - Pros / Cons: [key trade-offs]
   - Shape B: [Name — structurally different ownership/split/boundary]
     - Interface depth: [what complexity it hides behind what public surface]
     - Pros / Cons: [key trade-offs]
   - Selected Shape: [A or B]
   - Rationale: [why this shape hides more complexity behind a smaller surface and fits requirements]

2. Red Flags Screening (8-Point Check)
   - Shallow module: [Pass / Finding + fix]
   - Information leakage: [Pass / Finding + fix]
   - Temporal decomposition: [Pass / Finding + fix]
   - Pass-through method: [Pass / Finding + fix]
   - Split ownership: [Pass / Finding + fix]
   - Two ways to do one task: [Pass / Finding + fix]
   - Importable internals: [Pass / Finding + fix]
   - Hand-synced list: [Pass / Finding + fix]

3. Core Components/Layers
   - Component/Layer 1: [responsibilities and owned state]
   - Component/Layer 2: [responsibilities and owned state]
   - Component/Layer 3: [responsibilities and owned state]

4. Cross-cutting Concerns
   - Error Handling & Rescue: [specific failure modes, no silent catch-all swallowing]
   - Logging & Observability: [approach]
   - Security Boundaries: [auth, data access, API surface, secrets handling]
   - State Synchronization: [pattern]
   - Configuration: [management]

5. Integration Patterns & Failure Modes
   - External Service Integration: [patterns + one realistic failure and handling]
   - Inter-service Communication: [methods]
   - Data Flow Paths: [happy, nil/missing, empty, and error paths]
   - Single Points of Failure & Rollback Posture: [SPOFs + rollback path]

6. Grounding Checks (gstack distillation)
   - Data model: [tables/columns vs JSON, justified by queries, integrity rules, update boundaries]
   - Concrete harm: [the harm each constraint, layer, or abstraction prevents; drop any with none named]
   - Coverage: [error paths, observability, and tests this shape covers; name any 90 percent shortcut accepted]
   - Error quadruple: [class, trigger, handler, and user visible result per error path]
   - Defaults & overrides: [each opinionated default and its escape hatch]
   - Specificity: [concrete components, protocols, and boundaries named]
   - Zero decisions left: [open design decisions remaining; target none]
   - Falsifiable check: [one observable check that the architecture holds]
   - One way doors: [irreversible choices flagged for explicit confirmation]

Please review these architectural decisions:
- Request clarification on any points
- Suggest additions or changes needed
- Or reply 'proceed' to move to documentation planning
```

## Documentation Outline Template (`[STEP 4]`)

```markdown
## Architecture Overview
[System-wide architecture description and selected shape rationale]

## Approaches Considered
[Summary of Shape A vs Shape B and why the selected shape won]

## Core Layers
[Layer descriptions with responsibilities and state ownership]

## Cross-cutting Concerns
[Error handling, logging, security boundaries, state sync, configuration]

## Integration Patterns and Failure Modes
[Communication, data flow paths (happy/nil/empty/error), failure handling, SPOFs, rollback posture]

## Component Interactions
[Data flow, dependency rules, and PNG architecture diagram link]

## Interface Contracts
[Core interfaces and contracts]

## NOT in Scope
[Explicitly excluded items and deferred decisions]

## Verification
[One falsifiable, observable check that the architecture holds, plus flagged one way doors]
```

## Status Template (`#architecture-status`)

```text
Architecture Design Progress:
✓ Completed: [completed steps]
⧖ Current: [current task]
☐ Next: [next tasks]

Use #generate-architecture to continue
```
