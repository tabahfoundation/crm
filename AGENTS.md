# AGENTS.md — Hajj Dashboard Project Instructions

## Project purpose
This repository contains an Arabic RTL Hajj Campaign Operating Dashboard. The goal is to maintain and improve a practical campaign management tool for a small team, not to build a complex CMS.

## Non-negotiable rules
- Preserve all Arabic campaign content unless the task explicitly asks for editorial changes.
- Do not alter religious, fiqhi, or sensitive editorial wording without explicit instruction.
- Keep the interface Arabic and RTL.
- Avoid heavy architecture changes unless explicitly requested.
- Preserve single-file HTML usability unless a later task approves migration.
- Keep localStorage fallback working even if remote persistence is added.
- Do not commit real secrets, tokens, or credentials.
- Client-side password protection is only a convenience gate; do not describe it as secure.

## Engineering preferences
- Prefer small, reviewable changes.
- Keep dependencies minimal.
- Document any data migration.
- Maintain export/import compatibility.
- Explain verification steps in every PR summary.

## Current intended modes
1. Local mode: state persists in browser localStorage.
2. Connected mode: state persists to Google Sheets via Google Apps Script.

## Human review requirements
Human review is required for:
- Religious and fiqhi material.
- Final editorial approval.
- Publishing decisions.
- Campaign workflow decisions.

Codex may help with:
- Code changes.
- UI improvements.
- Data model implementation.
- Apps Script backend.
- Documentation.
- Test and verification checklists.
