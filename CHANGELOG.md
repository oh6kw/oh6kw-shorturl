# Changelog

## 1.1.1 – 2026-11-29
### Added
- `timezone` setting (e.g. `Europe/Helsinki`) – dates were shown in the server's default time zone.
- Screenshots in `screenshots/` and in the README.

## 1.1.0 – 2026-11-29
### Fixed
- Shortening failed with "network error": the hidden form field was named `action`, which shadows
  `form.action` in JavaScript, so the request was sent to `[object HTMLInputElement]` (404).
  The field is now called `op` and the script reads the endpoint with `getAttribute('action')`.
- The form now posts to a relative path, so a reverse proxy (nginx → Apache) can no longer cause an
  https page to post to an http URL (blocked by browsers as mixed content).
- Better https detection behind proxies (`X-Forwarded-Proto`, `X-Forwarded-SSL`, port 443, `REQUEST_SCHEME`).
- Stray PHP warnings no longer break JSON responses (output buffer is cleared before sending JSON).
- The browser now shows the HTTP status when the server returns something other than JSON, and logs the
  response to the console for debugging.
- The link/click counters update right after shortening a link.

### Changed
- Renamed the project to **oh6kw-shorturl**.
- Everything is in English and generic: no site-specific branding in the code.
- New settings: `tagline`, `footer_text`, `theme_color`, `colors`, `show_source_link`, `source_url`,
  `lang`, `date_format`, `strings` (override or translate any UI text).
- `github_url` setting renamed to `source_url`.
- Logo is now the configurable `site_name` with a gradient.
- Admin delete confirmation moved out of inline `onsubmit`.

## 1.0.0 – 2026-11-29
- First version: single-file PHP + SQLite shortener, shortest random codes, custom aliases,
  `+` info page, admin page, rate limiting, responsive colorful UI.
