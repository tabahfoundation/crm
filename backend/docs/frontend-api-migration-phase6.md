# Phase 6 Frontend/API Migration

## Completion Patch scope (6B)
- Wired core UI actions to API providers for:
  - Auth login/logout hook
  - Contacts list/create/update/delete
  - Segments list/create/update/delete
  - Notifications unread/list/mark-read/mark-all-read
  - Global Search query/results modal

## Changed functions in HTML
- `App.doLogin` (API-first)
- `App.logout` (API logout when enabled)
- `P.filterContacts`, `P.saveContact`, `P.delContact`
- `P.filterSegments`, `P.saveSeg`, `P.delSeg`
- `App.addTopbarEnhancements` (notification bell hookup)
- `App.go` (global search input hook)

## Flags
- `API_BASE_URL`
- `USE_BACKEND_API`
- `FALLBACK_TO_LOCAL_STORAGE`

## What stays on localStorage
- language preference
- dark mode
- last page/UI preferences
- fallback-only data path when backend disabled/unavailable and fallback enabled

## Not migrated yet
- email campaign UI full wiring
- WhatsApp UI full wiring
- template builder
- admin users/roles UI
- activity logs UI
- full recycle bin wiring

## Error handling model
- 401 => logout + session expired toast
- 403 => permission denied toast
- 422 => validation toast
- network errors => API unavailable toast

## Manual QA checklist
- [ ] login via API
- [ ] logout via API
- [ ] `/api/me` user profile load
- [ ] contacts list from API
- [ ] create contact via API
- [ ] update contact via API
- [ ] delete contact via API
- [ ] segments list from API
- [ ] create segment via API
- [ ] update segment via API
- [ ] delete segment via API
- [ ] notification unread count via API
- [ ] notifications list via API
- [ ] mark notification read via API
- [ ] mark all notifications read via API
- [ ] global search via API
- [ ] 401 handling
- [ ] 403 handling
- [ ] validation errors handling
- [ ] fallback disabled behavior
- [ ] fallback enabled behavior

## Known limitations
- Backend runtime not executable in this environment (`vendor/autoload.php` missing).
- Browser E2E not runnable in this CLI environment.
