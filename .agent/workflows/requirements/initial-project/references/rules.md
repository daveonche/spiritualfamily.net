# Initial Project Requirements Consolidated Rules

1. Generate requirements based only on explicitly stated needs in the project idea.
2. Do not assume or add security, scalability, deployment, or other technical requirements unless explicitly stated in the project idea.
3. Keep requirements clear, specific, concise, unambiguous, and testable.
4. Focus requirements on what is needed, not how to implement it.
5. Keep every `REQ-ID` unique across both generate and modify workflows.
6. Never remove or modify a `REQ-ID` without explicit confirmation.
7. Keep each requirement atomic (one requirement per `REQ-ID`).
8. Apply the `[Assumed]` prefix only when option 2 is explicitly chosen in `[STEP 2]` of the generate workflow, using the exact format in `references/templates.md`.
9. Run all four `[VALIDATE]` checks (unique `REQ-ID`, atomicity, `[Assumed]` format, no unrequested technical requirements) before presenting generated or modified requirements for approval, and fix any failure before proceeding.
10. Show the complete updated requirements list after every change in the modify workflow.
11. Wait for explicit mode confirmation (`/ask` or `/code`) before proceeding, and never skip `[STOP]` points or proceed without required input.
