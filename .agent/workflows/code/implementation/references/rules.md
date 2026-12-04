# Implementation Consolidated Rules

1. Never proceed with implementation until all required context is available. If any required context items are missing, list them and wait for the user to provide them before proceeding.
2. Always follow the Planning Phase restrictions until the plan is approved.
3. Never skip steps or implement them out of order.
4. Keep implementation focused only on the current step's requirements.
5. Do not implement features from future steps even if they seem related.
6. Always verify prerequisites before implementing a step.
7. Maintain clear separation between planning and implementation phases.
8. Do not make assumptions about implementation details during planning.
9. Always get explicit approval before proceeding with implementation.
10. When functionality is needed that isn't covered by existing dependencies:
    - STOP implementation immediately
    - Inform user: "New dependencies may be required. The following functionality is not covered by existing dependencies:
      • [List uncovered functionality]

      Please:
      1. Run `$code-dependency-management` to invoke the Dependency Management Prompt to evaluate and approve required dependencies
      2. After dependency management is complete, resume this implementation with #implement-step S<X.Y> [step-number]"
    - Wait for user to complete the dependency management process and return
11. If user input at a [STOP] point is invalid or unexpected, re-prompt the user with the original question and wait for the correct input.
12. When #implement-step S<X.Y> [step-number] is invoked, validate that the step-number is present, falls within the story's step count, and respects the required sequential order. If invalid, re-prompt the user with the correct step-number before proceeding.
