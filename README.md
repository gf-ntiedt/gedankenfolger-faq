<h1>TYPO3 Extension Gedankenfolger FAQ<br/>(gedankenfolger-faq)</h1>
<p>
    Compact FAQ extension using Content Blocks (Record Types + Content Elements), Site Set, SCSS, and vanilla JS.
    Requires TYPO3 14.
</p>
<p>
    First of all many thanks to the hole TYPO3 community, all supporters of TYPO3.
    Especially to <a href="https://typo3.org/" target="_blank">TYPO3-Team</a> and <a href="https://www.gedankenfolger.de/" target="_blank">Gedankenfolger GmbH</a>.
</p>

> **TYPO3 13 support** is maintained on the [`13.x`](../../tree/13.x) branch.

<h3>
    Contents of this file
</h3>
<ol>
    <li>
        <a href="#features">Features</a>
    </li>
    <li>
        <a href="#install">Install</a>
    </li>
    <li>
        <a href="#usage">Usage</a>
    </li>
    <li>
        <a href="#options">Options</a>
    </li>
    <li>
        <a href="#settings">Settings / Constants</a>
    </li>
    <li>
        <a href="#template-overrides">Template Overrides</a>
    </li>
    <li>
        <a href="#changelog">Changelog</a>
    </li>
    <li>
        <a href="#acknowledgements">Acknowledgements</a>
    </li>
    <li>
        <a href="#notes">Notes</a>
    </li>
    <li>
        <a href="#noticetrademark">Notice on Logo / Trademark Use</a>
    </li>
</ol>
<hr/>
<h3 id="features">
    Features:
</h3>
<ol>
    <li>
        FAQ Item record type (question, answer (RTE), categories, color variant)
    </li>
    <li>
        FAQ content element: select items from a storage folder; options for open-first, single-open-only, and grouping by category with optional category headings
    </li>
    <li>
        Accessible accordion markup and deep-linking via configurable URL parameter
    </li>
    <li>
        schema.org FAQPage structured data output via brotkrueml/schema
    </li>
    <li>
        SCSS (BEM) and no jQuery
    </li>
    <li>
        Template and partial overrides from your site package without forking the extension
    </li>
</ol>

<h3 id="install">
    Install
</h3>

<h4>1. Require via Composer</h4>

```bash
composer require gedankenfolger/gedankenfolger-faq
```

Activate the extension in the TYPO3 backend (Extensions module) if not done automatically.

<h4>2a. Include TypoScript via Site Set (recommended)</h4>

Add the set to your site configuration:

```yaml
# config/sites/my-site/config.yaml
sets:
  - gedankenfolger/gedankenfolger-faq
```

<h4>2b. Include TypoScript via Classic Static Template</h4>

For installations without Site Sets, include the static template in your TypoScript template record:

`Web > Template > Edit > Includes > Include Static (from extensions)` → **Gedankenfolger FAQ**

<h4>3. SCSS compilation</h4>

SCSS compilation is optional. The extension ships a pre-compiled stylesheet and works without it.

To apply your own colors and font from the settings, install `ws_scss`, which compiles `Resources/Public/Scss/faq.scss`:

```bash
composer require wapplersystems/ws-scss
```

Without `ws_scss` the pre-compiled CSS with the default values is loaded, even if `faq.scss.default = 1`.
To use the pre-compiled CSS although `ws_scss` is installed, set `faq.scss.default = 0` and `faq.css.default = 1`.
To load no default stylesheet at all (for example because your sitepackage ships its own FAQ styles), set both `faq.scss.default` and `faq.css.default` to `0`.

> **Upgrade note:** `ws_scss` is not installed automatically anymore. If you got it only through this extension, Composer removes it on the next update: your own FAQ colors and font are no longer applied, and any other SCSS on your site that relied on this installation is not compiled anymore. Run `composer require wapplersystems/ws-scss` to keep them.

> **Upgrade note:** the compiled CSS is not written into `Resources/Public/Css/faq.css` anymore, `ws_scss` stores it in `typo3temp/assets/css/`. If you include `faq.css` yourself, you get the default colors.

> **Upgrade note:** installations using the Classic Static Template evaluate the constants `faq.css.default` and `faq.scss.default` again, and they take precedence over the site settings, like all other FAQ constants. In versions 14.5.2 to 14.7.4 these constants were ignored. If you load the FAQ styles yourself or switched them off in the site settings, set both constants to `0`.

> **Upgrade note:** in versions 14.5.2 to 14.7.1 the Site Set included no stylesheet at all because of a faulty condition. Since 14.7.2 these settings take effect again, so the default stylesheet is loaded once more. If you added the FAQ styles yourself in the meantime, set both settings to `0` to avoid loading them twice.

<h3 id="usage">
    Usage
</h3>
<ol>
    <li>
        Create FAQ items under the record type "FAQ Item".
    </li>
    <li>
        Insert the "FAQ" content element, point it to a storage folder with your FAQ items via "Storage folder".
    </li>
    <li>
        Configure behaviour and style via site settings (SiteSet) or the TypoScript constant editor (Classic).
    </li>
</ol>

<h3 id="options">
    Options
</h3>
<ul>
  <li><strong>Open first</strong>: opens the first FAQ initially if none is open yet.</li>
  <li><strong>Open single only</strong>: ensures only one FAQ can be open at a time (per component instance).</li>
  <li><strong>Group by category</strong>: groups items by their assigned sys_category.</li>
  <li><strong>Show category titles</strong>: when grouping is enabled, renders category headings above each group.</li>
  <li><strong>Filter by category</strong>: select categories in a tree to show only FAQ items of those categories. Optionally include their child categories.</li>
  <li><strong>Sort by</strong> / <strong>Category sort by</strong>: a single column name (letters, digits, <code>_</code> and <code>-</code>, no spaces) used to order FAQ items and categories. Unknown columns fall back to <code>sorting</code>.</li>
  <li><strong>Sort direction</strong> / <strong>Category sort direction</strong>: ascending (default) or descending, selected separately from the column name.</li>
</ul>

<h4>Upgrade note</h4>
<p>
  The sort direction is no longer part of the "Sort by" fields. A direction in these fields (for example <code>question DESC</code>) or in TypoScript (for example <code>orderBy = sorting DESC</code>) is not evaluated anymore and falls back to <code>sorting</code> ascending.
  Select the direction in the new sort direction fields instead. To set a direction globally via TypoScript, use <code>orderDirection.ifEmpty = DESC</code> and <code>categoryOrderDirection.ifEmpty = DESC</code>.
</p>
<p>
  <strong>Existing content elements:</strong> the upgrade wizard <code>gedankenfolgerFaqSortDirectionMigration</code> splits stored values like <code>question DESC</code> into the column name and the sort direction field. Run it in the Install Tool (Upgrade Wizard) or on the CLI (path to the TYPO3 binary may differ in your setup) after the database schema update:
</p>

```bash
vendor/bin/typo3 upgrade:list
vendor/bin/typo3 upgrade:run gedankenfolgerFaqSortDirectionMigration
```

<p>
  Notes:
</p>
<ol>
  <li>Only the values stored in the content elements are migrated. A direction set in your own TypoScript (for example <code>orderBy = sorting DESC</code>) is <strong>not</strong> migrated and must be changed manually to <code>orderBy = sorting</code> plus <code>orderDirection.ifEmpty = DESC</code> (and the same for <code>categoryOrderBy</code> / <code>categoryOrderDirection</code>).</li>
  <li>Values without a trailing <code>ASC</code> or <code>DESC</code> are not changed. A value separated by a tab instead of a space is not detected.</li>
  <li>If old values appear later (for example after importing an older database dump), mark the wizard as undone and run it again: <code>vendor/bin/typo3 upgrade:mark:undone gedankenfolgerFaqSortDirectionMigration</code> (or via the Install Tool).</li>
</ol>

<h4>Upgrade note: category filter</h4>
<p>
  The category tree of <strong>Filter by category</strong> lists only categories of the default language (and categories for all languages), the same as the core category fields. Translated categories stored in this field before are not visible in the tree anymore and never matched an FAQ item. Saving the content element after a click in the tree would silently drop them, which turns an empty result into a list of all FAQs.
</p>
<p>
  <strong>Existing content elements:</strong> the upgrade wizard <code>gedankenfolgerFaqFilterCategoryTranslationMigration</code> replaces stored translated categories with their default language category. Translated categories without a default language parent are not changed. Run it after the database schema update:
</p>

```bash
vendor/bin/typo3 upgrade:list
vendor/bin/typo3 upgrade:run gedankenfolgerFaqFilterCategoryTranslationMigration
```

<h4>Behavior and accessibility</h4>
<ul>
  <li>Markup uses native <code>&lt;details&gt;</code>/<code>&lt;summary&gt;</code> for accessible accordion behavior.</li>
  <li>Deep-linking via hash (<code>#faq-{uid}</code>) scrolls to the targeted item. In layout 0 it also opens the item and, when single-open-only is enabled, closes siblings within the same component. In layout 100 the item is only scrolled to, not expanded. When a FAQ is listed in several category groups, the first occurrence is the target.</li>
  <li>JavaScript is lightweight and instance-scoped via data attributes on the wrapper: <code>data-open-first</code>, <code>data-open-single-only</code>, and <code>data-faq-parameter</code>.</li>
</ul>

<h3 id="settings">
    Settings / Constants
</h3>

All settings can be configured via Site Set settings (recommended) or the TypoScript constant editor.

| Constant | Default | Description |
|---|---|---|
| `faq.parameterName` | `faq` | URL parameter name used for deep-linking |
| `faq.schemaEnabled` | `1` | Output schema.org FAQPage markup |
| `faq.css.default` | `1` | Load pre-compiled default CSS |
| `faq.scss.default` | `1` | Load and compile default SCSS if ws_scss is installed, otherwise load the pre-compiled CSS |
| `faq.color.default` | `#ffffff` | Default text color |
| `faq.bgcolor.default` | `#2f3b4a` | Default background color |
| `faq.color.primary` | `#000000` | Primary text color |
| `faq.bgcolor.primary` | `#005bbb` | Primary background color |
| `faq.color.secondary` | `#000000` | Secondary text color |
| `faq.bgcolor.secondary` | `#6c757d` | Secondary background color |
| `faq.color.tertiary` | `#000000` | Tertiary text color |
| `faq.bgcolor.tertiary` | `#b35f00` | Tertiary background color |
| `faq.font.family` | system-ui, … | Font family |

<h3 id="template-overrides">
    Template Overrides
</h3>

Templates and partials can be overridden from your site package without modifying the extension.
Only the files you actually want to change need to be created — all others fall back to the extension defaults.

### Template override

Set `templateRootPaths.100` directly in your sitepackage TypoScript, pointing to a directory that contains your own `frontend.html`. Content Blocks resolves template root paths by descending index, so index `100` is checked before the extension's own index `20` — if your `frontend.html` exists there, it is used; otherwise the extension default applies.

```typoscript
tt_content.gedankenfolger_faq {
    templateRootPaths {
        100 = EXT:my_sitepackage/Resources/Private/Extensions/GedankenfolgerFaq/
    }
}
```

**Available template:**
- `frontend.html` – main content element template

> **Note:** `file = EXT:...` has no effect for Content Blocks v2 content elements — `templateName` and `templateRootPaths` are always set by Content Blocks itself, and `FluidTemplateContentObject` only evaluates `file` when neither is present.

### Partial overrides

Set `partialRootPaths.100` directly in your sitepackage TypoScript. Only the partials you place there will be used; all others fall back to the extension defaults.

```typoscript
tt_content.gedankenfolger_faq {
    partialRootPaths {
        100 = EXT:my_sitepackage/Resources/Private/Extensions/GedankenfolgerFaq/Partials/
    }
}
```

**Available partials:**
- `Frontend/Layout0/Faqs.html`
- `Frontend/Layout0/FaqsByCategories.html`
- `Frontend/Layout100/Faqs.html` _(Bootstrap accordion)_
- `Frontend/Layout100/FaqsByCategories.html` _(Bootstrap accordion)_
- `Frontend/Schema.html`

<h3 id="changelog">
    Changelog
</h3>
<p>
    See <a href="CHANGELOG.md">CHANGELOG.md</a> — generated with <a href="https://git-cliff.org">git-cliff</a> from Conventional Commits.
</p>

<h3 id="acknowledgements">
    Acknowledgements
</h3>
<p>
    This extension builds on the following open source projects:
</p>
<ul>
    <li><a href="https://github.com/FriendsOfTYPO3/content-blocks" target="_blank">TYPO3 Content Blocks</a></li>
    <li><a href="https://github.com/brotkrueml/schema" target="_blank">Schema.org for TYPO3</a></li>
    <li><a href="https://github.com/WapplerSystems/ws_scss" target="_blank">SASS Compiler for TYPO3</a></li>
</ul>

<h3 id="notes">
    Notes
</h3>

<h4>⚠️ Required sitepackage configuration</h4>

<h5>Disable e-mail spam protection</h5>
<p>
The sitepackage must set <code>config.spamProtectEmailAddresses = 0</code>.<br/>
Without this setting, e-mail links in the FAQ schema (JSON-LD) appear as obfuscated
<code>href="#"</code> and are worthless for search engines.<br/>
This setting affects the entire site.
</p>

<h3 id="noticetrademark">
    Notice on Logo / Trademark Use
</h3>
<p>
The logo used in this extension is protected by copyright and, where applicable, trademark law and remains the exclusive property of Gedankenfolger GmbH.

Use of the logo is only permitted in the form provided here. Any changes, modifications, or adaptations of the logo, as well as its use in other projects, applications, or contexts, require the prior written consent of Gedankenfolger GmbH.

In forks, derivatives, or further developments of this extension, the logo may only be used if explicit consent has been granted by Gedankenfolger GmbH. Otherwise, the logo must be removed or replaced with an own, non-protected logo.

All other logos and icons bundled with this extension are either subject to the TYPO3 licensing terms (The MIT License (MIT), see https://typo3.org) or are in the public domain.
</p>
<p>
For full license terms covering all graphic assets, see <a href="LICENSE-ICONS">LICENSE-ICONS</a>.
</p>
