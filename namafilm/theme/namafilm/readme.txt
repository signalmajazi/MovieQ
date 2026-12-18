=== NamaFilm ===

Contributors: signalfilm
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: movie, series, film, rtl, dark, custom-colors, translation-ready

An original, secure and modern movie/series WordPress theme built for Persian (RTL) audiences, with a dark cinematic design, native meta boxes (no ACF dependency), an app-ready REST API and a self-hosted HLS player.

== Description ==

NamaFilm is a custom-built theme for movie and series catalog websites. Everything is implemented natively in PHP — no page builder, no ACF, no external fonts or CDNs.

Key features:

* Custom post types: فیلم (movie) and سریال (series).
* Taxonomies: ژانر (genre), کشور (country), زبان (language), کیفیت (quality), بازیگر (actor), کارگردان (director), مجموعه (collection).
* Native meta boxes for year, runtime, IMDb rating, status, trailer, watch URL, poster/backdrop URLs, download links and episode lists.
* Customizer panel for hero slider text/image, footer text and social links.
* Dark cinematic RTL design with local Vazirmatn font, responsive grid, hero slider and accessible navigation.
* Secure player: YouTube (privacy-enhanced), Vimeo, Aparat via allow-listed iframes; MP4/WebM/M3U8 via native video with locally bundled hls.js.
* Live AJAX search (nonce protected) and a localStorage watchlist drawer.
* REST API under `namafilm/v1` for mobile apps (movies, single item, search, taxonomies, watchlist).
* Security hardening: XML-RPC disabled, REST user enumeration removed, security headers, nonce and capability checks, sanitized output and inputs.
* Admin guide page under Appearance → راهنمای نمافیلم.

== Installation ==

1. Upload the `namafilm` folder to `wp-content/themes/` (or upload the zip via Appearance → Themes → Add New).
2. Activate the theme.
3. Go to Settings → Permalinks and click Save Changes (pretty permalinks are required for clean movie/series URLs).
4. Optional: Appearance → Customize → NamaFilm Settings to edit hero and footer content.
5. Start adding movies and series from the dashboard.

== Frequently Asked Questions ==

= Does this theme require plugins? =

No. All features (meta boxes, taxonomy fields, REST API, player) are built in. Optional plugins such as an SEO plugin or a caching plugin work normally.

= Where do I put the video URL? =

Edit a movie or series → meta box «پخش، دانلود و تصاویر» → «لینک پخش اصلی». Direct files (MP4/WebM), HLS (.m3u8) and supported video pages (YouTube, Vimeo, Aparat) are accepted. Only allow-listed hosts are embedded in an iframe; direct media files are loaded in the HTML5 player.

== Licenses and Credits ==

* Theme code: GPL-2.0-or-later.
* Icons: original inline SVG drawn for this theme, GPL-2.0-or-later.
* Vazirmatn font (assets/fonts): Copyright 2015-2024 The Vazirmatn Project Authors, SIL Open Font License 1.1 — https://github.com/rastikerdar/vazirmatn. The font (and its FD variant) is bundled locally under the terms of the OFL.
* hls.js (assets/js/vendor/hls.min.js): Copyright (c) 2017 Dailymotion, Apache License 2.0. See assets/js/vendor/hls.LICENSE.txt.

== Changelog ==

= 1.0.0 =
* Initial release.
