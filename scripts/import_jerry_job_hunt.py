#!/usr/bin/env python3
"""Generate SQL to import Jerry's existing tracker into Job Tracker.

Default behavior is strict: only source rows with submitted_at are imported.
Use --include-unsubmitted if you want kit-ready/outreach rows copied as local
working records. The generated notes always preserve the original source status.
"""

from __future__ import annotations

import argparse
import json
from datetime import date, datetime
from pathlib import Path


DEFAULT_SOURCE = Path.home() / "jerry_job_hunt" / "data" / "applications.json"
DEMO_HASH = "$2y$10$Ot1V6EnVCrbSo3TtbCpT2.N0Xon6RWs/mwoaXefWHGISTrXV5n8cC"


def sql_quote(value: object) -> str:
    if value is None:
        return "NULL"
    text = str(value)
    return "'" + text.replace("\\", "\\\\").replace("'", "''") + "'"


def parse_date(value: str | None) -> str:
    if not value:
        return date.today().isoformat()
    normalized = value.replace("Z", "+00:00")
    try:
        return datetime.fromisoformat(normalized).date().isoformat()
    except ValueError:
        return value[:10] if len(value) >= 10 else date.today().isoformat()


def map_status(source_status: str) -> str:
    if source_status in {"phone-screen", "take-home", "final-round"}:
        return "Interview"
    if source_status in {"offer", "accepted"}:
        return "Offer"
    if source_status in {"rejected", "auto-rejected", "withdrawn", "not-eligible"}:
        return "Rejected"
    return "Applied"


def build_notes(app: dict) -> str:
    bits = [
        f"source_id={app.get('id', '')}",
        f"source_status={app.get('status', '')}",
    ]
    if not app.get("submitted_at"):
        bits.append("source_submitted_at=NULL")
    if app.get("url"):
        bits.append(f"url={app['url']}")
    if app.get("kit_dir"):
        bits.append(f"kit_dir={app['kit_dir']}")
    if app.get("notes"):
        bits.append(f"notes={app['notes']}")
    return " | ".join(bits)


def load_applications(path: Path) -> list[dict]:
    data = json.loads(path.read_text(encoding="utf-8"))
    if isinstance(data, dict):
        return list(data.get("applications", []))
    if isinstance(data, list):
        return data
    raise SystemExit(f"Unsupported JSON shape in {path}")


def render_sql(apps: list[dict], args: argparse.Namespace) -> str:
    rows = []
    for app in apps:
        if not args.include_unsubmitted and not app.get("submitted_at"):
            continue
        company = app.get("company") or "Unknown company"
        position = app.get("role") or app.get("position") or "Unknown position"
        applied_date = parse_date(app.get("submitted_at") or app.get("next_action_date"))
        status = map_status(app.get("status", ""))
        notes = build_notes(app)
        rows.append((company, position, applied_date, status, notes))

    output = [
        "USE job_tracker;",
        "",
        "INSERT INTO users (username, email, password_hash)",
        f"VALUES ({sql_quote(args.username)}, {sql_quote(args.email)}, {sql_quote(args.password_hash)})",
        "ON DUPLICATE KEY UPDATE username = VALUES(username);",
        f"SET @import_user_id = (SELECT id FROM users WHERE email = {sql_quote(args.email)} LIMIT 1);",
        "",
    ]

    if not rows:
        output.append("-- No rows matched the import filter.")
        return "\n".join(output) + "\n"

    output.append("INSERT INTO applications (user_id, company, position, applied_date, status, notes) VALUES")
    values = []
    for row in rows:
        values.append(
            "(@import_user_id, "
            + ", ".join(sql_quote(value) for value in row)
            + ")"
        )
    output.append(",\n".join(values) + ";")
    output.append(f"-- Imported rows: {len(rows)}")
    return "\n".join(output) + "\n"


def main() -> None:
    parser = argparse.ArgumentParser(description="Generate Job Tracker import SQL from jerry_job_hunt/data/applications.json")
    parser.add_argument("--source", type=Path, default=DEFAULT_SOURCE)
    parser.add_argument("--output", type=Path)
    parser.add_argument("--include-unsubmitted", action="store_true")
    parser.add_argument("--username", default="jerry")
    parser.add_argument("--email", default="419vive@gmail.com")
    parser.add_argument("--password-hash", default=DEMO_HASH, help="Default hash is demo1234 for local development.")
    args = parser.parse_args()

    apps = load_applications(args.source)
    sql = render_sql(apps, args)

    if args.output:
        args.output.write_text(sql, encoding="utf-8")
    else:
        print(sql, end="")


if __name__ == "__main__":
    main()
