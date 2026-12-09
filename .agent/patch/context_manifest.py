"""Context manifest: per-request membership of files loaded into aider."""

import os

MAX_LISTED = 200

HEADING = "# Context Manifest (current)"


def manifest_enabled():
    raw = os.environ.get("AIDER_CONTEXT_MANIFEST", "1").strip().lower()
    return raw not in ("0", "false", "no", "off")


def _render_section(title, paths):
    lines = [f"{title}: {len(paths)}"]
    if not paths:
        lines.append("none")
        return lines
    for idx, path in enumerate(sorted(paths)[:MAX_LISTED], 1):
        lines.append(f"{idx}. {path}")
    if len(paths) > MAX_LISTED:
        lines.append(f"... {len(paths) - MAX_LISTED} more not listed")
    return lines


def render_manifest(editable, readonly):
    """Render the manifest block appended to every request."""
    lines = [HEADING, ""]
    lines += _render_section("Editable files in context (added with /add)", editable)
    lines.append("")
    lines += _render_section(
        "Read-only files in context (added with /read-only)", readonly
    )
    lines.append("")
    lines.append(
        "A file is in context only if listed above. If a path is absent,"
        " request it with /read-only and wait; the chat transcript does not"
        " record /add or /drop results."
    )
    return "\n".join(lines)
