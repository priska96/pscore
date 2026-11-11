# PSCORE Share Buttons

A small, independent WordPress plugin that replaces the closed Cosmosfarm Share Buttons plugin.

## Features

- Shortcode: `[pscore_share_buttons]`
- Facebook, X, Naver, LINE, email, copy-link, and native Web Share buttons
- Optional KakaoTalk sharing through the current Kakao JavaScript SDK
- No inline JavaScript and no unvalidated HTML attributes
- HTTP/HTTPS URL allowlist
- WordPress Settings API with nonce and capability checks
- Local CSS, JavaScript, and hardcoded SVG icons
- Accessible button names and status messages

## Installation

1. Upload `pscore-share-buttons` to `wp-content/plugins/`.
2. Activate **PSCORE Share Buttons**.
3. Open **Settings → PSCORE Share Buttons** and choose the enabled buttons.

## Shortcode

```text
[pscore_share_buttons url="https://example.org" title="Page title" align="left"]
```

`align` accepts only `left`, `center`, or `right`.

## KakaoTalk

KakaoTalk is optional. Create a Kakao Developers app, register the website as both the JavaScript SDK domain and product-link web domain, then save its JavaScript key in the plugin settings and enable KakaoTalk.

The plugin loads Kakao JavaScript SDK 2.8.4 with its official Subresource Integrity hash only when KakaoTalk is configured.

## Test

Run the standalone sanitization smoke test with:

```bash
php tests/security-test.php
```
