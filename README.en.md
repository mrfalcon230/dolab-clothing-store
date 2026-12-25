# Dolab (دولاب)

An Egyptian clothing store built with Laravel: sizes and colors with **stock per size × color combination**, cash on delivery, InstaPay and Fawry, order-by-WhatsApp, order tracking without an account, and a full admin panel.

Open source under MIT. The point is to be a working reference for an Arabic RTL store that fits the Egyptian market, not another YouTube-clone.

![Home](docs/screenshots/home.png)

## What makes it different

- **Stock per size × color, not one number per product.** Every combination is its own row with its own SKU, and the storefront disables a size before the customer can add it.
- **Real oversell protection.** Checkout re-reads stock with `lockForUpdate` inside a transaction, so when two customers buy the last piece at the same time only one of them wins.
- **A stock movement ledger** for every change: sale, cancellation, restock, manual admin edit.
- **Egyptian payments behind a driver pattern**: cash on delivery, InstaPay, Fawry. All sandbox in this repo.
- **Order on WhatsApp** from the product page, the cart and the confirmation page, with a pre-filled message.
- **Order tracking** with just the order number, no login, plus a status timeline and an expected delivery date per governorate.
- **Shipping to all 27 governorates** with its own price, delivery window and cash collection fee, and a free shipping threshold.
- **Arabic RTL first**, light and dark mode from the same design tokens, Cairo font self-hosted (no CDN).

## Screenshots

| Storefront | Product page |
| --- | --- |
| ![Home](docs/screenshots/home.png) | ![Product](docs/screenshots/product.png) |

| Dark mode | Mobile |
| --- | --- |
| ![Dark](docs/screenshots/home-dark.png) | ![Mobile](docs/screenshots/home-mobile.png) |

| Admin dashboard | Stock matrix |
| --- | --- |
| ![Dashboard](docs/screenshots/admin-dashboard.png) | ![Stock](docs/screenshots/admin-stock.png) |

## Quick start

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Or the one command version (creates `.env`, key, sqlite file, schema, demo data and assets):

```bash
composer install && composer setup && php artisan serve
```

Open `http://localhost:8000`.

**Admin:** `admin@dolab.test` / `password` on `/admin`. Change it before any real use.

Demo data: 10 products, 82 size × color variants, 27 governorates, and the coupon `WELCOME10` (10% off, minimum 500 EGP).

## Payments are sandbox

Nothing is charged. Every driver runs in sandbox mode:

| Method | Sandbox behaviour | Production |
| --- | --- | --- |
| Cash on delivery | Order is stored with `payment_status = pending` until collection | Same |
| InstaPay | Shows the handle from config, `awaiting_verification` until someone confirms the transfer | Needs merchant credentials or InstaPay API access |
| Fawry | Generates a local 8-digit reference, `pending` | Needs `FAWRY_MERCHANT_CODE` and `FAWRY_SECURITY_KEY` |

There is a clearly labelled **"simulate successful payment"** button on the order page. It only appears while `PAYMENT_SANDBOX=true` and the gateway supports callbacks, and it disappears entirely when you flip the flag. Production relies on the signed webhook.

### Adding a real gateway

```php
final class MyGateway implements PaymentGateway
{
    public function key(): string { return 'my-gateway'; }
    public function charge(Order $order): PaymentResult { /* call the provider */ }
    public function verifyCallback(Request $request): bool { /* verify the signature */ }
    // ...
}
```

Register it in `AppServiceProvider` and add its keys to `config/payments.php`. Nothing else in the codebase branches on a gateway name.

## Architecture

```
app/
├── Enums/              # OrderStatus, PaymentMethod, PaymentStatus, CouponType, StockMovementReason
├── Models/             # Product, ProductVariant, Order, OrderItem, OrderEvent, Coupon, Governorate...
├── Payments/           # Contracts/PaymentGateway + Gateways/{Cod,InstaPay,Fawry} + PaymentManager
├── Queries/            # ProductQuery (shop filters)
├── Services/           # Cart, CheckoutService, OrderPricing, ShippingCalculator, OrderNumberGenerator
├── Support/            # Money (integer minor units)
└── Http/Controllers/   # Storefront + Admin
```

Deliberate decisions:

- **Money is stored as integers in piasters** (`price_minor`, `total_minor`) behind a `Money` value object, so no floating point error can reach a total.
- **Prices and discounts are computed on the server only.** `OrderPricing` is the single place that calculates a total, and the same service feeds the checkout preview and the stored order, so they cannot disagree.
- **Snapshots in `order_items`**: product name, size, color and price at the time of purchase, so editing a product later never rewrites history.
- **Order status is a state machine**: `OrderStatus::allowedTransitions()` blocks jumps that make no sense (pending straight to delivered).
- **The cart stores ids and quantities only** in the session and re-hydrates the catalogue on every read, so prices and stock are always current.

## Tests

```bash
php artisan test        # or: composer test
```

The suite runs on a **fresh clone after `composer install` alone** — no `.env` to create, no assets to build (the repo ships `.env.testing` and the base TestCase calls `withoutVite()`).

39 tests / 147 assertions, all on in-memory SQLite. What they cover:

- A full order from cart to checkout: totals, stock decrement, stock movement, cart cleared.
- Refusing an order when stock ran out between cart and payment, and refusing quantities above stock.
- **Prices are not accepted from the form**: the request carries `price=1` and `total=1` and the order is still priced correctly.
- Good and bad coupons, including the minimum subtotal.
- A correctly signed webhook marks the order paid, a wrong signature is rejected with 401, and a mismatched amount is rejected.
- The sandbox simulator works in sandbox mode and 404s once the flag is off.
- Guests are redirected from `/admin`, a normal account gets 403, and only an admin can change an order status or edit stock.
- Cancelling an order returns the stock and writes the movement.
- Rate limits: checkout, admin login and coupon guessing.

## Performance and load test

Measured on a **single vCPU / 2 GB** box with FrankenPHP v1.14 (PHP 8.6), after `php artisan optimize`, with `SESSION_DRIVER=file` and `CACHE_STORE=file`:

| Load | RPS | p50 | p95 | p99 | Errors |
| --- | --- | --- | --- | --- | --- |
| 1 user | 42 | 17.5ms | 72ms | 137ms | 0% |
| 100 concurrent | 45.8 | 2.03s | 3.74s | 3.87s | 0% |
| 500 concurrent | 46.2 | 10.2s | 12.7s | 12.8s | 0% |
| 1000 concurrent | 48.2 | 13.7s | 14.8s | 15.0s | 20.9% (client timeout, no 5xx) |
| Write path: webhook, 100 concurrent | 135.3 | 0.54s | 2.02s | 2.10s | 0% |

How to read that:

- **No 500s and no 429s at any level.** The "errors" at 1000 are the load generator giving up after 15 seconds; the server answered 200 to everything it completed. Under heavy load it queues, it does not fall over.
- **RPS is flat at ~46-48** no matter the concurrency. That is one vCPU: a page costs ~20ms of CPU (framework boot, Blade render, queries), so the ceiling is ~50 req/s. More cores raise it proportionally (~4 cores ≈ 180-200 RPS).
- **The write path is 3× faster than reads** because the webhook renders no page and opens no session: the cost is rendering, not the database.
- To serve thousands of concurrent customers: multiple replicas behind a load balancer (the app is stateless), Redis for sessions and cache, MySQL/PostgreSQL instead of SQLite for write-heavy traffic, and full-page caching of the catalogue at the edge. Product pages and orders must stay live because stock is live.

The scripts used are in `scripts/loadtest/`.

## Docker

```bash
docker compose up --build
```

Multi-stage build: Node builds the assets, PHP 8.4 serves the app, and the entrypoint runs the migrations and seed on first boot.

> **Honest note: the Docker files are written and reviewed but were never executed.** The development environment this project was built in has no Docker daemon, so `docker compose up` was not run. What *was* executed is `composer setup` on a fresh clone (below). If the build fails for you, please open an issue with the error.

## Before going live

- Change the admin account and remove the demo seeder data.
- `APP_DEBUG=false`, `APP_ENV=production`.
- Set the real `STORE_WHATSAPP`, `INSTAPAY_HANDLE` and `FAWRY_*`, and set `PAYMENT_SANDBOX=false`.
- Use MySQL or PostgreSQL (SQLite is fine for the demo).
- Order tracking is public by order number with a rate limit (15 attempts per minute per IP). If you want more privacy, require the phone number as well.

## Credits

- Photos: [Unsplash](https://unsplash.com) under the Unsplash license.
- Font: Cairo, SIL Open Font License 1.1.
- Icons: [Heroicons](https://heroicons.com) (MIT).
- Code: MIT, see [LICENSE](LICENSE).
