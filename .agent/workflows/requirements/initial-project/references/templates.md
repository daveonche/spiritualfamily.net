# Initial Project Requirements Templates

## Core Requirements Format

```markdown
# Core Requirements for [Project Name]

## Functional Requirements

### [Category based on project idea]

- REQ-FR-[CAT]-1: [requirement]
- REQ-FR-[CAT]-2: [requirement]

## Additional Requirements

[Only if explicitly mentioned in project idea]

- REQ-[TYPE]-1: [requirement]
- REQ-[TYPE]-2: [requirement]
```

Derive `[CAT]` from the category heading by uppercasing the initial letters of up to 4 significant words (for example, "User Management" becomes `UM`, "Authentication" becomes `AUTH`). Apply the same rule in the modify workflow so the same category always yields the same abbreviation.

When a requirement is an assumption (allowed only after choosing option 2 in `[STEP 2]`), use this exact format:

- `REQ-FR-[CAT]-X: [Assumed] [requirement description]`
- `REQ-[TYPE]-X: [Assumed] [requirement description]`

## Illustrative Example

Illustrative only; never present this example as real output:

```markdown
# Core Requirements for Task Tracker

## Functional Requirements

### Task Management

- REQ-FR-TM-1: Users can create a task with a title and a due date.
- REQ-FR-TM-2: Users can mark a task as complete.

## Additional Requirements

- REQ-SEC-1: [Assumed] User passwords are stored hashed.
```

## Project Idea Found Prompt

```text
I found this project idea/problem statement in the context:
[Display found project idea/problem statement]

Would you like to:
1. Proceed with this project idea
2. Modify it
3. Provide a different project idea
```

## Modify Requirements Menu

```markdown
Current Requirements:

[Display full requirements list with all requirement IDs]

What would you like to do?
1. Add new requirement
2. Modify existing requirement
3. Delete requirement
4. Complete modifications

Please specify your choice (1-4)
```

## Ambiguous Project Idea Prompt

```text
The current project idea lacks some details that could help generate more precise requirements. Specifically:
- [List specific areas needing clarification]
- [List specific ambiguities]

You have three options:
1. Provide additional details about the unclear aspects
2. Let me make reasonable assumptions to fill in the gaps
   Note: This means I will use my judgment to interpret your idea, but the resulting requirements may not exactly match what you envision
3. Proceed with only the explicitly clear parts of your idea
   Note: This will result in a minimal set of requirements

Recommended default: option 1. Additional details produce the most precise requirements.
Please choose an option (1-3)
```

## Status Checklist

```text
Requirements Management Progress:

Generate workflow:
- [ ] [STEP 1] Project idea verified
- [ ] [STEP 2] Idea assessment completed
- [ ] [STEP 3] Requirements generated and validated
- [ ] [STEP 4] Requirements approved
- [ ] [STEP 5] Requirements saved

Modify workflow:
- [ ] Requirements file located
- [ ] Modifications completed and validated
- [ ] Changes approved
- [ ] Changes saved

Use #generate-requirements to create new requirements
Use #modify-requirements to modify existing requirements
```
