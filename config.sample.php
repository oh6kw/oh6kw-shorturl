<?php
/*
 * Copy this file to config.php and edit it.
 * config.php is ignored by git, so your secrets and branding stay out of the repository.
 * Every key is optional – anything you leave out uses the default from index.php.
 */
return [
    // --- Branding ---
    'site_name'        => 'ShortURL',
    'tagline'          => 'Make long links really short ✨',
    'footer_text'      => '',            // optional, HTML allowed, e.g. '© My Name'
    'theme_color'      => '#7c3aed',
    'colors'           => ['#ff3d81', '#ff9f1c', '#ffe14d', '#2ec4b6', '#3a86ff', '#7c3aed'],
    'show_source_link' => true,
    'source_url'       => 'https://github.com/oh6kw/oh6kw-shorturl',
    'lang'             => 'en',
    'date_format'      => 'Y-m-d H:i',
    'timezone'         => '',            // e.g. 'Europe/Helsinki' – empty = server default

    // --- Links ---
    // Set this when running behind a reverse proxy (e.g. nginx in front of Apache),
    // otherwise the script may think the site is plain http.
    'base_url'         => 'https://example.com/s',
    // false: example.com/s/?Ab  (works everywhere, no server config)
    // true:  example.com/s/Ab   (needs .htaccess or the nginx rule from nginx.conf.example)
    'pretty_urls'      => false,
    'min_length'       => 1,
    'redirect_code'    => 302,

    // --- Abuse protection ---
    'rate_limit'       => 30,
    'rate_window'      => 3600,
    'create_key'       => '',            // set to require a key for creating links
    'blocked_hosts'    => ['bit.ly', 'tinyurl.com', 't.co', 'is.gd', 'cutt.ly'],

    // --- Admin page (?admin) ---
    // php -r 'echo password_hash("your-password", PASSWORD_DEFAULT), "\n";'
    'admin_hash'       => '',

    // --- Text overrides (any key from $STRINGS in index.php) ---
    'strings'          => [
        // 'shorten' => 'Go!',
    ],
];
