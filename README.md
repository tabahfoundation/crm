# Hajj Campaign Operating Dashboard

لوحة تشغيل حملات الحج (RTL) محفوظة كملف HTML واحد قابل للتشغيل مباشرة، مع تحسينات هيكلية للتوثيق، النسخ الاحتياطي، وتجهيز طبقة تخزين محلية/بعيدة.

## التشغيل المحلي
1. افتح `index.html` مباشرة في المتصفح.
2. سيعمل النظام افتراضيًا في **Local mode** ويستخدم `localStorage`.

## وضع Local mode
- لا يتطلب إعداد خارجي.
- كل الحالة الإضافية (الملاحظات الهيكلية/الاعتمادات/السجل) تحفظ في `localStorage` بالمفتاح `hajj_dashboard_enhanced_state_v1`.

## وضع Connected mode (Google Apps Script)
1. انشر `apps-script/Code.gs` كتطبيق ويب.
2. اضبط Script Property باسم `API_TOKEN`.
3. حدّث `window.HajjDashboardConfig.remoteApiUrl` و`apiToken` داخل `index.html` بقيم النشر.
4. عند نجاح الاتصال يظهر: **Remote connected mode**.

> Remote Google Apps Script mode is prepared but not live-tested. Use local mode until Apps Script deployment is configured and verified.

## Operator Smoke Test
1. Open `index.html` locally.
2. Login.
3. Open any campaign material.
4. Add an editorial note.
5. Confirm the note appears as open.
6. Try final approval and confirm it is blocked.
7. Resolve the editorial note.
8. Try final approval again and confirm it succeeds.
9. Export full JSON.
10. Refresh the page.
11. Import the JSON and confirm notes/approval/activity are restored.

## الاختبار
راجع `docs/testing.md` لقائمة التحقق اليدوية.

## محدوديات
- التكامل البعيد **prepared but not live-tested** في هذه البيئة.
- الملاحظات الهيكلية مضافة كطبقة تحسين ومتكاملة مع نافذة تفاصيل الحملة، لكن يلزم اختبار تشغيلي مباشر من فريق العمليات.
