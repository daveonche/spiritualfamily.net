"""Install the context manifest and patch aider's request builder."""

from pathlib import Path
import sys

SITE = Path("/venv/lib/python3.12/site-packages/aider/coders")
MODULE = Path(__file__).with_name("context_manifest.py")

# Layer K runs after Layer I, which replaces the reminder-injection block in
# format_chat_chunks with a comment and `pass`. The anchor below is that
# post-Layer-I tail; a missing anchor fails the build closed.
OLD = r'''                # Keep the rules in the system prompt, not the user message.
                pass

        return chunks
'''

NEW = r'''                # Keep the rules in the system prompt, not the user message.
                pass

        from .context_manifest import manifest_enabled, render_manifest

        if manifest_enabled():
            chunks.reminder = list(chunks.reminder) + [
                dict(
                    role="system",
                    content=render_manifest(
                        [self.get_rel_fname(f) for f in self.abs_fnames],
                        [self.get_rel_fname(f) for f in self.abs_read_only_fnames],
                    ),
                ),
            ]

        return chunks
'''


def apply_patch(text, old, new, label):
    if new in text:
        print(f"base_coder.py [{label}]: already-patched")
        return text
    if text.count(old) != 1:
        sys.exit(f"FAIL: anchor missing or ambiguous for {label} in base_coder.py")
    print(f"base_coder.py [{label}]: patched")
    return text.replace(old, new, 1)


def install_module(site):
    (site / "context_manifest.py").write_text(
        MODULE.read_text(encoding="utf-8"), encoding="utf-8"
    )
    print("context_manifest.py: installed")


def patch_base_coder(site):
    base_coder = site / "base_coder.py"
    text = base_coder.read_text(encoding="utf-8")
    text = apply_patch(text, OLD, NEW, "manifest")
    base_coder.write_text(text, encoding="utf-8")


def main():
    install_module(SITE)
    patch_base_coder(SITE)


if __name__ == "__main__":
    main()
