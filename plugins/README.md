# Plugins

Third-party Moodle plugins baked into the image. Lay them out exactly as they
sit under the Moodle web root, e.g.:

```
plugins/auth/vatusa/version.php   -> <webroot>/auth/vatusa/version.php
plugins/theme/academy/version.php -> <webroot>/theme/academy/version.php
```

`<webroot>` is `public/` for Moodle 5.1+ and the code root for earlier
versions; the Dockerfile picks the right one. After adding or updating a
plugin, rebuild the image and run `moodle-bootstrap` to apply its DB upgrade.

<!-- addon-set:start -->
## Add-on set in this branch (Moodle 5.3)

Releases from the Moodle plugins directory, MD5-checked against its catalogue. The VATUSA Academy migration plan and the reasons for each add-on are in VATUSA/academy-v2 `docs/migration/addons.md`.

| Component | Path | Version | Release | MD5 of the directory zip |
|---|---|---|---|---|
| `auth_userkey` | `plugins/auth/userkey` | 2025120302 | 2025120302 | `276c9ddd511852a158b1514d078b35ed` |
| `availability_cohort` | `plugins/availability/condition/cohort` | 2026100502 | v5.3-r3 | `4467db0509eb651c70c44900ba6d186d` |
| `availability_coursecompleted` | `plugins/availability/condition/coursecompleted` | 2026111400 | v5.5.4 | `fdb114546046141e1d8f873ebd11e457` |
| `block_accessibility` | `plugins/blocks/accessibility` | 2026111900 | 2.0.2 (Build - 2026111900) | `148615d97d7fc22612e7e0290860ad71` |
| `enrol_coursecompleted` | `plugins/enrol/coursecompleted` | 2026111400 | v5.4.1 | `4f4c4bdca43f3727a50cf00f2c39ba3c` |
| `mod_customcert` | `plugins/mod/customcert` | 2026100510 | 5.3.7 | `02558f50999454da564a1f96f904147e` |
| `mod_game` | `plugins/mod/game` | 2026100800 | 2026-10-08 | `3e875d883d39e62ed8f5c3684b27eea9` |
| `mod_hvp` | `plugins/mod/hvp` | 2026110201 | 1.28.5 | `85a781825909e3401650728f2c930072` |
| `qbehaviour_selfassess` | `plugins/question/behaviour/selfassess` | 2025110700 | v1.5 for Moodle 4.4+ | `f06be1a3d1881c579725c303280effbc` |
| `qtype_recordrtc` | `plugins/question/type/recordrtc` | 2025092600 | 2.0 for Moodle 5.0+ | `60a89efeb8507a692f3cccc002b2dc31` |

<!-- addon-set:end -->

## Local plugins

Written for the VATUSA Academy, not from the Moodle plugins directory.

| Component | Path | Version | What it is |
|---|---|---|---|
| `theme_vatusa` | `plugins/theme/vatusa` | 2026122700 (0.1.0, alpha) | VATUSA Academy theme, a child of Boost. See its README |
