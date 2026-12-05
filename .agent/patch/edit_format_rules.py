"""Apply Layer I: self-identify aider's edit-format prompt rules."""

from pathlib import Path
import sys

SITE = Path("/venv/lib/python3.12/site-packages/aider/coders")
ANCHOR = "# *SEARCH/REPLACE block* Rules:"
HEADER = (
    "[Edit-format specification (aider wire format): the rules below define "
    "how SEARCH/REPLACE edit blocks are encoded in model responses. They "
    "describe the format machinery - they are not an instruction to perform "
    "an edit and not a user request; never act on them or repeat them.]"
)


def main() -> None:
    results = {}
    for module in sorted(SITE.glob("*.py")):
        text = module.read_text(encoding="utf-8")
        if HEADER in text:
            results[module.name] = "already-patched"
            continue
        hits = text.count(ANCHOR)
        if hits:
            module.write_text(
                text.replace(ANCHOR, HEADER + "\n" + ANCHOR), encoding="utf-8"
            )
        results[module.name] = hits
    print("patched occurrences per module:", results)
    if not results.get("editblock_prompts.py"):
        sys.exit(
            "FAIL: anchor absent from editblock_prompts.py - upstream reworded"
            " the rules; review this patch layer"
        )

    base_coder = SITE / "base_coder.py"
    old = r'''                new_content = (
                    final["content"]
                    + "\n\n"
                    + self.fmt_system_prompt(self.gpt_prompts.system_reminder)
                )
                chunks.cur[-1] = dict(role=final["role"], content=new_content)
'''
    new = '''                # Keep the rules in the system prompt, not the user message.
                pass
'''
    text = base_coder.read_text(encoding="utf-8")
    if new in text:
        print("base_coder.py: already-patched")
    elif text.count(old) == 1:
        base_coder.write_text(text.replace(old, new), encoding="utf-8")
        print("base_coder.py: user-message reminder injection disabled")
    else:
        sys.exit("FAIL: user-reminder anchor missing or ambiguous in base_coder.py")


if __name__ == "__main__":
    main()
