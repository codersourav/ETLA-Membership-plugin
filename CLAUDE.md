# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Plugin Overview

**ETLA Membership Pro** (v4.1.3) is a WordPress plugin providing membership management, authentication, content gating, and event management for ETLA (a trade organization). It runs on a live WordPress installation at `/data/html/test_wp/`.

There is no build step, no package manager, and no test suite — PHP files are served directly by WordPress.

## Development Workflow

To test changes, edit PHP files directly. WordPress loads them on each request — no compilation needed.

To activate/deactivate or trigger hooks during development, use WP-CLI from the WordPress root:
```bash
cd /data/html/test_wp
wp plugin activate membership-pro
wp plugin deactivate membership-pro
wp cron event run --due-now   # manually trigger scheduled cron jobs
```

To inspect the database (custom tables are prefixed `wp_etla_*`):
```bash
cd /data/html/test_wp
wp db query "SELECT * FROM wp_etla_event LIMIT 10;"
```

## Architecture

The plugin follows a class-per-concern structure. All classes are instantiated in `membership_pro.php` on the `plugins_loaded` hook.

### Class Responsibilities

| File | Class | Role |
|------|-------|------|
| `includes/class-main-functions.php` | `Membership_Main` | Asset enqueueing, custom `etla_member` WP role setup, breadcrumb/widget filters |
| `includes/class-user-functions.php` | `Membership_Users` | All frontend shortcodes and form handlers (login, register, profile, content, events, contact) |
| `includes/class-admin-functions.php` | `Membership_Admin` | WP Admin menu pages, user activation, event CRUD, category-based content restriction |
| `includes/class-mail-functions.php` | `Mail` | All transactional email dispatch using HTML templates from `email-template/` |
| `includes/db.php` | `ETLA_membership_table` | Database table creation (runs on plugin activation via `register_activation_hook`) |

### Shortcode → View Mapping

Shortcodes are registered in `Membership_Users` and render views via `ob_start()` / `require`:

| Shortcode | View file |
|-----------|-----------|
| `[login]` | `views/frontend/user_login.php` |
| `[add-user]` | `views/frontend/add_user.php` |
| `[member-dashboard]` | `views/frontend/profile.php` |
| `[member-content]` | `views/frontend/content.php` |
| `[member-add-content]` | `views/frontend/add_content.php` |
| `[member-young-professional]` | `views/frontend/young_professional.php` |
| `[events]` | `views/frontend/member_events.php` |
| `[contact-support]` | `views/frontend/contact.php` |
| `[forgot-password]` | `views/frontend/forgot_password.php` |
| `[reset-password]` | `views/frontend/reset_password.php` |

### Custom Database Tables

Created on activation by `ETLA_membership_table::event_create_table()`:

- `wp_etla_event` — events (name, description, date, type, joining link, status)
- `wp_etla_event_meta` — key/value metadata per event (joining_link, location, contactperson, etc.)
- `wp_etla_event_attendees` — per-user attendance records with RSVP tracking

### User Meta Fields

Custom user meta used throughout (not standard WP fields):
- `email_verified` — 0/1, set after clicking verification link
- `active` — 0/1, toggled by admin in the Members panel
- `email_verification_token` — one-time token, deleted after use
- `reset_password_token` + `reset_password_time` — for password reset (30-minute expiry)

### Email System

The `Mail` class loads HTML templates from `email-template/` and does simple `str_replace` on `{{placeholder}}` tokens before calling `wp_mail()`. All emails send from `info@etla-trade.eu`. New-content and event notification emails are dispatched via `wp_schedule_single_event` (WP-Cron, fires 10 seconds after the triggering action) to avoid blocking the request.

### Content Gating

`Membership_Admin::restrict_specific_category_posts()` gates single posts by category. The restricted category IDs are stored in the `etla_member_categories` WP option (JSON-encoded array). The `etla_publicaccess` option must be set to `1` for gating to be active — when `0`, all content is public regardless of category settings. Configured via the admin **Contents Settings** page.

### Frontend JS / AJAX

- `assets/frontend/js/etlamember.js` handles AJAX calls (vote agree/disagree via `wp_ajax_vote_action`). The `etlaMemberAjax` object (ajax_url + nonce) is localized into this script.
- Admin JS (`membersadmin.js`) uses DataTables and Select2, loaded globally on all admin pages.

## Key Constants

- `MEMBERSHIP_PATH` — absolute server path to the plugin directory (with trailing slash)
- `MEMBERSHIP_URL` — URL to the plugin directory (used for asset URLs and email template loading)

## Code & Content Style Guidelines

### 1. Git Command Formats
* **Always show exact commands:** Wrap all Git commands in standard markdown code blocks.

### 2. Branching & Commit Conventions for Demos
* Standardize on `main` as the default branch name.
* Every PR must create a separate Branch with proper naming format
* Feature branches in examples must follow the format: `feature/demo-[topic]` (e.g., `feature/demo-cherry-pick`).
* Bug fixes branches in examples must follow the format: `bugfix/[topic]-fix` (e.g., `bugfix/brokenlink-fix`).
* Commit messages in examples must follow a simplified Conventional Commits format (e.g., `feat: add initial index.html`, `fix: resolve style conflict`).
* Every PR must be approved manually
* After PR approved and merged feature branch must be deleted from local and remote
