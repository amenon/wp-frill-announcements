# Frill Announcements

A WordPress plugin that fetches and displays your [Frill](https://frill.co) announcements in a clean, paginated list — fully server-rendered and SEO-friendly.

## Features

- Displays announcements from the Frill API via a simple shortcode
- Paginated list with Prev/Next navigation (URL-based, crawler-followable)
- Individual announcement detail pages accessible via clean URLs
- Category badges with Frill's colors
- Transient caching to minimize API calls
- Responsive, stylesheet-only — no JavaScript required

## Installation

1. Download `wp-frill-announcements.zip`
2. In your WordPress admin go to **Plugins → Add New → Upload Plugin**
3. Upload the zip file and click **Install Now**
4. Click **Activate Plugin**

## Configuration

Go to **Settings → Frill Announcements** and fill in:

| Setting | Description | Default |
|---|---|---|
| **API Key** | Your Frill API key (from your Frill account settings) | _(required)_ |
| **Announcements Per Page** | How many announcements to show per page (1–50) | `10` |
| **Cache Duration** | How long API responses are cached, in minutes. Set to `0` to disable caching. | `15` |

Your Frill API key can be found in your Frill dashboard under **Settings → API**.

## Usage

Place the shortcode on any page or post:

```
[frill_announcements]
```

To override the number of items per page for a specific instance:

```
[frill_announcements per_page="5"]
```

### URL parameters

The plugin uses query parameters on the page where the shortcode lives:

| Parameter | Purpose | Example |
|---|---|---|
| `pg` | Current list page number | `?pg=2` |
| `slug` + `idx` | View a single announcement | `?slug=admin-navigation-redesign&idx=ann_abc123` |

These are added automatically — you don't need to manage them manually.

## How it works

```
List view:   /your-page/          → shows page 1
             /your-page/?pg=2     → shows page 2
Detail view: /your-page/?slug=admin-navigation-redesign&idx=ann_abc123
```

Each announcement card in the list links to its detail page. The detail page shows the full announcement content and has a "Back to all announcements" link.

Caching uses WordPress transients. Cached data is stored per page and per announcement, and expires after the configured cache duration. Changing the API key or per-page setting in the admin does not automatically flush existing caches — you can force a refresh by temporarily setting cache duration to `0`, saving, then restoring your preferred value.

## Styling

The plugin enqueues a single stylesheet (`assets/css/frill-announcements.css`) with scoped CSS custom properties. All styles are namespaced under `.frill-ann-wrap` so they won't conflict with your theme.

To override styles, add rules to your theme's CSS targeting the same selectors, or use the WordPress Additional CSS editor (**Appearance → Customize → Additional CSS**).

Key CSS classes:

| Class | Element |
|---|---|
| `.frill-ann-wrap` | Outer container |
| `.frill-ann-card` | Individual announcement card |
| `.frill-ann-card__title` | Announcement title |
| `.frill-ann-card__excerpt` | Excerpt text |
| `.frill-ann-card__meta` | Date + badge row |
| `.frill-ann-badge` | Category badge pill |
| `.frill-ann-pagination` | Pagination nav |
| `.frill-ann-back` | Back link on detail view |
| `.frill-ann-card__content` | Full content on detail view |

## Requirements

- WordPress 5.5 or later
- PHP 7.4 or later
- A valid Frill API key
