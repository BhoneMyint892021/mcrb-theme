# MCRB theme: motorcyclerentalbangkok.com

A custom classic WordPress theme I built during my web development internship (Nov–Dec 2026) to replace a slow Elementor site for a motorcycle and scooter rental shop in Bangkok. It went live on 2 Dec 2026.

**Live site:** https://motorcyclerentalbangkok.com/

## What it does
- Bilingual site (English + Thai via TranslatePress) with Thai fonts, layouts and a Thai label glossary
- Fleet of 22 bikes: class pages, bike pages with day / week / month prices, a booking bar and a WhatsApp booking box with a price estimate
- Converts the old Elementor pages into clean HTML and keeps **every word** of the SEO text, checked by a built-in word-count tool
- Admin tools page (Preview → Apply → Undo) for content migration, FAQ answers, Thai fixes, URL checks and plugin audits
- Riding lessons band, Google reviews, opening hours, a night-time WhatsApp bot popup, and GTM click tracking events

## Tech
- Classic theme, PHP 7.4+, WordPress 6.3+, Rank Math SEO
- No page builder and no jQuery on the front end. Local fonts, one CSS and one JS file
- Deployed with Git → Cloudways

## Structure
```
functions.php        loads everything in inc/
inc/                 features and admin tools
templates/           page templates (bike, category, contact, FAQ…)
template-parts/      reusable sections (hero, booking box, reviews…)
assets/css, assets/js
tools/               PHP lint and CSS minify scripts
```

Built for BKK French Touch. Portfolio copy shared with permission: internal notes, history and settings removed.
