# Benchmark Gotchas

Load this file before starting a round.

- **Session isolation is mandatory.** A model under test must never see another model's answer. Drop the test prompt and the answer file, then `/clear`, before starting the next model.
- **`/clear` does not drop files.** Run `/drop` first, then `/clear`. A file counts as removed only after the user confirms the drop ran.
- **The reviewer must be independent.** Never use a model under test as the reviewer. If the user names one, warn and ask for another.
- **Answer files are dated.** Use `docs/models/answers/<round-date>-<model-slug>.md` so rounds do not overwrite each other. The historical `a.md` to `d.md` files are the 2026-12-08 round and stay untouched.
- **Token and cost figures come from aider's usage line.** Aider prints `Tokens: <sent> sent, <received> received. Cost: $<message> message, $<session> session` as soon as the model saves its answer. Capture that line verbatim in the manifest. If it is not visible, ask the user to paste it; never compute or estimate from list prices.
- **The test prompt is read-only during a round.** Do not edit it while a model is under test. Fix it between rounds and note the change in the manifest.
- **The model under test may not have write access.** If it cannot save the answer file, ask the user to save the model's output verbatim to the answer path.
- **Validate before review.** An answer file without one H1 and `## Part 1` through `## Part 4` is `invalid`. Mark it in the manifest and ask the user whether to retest; do not silently score it.
- **GFM fences need a language.** Use `python`, `text`, or `math` as appropriate. An unclosed fence swallows the rest of the file.
- **Do not include historical answers in the test prompt.** The model under test must answer from the tasks alone.
- **The reviewer quotes evidence.** Every deduction needs a quoted line or short excerpt from the answer file.
