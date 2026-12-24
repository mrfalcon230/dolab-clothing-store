<div dir="rtl">

# دولاب

متجر ملابس مصري مبني بلارافيل: مقاسات وألوان بمخزون منفصل لكل تركيبة، دفع عند الاستلام وإنستاباي وفوري، طلب على واتساب، تتبع أوردر من غير تسجيل دخول، ولوحة تحكم كاملة.

مشروع مفتوح المصدر تحت رخصة MIT. الهدف منه إنه يبقى مرجع شغّال لمتجر عربي RTL بمواصفات السوق المصري، مش نسخة من درس يوتيوب.

![الصفحة الرئيسية](docs/screenshots/home.png)

## اللي بيميّزه

- **مخزون لكل مقاس × لون، مش رقم واحد للقطعة.** كل تركيبة ليها صف مخزون وSKU خاص بيها، والواجهة بتقفل المقاس اللي خلص قبل ما العميل يضغط «ضيف للسلة».
- **منع البيع الزيادة بشكل حقيقي.** الشيك أوت بيعيد قراءة المخزون بقفل على الصفوف (`lockForUpdate`) جوّه transaction، فلو اتنين اشتروا آخر قطعة في نفس اللحظة واحد بس هيكمّل.
- **سجل حركة مخزون** لكل تغيير: بيع، إلغاء أوردر، توريد، تعديل يدوي من اللوحة.
- **دفع مصري بالـ driver pattern**: دفاع عند الاستلام، إنستاباي، فوري — كلهم بواجهة واحدة، والنسخة دي sandbox.
- **طلب على واتساب** من صفحة المنتج والسلة وتأكيد الأوردر، برسالة جاهزة فيها المقاس واللون والسعر.
- **تتبع أوردر** برقم الأوردر بس، من غير تسجيل دخول، مع timeline للحالة وموعد توصيل متوقع حسب المحافظة.
- **شحن لكل ٢٧ محافظة** بسعر ومدة ورسوم تحصيل لكل محافظة، وشحن مجاني فوق حد معيّن.
- **RTL عربي من الأول**، لايت ودارك مود من نفس التوكنز، وخط Cairo مستضاف جوّه الريبو (مش CDN).

## اللقطات

| المتجر | صفحة المنتج |
| --- | --- |
| ![الرئيسية](docs/screenshots/home.png) | ![منتج](docs/screenshots/product.png) |

| الوضع الليلي | الموبايل |
| --- | --- |
| ![ليلي](docs/screenshots/home-dark.png) | ![موبايل](docs/screenshots/home-mobile.png) |

| لوحة التحكم | مصفوفة المخزون |
| --- | --- |
| ![داشبورد](docs/screenshots/admin-dashboard.png) | ![مخزون](docs/screenshots/admin-stock.png) |

## التشغيل في ٤ خطوات

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

افتح `http://localhost:8000`.

**حساب اللوحة:** `admin@dolab.test` / `password` — على `/admin`. غيّره قبل أي استخدام حقيقي.

البيانات التجريبية: ١٠ منتجات، ٨٣ تركيبة مقاس×لون، ٢٧ محافظة، وكوبون `WELCOME10` (١٠٪ بحد أدنى ٥٠٠ ج.م).

## الدفع — sandbox مش حقيقي

المشروع **مش بيحصّل فلوس**. كل الـ drivers بتشتغل في وضع تجريبي:

| الطريقة | في الساندبوكس | في الإنتاج |
| --- | --- | --- |
| دفع عند الاستلام | الأوردر بيتسجل و`payment_status = pending` لحد التحصيل | نفس السلوك |
| إنستاباي | بيوري حساب إنستاباي من الكونفيج و`awaiting_verification` لحد ما حد يأكد التحويل | يحتاج بيانات التاجر أو API إنستاباي |
| فوري | بيطلّع كود دفع ٨ أرقام محلي و`pending` | يحتاج `FAWRY_MERCHANT_CODE` و`FAWRY_SECURITY_KEY` من فوري |

فيه زرار **«محاكاة الدفع الناجح»** في صفحة الأوردر، وبيظهر بس لما `PAYMENT_SANDBOX=true` وطريقة الدفع بتدعم callbacks، وواضح إنه محاكاة. أول ما تحوّل `PAYMENT_SANDBOX=false` الزرار بيختفي خالص والاعتماد بيبقى على الـ webhook الموقّع.

### إزاي تضيف بوابة حقيقية

```php
// app/Payments/Gateways/MyGateway.php
final class MyGateway implements PaymentGateway
{
    public function key(): string { return 'my-gateway'; }
    public function charge(Order $order): PaymentResult { /* كلم API البوابة */ }
    public function verifyCallback(Request $request): bool { /* تحقق التوقيع */ }
    // ...
}
```

وبعدها سجّلها في `AppServiceProvider` وضيف مفتاحها في `config/payments.php`. مفيش أي مكان تاني في الكود بيتفرّع على اسم البوابة.

## المعمارية

```
app/
├── Actions/            # (منطق مركّب لو احتاج)
├── Enums/              # OrderStatus, PaymentMethod, PaymentStatus, CouponType, StockMovementReason
├── Models/             # Product, ProductVariant, Order, OrderItem, OrderEvent, Coupon, Governorate...
├── Payments/           # Contracts/PaymentGateway + Gateways/{Cod,InstaPay,Fawry} + PaymentManager
├── Queries/            # ProductQuery (فلاتر السوق)
├── Services/           # Cart, CheckoutService, OrderPricing, ShippingCalculator, OrderNumberGenerator
├── Support/            # Money (هللات/قروش كأعداد صحيحة)
└── Http/Controllers/   # Storefront + Admin
```

قرارات مقصودة:

- **الفلوس بتتخزن أعداد صحيحة بالقروش** (`price_minor`, `total_minor`) وفي `Money` value object، فمفيش أخطاء تقريب في الجمع أو الخصم.
- **الأسعار والخصومات بتتحسب على السيرفر بس.** `OrderPricing` هي المكان الوحيد اللي بيحسب الإجمالي، ونفس الخدمة بتغذّي معاينة الشيك أوت والأوردر المخزّن، فمستحيل يختلفوا.
- **snapshots في `order_items`**: اسم المنتج والمقاس واللون والسعر وقت الشراء، فتعديل المنتج بعد كده مابيغيّرش أوردر قديم.
- **حالة الأوردر بماشين حالة**: `OrderStatus::allowedTransitions()` بتمنع أي انتقال مش منطقي (مثلاً من «قيد المراجعة» لـ«تم التسليم» على طول).
- **السلة بتخزّن IDs وكميات بس** في السيشن، وبتعيد قراءة الكتالوج كل مرة، فالسعر والمخزون دايمًا محدّثين.

## الاختبارات

```bash
php artisan test
```

٢٥ تيست / ٧٩ assertion، كلهم بيعدّوا على SQLite في الذاكرة. أهم اللي بيغطوه:

- أوردر كامل من السلة للدفع: الإجمالي، خصم المخزون، سجل الحركة، تفريغ السلة.
- رفض الأوردر لو المخزون خلص بين السلة والدفع، ورفض كمية أكبر من المتاح.
- **الأسعار مش بتتقبل من الفورم**: بعت `price=1` و`total=1` في الطلب والأوردر اتحسب بالسعر الصح.
- كوبون صحيح وكوبون غلط، والحد الأدنى للكوبون.
- webhook بتوقيع صح بيرجّع الأوردر «مدفوع»، وتوقيع غلط بيترفض ٤٠١، ومبلغ مش مطابق بيترفض.
- زرار المحاكاة بيشتغل في الساندبوكس بس وبيرجع ٤٠٤ لما يتقفل.
- زائر على `/admin` بيترد للدخول، وحساب عادي بياخد ٤٠٣، والأدمن بس اللي بيغيّر الحالة أو المخزون.
- إلغاء الأوردر بيرجّع المخزون ويسجّل الحركة.

## Docker

```bash
docker compose up --build
```

بيتبني على `php:8.4` + nginx في نفس الحاوية، وبيعمل migrate + seed أول مرة. البيانات في volume.

## ملاحظات قبل النشر

- غيّر `admin@dolab.test` وكلمة السر، وشيل بيانات السيدر.
- `APP_DEBUG=false` و`APP_ENV=production`.
- حدّد `STORE_WHATSAPP` و`INSTAPAY_HANDLE` و`FAWRY_*` الحقيقيين، وسيب `PAYMENT_SANDBOX=false`.
- استخدم MySQL أو PostgreSQL في الإنتاج (SQLite كويس للديمو والتطوير).
- صفحة تتبع الأوردر مفتوحة برقم الأوردر مع rate limit (١٥ محاولة في الدقيقة لكل IP). لو عايز خصوصية أكتر، ضيف رقم الموبايل كشرط تاني.

## الحقوق

- الصور: [Unsplash](https://unsplash.com) بترخيص Unsplash (مسموح تجاريًا بدون إسناد، والإسناد ده باب تقدير).
- الخط: Cairo، رخصة SIL Open Font License 1.1.
- الأيقونات: [Heroicons](https://heroicons.com) (MIT).
- الكود: MIT — شوف [LICENSE](LICENSE).

</div>
