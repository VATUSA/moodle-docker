# theme_vatusa: VATUSA Academy theme

A child of Boost for Moodle 5.3. It applies the VATUSA Brand Guide (Summer 2026) and borrows its
layout cues from vatusa.net, so the Academy looks like part of the same site. The brand guide and
its summary for this theme are in VATUSA/academy-v2 `docs/brand/`.

## What it changes

| Area | Change |
|---|---|
| Colours | Dark Blue `#002647` is the primary colour, Red `#B22234` is used for danger and for a few accents, and Blue Grey `#34495E` for button hovers and secondary text. Links are a mix of Dark Blue and Light Blue (`#486e8c`, 5.4:1 on white). Neutrals (page `#f9fbfc`, panels `#f1f7f8`, borders) follow vatusa.net. Success, warning and info keep Boost's colours: the guide has none. |
| Fonts | Montserrat for body text and Poppins for headings, the guide's web substitutes. Self-hosted from `fonts/` (SIL Open Font License, Latin and Latin Extended only). |
| Navbar | The full-colour logo and "Academy", on a light header with a thin border, like vatusa.net, plus a thin Red strip along the top. Navigation pills in brand colours, with a Red dot on the current item. |
| Login page | The left panel is plain Dark Blue with the alternate logo (Red star, Light Blue lettering), "Academy" and one line of text, instead of Boost's AI-generated photo. The form side shows the full-colour logo on small screens. |
| Favicon | The VATUSA star (icon-only use approved by VATUSA marketing for the Academy, 2026-12-26). |

The theme always uses its own logo files and ignores Site administration > Appearance > Logos.
The brand guide fixes which logo goes on which background.

## Files

| Path | What it is |
|---|---|
| `scss/pre.scss` | Brand variables and Bootstrap/Boost overrides, loaded before Boost's preset |
| `scss/fonts.scss` | `@font-face` rules for the files in `fonts/` |
| `scss/post.scss` | Rules for the navbar, nav pills, buttons and login page |
| `templates/theme_boost/navbar.mustache` | Boost 5.3.2's navbar with only the brand link changed. **Compare it with Boost's template when Moodle is upgraded.** |
| `templates/core/login_panel.mustache` | The login page's left panel |
| `classes/output/core_renderer.php` | Logo URLs: full-colour for light backgrounds, alternate for Dark Blue |
| `pix/` | `logo.svg` (the official full-colour SVG, unchanged), `logo-alt.png` (web-sized official alternate PNG), `favicon.ico`, `screenshot.png` |

## Changing it

- **Quick tweaks, no rebuild:** Site administration > Appearance > Themes > VATUSA has "Raw
  initial SCSS" (variables, e.g. `$vatusa-link: #2a6496;`) and "Raw SCSS" (rules). Saving them
  purges the theme cache.
- **Lasting changes:** edit the SCSS here, rebuild the image, and purge caches
  (`php admin/cli/purge_caches.php`).
- **Switching the site theme:** Site administration > Appearance > Themes, or
  `php admin/cli/cfg.php --name=theme --set=vatusa` (or `boost`) then purge caches.

Dark mode (Boost's experimental colour mode setting) has not been styled or tested.
