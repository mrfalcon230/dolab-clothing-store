# Load test

Two small Node scripts (no dependencies) used to measure the shop under
concurrency. They hit the pages a browsing customer actually opens, and a
write path (the signed payment webhook) so reads and writes can be compared.

```bash
# 1) serve the app with a real server, not `artisan serve`
#    (FrankenPHP is what the numbers in the main README were taken with)
SESSION_DRIVER=file CACHE_STORE=file frankenphp run --config Caddyfile

# 2) warm the caches once
curl -s -o /dev/null http://127.0.0.1:8090/

# 3) read path: 100 / 500 / 1000 concurrent customers
node scripts/loadtest/read.mjs http://127.0.0.1:8090 100 30
node scripts/loadtest/read.mjs http://127.0.0.1:8090 500 30
node scripts/loadtest/read.mjs http://127.0.0.1:8090 1000 30

# 4) write path: signed webhook deliveries
node scripts/loadtest/write.mjs http://127.0.0.1:8090/webhooks/payments/fawry '<payload>' '<hmac>'
```

Each run prints RPS, error rate, p50/p95/p99 and the status code histogram.
`read.mjs` mixes the home page (45%), the shop (35%) and a product page (20%).
