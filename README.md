# Souq — متجر أثاث وديكور

متجر أثاث وديكور للسعودية بس، والأسعار بالريال. واجهة المتجر بالإنجليزي، ولوحة التحكم بالعربي.
اتعمل بـ Laravel 13 وMySQL، والصفحات بـ Blade + Tailwind + Alpine، ولوحة التحكم Filament 5.

المشروع متقسّم لفولدرين: `backend` (Laravel) و`frontend` (الصفحات والتصميم). التفاصيل في [هيكل المشروع](#هيكل-المشروع).

## فيه إيه

| الجزء | المميزات |
| --- | --- |
| المتجر | الرئيسية، الأقسام، بحث وفلترة بالسعر والقسم وترتيب، صفحة منتج فيها المقاس والتقييمات، منتجات مشابهة |
| الأقسام | كنب، كراسي مفردة وبوفات، طاولات قهوة وجانبية، وحدات تلفزيون وبوفيهات، مكاتب ومكتبات، إضاءة، ديكور ومرايات. القسم اللي مفيهوش منتجات مش بيظهر |
| السلة والطلب | سلة محفوظة في الجلسة، شحن حسب المنطقة، شحن مجاني فوق مبلغ معين، الطلب كزائر أو بحساب، المخزون بيتحجز وقت الطلب |
| الدفع | 7 طرق (تحت). السيرفر بيتأكد من كل دفعة أونلاين من الـ API بتاع البوابة، مش من رجوع المتصفح |
| الحساب | تسجيل ودخول، طلباتي، المفضلة، تقييم المنتجات |
| لوحة التحكم `/admin` | إحصائيات، الطلبات (تغيير الحالة، تأكيد الدفع، إلغاء مع إرجاع المخزون)، المنتجات بالصور، الأقسام، التقييمات، العملاء، حالة طرق الدفع |

### طرق الدفع

| الطريقة | ملاحظات |
| --- | --- |
| الدفع عند الاستلام | شغالة من غير أي إعداد |
| تحويل بنكي | بتظهر لما تكتب اسم البنك والـ IBAN في `.env`. الأدمن بيأكد الدفع يدوي |
| Moyasar: مدى، فيزا، Apple Pay، STC Pay | |
| تابي (4 دفعات) / تمارا (3 دفعات) | تمارا: اعمل capture من لوحتهم لما تشحن، أو فعّل auto-capture |
| Tap / PayTabs | بطاقات ومدى وApple Pay |

لو الدفع الأونلاين فشل أو العميل لغاه، الطلب بيتلغي والمخزون بيرجع، والمنتجات بتفضل في السلة عشان يجرّب تاني.

## التشغيل على جهازك

محتاج PHP 8.3 أو أحدث، وComposer، وNode.js، وDocker (لقاعدة البيانات).

```bash
docker compose up -d          # من فولدر souq-store: MySQL على المنفذ 3307

cd frontend
npm install && npm run build  # بيبني التصميم جوه backend/public/build

cd ../backend
composer install
cp .env.example .env          # وعدّل DB_PORT=3307 و DB_PASSWORD=souq
php artisan key:generate
php artisan storage:link
php artisan migrate --seed    # ينشئ الأدمن ويستورد منتجات الديمو
php artisan serve --port=8010
```

وإنت بتعدّل التصميم، شغّل `npm run dev` في `frontend` عشان التغييرات تظهر على طول.

- المتجر: http://127.0.0.1:8010
- لوحة التحكم: http://127.0.0.1:8010/admin — **admin@souq.test / Admin12345** (غيّرها فورًا)

> لو غيّرت المنفذ، غيّر `APP_URL` في `.env` كمان. لو اختلفوا، صور المنتجات مش هتظهر.

## الرفع على cPanel

1. **قاعدة البيانات:** من *MySQL Databases* اعمل قاعدة بيانات ومستخدم، وإدّي المستخدم كل الصلاحيات.
2. **الملفات:** اعمل `npm run build` في `frontend` على جهازك الأول. بعدها ارفع فولدر `souq-store` **برا** `public_html` (مثلًا `~/souq-store`)، وفيه الفولدرين `backend` و`frontend`. من `frontend` مش محتاج ترفع `node_modules`، بس لازم ترفع `views` لأن Laravel بيقرا الصفحات منه.
3. **فولدر الموقع:** خلّي الدومين يشاور على `~/souq-store/backend/public`:
   - من *Domains* غيّر *Document Root* لـ `souq-store/backend/public`، **أو**
   - لو مش متاح، امسح `public_html` واعمل لينك: `ln -s ~/souq-store/backend/public ~/public_html`
4. **PHP:** من *MultiPHP Manager* اختار PHP 8.3 أو أحدث، وفعّل الإضافات `pdo_mysql` و`intl` و`gd` و`zip` و`fileinfo` و`bcmath`.
5. **الإعدادات:** انسخ `.env.example` لـ `.env` وعدّل:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   DB_DATABASE / DB_USERNAME / DB_PASSWORD
   ```
6. **من Terminal في cPanel** (أو SSH):
   ```bash
   cd ~/souq-store/backend
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed --force
   php artisan optimize
   php artisan filament:optimize
   ```
   مفيش Terminal؟ شغّل الأوامر دي على جهازك على نسخة من قاعدة البيانات، وارفع الفولدرين `vendor` و`storage/app/public` جاهزين، واستورد القاعدة من phpMyAdmin.
7. **SSL:** فعّل *AutoSSL* من cPanel. بوابات الدفع بترفض أي موقع من غير https.
8. **Cron (اختياري):** من *Cron Jobs* ضيف الأمر ده يشتغل كل دقيقة:
   `cd ~/souq-store/backend && php artisan schedule:run >> /dev/null 2>&1`

### تفعيل بوابة دفع

1. اعمل حساب تاجر في البوابة وخد المفاتيح. ابدأ بمفاتيح الـ test.
2. اكتب المفاتيح في `.env`. أسماءها موجودة في `.env.example` وفي صفحة **طرق الدفع** في لوحة التحكم:
   - Moyasar: `MOYASAR_SECRET_KEY`
   - تابي: `TABBY_SECRET_KEY` و`TABBY_MERCHANT_CODE`
   - تمارا: `TAMARA_API_TOKEN` (و`TAMARA_BASE_URL` للـ sandbox أو الحقيقي)
   - Tap: `TAP_SA_SECRET_KEY`
   - PayTabs: `PAYTABS_SA_PROFILE_ID` و`PAYTABS_SA_SERVER_KEY`
   - تحويل بنكي: `PAY_BANK_NAME` و`PAY_BANK_IBAN`
3. في لوحة البوابة حط رابط الـ webhook: `https://your-domain.com/payments/webhook/{اسم الطريقة}`، مثلًا `/payments/webhook/moyasar`.
4. شغّل `php artisan config:cache`، وجرّب طلب بكارت الاختبار بتاع البوابة.

> **مهم:** كل بوابة اتكتبت حسب الـ API الرسمي بتاعها، بس محدش جرّبها بحساب تاجر حقيقي لسه. اللي اتجرّب لحد دلوقتي هو الدفع عند الاستلام ومسار رفض الدفع بس. جرّب كل بوابة في وضع الـ test قبل ما تفتح المتجر للعملاء.

## المنتجات

- **منتجات الديمو:** 26 منتج مكتوبين في `backend/database/data/catalog.php` (الاسم، الوصف، السعر بالريال، المخزون، المقاس).
- **صور الديمو** متولّدة بـ Gemini، والـ prompts بتاعتها في `docs/gemini-prompts.md`:
  1. الصور الأصلية بتتحط في `backend/database/data/images/`.
  2. بعد شيل الخلفية، النسخة الشفافة بتتحط في `backend/database/data/images/cut/{اسم المنتج}.webp`.
  3. `php artisan store:import-demo` بيستورد بس المنتجات اللي ليها صورة، وبيخفي الأقسام الفاضية.
  4. صورة الواجهة الرئيسية هي `cut/hero-living-set.webp`.

  شغّل الأمر تاني كل ما تضيف صور جديدة.
- **مهم:** صور Gemini للديمو بس. قبل ما تبيع، لازم صورة كل منتج تكون للقطعة نفسها اللي العميل هيستلمها.
- **منتجاتك الحقيقية:** ضيفها من لوحة التحكم > المنتجات. لما تخلص، امسح منتجات الديمو أو اخفيها: فلتر حسب القسم، علّم الكل، واختار «إخفاء من المتجر».

## الإعدادات

- **الشحن والمناطق:** `backend/config/store.php`. الشحن دلوقتي 35 ريال، ومجاني فوق 300 ريال. دي أرقام حاجات صغيرة: **غيّرها لأسعار شحن الأثاث الحقيقية قبل ما تفتح.**
- **أسماء طرق الدفع وترتيبها:** `backend/config/payments.php`
- **اسم المتجر:** `STORE_NAME` في `.env`
- **الألوان والخط:** `frontend/css/app.css` (الخط Poppins، وبيتضاف في `frontend/vite.config.js`)

## هيكل المشروع

```
souq-store/
├── docker-compose.yml           MySQL للتطوير على جهازك
├── docs/gemini-prompts.md       prompts صور الديمو
│
├── backend/                     Laravel: المنطق والبيانات
│   ├── app/
│   │   ├── Models/              الجداول (منتج، قسم، طلب، دفع...)
│   │   ├── Http/Controllers/    استقبال طلبات المتصفح
│   │   ├── Http/Middleware/     UseArabicLocale: لوحة التحكم بالعربي والمتجر بالإنجليزي
│   │   ├── Payments/            Gateway.php (الأساس) + Gateways/ (بوابة لكل ملف) + PaymentManager
│   │   ├── Services/PlaceOrder  إنشاء الطلب: الأسعار من القاعدة، والتحقق من المخزون وحجزه
│   │   ├── Support/             Cart (السلة)، Money (تنسيق الأسعار)
│   │   ├── Console/Commands/    store:import-demo (استيراد منتجات الديمو)
│   │   └── Filament/            لوحة التحكم
│   ├── config/                  store.php (الشحن والمناطق)، payments.php، view.php (بيشاور على frontend/views)
│   ├── database/                الجداول + data/ (منتجات الديمو وصورها)
│   ├── routes/web.php           كل روابط الموقع
│   ├── lang/ar/                 رسائل لوحة التحكم بالعربي
│   └── public/                  فولدر الموقع على السيرفر (فيه build/ اللي بيطلع من الفرونت)
│
└── frontend/                    الشكل: كل اللي بيشوفه العميل
    ├── views/
    │   ├── components/          الـ layout، كارت المنتج، السعر، النجوم
    │   ├── store/               الرئيسية، المنتجات، المنتج، السلة، الدفع، الطلب
    │   ├── auth/                الدخول والتسجيل
    │   └── filament/            صفحة «طرق الدفع» في لوحة التحكم
    ├── css/app.css              الألوان والخطوط (Tailwind)
    ├── js/app.js                التفاعل (Alpine.js)
    └── vite.config.js           بيبني css/js جوه backend/public/build
```

الفرونت مش تطبيق منفصل: Laravel هو اللي بيبني الصفحات على السيرفر من `frontend/views`، وده أحسن لـ Google ومناسب لـ cPanel.
