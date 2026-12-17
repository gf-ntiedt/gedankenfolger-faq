# Changelog

All notable changes to this project will be documented in this file.

## [14.8.0] - 2026-12-17

### Fixed

- **deps:** Make ws_scss optional and fall back to the precompiled CSS (676cb21)

- **typoscript:** Load the FAQ stylesheet with classic static templates (244de09)


### Miscellaneous

- Remove leftover tsconfig.json of the removed Playwright test setup (0b5df38)


## [14.7.4] - 2026-12-09

### Documentation

- **js:** Clarify per layout behavior of handleFaqHash in its JSDoc (1246ec6)

- Clarify hash deep-linking behavior per layout in README (Refs #11) (bd05cf3)


### Fixed

- **js:** Add missing class dot to the accordion item selector in handleFaqHash (31db158)

- **js:** Return early in handleFaqHash when the item has no component root (258ce6e)

- **js:** Find the hash target of category-grouped items in layout 100 (41930ca)


## [14.7.3] - 2026-10-13

### Fixed

- **license:** Replace outdated GPL v2 text with the current version from gnu.org (971f62a)


## [14.7.2] - 2026-10-13

### Documentation

- **readme:** Document disabling all default stylesheets and add upgrade note for 14.5.2 to 14.7.1 (aa08b2f)


### Fixed

- **typoscript:** Use nested site settings paths in traverse() so the FAQ stylesheet is included (cb5d984)


## [14.7.1] - 2026-10-12

### Added

- **backend:** Show sort field and direction side by side in palettes (4d462eb)


### Documentation

- **labels:** Drop redundant sort direction hint from sort field descriptions (3c32e86)


## [14.7.0] - 2026-10-09

### Added

- **upgrade:** Add wizard replacing translated categories in the category filter (ef72643)


### Documentation

- Add upgrade note for the category filter wizard (bf9f8a6)

- **upgrade:** Add missing @throws to updateNecessary() of both upgrade wizards (7db9d9a)


### Fixed

- **license:** Replace GPLv3 text with GPLv2 to match composer.json (55c6d9a)

- **filter:** Restrict category filter tree to default language categories (fe15896)


### Miscellaneous

- Translate German comments in gitignore to English (0f4e384)


## [14.6.0] - 2026-10-09

### Added

- **faq:** Render category filter field as tree to show the category hierarchy (95400aa)

- **faq:** Add option to include items from child categories in the category filter (1d44d7f)

- **content-block:** Show more of the category tree in the filter field (4b8bf4c)

- **faq:** Add separate sort direction fields for FAQ and category ordering (b7ea3bd)

- **upgrade:** Add wizard that splits legacy sort direction values into separate fields (dcb3d91)

- **upgrade:** Add extension prefix to the sort direction wizard title (15644f6)

- **config:** Add ifEmpty defaults for the sort direction in the TypoScript set (7cb07dd)


### Changed

- **upgrade:** Pass explicit string type to the wizard LIKE parameter (f28b451)


### Documentation

- Document category filter, sorting options and sort direction upgrade note (00b7b41)

- Document the sort direction upgrade wizard and the manual TypoScript migration (ca16cab)

- **labels:** Explain that Sort by fields take a single column name and direction is a separate field (b99d803)

- **upgrade:** Add PHPDoc to the wizard constructor (e157a68)

- **upgrade:** Document the DBAL exception of the wizard update (2e8e0cf)


### Fixed

- **labels:** Correct xliff namespace URN in German labels (8b976e2)

- **typoscript:** Rename filterField to filterByCategoryField so the processor reads it (e1b14fc)


### Miscellaneous

- Ignore local review notes file (29e2928)


## [14.5.2] - 2026-10-02

### Fixed

- **typoscript:** Combine chained conditions into single bracket (f3d73fe)

- **config:** Move static template registration out of ext_tables.php (04c89af)


## [14.5.1] - 2026-09-23

### Fixed

- **di:** Remove dangling Command service resource after Playwright removal (68560d1)


## [14.5.0] - 2026-09-23

### Changed

- **testing:** Remove Playwright E2E test setup and related CLI commands (9663a7b)


## [14.4.1] - 2026-09-10

### Fixed

- **accordion:** Correct arrow indicator and open-state markup for both layouts (a6f48b8)


## [14.4.0] - 2026-07-23

### Fixed

- **typoscript:** Remove partialRootPaths.100 override to unblock sitepackage overrides (6eb4ca3)


## [14.3.0] - 2026-06-23

### Added

- **testing:** Add CLI commands and Playwright tests for content element variants (4fb75b7)


## [14.2.5] - 2026-06-22

### Fixed

- **deps:** Require brotkrueml/schema and wapplersystems/ws-scss (c920ec3)


## [14.2.4] - 2026-05-29

### Documentation

- **readme:** Add changelog and acknowledgements sections, remove misplaced code quality block (6e64500)


## [14.2.2] - 2026-05-22

### Fixed

- **emconf:** Define $_EXTKEY for phpstan compatibility (5e4ccd3)


## [14.2.1] - 2026-05-13

### Miscellaneous

- Fix metadata – author, email, state, deps; add providesPackages (a61cb86)


## [14.2.0] - 2026-05-13

### Added

- RTE parseFunc for FAQ answers and schema, add libs.typoscript (35762c0)


## [14.1.7] - 2026-05-13

### Added

- Update icons, add LICENSE-ICONS, reference in README (a2020c8)


## [14.1.6] - 2026-05-06

### Added

- Add global page.tsconfig for classic (non-SiteSet) installations (6ba240c)


## [14.1.5] - 2026-05-06

### Fixed

- Validate orderBy column against table schema before use in SQL (2749527)


## [14.1.4] - 2026-05-06

### Fixed

- Remove templateRootPaths – template override is via file = in sitepackage (00cdd29)


## [14.1.3] - 2026-05-05

### Documentation

- Fix frontend.html casing in README template override section (2d7ab9c)


## [14.1.2] - 2026-05-05

### Fixed

- Correct templateRootPaths/partialRootPaths for Content Blocks compatibility (3c1ca4b)


## [14.1.1] - 2026-05-05

### Documentation

- Update README for v14.1.1 (3a7d465)


## [14.1.0] - 2026-05-05

### Added

- Allow template and partial overrides via TypoScript constants (b67da10)


## [14.0.1] - 2026-05-05

### Added

- Add classic static template for installations without SiteSets (c178b50)


### Miscellaneous

- Update to version 14.0.1 (dbf5203)


## [14.0.0] - 2026-04-24

### Miscellaneous

- Migrate from v13 to v14 (fix deprecations) (3c1525b)


## [13.6.3] - 2026-01-23

### Added

- **faq:** Add XML namespaces to backend preview (30878cf)


### Miscellaneous

- Update to version 13.6.3 (56f783c)


## [13.6.2] - 2026-01-12

### Fixed

- Wrong IDs (b1da80b)


### Miscellaneous

- Update to version 13.6.2 (1653530)


## [13.6.1] - 2026-01-12

### Fixed

- **faq:** Render header and align accordion markup across layouts (7900c86)


### Miscellaneous

- Update to version 13.6.1 (f2f0a70)


## [13.6.0] - 2025-12-18

### Added

- Implement loading of css and scss setting (b5682f1)

- **tsconfig:** Add page TSconfig to tailor tt_content layout options for the gedankenfolger_faq type (f7635ba)

- **config:** Add basic TYPO3/Appearance tab to tailor layout options (2b2018a)

- **typoscript:** Expose faq root name and update stylesheet includes (0bd44b9)

- **tsconfig:** Add page TSconfig to tailor tt_content layout options for the gedankenfolger_faq type (6450766)

- **settings:** Add readonly faq.rootName default (9fcf4ff)

- **faq:** Add Bootstrap accordion layout and layout-based partials (1fc9e6c)


### Changed

- Replace static rootName with settings definition rootName (594054e)


### Miscellaneous

- Update to version 13.5.2 (52148a7)

- Update to version 13.6.0 (acde8cf)


## [13.5.1] - 2025-12-18

### Changed

- Backend preview (00dea6e)

- Rename standard to default for color modes (40fecd1)


### Miscellaneous

- Update to version 13.5.1 (1443d69)


## [13.5.0] - 2025-12-17

### Added

- **faq:** Add categoryOrderBy for category sorting (c3f6e26)


### Miscellaneous

- Update to version 13.5.0 (f6d3e6a)


## [13.4.0] - 2025-12-17

### Added

- **faq:** Allow configuring initial FAQ item by UID (6542a77)

- **faq-item:** Change categories relation to many-to-many (97b4944)

- **faq:** Add category filter selection to content element (87ce448)

- **faq:** Add translation for category filter selection (22c15b4)

- **faq:** Add category filtering and ordering (c6686c0)

- **faq:** ⚠ **BREAKING** Replace GroupByCategoryProcessor with FaqProcessor (e37a730)
  - **BREAKING CHANGE:** TypoScript using GroupByCategoryProcessor must switch to

FaqProcessor and update processor configuration keys.


### Changed

- **faq:** Render category groups via shared Items section (ea24c69)


### Fixed

- Backend preview and support new openItem option (9eeec6c)


### Miscellaneous

- Update to version 13.3.1 (96b64df)

- Update to version 13.4.0 (5cc72f7)


## [13.3.0] - 2025-12-17

### Added

- **faq:** Allow opening FAQ item by UID and also the first item (d38f122)


### Miscellaneous

- Update to version 13.3.0 (6dc082a)


## [13.2.3] - 2025-12-16

### Added

- Add header_link config and header generation. add correct locallang element title (4ee6930)


### Fixed

- OpenFirst opened all first element from within category - FaqsByCategories.html (1d7c255)


### Miscellaneous

- Update to version 13.2.1 (feaafac)

- Update to version 13.2.2 (3fa35da)

- Update to version 13.2.3 (5e3f742)


## [13.2.0] - 2025-12-15

### Add

- Gitignore (206374a)

- Trademark notice and extension icon (5f7d59f)


### Added

- **faq:** Add SCSS variables and settings for FAQ (aea5e17)

- **faq:** Add settings tab and new fields (ee5092b)

- **data-processing:** Implement category grouping logic (e86fe09)

- **faq:** Add groupByCategory data processing (562246f)

- **faq:** Add new configuration options for FAQs (d89a73b)

- **faq:** Implement openSingleOnly option (bdca597)

- **faq:** Add detailed backend preview template (e575ae5)

- **faq:** Add recursive and orderBy fields to config (23c66c6)

- **GroupByCategoryProcessor:** Add recursive fetching support and enhance ordering configuration (839331c)


### Change

- Icon (0259319)

- First words for readme (091e7f3)


### Changed

- **faq:** Simplify FAQ initialization and handling (db7d506)

- **faq:** Restructure FAQ template for better semantics (af979a0)

- **faq:** Update CSS styles for FAQ section (727947a)

- **faq:** Restructure FAQ rendering logic (ded25ee)

- **faq:** Clean up frontend template code (fa1f708)

- **faq:** Clean up HTML structure in Faqs.html (c3e1012)

- **GroupByCategoryProcessor:** Recursive and orderBy from CE (3090971)


### Documentation

- Update and extend documentation (20e8103)


### Fixed

- **typoscript:** Correct storage folder field in FAQ setup (b63d0e9)


### Miscellaneous

- **license:** Update license to GNU GPL v3 (b7a03c0)

- **version:** Update version to 13.1.0 (7b28e0a)

- **version:** Bump version to 13.1.1 (7a70e3d)

- **version:** Update version to 13.2.0 (81f4653)



