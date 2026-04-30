# Frontend Migration Map (Prototype -> API)

## localStorage mapping
- `tb_contacts` -> `GET/POST/PUT/DELETE /api/contacts`
- `tb_segments` -> `GET/POST/PUT/DELETE /api/segments`
- `tb_templates` -> `GET/POST/PUT/DELETE /api/email-templates`
- `tb_campaigns` -> `GET/POST/PUT/DELETE /api/campaigns`
- `tb_emailLog` -> `GET /api/campaigns/{id}/report` (or future `/api/email-send-logs`)
- `tb_users` -> `GET/POST/PUT/DELETE /api/users` (admin module)
- `tb_roles` -> `GET/POST/PUT/DELETE /api/roles` (admin module)
- `tb_notifications` -> `GET /api/notifications`
- `tb_integrations` -> backend settings (`.env` / provider configs / admin settings API)
- `tb_lang` -> keep local UI preference only
- dark mode -> keep local UI preference only

## Progressive Migration Path
1. Auth API
2. Contacts API
3. Lists/Segments API
4. Templates API
5. Campaigns API
6. Notifications/Search API
7. WhatsApp API
8. Remove localStorage data layer
