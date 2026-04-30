# Tabah CRM – Phase 2 Integrated: First Architecture Response

## 1) Understanding of the Current Prototype

Based on `tabah-crm17_phase2_integrated.html`, the current system is a sophisticated front-end prototype with Arabic/English UI support, role-like permissions, and many CRM screens, but persistence and security are browser-local.

### Confirmed prototype behavior from code
- Uses `localStorage` as primary datastore via a `DB` object with `tb_`-prefixed keys (`tb_contacts`, `tb_segments`, `tb_templates`, `tb_campaigns`, `tb_emailLog`, `tb_users`, `tb_roles`, etc.).
- Uses `sessionStorage` for auth/session-like state (`tbsess`) and last page (`tb_last_page`).
- Login is client-side credential match against stored users (`username/password` comparison in JS).
- Roles/permissions are JSON in browser storage and enforced only in UI logic (`Auth.can(...)`).
- Email sending path references EmailJS-style integration from client side (`EmailSvc.sendBulk(...)`).
- Campaign scheduling and logs are browser state; no server scheduler/queue.
- Import/export is local file processing (CSV/XLSX read in browser + JSON download).
- Template builder stores block JSON and renders HTML in browser.

### Immediate implications
- Not multi-user safe (no shared source of truth).
- Not secure for credentials/permissions.
- Scheduled sending is not reliable when browser closes.
- No verifiable deliverability events lifecycle (open/click/bounce/unsubscribe as server truth).

---

## 2) Recommended Target Architecture

### Chosen migration strategy: **Option C (Progressive Migration)**

Rationale:
- Preserves current RTL UX and navigation with minimal disruption.
- Reduces delivery risk by replacing storage and sending paths incrementally.
- Allows quick production hardening of highest-risk parts first (auth, contacts, campaigns, tracking).

### Stack
- Laravel 12 (or latest stable), PHP 8.3
- MySQL 8+
- Laravel Breeze + Sanctum (session + API auth hybrid)
- spatie/laravel-permission for RBAC
- Laravel Queues (Redis preferred) + Horizon
- Scheduler (`schedule:run`) + campaign dispatcher command
- Laravel Reverb (or Pusher-compatible) for real-time events
- maatwebsite/excel for imports/exports
- barryvdh/laravel-dompdf for PDF reports
- Mail provider adapters (SMTP/Mailgun/Resend/Brevo)
- WhatsApp provider abstraction (Meta Cloud API / Twilio / 360dialog)

### Deployment topology
- Web app container/service
- Worker container/service (queue:work / horizon)
- Scheduler container/service (or host cron calling `php artisan schedule:run` each minute)
- Redis (queues/cache/broadcast)
- MySQL primary DB
- Centralized logging + metrics

---

## 3) Key Modules to Extract from HTML

1. Auth/session module -> Laravel auth + secure sessions + throttling.
2. Contacts module -> normalized contacts + emails + phones + permissions.
3. Segments/lists module -> static + dynamic segment rules.
4. Templates/builder module -> html + JSON schema persistence.
5. Campaign module -> server-side scheduling + snapshot recipients.
6. Email integration module -> provider service layer + webhook ingestion.
7. WhatsApp module -> official API providers + opt-in enforcement.
8. Activity/notifications module -> DB-backed audit + notifications.
9. Import/export module -> queued imports + server exports.
10. UI preferences module -> keep language/theme in localStorage only.

---

## 4) Database Schema Overview

## Core IAM & Audit
- users
- roles
- permissions
- model_has_roles / role_has_permissions (or custom pivots)
- activity_logs
- notifications

## CRM entities
- contacts
- contact_emails
- contact_phones
- organizations
- contact_organizations
- lists
- segments
- list_contact
- segment_contact
- segment_rules
- tags (optional MVP+)
- contact_tags (optional MVP+)

## Email & campaign
- email_templates
- sender_identities
- campaigns
- campaign_recipients
- email_send_logs
- email_events
- email_clicks
- email_tracking_events
- unsubscribes
- email_suppression_list

## WhatsApp
- whatsapp_providers
- whatsapp_templates
- whatsapp_campaigns
- whatsapp_campaign_recipients
- whatsapp_messages
- whatsapp_events

## System ops
- imports
- import_rows
- exports
- deleted_items (optional generic recycle bin)
- system_settings

### Critical indexes/constraints
- unique(contact_emails.email_normalized)
- index(contact_phones.phone_e164)
- index(campaigns.status, campaigns.scheduled_at)
- unique(campaign_recipients.campaign_id, campaign_recipients.email_normalized)
- unique(email_events.token)
- index(activity_logs.user_id, activity_logs.created_at)
- index(activity_logs.entity_type, activity_logs.entity_id)

---

## 5) Implementation Phases

## Phase 1 – Backend Foundation
- Bootstrap Laravel, Breeze/Sanctum, RBAC.
- Build contacts/lists/segments CRUD with policies + soft delete.
- Activity logging middleware/services.
- Convert prototype login/contacts/segments to API-backed calls.

## Phase 2 – Email Campaign Engine
- Templates + sender identities.
- Campaign CRUD, recipient snapshot resolver.
- Queue jobs for send pipeline.
- Scheduler command dispatching due campaigns.

## Phase 3 – Tracking & Reporting
- Open pixel route and token processing.
- Click tracker redirect service (validated URLs).
- Unsubscribe flow + suppression enforcement.
- Reporting endpoints + Excel/PDF exports.

## Phase 4 – WhatsApp API
- Provider interface and concrete adapters.
- Template sync/store + campaign dispatch.
- Webhooks for delivery/read/fail events.

## Phase 5 – Real-time & UX
- Broadcast contact/campaign/notification events.
- Global search endpoint (MySQL fulltext/LIKE hybrid).
- Notification center + unread counts.

## Phase 6 – Migration & Hardening
- Importer mapping from `tb_*` JSON structures.
- Backfill and dedupe normalization jobs.
- Security hardening, rate limits, CSP, HTTPS checks.
- Test coverage + deployment checklist.

---

## 6) Main Risks and Decisions Needed

1. **Frontend direction boundary**
   - Decision: retain Blade + vanilla JS progressively, or start SPA split now.
2. **Mail provider choice**
   - Impacts webhook format, bounce fidelity, domain verification flow.
3. **WhatsApp provider choice**
   - Meta direct vs Twilio/360dialog affects template lifecycle and costs.
4. **PII/privacy policy**
   - Whether to hash IP only (recommended) and retention windows for events/logs.
5. **Queue/Scheduler ops maturity**
   - Must guarantee worker uptime; otherwise scheduled sends will stall.
6. **Dynamic segment rule language**
   - Need bounded MVP rule grammar to avoid complexity creep.
7. **Legacy data quality**
   - Browser-stored duplicates/inconsistent fields require import validation and dedupe strategy.

---

## 7) Questions (Only What Is Necessary)

1. Preferred initial frontend path for delivery speed:
   - Progressive Blade+JS (recommended) or immediate SPA?
2. Initial email provider for production pilot:
   - SMTP, Mailgun, Resend, Brevo, or other?
3. Initial WhatsApp provider for production pilot:
   - Meta Cloud API, Twilio, or 360dialog?
4. Multi-tenant requirement now or single-organization deployment first?

If these are not yet decided, we can proceed with provider-agnostic interfaces and set defaults to SMTP + Meta Cloud API adapter stubs.
