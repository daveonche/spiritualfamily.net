"""Streaming repetition circuit breaker for aider."""

from dataclasses import dataclass
import os

MAX_WINDOW = 24000
ANCHOR_LEN = 16
MAX_PROBES = 128
BUDGET_DEFAULTS = {
    "reasoning": ("AIDER_REASONING_BUDGET_CHARS", 60000),
    "content": ("AIDER_REPLY_BUDGET_CHARS", 120000),
}


@dataclass(frozen=True)
class RepetitionHit:
    channel: str
    period: int
    repeats: int
    trim_chars: int
    budget: int = 0


class RepetitionLoopDetected(Exception):
    def __init__(self, hit: RepetitionHit):
        self.hit = hit
        if hit.budget:
            detail = f"exceeded its {hit.budget}-char budget"
        else:
            detail = f"{hit.period}-char block repeated {hit.repeats}x"
        super().__init__(
            f"Repetition guard stopped the stream ({hit.channel} channel: {detail})."
        )


def guard_enabled() -> bool:
    raw = os.environ.get("AIDER_REPETITION_GUARD", "1").strip().lower()
    return raw not in ("0", "false", "no", "off")


def close_completion_stream(completion) -> None:
    seen = set()
    queue = [completion]
    while queue:
        obj = queue.pop(0)
        if obj is None or id(obj) in seen:
            continue
        seen.add(id(obj))
        for attr in ("completion_stream", "response", "_iterator"):
            child = getattr(obj, attr, None)
            if child is not None and id(child) not in seen:
                queue.append(child)
        close_fn = getattr(obj, "close", None)
        if callable(close_fn):
            try:
                close_fn()
            except Exception:
                pass


def channel_budget(channel: str) -> int:
    """Return the per-stream character budget for a channel (0 disables it)."""
    env_name, default = BUDGET_DEFAULTS.get(channel, ("", 0))
    raw = os.environ.get(env_name, "").strip()
    try:
        return max(0, int(raw)) if raw else default
    except ValueError:
        return default


class StreamRepetitionGuard:
    def __init__(self, channel: str):
        self.channel = channel
        self._buf = ""
        self._total = 0
        self._budget = channel_budget(channel)

    def feed(self, text: str):
        if not text:
            return None
        self._total += len(text)
        self._buf += text
        if len(self._buf) > MAX_WINDOW:
            self._buf = self._buf[-MAX_WINDOW:]
        hit = self._detect()
        if hit is None and self._budget and self._total > self._budget:
            return RepetitionHit(self.channel, 0, 0, 0, self._budget)
        return hit

    def _detect(self):
        buf = self._buf
        n = len(buf)
        if n < 240:
            return None
        anchor = buf[n - ANCHOR_LEN :]
        if len(set(anchor)) < 2:
            return None
        min_pos = max(0, n - ANCHOR_LEN - min(6000, n // 3))
        search_end = n - 20
        for _ in range(MAX_PROBES):
            pos = buf.rfind(anchor, min_pos, search_end)
            if pos < 0:
                return None
            period = (n - ANCHOR_LEN) - pos
            if period < 80:
                need = max(6, (240 + period - 1) // period)
            elif period < 400:
                need = 4
            else:
                need = 3
            span = period * need
            if span <= n and buf[n - span : n - period] == buf[n - span + period : n]:
                unit = buf[n - period : n]
                if len({ch for ch in unit if not ch.isspace()}) >= 4:
                    return RepetitionHit(self.channel, period, need, period * (need - 1))
            search_end = pos + ANCHOR_LEN - 1
        return None
