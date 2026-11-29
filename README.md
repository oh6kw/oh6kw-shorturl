# oh6kw-shorturl 🔗

A colorful, lightweight URL shortener built with PHP and SQLite. All application code is in one PHP file (`index.php`); the repo also includes an optional config template and server rules that protect the database. No frameworks, no build step, no dependencies.

`https://example.com/some/very/long/address?with=parameters` → `example.com/s/?K`

<p align="center">
  <img src="screenshots/desktop.png" alt="Desktop view" width="640">
</p>
<p align="center">
  <img src="screenshots/mobile.png" alt="Mobile view" width="260">
  &nbsp;
  <img src="screenshots/mobile-dark.png" alt="Mobile view, dark mode" width="260">
</p>
<p align="center">
  <img src="screenshots/info.png" alt="Link info page (short link + '+')" width="560">
</p>

## Features

- **The shortest possible codes**: starts at 1 character and grows automatically when short codes run out
  (56 one-character, ~3,100 two-character and ~175,000 three-character codes)
- Easily confused characters (`0 O o 1 l I`) are left out of the alphabet
- Shortening the same URL again returns the same code, so short codes are not wasted
- Custom aliases (`example.com/s/?meeting`)
- **Info page**: add `+` to a short link (`example.com/s/?K+`) to see where it goes and how many clicks it has, without opening it
- Responsive layout for phones and desktops, dark mode, Copy and Share buttons
- "Your links" list stored in the visitor's browser (localStorage)
- Works without JavaScript too
- Abuse protection: per-IP rate limit, honeypot field, blocklist for other shorteners, optional key for creating links
- Admin page (`?admin`): search and delete links
- Link-preview bots (WhatsApp, Telegram, Slack…) are not counted as clicks
- Raw IP addresses are never stored – only a salted hash used for rate limiting
- Everything is configurable: name, tagline, colors, footer, texts, link format

## Requirements

PHP 8.1 or newer with `pdo_sqlite`.

## Installation

1. Copy the files to a directory on your web server, e.g. `public_html/s/`.
2. Make sure PHP can write to `data/`.
3. `cp config.sample.php config.php` and edit it. Set at least `base_url`, especially if your site runs
   behind a reverse proxy (e.g. nginx in front of Apache) – otherwise the script may see the connection as plain http.
4. Admin password hash:
   ```
   php -r 'echo password_hash("your-password", PASSWORD_DEFAULT), "\n";'
   ```
5. **Protect `data/`.** On Apache the included `.htaccess` files do this. On nginx add the rules from
   `nginx.conf.example`. Check that `https://example.com/s/data/links.sqlite` returns 403 or 404.

## Link formats

| Setting | Link | Server config needed |
|---|---|---|
| `'pretty_urls' => false` (default) | `example.com/s/?K` | none |
| `'pretty_urls' => true` | `example.com/s/K` | `.htaccess` (Apache) or `try_files` (nginx) |

For even shorter links install into a one-letter directory, or point a short domain at it.

## Customizing

All settings live in `config.php` – never edit `index.php` for branding. Every UI text can be overridden
(or translated) with the `strings` setting; see the `$STRINGS` array in `index.php` for the keys.

```php
'site_name'   => 'my.link',
'tagline'     => 'Short links for everyone',
'colors'      => ['#ff3d81', '#ff9f1c', '#ffe14d', '#2ec4b6', '#3a86ff', '#7c3aed'],
'footer_text' => '© My Name',
'strings'     => ['shorten' => 'Go!'],
```

## License

MIT
