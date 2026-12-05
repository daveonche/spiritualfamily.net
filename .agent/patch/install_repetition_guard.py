"""Install the repetition guard and patch aider's streaming loop."""

from pathlib import Path
import sys

SITE = Path("/venv/lib/python3.12/site-packages/aider/coders")
GUARD_MODULE = Path(__file__).with_name("repetition_guard.py")


def apply_patch(text: str, old: str, new: str, label: str) -> str:
    if new in text:
        print(f"base_coder.py [{label}]: already-patched")
        return text
    if text.count(old) != 1:
        sys.exit(f"FAIL: anchor missing or ambiguous for {label} in base_coder.py")
    print(f"base_coder.py [{label}]: patched")
    return text.replace(old, new, 1)


def install_guard(site: Path) -> None:
    (site / "repetition_guard.py").write_text(
        GUARD_MODULE.read_text(encoding="utf-8"), encoding="utf-8"
    )
    print("repetition_guard.py: installed")


def patch_base_coder(site: Path) -> None:
    base_coder = site / "base_coder.py"
    text = base_coder.read_text(encoding="utf-8")

    old_init = r'''    def show_send_output_stream(self, completion):
        received_content = False

        for chunk in completion:'''
    new_init = r'''    def show_send_output_stream(self, completion):
        from .repetition_guard import (
            RepetitionLoopDetected,
            StreamRepetitionGuard,
            close_completion_stream,
            guard_enabled,
        )

        received_content = False
        _rep_on = guard_enabled()
        _rep_reasoning = StreamRepetitionGuard("reasoning") if _rep_on else None
        _rep_content = StreamRepetitionGuard("content") if _rep_on else None

        for chunk in completion:'''
    text = apply_patch(text, old_init, new_init, "stream-init")

    old_reason = r'''            if reasoning_content:
                if not self.got_reasoning_content:
                    text += f"<{REASONING_TAG}>\n\n"
                text += reasoning_content
                self.got_reasoning_content = True
                received_content = True'''
    new_reason = r'''            if reasoning_content:
                if _rep_reasoning is not None:
                    _hit = _rep_reasoning.feed(reasoning_content)
                    if _hit is not None:
                        close_completion_stream(completion)
                        if self.got_reasoning_content and not self.ended_reasoning_content:
                            self.partial_response_content += f"\n\n</{self.reasoning_tag_name}>\n\n"
                            self.ended_reasoning_content = True
                        raise RepetitionLoopDetected(_hit)
                if not self.got_reasoning_content:
                    text += f"<{REASONING_TAG}>\n\n"
                text += reasoning_content
                self.got_reasoning_content = True
                received_content = True'''
    text = apply_patch(text, old_reason, new_reason, "stream-reasoning")

    old_content = r'''                if content:
                    if self.got_reasoning_content and not self.ended_reasoning_content:
                        text += f"\n\n</{self.reasoning_tag_name}>\n\n"
                        self.ended_reasoning_content = True

                    text += content
                    received_content = True'''
    new_content = r'''                if content:
                    if _rep_content is not None:
                        _hit = _rep_content.feed(content)
                        if _hit is not None:
                            close_completion_stream(completion)
                            _trim = max(0, _hit.trim_chars - len(content))
                            if _trim and self.partial_response_content:
                                self.partial_response_content = self.partial_response_content[:-_trim]
                            raise RepetitionLoopDetected(_hit)
                    if self.got_reasoning_content and not self.ended_reasoning_content:
                        text += f"\n\n</{self.reasoning_tag_name}>\n\n"
                        self.ended_reasoning_content = True

                    text += content
                    received_content = True'''
    text = apply_patch(text, old_content, new_content, "stream-content")

    old_send_init = r'''        self.usage_report = None
        exhausted = False
        interrupted = False'''
    new_send_init = r'''        from .repetition_guard import RepetitionLoopDetected

        self.usage_report = None
        exhausted = False
        interrupted = False
        repetition_error = None'''
    text = apply_patch(text, old_send_init, new_send_init, "send-init")

    old_except = r'''                    self.io.tool_output(f"Retrying in {retry_delay:.1f} seconds...")
                    time.sleep(retry_delay)
                    continue
                except KeyboardInterrupt:
                    interrupted = True
                    break
                except FinishReasonLength:'''
    new_except = r'''                    self.io.tool_output(f"Retrying in {retry_delay:.1f} seconds...")
                    time.sleep(retry_delay)
                    continue
                except RepetitionLoopDetected as err:
                    repetition_error = err
                    interrupted = True
                    break
                except KeyboardInterrupt:
                    interrupted = True
                    break
                except FinishReasonLength:'''
    text = apply_patch(text, old_except, new_except, "send-except")

    old_interrupted = r'''        if interrupted:
            if self.cur_messages and self.cur_messages[-1]["role"] == "user":
                self.cur_messages[-1]["content"] += "\n^C KeyboardInterrupt"
            else:
                self.cur_messages += [dict(role="user", content="^C KeyboardInterrupt")]
            self.cur_messages += [
                dict(role="assistant", content="I see that you interrupted my previous reply.")
            ]
            return'''
    new_interrupted = r'''        if interrupted:
            if repetition_error is not None:
                self.io.tool_warning(f"\n\n{repetition_error}")
                note = f"[{repetition_error}]"
                reply = (
                    "My previous reply was cut off by the repetition guard."
                    " How would you like to proceed?"
                )
            else:
                note = "^C KeyboardInterrupt"
                reply = "I see that you interrupted my previous reply."
            if self.cur_messages and self.cur_messages[-1]["role"] == "user":
                self.cur_messages[-1]["content"] += f"\n{note}"
            else:
                self.cur_messages += [dict(role="user", content=note)]
            self.cur_messages += [dict(role="assistant", content=reply)]
            return'''
    text = apply_patch(text, old_interrupted, new_interrupted, "send-interrupted")
    base_coder.write_text(text, encoding="utf-8")


def main() -> None:
    install_guard(SITE)
    patch_base_coder(SITE)


if __name__ == "__main__":
    main()
