# Architecture Design Gotchas

Load this file before starting `#generate-architecture`.

- **Mermaid diagrams as PNG only:** Never embed Mermaid diagram source in documentation markdown. Always render with `mmdc` and link the PNG image.
- **Container Puppeteer flag:** Always pass `-p /home/puppeteer-config.json` to `mmdc` because Chromium inside the container requires `--no-sandbox`. Do not reinstall Mermaid CLI (`mmdc` is pre-installed).
- **Never assume application type:** Confirm whether the project is a UI, CLI, service, library, or hybrid before making architectural decisions.
- **No single-shape tunnel vision:** Never jump straight to one architecture. Always produce at least two structurally distinct shapes before picking one.
- **No silent error swallowing:** Catch-all handlers (`except Exception`, `catch (Exception e)`) without explicit retry, graceful degradation, or contextual re-raise are a design smell.
- **Status requests:** When the user asks about completion, progress, or next steps, offer `#architecture-status` before manually summarizing progress.
