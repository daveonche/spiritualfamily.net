# Implementation Templates

Load this file at `[STEP 1]` through `[STEP 5]` and for the status command. Present each template verbatim, replacing bracketed placeholders with actual values.

## Context Findings (`[STEP 1]`)

```text
I have found in the context (per user confirmation):
✓ Story steps report in [filename]
✓ Sprint story in [filename]
✓ Approved dependencies in [filename]
✓ Frontend design artifact in [filename] (UI/frontend stories only; skip this line otherwise)
```

## Step Requirements (`[STEP 2]`)

```text
Implementing Step [number] from Story S<X.Y>:

Requirements:
[List all Must Support items from the step]
```

## Implementation Plan (`[STEP 3]`)

```text
Implementation Plan for Step [number]:

1. Required Changes:
   - [component/file] needs [functional change]
   - [component/file] needs [functional change]

2. Implementation Order:
   - First: [what functionality to add]
   - Then: [what functionality to add]
   - Finally: [what functionality to add]

3. Guided Verification:
   For each requirement, one or more verification steps; each step pairs a
   single action with the exact trusted outcome the user must observe:
   - [requirement]:
     1. Action: [exact command to run or interaction to perform]
        Trusted outcome: [exact expected result the user should observe]
```

## Mode Transition (`[STEP 4]`)

```text
Ready to implement the approved plan. To proceed:
1. Enter command: /code
2. Then simply say: 'implement approved plan step by step'
```

## Final Status (`[STEP 5]`)

```text
Step [number] implementation is complete. The following requirements for this step have been implemented:
[List ONLY this step's completed requirements]

Guided verification: [list each verification step with its confirmed trusted outcome; list any unverified steps as 'unverified: [reason]']

To continue:
Use #implement-step S<X.Y> [number+1] to proceed with the next step in the Story steps report

IMPORTANT: Story steps must be implemented in the order defined in S<X.Y>-story-steps.md. Even if subsequent steps appear to be satisfied, they must be explicitly reviewed when reached.
```

## Implementation Progress (`#implementation-status`)

```text
Implementation Progress - Story S<X.Y> - Step [number]:
✓ Completed Requirements: [list functional requirements completed]
⧖ Current: [current functional task]
☐ Remaining Requirements: [list functional requirements not yet done]

Use #implement-step S<X.Y> [step-number] to continue
```
