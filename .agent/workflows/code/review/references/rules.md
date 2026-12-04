# Code Review Consolidated Rules

1. Never edit any file during the review phase or before the user confirms code mode.
2. Always wait for the user to select improvements before proceeding to implementation.
3. Implement only the improvements the user explicitly selected.
4. Keep the review within the scope the user set: the whole project repository by default, or the path given to `$code-review [path]`.
5. Do not introduce new dependencies or make changes outside the agreed scope without stopping and asking first.
6. If user input at a [STOP] point is invalid or unexpected, re-prompt the user with the original question.
7. If the user asks to redirect to another workflow or command, follow the `.agent/AGENTS.md` orchestration rules.
