import http from 'node:http';

// usage: node load.mjs <base> <concurrency> <seconds> [mix]
const [, , base = 'http://127.0.0.1:8090', concurrency = '100', seconds = '20'] = process.argv;
const CONC = Number(concurrency);
const DURATION = Number(seconds) * 1000;

const paths = [
  { path: '/', weight: 45 },
  { path: '/shop', weight: 25 },
  { path: '/shop/original-print-tee', weight: 20 },
  { path: '/shop?category=t-shirts', weight: 10 },
];

const pool = [];
for (const p of paths) for (let i = 0; i < p.weight; i++) pool.push(p.path);

const agent = new http.Agent({ keepAlive: true, maxSockets: CONC + 50 });

const latencies = [];
let ok = 0;
let errors = 0;
const statusCounts = {};

function once(path) {
  return new Promise((resolve) => {
    const started = process.hrtime.bigint();
    const req = http.get(base + path, { agent }, (res) => {
      res.resume();
      res.on('end', () => {
        const ms = Number(process.hrtime.bigint() - started) / 1e6;
        statusCounts[res.statusCode] = (statusCounts[res.statusCode] || 0) + 1;
        if (res.statusCode >= 200 && res.statusCode < 400) ok++;
        else errors++;
        latencies.push(ms);
        resolve();
      });
    });
    req.on('error', () => {
      errors++;
      resolve();
    });
    req.setTimeout(15000, () => req.destroy(new Error('timeout')));
  });
}

async function worker(deadline) {
  while (Date.now() < deadline) {
    await once(pool[Math.floor(Math.random() * pool.length)]);
  }
}

const start = Date.now();
const deadline = start + DURATION;
await Promise.all(Array.from({ length: CONC }, () => worker(deadline)));
const elapsed = (Date.now() - start) / 1000;

latencies.sort((a, b) => a - b);
const pct = (p) => latencies[Math.min(latencies.length - 1, Math.floor((p / 100) * latencies.length))] ?? 0;
const total = latencies.length;

console.log(JSON.stringify({
  concurrency: CONC,
  duration_s: Number(elapsed.toFixed(1)),
  requests: total,
  rps: Number((total / elapsed).toFixed(1)),
  ok,
  errors,
  error_rate_pct: Number(((errors / Math.max(1, total)) * 100).toFixed(2)),
  p50_ms: Number(pct(50).toFixed(1)),
  p95_ms: Number(pct(95).toFixed(1)),
  p99_ms: Number(pct(99).toFixed(1)),
  max_ms: Number((latencies[latencies.length - 1] ?? 0).toFixed(1)),
  statuses: statusCounts,
}));
