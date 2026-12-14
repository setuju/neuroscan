# Security Policy

## Supported Versions

| Version | Status |
|---|---|
| 0.5.x | ✅ Active |
| 0.4.x | ⚠️ Critical fixes only |
| < 0.4 | ❌ Unsupported |

## 🚨 Reporting a vulnerability

**Do NOT open a public GitHub issue for security vulnerabilities.**

📧 **Email:** `Jack[at]SatuRumah[dot]Net`
**Subject:** `[NeuroScan Security] <short title>`

Include:
- Description of the issue
- Steps to reproduce
- Potential impact
- Suggested fix (optional)

### Response timeline
- **48 hours** — Initial acknowledgment
- **7 days** — Assessment + plan
- **30 days** — Fix deployed (for confirmed criticals)

We credit reporters in CHANGELOG unless you prefer anonymity.

## 🎯 Scope

**In scope:**
- SSRF / DNS rebinding
- XSS (reflected, stored, DOM)
- RCE (any vector)
- SQL injection / auth bypass
- Sensitive file exposure
- Path traversal
- DoS via malformed input

**Out of scope:**
- Automated scanner findings that require valid auth
- Self-XSS (user pastes code into own console)
- Third-party services (Cloudflare, GitHub, Rumahweb)
- Rate limit bypass by legitimate use

## 🛡️ Known limitations (by design)

These are intentional behaviors, not vulnerabilities:

- **WAF-blocked sites** — `nytimes.com` and similar use DataDome/Cloudflare. NeuroScan returns a friendly error page ("Scan blocked by target website") instead of scanning the block page. Intentional.
- **No JavaScript execution** — we analyze static HTML only. This is a privacy + security tradeoff (no headless browser = no RCE risk from JS).
- **SSRF block list** — all private/reserved IPs are blocked: `127.0.0.0/8`, `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `169.254.0.0/16`, `::1`, `fc00::/7`, `fe80::/10`, and IPv4-mapped IPv6.
- **No user accounts** — no auth to bypass. No PII collected beyond IP for rate limiting.
- **Rate limit is per-IP** — using `CF-Connecting-IP` (Cloudflare real IP), not spoofable `X-Forwarded-For`.

## 🔒 Our security posture

Before v0.5 launch, we ran a full security audit on NeuroScan itself:

| Check | Result |
|---|---|
| SSRF (127.0.0.1, 169.254.169.254, localhost) | ✅ Blocked |
| Reflected XSS (`?error=<script>`) | ✅ Escaped (htmlspecialchars) |
| Path traversal (`?id=../../etc/passwd`) | ✅ 400 (regex validated) |
| Sensitive file exposure (`.env`, `.git`, `composer.json`) | ✅ 403 |
| Content-Security-Policy | ✅ `script-src 'self'` |
| SQL injection | ✅ PDO prepared statements |
| Rate limit bypass (XFF spoof) | ✅ Uses `CF-Connecting-IP` |
| Dangerous functions (`exec`, `eval`, `unserialize`) | ✅ None |
