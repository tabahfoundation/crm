# Testing Checklist

## Local mode test
- فتح `index.html` بلا أخطاء Console حرجة.
- ظهور شارة الوضع المحلي.

## Notes test (Arabic labels)
- افتح نافذة المادة وتأكد من ظهور قسم **"الملاحظات الهيكلية"**.
- أدخل **"نوع الملاحظة"** = `editorial`.
- أضف **"نص الملاحظة"** ثم اضغط **"إضافة ملاحظة"**.
- تأكد أن الحالة تظهر `open` وأن الملاحظة تظهر أعلى القائمة.
- اضغط **"حل الملاحظة"** للتأكد من انتقالها إلى `resolved`.

## Approval blocking test (Arabic labels)
- من قسم **"الاعتماد النهائي"** اختر:
  - **"حالة الاعتماد"** = `approved`
  - **"مستوى الاعتماد"** = `final`
- مع وجود ملاحظة editorial مفتوحة، اضغط **"حفظ الاعتماد"**.
- تأكد من ظهور رسالة: **"لا يمكن الاعتماد النهائي بوجود ملاحظات مفتوحة من الأنواع الحرجة."**
- بعد حل الملاحظة، أعد المحاولة وتأكد أن الحفظ ينجح.

## Export/import test
- من الشريط العلوي جرّب:
  - `Export JSON`
  - `Export Notes JSON`
  - `Export Notes CSV`
- نفّذ `Import JSON` بملف الحالة الكاملة وتأكد من استعادة notes/approvals/activity.

## Remote mode test
- إعداد رابط Apps Script صالح.
- نجاح التحويل إلى Remote connected.
- عند الفشل: Remote error/fallback.

## Existing dashboard sections
- تأكد أن أقسام النظام الحالية (جهات الاتصال، القوائم/الشرائح، الحملات، التقارير) ما زالت تعمل وتُعرض.
