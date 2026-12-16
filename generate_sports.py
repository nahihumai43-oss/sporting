#!/usr/bin/env python3
"""Convert the source channels feed to the original PHP endpoint's JSON schema.

The generated JSON includes source-provided auth cookies and clear keys. Only
publish the file where you are authorized to distribute those values.
"""
import json
import logging
import os
import re
import sys
import tempfile
import time
from pathlib import Path
from urllib.parse import urlparse
from urllib.request import Request, urlopen

SOURCE_URL = os.environ.get(
    "SPORTS_FEED_URL",
    "https://raw.githubusercontent.com/dilzyking/allrounder2.0/refs/heads/main/api/sports.json",
)
OUTPUT = Path(os.environ.get("SPORTS_OUTPUT", "api/sports.json"))
CHANNELS_FILE = Path(__file__).with_name("channels.json")
LOG = logging.getLogger("sports")


def https_url(value):
    if not isinstance(value, str):
        return False
    parsed = urlparse(value)
    return parsed.scheme.lower() == "https" and bool(parsed.netloc)


def remote_items():
    req = Request(SOURCE_URL, headers={"User-Agent": "Mozilla/5.0", "Accept": "application/json"})
    with urlopen(req, timeout=20) as response:
        payload = json.load(response)
    if isinstance(payload, list):
        return payload
    if isinstance(payload, dict) and isinstance(payload.get("channels"), list):
        return payload["channels"]
    raise ValueError("Source JSON must contain an array or a channels array")


def clear_keys_from(item):
    raw = item.get("key", item.get("clear_keys", []))
    pairs = {}
    if isinstance(raw, dict):
        candidates = raw.items()
    elif isinstance(raw, list):
        candidates = []
        for entry in raw:
            if isinstance(entry, str) and ":" in entry:
                candidates.append(entry.split(":", 1))
    else:
        candidates = []
    for kid, value in candidates:
        if isinstance(kid, str) and isinstance(value, str):
            kid, value = kid.strip().lower(), value.strip().lower()
            if kid and value:
                pairs[kid] = value
    return pairs


def build(items, names, now):
    by_id = {}
    for item in items:
        if isinstance(item, dict):
            identity = str(item.get("id") or "").strip().upper()
            if identity:
                by_id[identity] = item

    out = []
    skipped = {"missing": 0, "invalid_mpd": 0, "expired": 0, "invalid_cookie": 0}
    for identity, (default_title, default_logo) in names.items():
        item = by_id.get(identity)
        if item is None:
            skipped["missing"] += 1
            continue
        url = str(item.get("stream_url") or "").strip()
        if not https_url(url) or not urlparse(url).path.lower().endswith(".mpd"):
            skipped["invalid_mpd"] += 1
            continue
        expiry = item.get("cookie_expire", item.get("cookie_expires_at"))
        if expiry is not None:
            try:
                if int(expiry) <= now:
                    skipped["expired"] += 1
                    continue
            except (TypeError, ValueError):
                # PHP treated non-numeric cookie_expires_at values as null.
                pass

        cookie = str(item.get("cookie") or "").strip()
        if cookie and re.search(r"[\x00-\x1f\x7f]", cookie):
            skipped["invalid_cookie"] += 1
            continue
        title = str(item.get("name") or item.get("title") or "").strip() or default_title
        logo = next((x for x in (item.get("logo"), item.get("logo_url"), item.get("poster"), item.get("image"), default_logo) if isinstance(x, str) and x.strip()), "")
        record = {
            "id": identity,
            "title": title,
            "stream_url": url,
            "logo_url": logo if https_url(logo) else None,
            "format": "dash",
            "category": "Sports",
            "is_live": True,
        }
        if cookie:
            record["headers"] = {"Cookie": cookie}
        keys = clear_keys_from(item)
        if keys:
            record["clear_keys"] = keys
        out.append(record)
    return out, skipped


def atomic_write(path, content):
    path.parent.mkdir(parents=True, exist_ok=True)
    # Write in the same directory for reliable atomic replacement.
    fd, name = tempfile.mkstemp(prefix=".sports-", suffix=".tmp", dir=str(path.parent))
    try:
        with os.fdopen(fd, "w", encoding="utf-8") as f:
            json.dump(content, f, ensure_ascii=False, indent=2)
            f.write("\n")
        os.replace(name, path)
    finally:
        if os.path.exists(name):
            os.unlink(name)


def main():
    logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
    with CHANNELS_FILE.open(encoding="utf-8") as f:
        names = json.load(f)
    try:
        items = remote_items()
        channels, skipped = build(items, names, int(time.time()))
    except Exception:
        LOG.exception("Source fetch or transformation failed; existing file preserved")
        return 1
    LOG.info("Source items=%d; output=%d; skipped=%s", len(items), len(channels), skipped)
    # Prevent overwriting previously valid output with [] due to a source outage.
    if not channels:
        LOG.error("No valid channels; existing output preserved")
        return 1
    atomic_write(OUTPUT, channels)
    LOG.info("Saved %s", OUTPUT)
    return 0


if __name__ == "__main__":
    sys.exit(main())
