# 🐳 دليل تشغيل المشروع عبر Docker (Docker Guide)

تم إعداد المشروع ليعمل عبر Docker بكفاءة عالية على بيئة Windows باستخدام **Nginx + PHP 8.2-FPM + MySQL 8.0 + phpMyAdmin**.

---

## 🚀 1. المتطلبات الأولية (Prerequisites)
تأكد من أن **Docker Desktop** يعمل على جهازك (أيقونة الحوت في شريط المهام بجانب الساعة باللون الأخضر/الأزرق).
> **ملاحظة:** إذا واجهت خطأ اتصال بـ Docker، قم بإغلاق Docker Desktop وتشغيله كمسؤول (Run as administrator)، أو نفذ في PowerShell:
> ```powershell
> wsl --shutdown
> ```
> ثم أعد فتح تطبيق Docker Desktop.

---

## 🛠️ 2. تشغيل الحاويات (Build & Run Containers)
افتح موجه الأوامر (PowerShell أو Terminal) داخل مجلد المشروع ونفذ:

```powershell
docker compose up -d --build
```

هذا الأمر سيقوم بـ:
1. بناء صورة PHP 8.2 مع جميع الامتدادات وComposer.
2. تشغيل سيرفر Nginx على المنفذ `8080`.
3. تشغيل قاعدة بيانات MySQL على المنفذ `3306`.
4. تشغيل phpMyAdmin على المنفذ `8081`.

---

## ⚙️ 3. تجهيز لارافيل داخل الحاوية (First-time Laravel Setup)
بعد تشغيل الحاويات لأول مرة، نفّذ الأوامر التالية من خلال PowerShell لتهيئة المشروع:

### أ) توليد مفتاح التطبيق (Application Key):
```powershell
docker compose exec app php artisan key:generate
```

### ب) ربط مجلد التخزين للملفات والصور (Storage Symlink):
```powershell
docker compose exec app php artisan storage:link
```

### ج) إنشاء جداول قاعدة البيانات (Run Migrations):
```powershell
docker compose exec app php artisan migrate
```

### د) إنشاء مستخدم للمسؤول (Admin User):
لأن التسجيل العام معطل في المشروع، قم بإنشاء حساب المدير عبر Tinker:
```powershell
docker compose exec app php artisan tinker
```
ثم اكتب في سطر الأوامر:
```php
\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => bcrypt('12345678')]);
exit
```

---

## 🌐 4. روابط الوصول (Access URLs)

| الخدمة | الرابط | بيانات الدخول |
| :--- | :--- | :--- |
| **الموقع العام (Portfolio)** | [http://localhost:8080](http://localhost:8080) | متاح للجميع |
| **لوحة تحكم الإدارة (Admin)** | [http://localhost:8080/admin/home](http://localhost:8080/admin/home) | البريد: `admin@gmail.com`<br>كلمة المرور: `12345678` |
| **لوحة قاعدة البيانات (phpMyAdmin)** | [http://localhost:8081](http://localhost:8081) | الخادم (Server): `db`<br>المستخدم: `portfolio_user`<br>كلمة المرور: `portfolio_secret`<br>*(أو مستخدم root بكلمة: `root_secret`)* |

---

## 📌 5. أوامر مفيدة (Useful Commands)

* **عرض حالة الحاويات:**
  ```powershell
  docker compose ps
  ```

* **عرض سجلات الأخطاء (Logs):**
  ```powershell
  docker compose logs -f app
  docker compose logs -f web
  ```

* **إيقاف الحاويات:**
  ```powershell
  docker compose down
  ```

* **الدخول المباشر إلى شل حاوية PHP:**
  ```powershell
  docker compose exec app bash
  ```
