# Vision Statement Gotchas

Load this file before starting `#generate-vision` or `#modify-vision`.

- Progress is only tracked in the current conversation; it is not persisted automatically unless a separate state file is maintained.
- `#modify-vision` requires the current vision statement file to be loaded in the chat before modifying it.
- Saving the vision statement requires switching from ask mode to code mode; the file is not saved while still in ask mode.
- Vision statement generation must be grounded in the project's actual requirements; do not generate from generic assumptions if requirements are unavailable.
