# Sprint Story Gotchas

Load this file before starting `$planning-sprint-story` or `#generate-sprint-stories`.

- Never assume the previous sprint was Sprint 1. Previous sprint stories MUST be provided as a file path or `/read-only` content; derive the sprint number from what the user provides.
- Never write the sprint stories file during ask mode. Saving happens ONLY after the user switches to `/code` mode and replies with `save to file`.
- Do not proceed past any `[STOP]` point without the required user input. If input is invalid or unexpected, re-prompt with the original question.
- All examples in this prompt are illustrative only. Base every analysis, technology mapping, and story on the actual documents loaded in context, never on the sample technologies, versions, or filenames shown in examples.
- Story IDs must follow `S<sprint_number>.<story_number>`, with story numbering restarting at 1 within each sprint.
- Before generating stories, confirm the previous sprint is closed. If it still has open stories, do not generate a story set; direct the user to `$planning-story-analysis S<X.Y>` on the first open story instead.
- If the user wants to add scope to the currently open sprint instead of opening a new one, generate the additional story with the next sequential ID in that sprint (S<N.k+1>) and append it to the existing sprint story file; do not restart numbering or overwrite the file.
- If the implementation status report shows no remaining features and the user provides no new priorities, do not generate stories; report that the backlog is empty and end the workflow.
