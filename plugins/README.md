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
## Add-on set in this branch (Moodle 4.5)

Releases from the Moodle plugins directory, MD5-checked against its catalogue. The VATUSA Academy migration plan and the reasons for each add-on are in VATUSA/academy-v2 `docs/migration/addons.md`.

| Component | Path | Version | Release | MD5 of the directory zip |
|---|---|---|---|---|
| `auth_userkey` | `plugins/auth/userkey` | 2025120302 | 2025120302 | `276c9ddd511852a158b1514d078b35ed` |
| `availability_cohort` | `plugins/availability/condition/cohort` | 2024100706 | v4.5-r6 | `a681565a4c5963b2f7e42c3cab7d5901` |
| `availability_coursecompleted` | `plugins/availability/condition/coursecompleted` | 2024100700 | v4.4.2 | `60c11bebf4443d37877620f87626b28d` |
| `block_accessibility` | `plugins/blocks/accessibility` | 2026111900 | 2.0.2 (Build - 2026111900) | `148615d97d7fc22612e7e0290860ad71` |
| `enrol_coursecompleted` | `plugins/enrol/coursecompleted` | 2025090300 | v5.0.2 | `b88cc9b5fad5afa202015a0b3a982d5c` |
| `mod_customcert` | `plugins/mod/customcert` | 2024042231 | 4.4.19 | `b789e9075cf2b299daaa054ffa571839` |
| `mod_game` | `plugins/mod/game` | 2026100800 | 2026-10-08 | `3e875d883d39e62ed8f5c3684b27eea9` |
| `mod_hvp` | `plugins/mod/hvp` | 2026110201 | 1.28.5 | `85a781825909e3401650728f2c930072` |
| `qbehaviour_selfassess` | `plugins/question/behaviour/selfassess` | 2025110700 | v1.5 for Moodle 4.4+ | `f06be1a3d1881c579725c303280effbc` |
| `qtype_recordrtc` | `plugins/question/type/recordrtc` | 2025092600 | 2.0 for Moodle 5.0+ | `60a89efeb8507a692f3cccc002b2dc31` |

<!-- addon-set:end -->
