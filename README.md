# creationell Theme

**Version:** 0.7.2

**Requires at least:** 7.1

**Tested up to:** 7.1

**Requires PHP:** 8.3

**Update URI:** https://creationell-dev.github.io/creationell-wp-theme/

Classic WordPress theme of creationell with Bootstrap 5, based on
[Bootscore](https://bootscore.me/) (MIT). PHP templates render the pages; the
block editor and the Bootstrap blocks of creationell work in the content area.
Projects keep their changes in a child theme, so the theme itself can be
updated.

## Requirements

- WordPress 7.1 or later
- PHP 8.3 or later
- Recommended: the plugin CreaBootstrapBlocks for the Bootstrap blocks in the
  content area (see [CreaBootstrapBlocks](#creabootstrapblocks))

## Installation

1. Upload the theme folder `creationell-wp-theme` to `wp-content/themes/`.
2. Upload a child theme next to it. The child theme template
   `creationell-wp-child-theme` ships separately. Copy it and
   keep the folder `creationell-wp-child-theme` in every project; write the
   project name into its `Theme Name` only.
3. Activate the child theme under Appearance > Themes. WordPress then uses this
   theme as the parent theme.

The folder name `creationell-wp-theme` must not change: it is the slug that
child themes and updates refer to. Activating the theme stores no options;
every function starts with its default.

## Child theme

A child theme holds everything that belongs to one project: logos, project
styles, template overrides and the defaults and locks of the theme functions.
Its `style.css` keeps `Template: creationell-wp-theme`, `Update URI: false` and
the header `Bootstrap Lines`, which names the Bootstrap major versions its
project styles support. The README of the child theme template lists what a
child theme may and may not change; the full contract ships with the theme in
`agent-guide/child-theme.md`. `wp creationell-theme child check` checks a child
theme against these rules.

A child theme configures the parent theme through four filters in its
`functions.php`:

- `creationell_wp_theme_modules`: the state of each module, as `default` (the
  site may change it) or `locked` (the site cannot).
- `creationell_wp_theme_settings`: defaults and locks of the theme settings in
  the same form.
- `creationell_wp_theme_capabilities`: what editors may change by default
  (`unlock`, `revoke`, `restricted_admins`, `locked`).
- `creationell_wp_theme_font_catalog`: project fonts for the design page, with
  their `.woff2` files in `assets/fonts/` of the child theme.

```php
add_filter(
	'creationell_wp_theme_modules',
	static function ( mixed $modules ): mixed {
		$modules = is_array( $modules ) ? $modules : array();
		$modules['woocommerce'] = array( 'locked' => 'off' );
		return $modules;
	}
);
```

The logos in `assets/img/logo/` and `screenshot.png` are placeholders. A
child theme replaces the logos with files of the same name in its
`assets/img/logo/` and shows its own `screenshot.png`; `assets/README.md`
names the filters for another logo URL and size.

To override a template, copy it from this theme to the same path in the child
theme, for example `template-parts/header/main-menu.php`, and change the copy.
Prefer a filter or an action of the theme where one exists: a copied template
does not receive later fixes of the original.

## Modules

Optional functions of the theme are modules: blocks, integrations with plugins,
the cookie banner. Every module is `off` until a site or its child theme
switches it on. `wp creationell-theme module list` shows the state of every
module and where it comes from. The order of precedence, lowest first: the
default `off`, the default of the child theme, the state switched in the
backend, the lock of the child theme and the constant
`CREATIONELL_WP_THEME_MODULE_<SLUG>` in `wp-config.php`, for example:

```php
define( 'CREATIONELL_WP_THEME_MODULE_CONTACT_FORM_7', 'active' );
```

`modules/README.md` lists the modules, their states and the folder convention.

The modules `blog` and `post-filter` make up the blog kit: a blog sidebar with
categories and tags (or the filters of the plugin JPKCom Post Filter), reading
time, a link back to the blog page, share links, a richer 404 page and
optional author pages. With the module `blog` off, the blog page, the posts,
the archives and the 404 page look as before. The templates offer the places
for it as hooks whether the module is on or off:
`creationell_wp_theme_entry_header_open`,
`creationell_wp_theme_show_category_badge`,
`creationell_wp_theme_entry_meta_html`,
`creationell_wp_theme_entry_terms_html`,
`creationell_wp_theme_after_entry_terms`,
`creationell_wp_theme_404_after_content`,
`creationell_wp_theme_sidebar_aria_label`,
`creationell_wp_theme_blog_sidebar_force` and
`creationell_wp_theme_meta_author_link`; the helpers of the blog page offer
`creationell_wp_theme_blog_url`, `creationell_wp_theme_reading_time_wpm` and
`creationell_wp_theme_is_blog_view`. `modules/blog/README.md` describes the
settings, template parts and all hooks of the kit, including the calls a child
theme with its own single templates, `sidebar.php` or `404.php` keeps.

## Where to set what

One place per setting; editors change texts and, with the module
`header-footer`, header and footer, administrators the rest.

| What | Where | Who |
|---|---|---|
| Header and footer (layout, blocks, order) | Module `header-footer` active: **Header & Footer** in the admin menu, which opens the parts in the Site Editor; module `off`: the PHP header and footer of the theme, changed only in a child theme | editors and administrators; a child theme can keep them with the administrators |
| Footer text, contact data, social media links | Theme settings > Texts, per language with WPML | editors and administrators; a child theme can keep them with the administrators (`revoke['basic']`) |
| Menus of header and footer | Appearance > Menus (with the module: Header & Footer > Menus) | administrators; editors only with the module active and the menus unlocked by the child theme, and then only these two menus |
| Colors and fonts | Theme settings > Design; never in the Site Editor (its styles have no effect) | administrators; editors when the child theme unlocks the design |
| Modules | Theme settings > Modules | administrators; editors when the child theme unlocks the modules |
| Consent services and cookies | Theme settings > Cookies and services | administrators; editors when the child theme unlocks the consent area (`unlock['consent']`) |

## Updates

The theme updates itself from the update manifest named by its `Update URI`
header, not from wordpress.org. WordPress shows a new version on the updates
screen like any other theme update; the theme checks the package (https,
checksum, requirements, Bootstrap line) before WordPress installs it.
Automatic updates of the theme are locked: an administrator installs every
update by hand, after a backup and a look at the changelog.

`wp creationell-theme update status` shows the installed and the offered
version and why no update is offered. A test site may predefine
`CREATIONELL_WP_THEME_MANIFEST_URL` in `wp-config.php` with another https URL;
administrators then see a notice that the site uses a test manifest.

The theme uses the Bootstrap line 5 (Bootstrap 5). The constant
`CREATIONELL_WP_THEME_BOOTSTRAP_LINE` holds a line for a site; a line that this
theme version does not include keeps line 5, and `wp creationell-theme doctor`
names the reason.

## Translations

The texts of the theme are English, with the text domain
`creationell-wp-theme`. The folder `languages/` holds the template
`creationell-wp-theme.pot` and German translations in two forms of address:
`de_DE` (informal) and `de_DE_formal` (formal). WordPress loads them when the
site language is one of these. Further languages are translated per project
with WPML; `wpml-config.xml` tells WPML which theme data to translate.

Texts of the theme in further languages go through WPML String Translation
(domain `creationell-wp-theme`); texts the consent banner shows come from PHP
as well. From 0.3.0 on, each changelog entry lists under "New or changed
texts" what was added or changed, so these languages can follow.

## Accessibility

The templates aim at WCAG 2.2 level AA: labelled forms, named landmarks and
dialogs, skip links, menu items with a submenu as a link plus a toggle button,
visible focus rings that the sticky header does not hide, colors with a
contrast of at least 4.5:1, and inline icons that assistive technology skips
or names. The design settings refuse color pairs below the required contrast.
In the dark color mode (`data-bs-theme="dark"` on the page or on a part of it)
the focus ring uses the primary color, lightened where needed to reach 3:1 on
the dark page and on its tertiary background; a child theme can set
`$focus-ring-color-dark` in `_project-variables.scss`.

## CreaBootstrapBlocks

The theme loads Bootstrap for the Bootstrap blocks of the plugin
CreaBootstrapBlocks. While the theme is active it defines the constants
`CREA_BOOTSTRAP_BLOCKS_BOOTSTRAP_CSS`, `CREA_BOOTSTRAP_BLOCKS_BOOTSTRAP_JS` and
`CREA_BOOTSTRAP_BLOCKS_BOOTSTRAP_ICONS` as `false`, so the plugin loads no second
Bootstrap. A constant that `wp-config.php` sets to `true` stays, and
administrators see a notice; so does a Bootstrap version of the plugin that
differs from the one of the theme. The theme stylesheet and the Bootstrap bundle
load before the assets of the plugin. The Bootstrap Icons font loads with the
plugin active or when the filter `creationell_wp_theme_load_icon_font` returns
`true`.

### Leaving the theme

After switching to another theme, switch the Bootstrap stylesheet, script and
icons on again in the settings of CreaBootstrapBlocks, unless the new theme
loads Bootstrap itself.

## Import and export of settings

The page *Theme settings > Import/Export* exports the theme settings and the
module states as a JSON file, per language on WPML sites, and imports such a
file after a preview that lists every value with its result. Before every
import and restore the theme backs up the current settings; it keeps the last
five backups, and each one can be restored the same way. A log keeps who
exported, imported, restored or backed up which sections for 90 days, without
values.

- Opening the page needs the capability to view the advanced settings; export,
  import, restore and "Back up now" need `creationell_wp_theme_import_export`.
  Other users see the backups only.
- Sensitive values are never exported. The Bootstrap line, capabilities and
  unlocks are never imported. Every value goes through the same checks as the
  settings pages (type, locks, contrast); rejected values stay as they are and
  the result lists them.
- Switching a module that published contents use needs an explicit
  confirmation in the preview.
- Files have at most 1 MB and end in `.json`; nothing is stored in the media
  library.

### Languages of the file

The texts of a file language can be imported as another language of the site,
for example English texts that were translated into Persian. In the preview,
the fieldset "Languages of the file" has one select per file language, named
with the language name and code (for example "Texts in English (en) of the
file"): choose an active language of the site ("Persian (fa)"), "as in the
file" or "do not import", then "Update preview". With WP-CLI: `wp creationell-theme settings import <file>
--map-lang=en:fa` (comma-separated pairs `source:target`). `--lang` filters by
target language. The mapping wins over the file's own texts of the target
language (those rows are skipped as `language_replaced`). A language that is not
in the file, not active, or used as target twice stops the import with
`lang_map_invalid`; nothing is written. A restore of a backup never maps. The
file format stays v1. Steps: [agent-guide/recipes/import-texts-as-other-language.md](agent-guide/recipes/import-texts-as-other-language.md).

## Command line

The theme adds the WP-CLI command `wp creationell-theme`. The commands below
only read; each one has `--format=json` for scripts.

| Command | Shows |
|---|---|
| `wp creationell-theme doctor` | Health of the theme: version and requirements, update manifest, Bootstrap line, CreaBootstrapBlocks, child theme, consent, WPML; problems as warnings |
| `wp creationell-theme module list` | Every module with its state and the reason |
| `wp creationell-theme module status <slug>` | One module in detail |
| `wp creationell-theme child check [<path>]` | Findings of a child theme against the child theme rules |
| `wp creationell-theme update status` | Installed and offered version, manifest state |
| `wp creationell-theme wpml status` | State of the WPML integration |

`wp creationell-theme consent services add-preset|delete` write the services
of the cookie banner (`list` and `presets` read them); all four need
`--user=<login>` of a person with `creationell_wp_theme_manage_consent`. Details
in `modules/consent/README.md`.

All commands with their options, and which of them write:
`agent-guide/reference/cli.md`.

## For developers

- `AGENTS.md`: entry point for coding agents in a project with this theme; it
  links the guides, the generated reference and the recipes in `agent-guide/`.
- `src/README.md`: the theme core in `src/` (loading, naming, public
  functions such as `creationell_wp_theme_module_state()` and
  `creationell_wp_theme_setting()`).
- `inc/README.md`: the template helpers in `inc/` and their filters.
- `assets/README.md`: stylesheets, scripts, images and vendored libraries.
- `modules/README.md`: the module catalog and the folder convention.
- `src/blog/README.md`, `modules/blog/README.md` and
  `modules/post-filter/README.md`: the blog kit.

Every function, class, method and hook of the theme has a PHPDoc block in
English.

## Files

- `style.css`: theme header; `Version` is the only version source.
- `functions.php`: loads `src/loader.php`, which loads the theme core in `src/`
  and the template helpers in `inc/`.
- `theme.json`: editor settings; the color palette refers to the Bootstrap
  custom properties.
- PHP templates in the theme root, `template-parts/`, `page-templates/` and
  `single-templates/`; block patterns in `patterns/`.
- `assets/css/bootstrap-5/theme.min.css`: compiled stylesheet (Bootstrap 5 and
  the theme styles from `assets/scss/`); `root-vars.min.css`: its root custom
  properties for the editor screens; `build.json`: Bootstrap line, fingerprint
  and component versions of the build.
- `assets/js/theme.js`: theme script; `assets/vendor/`: vendored Bootstrap,
  Bootstrap Icons and further libraries with their licenses.
- `assets/img/logo/`: placeholder logos for the light and the dark color
  scheme; `screenshot.png`: placeholder preview for Appearance > Themes.
- `lib/`: PHP libraries of the stylesheet compiler, in their own namespace.
- `languages/`: translation template and German translations.
- `modules/`: the theme modules.
- `AGENTS.md` and `agent-guide/`: documentation for coding agents; a theme
  update replaces both, so project notes belong in the documentation of the
  project.

## License

GPL-2.0-or-later, see `LICENSE`. Licenses of the included third-party code:
`THIRD-PARTY-NOTICES`.

## Changelog

### 0.7.2

- WP-CLI 3: `wp` no longer prints four warnings on every call, whatever the
  command ("… is registering an argument '--user' that conflicts with a global
  argument of the same name"). The subcommands of
  `wp creationell-theme consent services` listed the global parameter `--user`
  as an option of their own; they now say in their help that they need it.
  Calls with `--user` work as before.
- WP-CLI 3: the help of `wp creationell-theme doctor` and the CLI reference say
  that WP-CLI 3 cuts values longer than 2,048 bytes in the formats `table` and
  `csv`; `--format=json` shows complete values.
- Translations: the `translators:` comments of ten texts with placeholders
  stand where WP-CLI 3 reads them, so translators see them in the template
  again. The language files are built with WP-CLI 3; the translations are
  unchanged.
- Agent docs: `wp plugin` and `wp theme` commands run inside wp-admin as an
  administrator under WP-CLI 3 and can write; the guides read plugins with
  `--context=cli`. A site reached with `--alias=<name>` is not local. Import
  previews cut long values; `--dry-run --format=json` shows complete rows.
- Internal: statements after `WP_CLI::error()` that could never run are gone
  from the WP-CLI commands; no command behaves differently.

#### Notes for the update

- Nothing to do. Sites with WP-CLI 2.x keep working; with WP-CLI 3 the
  warnings about `--user` are gone after the update.

### 0.7.1

- Settings: a boolean whose default is `true` (for example
  `blog_meta_reading_time`, `blog_meta_comments`, `blog_meta_author`,
  `blog_back_link`) can be switched off again. Before, the theme reported
  "saved" in WP-CLI, on the settings pages, in the import and in the
  abilities, but WordPress did not create the row for `false` and the default
  stayed in place.
- Settings: every write is read back. A value the database did not take ends
  as `invalid` with the message "The value could not be saved in the
  database." instead of `saved`; WP-CLI ends with exit code 1.
- Post blocks: `post-list`, `post-accordion` and `post-slider` show the
  selected posts and the children of the parent page also when the block
  markup holds bare IDs (`"postIds":[198,202,197]`, `"parentId":5`), as
  markup written by hand, by an import or by an agent does. Blockstudio
  dropped them, and the block showed the newest posts instead. The editor
  keeps storing options (`{"value":198,"label":"Title"}`).

#### Notes for the update

- A project that set the default of such a boolean to `false` with the filter
  `creationell_wp_theme_settings` only to switch it off can remove that and
  set the value with `wp creationell-theme settings set <key> 0`.
- Lists with bare IDs in their markup show the selected posts after the
  update; check pages that relied on the newest posts being shown instead.

#### New or changed texts

- The value could not be saved in the database.
- The value could not be removed from the database.

### 0.7.0

- New: `AGENTS.md` and `agent-guide/` with guides, a reference generated from
  the source (hooks, templates, modules, settings and WP-CLI commands) and 14
  recipes. A project points its coding agents to
  `wp-content/themes/creationell-wp-theme/AGENTS.md`.
- The filter `creationell_wp_theme_class_main_col` gets the place as a second
  argument in every template: `page`, `single`, `archive`, `index`, `search`,
  `page-sidebar-left`, `page-full-width-image`, `single-sidebar-left` and
  `single-full-width-image`. Callbacks with one parameter keep working.
- Corrections in the documentation: a child theme unlocks five areas for
  editors (`design`, `modules`, `import_export`, `menus`, `consent`) and
  configures the parent theme through four filters; the DocBlock of
  `creationell_wp_theme_module_state()` names the precedence of the module
  states. Comments in the code no longer name internal references.
- Documentation: a child theme overrides the single view of posts with
  `single.php` or a file in `single-templates/`. The parent theme has no
  `single-post.php`, so `wp creationell-theme child check` rejects one in a
  child theme (rule `allowed-paths`); the notes of 0.6.0 and 0.6.1 that name
  it describe what `doctor` scans.
- Documentation of behaviour that was not described before: with the module
  `blog` active and the setting `blog_author_pages` off, every author address
  answers with the 404 page. The term lists of the blog sidebar show only
  terms with published posts and leave out the default category while it is
  the only one. Only `assets/img/logo/logo.svg` and
  `assets/img/logo/logo-theme-dark.svg` of a child theme replace the logos of
  the parent theme. The section `blog` of `wp creationell-theme doctor` names
  every overriding child template with the calls it must keep, without
  reading the file.
- Documentation of the plugin versions: with Contact Form 7 older than 6.0
  the module `contact-form-7` shows as active but changes nothing on the
  forms; with JPKCom Post Filter older than 1.7.2 the module `post-filter`
  shows as active, but the sidebar keeps the term lists. The module
  `related-posts` also needs the module `post-lists`.
- Documentation of the child theme: `Bootstrap Lines` lists a further line
  only once the installed parent theme includes it, and the few Bootstrap
  variables the theme sets after `_project-variables.scss`, mostly for
  accessibility (focus ring, field borders, code color), take no project
  value from that file.
  `wp help creationell-theme child check` names `agent-guide/child-theme.md`
  as the rules it checks.

#### Notes for the update

- Nothing to do; a project may point its coding agents to
  `wp-content/themes/creationell-wp-theme/AGENTS.md`.

### 0.6.1

- WP-CLI: the section `blog` of `wp creationell-theme doctor` names only the
  single templates of the child theme that WordPress uses for posts:
  `single.php`, `single-post.php` and `single-post-*.php`, and as before
  every file in `single-templates/`. Templates of other post types such as
  `single-product.php` no longer get a warning.
- Share links with Shariff: the theme follows the Shariff setting "Disable the
  Shariff buttons on password protected posts" (`disable_on_protected`) and
  the word `hideshariff` in the content (without `/hideshariff`), as Shariff
  does for its own buttons. The post then has no share section.
- Own share links (without Shariff, or with the setting `blog_share` on
  `links`): a password-protected post, also once its password is entered,
  gets no share links. The new filter
  `creationell_wp_theme_share_protected` (`bool $share`, `WP_Post $post`,
  default `false`) shares it again; only `true` counts.

#### Notes for the update

- A site that wants to keep sharing its protected posts with the own links
  sets the filter `creationell_wp_theme_share_protected` to `true`. Otherwise
  there is nothing to do.

### 0.6.0

- Blog kit: the new modules `blog` and `post-filter`, both `off` by default;
  nothing changes until they are switched on. The module `blog` adds a blog
  sidebar with categories and tags (accessible name "Blog sidebar", shown also
  without widgets, below the content or in the offcanvas panel on small
  screens), a link back to the blog page above a single post, a meta line with
  date, reading time, author and comments, the categories and tags below the
  post, share links, a 404 page with a search form, the menu location
  "404 page links" and the latest posts, and optional author pages. Its 20
  settings (group `blog`: 16 design keys of the level advanced, four texts per
  language) are listed in `modules/blog/README.md`; they travel with the
  settings export.
- Blog page and author archive: the new templates `home.php` and `author.php`.
  From 0.6.0 on, `template_include` reports the `home.php` of the parent theme
  on the blog page and `author.php` on every author archive, whatever the
  state of the module `blog`, instead of `index.php` and `archive.php`. While
  the module is off and while a child theme has its own `index.php` without
  `home.php` (or its own `archive.php` without `author.php`), the two files
  include `index.php` or `archive.php`, so the markup stays as before. While
  the module is on and the setting `blog_author_pages` is off, an author
  address is no author archive but the 404 page. The blog page shows the
  title and the excerpt of the posts page, the post loop and, while the site
  has no published post, a note with a search form; when the site has posts
  but the list is empty, for example after a filter that matches nothing, it
  says "No posts match these filters."
  (filter `creationell_wp_theme_blog_home_empty`, part
  `template-parts/blog/home-no-match.php`).
- Reading time: words per minute from the setting `blog_reading_wpm` (100 to
  400, default 200), counted in the text of every block, also in lists,
  captions and the containers of other plugins, and stored in the post meta
  `_creationell_wp_theme_reading_time`. A post behind a password shows none.
- Share links: the buttons of the plugin Shariff while it is active (called
  through `shariff3uu_render()`, attributes from the filter
  `creationell_wp_theme_shariff_atts`), otherwise own links (LinkedIn,
  Facebook, WhatsApp, email and "Copy link" by default; also X, Bluesky and
  Threads) that load nothing from a third party before a click. A draft or
  preview shares nothing, and while Shariff inserts its own buttons the theme
  prints none.
- Author pages (setting `blog_author_pages`, default off): only authors with a
  published post have a page. Any other author address, its feed and its later
  pages answer with the 404 page, before SEO plugins pick their page type and
  without a redirect to the address with the login. While the setting is off,
  every author address gives the 404 page, the byline names the author without
  a link and the sitemap lists no users. New profile fields under
  *Users > Profile*: a profile image from the media library, which replaces
  Gravatar as avatar, a job title and external profiles, in the user meta
  `creationell_wp_theme_author_image`, `creationell_wp_theme_author_job_title`
  and `creationell_wp_theme_author_profiles`. An image the user may not use
  is refused, and the profile screen says so.
- Post filter: the module `post-filter` shows the filters of the plugin
  JPKCom Post Filter 1.7.2 or later in the blog sidebar instead of the
  category and tag lists. It needs the plugin and the module `blog`. While
  the plugin prints its own message for an empty result, the blog page prints
  none.
- Functions: `creationell_wp_theme_blog_url()`,
  `creationell_wp_theme_blog_title()`,
  `creationell_wp_theme_has_blog_posts()`,
  `creationell_wp_theme_blog_reading_time()` and
  `creationell_wp_theme_is_blog_view()` in `src/functions-api.php`, the
  template tags `creationell_wp_theme_entry_meta()` and
  `creationell_wp_theme_entry_terms()`; `creationell_wp_theme_category_badge()`
  takes an optional context. They work whether the module is on or off.
- New filters: `creationell_wp_theme_blog_url`,
  `creationell_wp_theme_reading_time_wpm`,
  `creationell_wp_theme_is_blog_view`,
  `creationell_wp_theme_show_category_badge`,
  `creationell_wp_theme_entry_meta_html`,
  `creationell_wp_theme_entry_terms_html`,
  `creationell_wp_theme_sidebar_aria_label`,
  `creationell_wp_theme_blog_sidebar_force`,
  `creationell_wp_theme_blog_sidebar_terms`,
  `creationell_wp_theme_blog_sidebar_has_filter`,
  `creationell_wp_theme_meta_author_link`,
  `creationell_wp_theme_shariff_atts`,
  `creationell_wp_theme_author_is_public`,
  `creationell_wp_theme_author_image_size` and
  `creationell_wp_theme_blog_home_empty`. New actions:
  `creationell_wp_theme_entry_header_open`,
  `creationell_wp_theme_after_entry_terms` and
  `creationell_wp_theme_404_after_content`. The hooks of the templates and of
  `src/blog/` run whether the module is on or off; those of the sidebar terms,
  the share links and the author pages run while it is active. The contexts
  `home` and `author` go only to the
  new parts in `template-parts/blog/`; the hooks of `home.php` keep the
  context `index` of `index.php`, those of `author.php` the context `archive`
  of `archive.php`.
- WP-CLI: `wp creationell-theme doctor` has the section `blog`. It warns
  about a missing blog page, child templates that win over the module or lack
  its calls, Shariff inserting its own buttons or using a third party, the
  module `post-filter` without a filter bar, authors whose name or address
  shows the login, and author pages that are off while an SEO plugin lists
  authors.
- Child theme template: `blog` starts `off` and `post-filter` `active`; the
  post filter shows once the module `blog` is on and the plugin is active.

#### Notes for the update

- With the module `blog` off, the blog page, the single posts, the category,
  tag and author archives, the sidebar and the 404 page keep the markup of
  0.5.1.
- Switching the module `blog` on with the setting `blog_author_pages` off
  (the default) turns every author address into the 404 page and takes the
  users out of the sitemap. Switch the setting on to keep the author archives.
- Code that reads the template from `template_include` or the global
  `$template` (plugins, Query Monitor) sees the `home.php` of the parent theme
  on the blog page and `author.php` on every author archive, also with the
  module `blog` off and under a child theme with its own `index.php` or
  `archive.php`. In those cases the two files include `index.php` or
  `archive.php`, so the markup stays as before.
- Residual risk: a child theme that turns the support `block-templates` back
  on no longer gets its block template `index` on the blog page, nor `archive`
  or `index` on an author archive, because WordPress only takes a block
  template at least as specific as the PHP template; it needs a block
  template `home` or `author`.
- A child theme with its own `single.php`, `single-post.php`,
  `single-templates/*.php`, `sidebar.php` or `404.php` shows the blog parts
  only with the calls listed under "Blog templates" in the README of the child
  theme template and in `modules/blog/README.md`;
  `wp creationell-theme doctor` names each file that lacks them.
- The five new functions in `src/functions-api.php` are not pluggable: a child
  theme or plugin that declares a function with one of these names stops the
  site with a fatal error. The child theme template declares none.
- The module `post-filter` needs JPKCom Post Filter 1.7.2 or later; with an
  older version it adds nothing.
- Theme 0.5.1 imports files of 0.6.0 but skips the blog settings and the
  switches `module_blog` and `module_post_filter` as `unknown_key`. A file of
  0.5.1 leaves the blog settings as they are.

#### New or changed texts

- Blog sidebar and single post: `Blog sidebar`, `Tags`, `Back to %s`,
  `Back to the blog`, `Share this post`, `%s minute reading time` (plural:
  `%s minutes reading time`), `%s comment` (plural: `%s comments`),
  `%s post` (plural: `%s posts`)
- Share links: `Copy link`, `Link copied`, `The link could not be copied.`,
  `The link could not be shared.`, `Share…`, `Share by email`,
  `Share on %s (opens in a new tab)`
- Blog page and 404 page: `No posts match these filters.`,
  `There are no posts yet.`, `Search the blog`, `Search the website`,
  `Popular sections`, `Latest posts`, `To the blog`, and the menu location
  `404 page links`
- Author pages and profile fields: `Posts by %s`, `Author page`,
  `Profile image`, `Choose profile image`, `Use this image`, `Choose image`,
  `Remove image`, `Job title`, `External profiles`,
  `Shown below the name on the author page, up to 120 characters.`
- `An image from the media library, shown on the author page and as avatar
  instead of Gravatar. Without one the author page shows no image and the
  avatar follows the discussion settings (Gravatar or the default avatar).`
- `One address per line, starting with https:// or http://, up to 10. Shown
  as links on the author page, after the website.`
- `This image cannot be used as profile image: choose an image you uploaded,
  or ask an editor or administrator to set it.`
- Page *Modules*: `Blog`, `Sidebar with categories and tags, reading time,
  back link, share links, a richer 404 page and optional author pages for the
  posts of the site.`, `Post filter`, `Shows the filters of the plugin JPKCom
  Post Filter in the blog sidebar instead of the plain category and tag
  lists.`
- Pages *Design* and *Texts*, labels of the blog settings:
  `Term lists in the blog sidebar`, `Number of posts in the term lists`,
  `Blog sidebar on small screens`, `Category badge above the post title`,
  `Date in the meta line`, `Reading time in the meta line`,
  `Author in the meta line`, `Comments in the meta line`,
  `Words per minute`, `Back link to the blog`, `Terms below a post`,
  `Share links`, `Networks of the own share links`,
  `Latest posts on the 404 page`, `Search form on the 404 page`,
  `Author pages`, `Heading of the categories`, `Heading of the tags`,
  `Text of the back link`, `Heading of the share links`
- Pages *Design* and *Texts*, descriptions of the blog settings:
  `Categories and tags, only one of them, or none.`,
  `Shows how many posts each category and tag has.`,
  `Below the content, or in the offcanvas panel as on other pages.`,
  `Shows the category of a single post above its title.`,
  `Shows the date of a post below its title.`,
  `Shows how many minutes a post takes to read.`,
  `Shows the author of a post below its title.`,
  `Shows the number of comments with a link to them, while comments are open
  or there are some.`, `Reading speed for the reading time, from 100 to 400.`,
  `Shows a link back to the blog page above a single post.`,
  `Categories and tags at the end of a single post, only one of them, or
  none.`, `Automatic uses the plugin Shariff while it is active, otherwise the
  own links of the theme.`, `Names separated by commas, e.g.
  linkedin,email,copy. Available: linkedin, facebook, whatsapp, email, copy,
  x, bluesky and threads.`, `From 0 to 6; 0 shows no posts.`,
  `Shown only while the widget area of the 404 page holds no search.`,
  `Public pages for authors with posts. While this is off, author addresses
  show the 404 page.`, `Empty shows "Categories".`, `Empty shows "Tags".`,
  `Empty shows "Back to {title}". {title} is the title of the blog page.`,
  `Empty shows "Share this post".`

### 0.5.1

- Cookie banner: the cookie table of the preferences dialog keeps its words
  whole. A word-break the site lets the table inherit (for example
  `word-break: break-word` on `body`) split the header "Service", service
  names and cookie names in the middle; below 640 px CookieConsent cut the
  column label "Description" with an ellipsis. The table now sets its own word
  breaking, and on narrow screens the label takes its own width (at least
  10em, at most half the row). Nothing to do after the update.

### 0.5.0

- Cookies and services: the new page *Theme settings > Cookies and services*
  keeps the services of the cookie banner and their cookies in the backend,
  without ACF. It needs the capability `creationell_wp_theme_manage_consent`
  (area `consent`: administrators; editors when the child theme unlocks it) and
  exists while the module `consent` is installed. 11 presets (Matomo, Google
  Analytics 4, Google Tag Manager, YouTube, Vimeo, Google Maps, Meta Pixel,
  LinkedIn Insight Tag, Google reCAPTCHA, WordPress comments, WPML) fill in a
  service from the documents of the provider with their check date; they are
  "not legally reviewed". Purposes, durations and category texts are kept per
  language and fall back to the default language. Cookie names are exact names,
  prefixes or regular expressions of a safe subset; cookies of WordPress, the
  consent banner, the shop and WPML are refused outside the category Necessary.
  A button raises the consent revision. Details in the module README.
- Cookie banner: each category lists its services with provider, purpose and
  privacy policy; the cookie table gets the column "Service". A withdrawal
  deletes the cookies the site sets itself, on request also on the parent
  domain; cookies of other domains are listed, not deleted. The new filters
  `creationell_wp_theme_consent_services` and
  `creationell_wp_theme_consent_service_presets` and the action
  `creationell_wp_theme_consent_services_saved` join the module; cookies of the
  filter `creationell_wp_theme_consent_category_details` may set `service`,
  `first_party` and `domain`. Without backend entries the banner output is the
  same as in 0.4.0.
- Import and export: the new section `consent_services` carries the services
  and their texts per language. The language map (admin select and
  `--map-lang`) also offers languages that only this section has. The preview
  checks the services against the merged list, so it shows what the import
  would refuse. A restore of `consent_services` replaces the services and the
  texts of the backup's languages that are active on the site; the preview
  lists every text it deletes in them, and rejected values stay as they are.
  Texts of other languages stay, except those of a service the restore
  removes: they go in every language, without a row of their own.
- WP-CLI: `wp creationell-theme consent services list|presets|add-preset|delete`;
  `wp creationell-theme doctor` counts the services per category under the key
  `services` of the section `consent` and warns about a list above 64 KB,
  newer presets and child theme cookies a backend cookie replaces.

#### Notes for the update

- A child theme that sets every key of `unlock` to `true` now also opens
  `unlock['consent']`: editors may then change the cookies and services. Set
  `unlock['consent']` to `false` (or use the rights page) to keep the area
  with the administrators.
- Theme 0.4.0 imports files of 0.5.0 but skips the section `consent_services`
  as `section_unknown`; on 0.4.0 `--map-lang` only knows the languages of the
  section `settings`.
- With WPML String Translation active, a site whose WPML language `de` uses the
  locale `de_DE` cannot show the formal address (`de_DE_formal`) through the
  theme: String Translation switches the locale. Set the locale of the WPML
  language `de` to `de_DE_formal` for the formal address. This is a setting of
  the site, not a change of the theme.

#### New or changed texts

- Cookie banner: `Service`, `(opens in a new tab)`,
  `of %s (opens in a new tab)`, `Also sets cookies on domains of the provider;
  the website cannot delete them.`
- Rights page: `Cookies and services`,
  `Consent services and their cookies in the cookie banner.` and the changed
  `Administrators marked here cannot use the areas of the agency (design,
  modules, import and export, menus, cookies and services) unless they are open
  to editors; they never see this page and never switch the Bootstrap line.
  They keep the other rights of an administrator in WordPress; the restriction
  holds firmly only when the child theme locks it.` (adds "cookies and
  services")
- Page *Cookies and services*, labels: `Services`, `Provider`,
  `Cookies`, `Actions`, `Delete`, `Backend`, `Preset`, `Sources:`,
  `Category`, `Purpose`, `Cookie name`, `Kind of name`, `Set on this website`,
  `Also delete on the parent domain`, `Remove this cookie`, `Exact name`,
  `Starts with`, `Regular expression`, `None`, `Operator of this website`,
  `Category texts`, `Choose a category`, `More cookies`, `New cookie %d`,
  `Cookie %1$d: %2$s`, `Cookie %1$d, %2$s`, `%1$s: %2$s`, `Error: %s`,
  `Texts for: %1$s (%2$s)`, `Standard language: %s`,
  `Standard language: no text.`, `%s (already applied)`,
  `Preset %1$s, as of %2$s`, `Preset newer: as of %s.`,
  `Child theme – replaced by %s`, `Child theme – read only`
- Page *Cookies and services*, buttons, links and headings: `Add service`,
  `Edit service: %s`, `Delete service`, `Save service`, `Save texts`,
  `Save category texts`, `Add a preset`, `Add preset`, `About the presets`,
  `Back to the overview`, `Go to the theme modules`,
  `Ask visitors again (raise revision)`
- Page *Cookies and services*, notes:
  `The cookie consent module is off. The entries take effect as soon as it is
  switched on.`
- `The services listed here appear in the cookie settings dialog. Their cookies,
  except those of the category Necessary, are deleted when a visitor withdraws
  the consent.`
- `Visitors who already made a choice are not asked about the changed services
  until the revision is raised.`
- `Information from the provider's documents, as of %s. Not legally reviewed;
  check before going live.`
- `This service comes from a preset in category %s. Cookies in Necessary are
  never deleted.`
- `An empty field uses the text of the child theme or of the theme. The title
  has at most 120 characters, the description at most 2000; the description
  may contain links, bold and italic text and line breaks.`
- `Empty: the operator of this website.`
- `Address of the privacy policy of the provider, starting with https://.`
- `A group with an empty name, purpose and duration is ignored.`
- `At most %d cookies per service.`
- `No services in this category.`
- `Change these fields in the default language.`
- `Create new services in the default language.`
- `Choose an active language to edit the texts.`
- `Choose a language in the admin bar to edit the category texts.`
- `Choose a language in the admin bar to edit the service.`
- `The entered values are no longer available; the stored values are shown.`
- `Delete the service %1$s with %2$d cookie? Its texts in all languages are
  deleted too.` (plural: `Delete the service %1$s with %2$d cookies? Its texts
  in all languages are deleted too.`)
- Page *Cookies and services*, results: `Nothing changed.`, `Deleted: %s.`,
  `Preset added: %s.`, `The category texts are saved.`,
  `The revision is raised: every visitor is asked again.`,
  `Error: this preset is already in the list of services.`,
  `Error: the request is not valid; nothing was changed.`,
  `Error: this service does not exist.`,
  `Error: check the texts of this category.`,
  `Error: the category texts were not saved; check the texts of %s.`,
  `Error: the category texts were not saved; check the marked fields.`,
  `Error: the revision has changed in the meantime; it was not raised again.`,
  `Error: the revision cannot be raised; it is at most 9999.`,
  `Error: the child theme or a constant locks the revision.`,
  `The form arrived incomplete; check the server limit max_input_vars.`,
  `The service was changed in the meantime. Please reload.`,
  `The service was not saved. Check the marked fields.`,
  `You are not allowed to raise the consent revision.`
- Saving, presets and checks: `You are not allowed to change the cookies and
  services.`, `The cookies and services were not saved; correct the marked
  fields.`, `The list of services is too large; it may hold at most %d KB.`,
  `This preset does not exist.`,
  `This preset is already in the list of services.`, `Fill in this field.`,
  `This value is already in use.`, `This consent category does not exist.`,
  `This value has an invalid format.`, `Use at most %d entries.`,
  `Enter an address that starts with http:// or https://.`,
  `Enter the date as YYYY-MM-DD.`, `Choose exact, prefix or regex.`,
  `This cookie belongs to WordPress, the consent banner, the shop or WPML and
  must not be deleted.`
- `Start each alternative with ^ and two letters; use only letters, digits, _,
  -, \., \d, ., [ ], one level of ( ) without a quantifier after it, |, $, and
  per alternative at most one group with |, two ? and one * or +.`
- Import and export: `Category texts: %s`, `on this site`, `parent domain`,
  `Import the default language as well: this service is not on this site.`,
  `The service itself is not imported: %s`
- The texts of the presets (purposes, durations and notes) in
  `src/consent/data/service-presets.php`.

### 0.4.0

- Import of settings with a language map: the texts of a file language can be
  imported as another language of the site (admin select per file language,
  WP-CLI `--map-lang=en:fa`). Mapping, `language_replaced`, the warning
  `lang_mapped:<s>-><t>` (only for pairs whose source differs from the target
  and whose target is imported) and the log field `lang_map` (a JSON object in
  `log --format=json`, also when empty) are described under
  "Languages of the file" above. Format v1 and existing calls are unchanged.
- The preview and the result of an import collapse rows that stay unchanged
  into a "N settings stay unchanged" disclosure; modules are counted apart.
- The updater keeps its manifest cache, the marker of a failed fetch and its
  lock in site transients instead of transients. On multisite the manifest is
  fetched once for the network instead of once per site. A cache entry written
  by 0.3.0 is no longer read and expires within a day.
- Build: setup-php 2.40.0 in all workflows.

#### New or changed texts

- `Languages of the file`
- `Texts in %1$s (%2$s) of the file`
- `Texts in %s of the file` (file language that is not active on the site)
- `%1$s (%2$s)` (context `language name and code`)
- `%1$s (%2$s, as in the file)`
- `%1$s (%2$s, default language)`
- `%s (as in the file)` (language without a name from WPML)
- `do not import`
- `Update preview`
- `Replaced by another language of the file`
- `Replaced by the texts of language %s from the file.`
- `From language %s of the file.`
- `The texts of language %1$s of the file are imported as %2$s.`
- `The language assignment does not fit: a language is not in the file, is not
  active on this site, or gets the texts of two languages of the file.`
- `%d setting stays unchanged` (plural: `%d settings stay unchanged`)
- `%d module stays unchanged` (plural: `%d modules stay unchanged`)
- `unchanged`
- `%s: nothing changes.`

### 0.3.0

- Fonts and languages: the design page warns when a font of the design settings
  does not cover a language of the site, with the scripts or the characters that
  are missing. The check uses the character lists of Unicode CLDR for 14
  languages, among them Arabic, Persian, Russian, Ukrainian, Chinese
  (simplified and traditional) and Japanese; the section `settings` of
  `wp creationell-theme doctor` lists the same gaps. The font catalog knows the
  script `cjk`. Font stacks whose first name would break the font faces and
  unicode ranges that browsers drop as a whole are reported.
- Pages with a search block no longer scroll sideways. WordPress loads a width
  for the search label after the theme stylesheet; the hidden label became as
  wide as the page (2216 px at a 1280 px window). Visually hidden texts now keep
  the Bootstrap rules with `!important` while they have no focus, so focus rules
  of child themes and plugins (`.screen-reader-text:focus`) still show them.
- The "read more" link of the post cards is at least 24 px high (WCAG 2.5.8).
  Under cards without an excerpt it takes a few pixels more height.
- Translations: the texts of the theme can be translated in WPML String
  Translation; see "Translations" above. Right to left was checked in Arabic and
  Persian with all blocks of CreaBootstrapBlocks: use CreaBootstrapBlocks 1.0.3
  or later, it mirrors the left and right spacing of its blocks.

#### New or changed texts

- `The font "%1$s" (%2$s) does not cover %3$s: the script %4$s is missing.`
  (plural: `… the scripts %4$s are missing.`)
- `The font "%1$s" (%2$s) does not cover %3$s: these characters are missing: %4$s`
- `(and %d more)`
- `Latin`, `Latin Extended`, `Vietnamese`, `Cyrillic`, `Arabic`,
  `CJK (Chinese and Japanese)`

### 0.2.2

- Fonts of the child theme load now. A font the child adds to the font
  catalog (filter `creationell_wp_theme_font_catalog`) with files in
  `assets/fonts/` gets its font-face rules, with `font-display: swap` and the
  unicode range of the entry. Before, the stylesheet asked for the font but
  WordPress printed no font-face rule, so browsers showed the system font.
  Nothing to do after the update.

### 0.2.1

- After a theme update the site keeps its own colours, fonts and texts. Before,
  the front end showed the defaults and the scheduled build switched to the
  package stylesheet until the stylesheet was rebuilt by hand. Sites that
  updated to 0.2.0 and still show the default colours need one
  `wp creationell-theme css build` or the button of the admin notice.

### 0.2.0

- Rights in the backend: the new page Theme settings > Rights lets an
  administrator choose per area whether editors may use it (design, modules,
  import and export, menus of header and footer; texts and header and footer
  the other way round) and which administrators are restricted. The values of
  the filter `creationell_wp_theme_capabilities` are defaults now; the new key
  `locked` keeps an entry as the child theme sets it. Import and export never
  carry rights.
- The theme settings menu starts with Texts, then Design, Modules,
  Import/Export and Rights; the empty entry of the main page is gone.
- Dark colour mode (`data-bs-theme="dark"`): outline buttons and field borders
  take colours derived from the primary colour that keep 4.5:1 and 3:1 on the
  dark surfaces.
- Cookie banner: the arrows of the preferences dialog and the locked switch of
  "necessary" reach the contrast for controls; the help text of the imprint page
  names where the privacy policy page comes from.
- Bootstrap carousel: the control icons sit on a dark disc and show the focus
  ring of the theme.
- Search block: the button keeps the Bootstrap size (it took the global button
  styles of WordPress before).
- Widget editor: blocks show the fonts and the look of the front end, also in
  the widgets of the Customizer.
- Categories and latest posts blocks: the list group classes go on single tags;
  category classes, names with parentheses and the class of the post title stay
  whole, and the title is the one stretched link of an item.
- The block editor loads no blocks and no patterns from the WordPress.org
  directories.
- WPML: `wp creationell-theme wpml status` reports when WPML has not loaded the
  configuration of the theme; the editor hint of header and footer tells stored
  and file parts apart.

### 0.1.1

- Right to left: the package ships `theme-rtl.min.css`, which WordPress loads
  for languages written right to left (Arabic, Hebrew, Farsi, ...). While such
  a language is active, the stylesheet of the design settings gets a
  right-to-left copy as well; the new fingerprint makes installed sites build
  their individual stylesheet once. After a right-to-left language is switched
  on, it gets the package stylesheet without the design colours until the
  stylesheet is rebuilt (saving the design settings or
  `wp creationell-theme css build`; `doctor` warns). An editor whose profile
  language is written right to left sees the package stylesheet without the
  design colours in the editor of a left-to-right site.
- Saving the design settings replaces the left-to-right and the right-to-left
  stylesheet as one change: when one of them cannot be written, neither is
  replaced.

### 0.1.0

- First development version: installable theme with the compiled Bootstrap 5
  stylesheet, the Bootstrap bundle and the theme script.
- CreaBootstrapBlocks runs on the Bootstrap of the theme; Bootstrap Icons font,
  child theme stylesheet and editor canvas styles.
- Accessibility: labelled forms, named landmarks and dialogs, menu items with
  submenu as link plus toggle button, visible focus rings, colours with at
  least 4.5:1, a real top button, focus kept clear of the sticky header;
  inline icons from Bootstrap Icons; patterns without external images.
- Hardening: core HTML filters for term and author descriptions stay, links
  in comments are no longer rewritten, no shortcodes in menu titles.
- Stylesheet rebuilt after the update of the CSS parser to 9.5.0: same rules,
  shorter output; the new fingerprint makes installed sites build their
  individual stylesheet once. Child theme SCSS: the parser now accepts
  `@container`, `@layer` and the modern colour syntax; an IE hack such as
  `width: 100px\9` is no longer rejected but compiles to a tab character.
