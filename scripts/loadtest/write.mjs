import http from 'node:http';

const [, , url, payload, signature, concurrency = '100', seconds = '10'] = process.argv;
const CONC = Number(concurrency);
const DURATION = Number(seconds) * 1000;
const agent = new http.Agent({ keepAlive: true, maxSockets: CONC + 50 });

const latencies = [];
let ok = 0, errors = 0;
const statuses = {};

function once() {
  return new Promise((resolve) => {
    const started = process.hrtime.bigint();
    const u = new URL(url);
    const req = http.request({
      hostname: u.hostname, port: u.port, path: u.pathname, method: 'POST', agent,
      headers: { 'Content-Type': 'application/json', 'X-Fawry-Signature': signature, 'Content-Length': Buffer.byteLength(payload) },
    }, (res) => {
      res.resume();
      res.on('end', () => {
        const ms = Number(process.hrtime.bigint() - started) / 1e6;
        statuses[res.statusCode] = (statuses[res.statusCode] || 0) + 1;
        if (res.statusCode >= 200 && res.statusCode < 400) ok++; else errors++;
        latencies.push(ms);
        resolve();
      });
    });
    req.on('error', () => { errors++; resolve(); });
    req.setTimeout(15000, () => req.destroy(new Error('timeout')));
    req.write(payload);
    req.end();
  });
}

const start = Date.now();
const deadline = start + DURATION;
await Promise.all(Array.from({ length: CONC }, async () => {
  while (Date.now() < deadline) await once();
}));
const elapsed = (Date.now() - start) / 1000;
latencies.sort((a, b) => a - b);
const pct = (p) => latencies[Math.min(latencies.length - 1, Math.floor((p / 100) * latencies.length))] ?? 0;
const total = latencies.length;
console.log(JSON.stringify({
  concurrency: CONC, duration_s: Number(elapsed.toFixed(1)), requests: total,
  rps: Number((total / elapsed).toFixed(1)), ok, errors,
  error_rate_pct: Number(((errors / Math.max(1, total)) * 100).toFixed(2)),
  p50_ms: Number(pct(50).toFixed(1)), p95_ms: Number(pct(95).toFixed(1)), p99_ms: Number(pct(99).toFixed(1)),
  statuses,
}));
