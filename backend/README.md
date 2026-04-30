# Tabah CRM Backend Runtime Guide

## Quick start
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. Configure DB + mail + broadcast in `.env`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Workers & scheduler
- Queue worker: `php artisan queue:work`
- Scheduler cron: `* * * * * php /path/to/backend/artisan schedule:run >> /dev/null 2>&1`

## Broadcasting
- Private channels:
  - `private-user.{id}`
  - `private-admin`
  - `private-crm`
  - `private-campaign.{id}`
  - `private-whatsapp-campaign.{id}`
- Reverb/Pusher env keys are in `.env.example`.
- Frontend Echo example listens on private user channel.

## Security notes
- Never expose provider/API secrets in frontend.
- Use HTTPS in production.
- Use secure session cookies in production (`SESSION_SECURE_COOKIE=true`).
- Keep APP_DEBUG disabled in production (`APP_DEBUG=false`).

## Webhooks
- Email: `POST /api/webhooks/email-provider/{provider}`
- WhatsApp verify: `GET /api/webhooks/whatsapp/{provider}`
- WhatsApp events: `POST /api/webhooks/whatsapp/{provider}`

## Frontend migration docs
- `backend/docs/frontend-migration-map.md`
- `backend/docs/frontend-api-migration-phase6.md`

## Deployment checklist
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` set to public HTTPS URL
- [ ] DB credentials configured
- [ ] MAIL credentials configured
- [ ] `QUEUE_CONNECTION` configured and worker supervised
- [ ] Scheduler cron installed
- [ ] Sanctum/cookie domain settings validated
- [ ] Broadcast (Reverb/Pusher) keys configured
- [ ] WhatsApp provider env values configured server-side only
- [ ] HTTPS + trusted proxies configured
- [ ] Logging/backup/monitoring enabled
- [ ] CORS/Sanctum frontend domain rules verified
