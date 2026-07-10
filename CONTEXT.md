# Survey Mgmt — Developer Context

## Overview

`survey_mgmt` is a legacy WordPress survey and quiz plugin. It registers a question custom post type, topic and difficulty taxonomies, stores answers and survey attempts in custom tables, renders surveys through the `[survey_mgmt]` shortcode, and records display statistics.

The plugin was written around 2011 for a specific Schatzverlag/ZHAW installation. It is tightly coupled to qTranslate-style multilingual functions and contains optional integration with a separate `teaching_mgmt` system. Treat it as application-specific code rather than a portable modern WordPress plugin.

## Architecture

- **Bootstrap:** `survey_mgmt.php` defines global configuration, includes all modules, starts a PHP session, registers lifecycle hooks, and loads translations.
- **WordPress integration:** `survey_mgmt_hooks.php` registers the post type, taxonomies, shortcode, save/delete handlers, global content/query filters, assets, attachment fields, and cron callback.
- **Survey runtime:** `survey_mgmt_survey.php` manages category selection, question selection, answers, session state, evaluation, and front-end rendering.
- **Question model:** `survey_mgmt_question.php` loads and persists question/answer relationships.
- **Installation/data:** `survey_mgmt_module.php` creates database tables, a survey page, answer types, and bundled seed data.
- **Statistics:** `survey_mgmt_admin_stats.php` provides admin reporting. `survey_mgmt_admin_stats_export.php` is a legacy direct CSV endpoint and is unsafe until replaced.
- **Utilities:** `survey_mgmt_utils.php` contains locale, option/session, URL, cron, and metadata helpers.
- **Taxonomy metadata:** `survey_mgmt_taxonomy_extrafields.php` loads the bundled legacy `taxonomy_extrafields/Tax-meta-class` library, including AJAX attachment operations.
- **Custom post type:** `survey_question`.
- **Taxonomies:** `question_topics` and `difficulty_levels`.
- **Custom tables:** `{prefix}survey_mgmt_answertypes`, `{prefix}survey_mgmt_answers`, `{prefix}survey_mgmt_questionshaveanswers`, `{prefix}survey_mgmt_useranswers`, and `{prefix}survey_mgmt_stats`.
- **AJAX actions:** `at_delete_file`, `at_reorder_images`, and `at_delete_mupload`, registered by the bundled taxonomy-meta library.
- **REST endpoints:** None found.
- **Scheduled event:** `survey_cron`, normally scheduled daily on activation to remove old statistics.
- **External dependencies:** qTranslate-compatible global functions/configuration; optional `teaching_mgmt_*` functions and `{prefix}teaching_mgmt_report_session`; companion `survey_mgmt_catimg` integration through the global `$CategoryImagesII` object.

## Data Flow

1. WordPress loads `survey_mgmt.php`; the plugin initializes global `$survey`, includes components, starts a native PHP session, and updates session-expiry state in `wp_options`.
2. The shortcode constructs `survey_survey`. Public POST fields select topics/levels, submit answers, advance the survey, retry incorrect answers, or request evaluation.
3. Selected question IDs and progress are stored as session-suffixed WordPress options. Submitted answers are written to the custom user-answer table.
4. Questions are WordPress posts. Answer text lives in the custom answers table; relationship rows connect answers to question post IDs and mark correctness.
5. Question rendering reads posts, terms, answer rows, qTranslate values, and optionally companion category images. Display/answer events are recorded in the statistics table.
6. Admin question saves update post meta and custom answer tables. Taxonomy screens update inactive-topic options and legacy taxonomy metadata.
7. If the teaching integration is active, survey session IDs may be copied to its reporting table.

## Review Summary

**Overall score: 24/100.** The plugin is not suitable for an unmodified deployment on current WordPress/PHP without security remediation.

- **Critical findings:** the statistics CSV is publicly accessible; public request values reach concatenated SQL; ordinary plugin deactivation drops core plugin tables and destroys data.
- **High-priority issues:** survey forms lack CSRF protection; `save_post` lacks complete nonce/capability/autosave guards; bundled AJAX mutations lack complete authorization; output escaping is inconsistent; SQL uses hard-coded table names and unprepared values; global hooks affect unrelated queries; native sessions and per-request option writes are costly.
- **Compatibility:** WordPress 6.x/PHP 8.3 compatibility is unverified and should not be assumed. Static review found obsolete qTranslate calls, removed `safe_mode` logic, dynamic-property risks, unchecked array offsets, legacy admin hooks, and error suppression. PHP CLI was unavailable during the audit, so no PHP 8.3 runtime matrix was executed.
- **Technical debt:** high and structural. Request handling, rendering, persistence, integrations, and global state are intertwined. Large seed files and an embedded third-party metadata library substantially increase maintenance cost.

## Known Risks

- **Security:** SQL injection exposure, missing CSRF protection, incomplete AJAX/admin authorization, stored/reflected XSS risk, public data export, and CSV formula injection.
- **Data integrity:** deactivation drops tables; writes span posts, options, custom tables, term data, and external reporting without transactions; schemas lack useful indexes and constraints.
- **Performance:** database writes occur during general plugin loading; wildcard option cleanup and `ORDER BY RAND()` do not scale; assets and query filters are broadly registered.
- **Compatibility:** qTranslate APIs and teaching integration may be absent; hard-coded `wp_` tables break alternate prefixes/multisite; native sessions conflict with caching and some hosting configurations.
- **Maintenance:** global functions/objects, duplicate historical seed files, copied vendor code, inconsistent text domains, no automated tests, and limited separation of concerns.

## Modernization Roadmap

1. **Critical security fixes:** remove the direct export endpoint; validate and prepare every SQL query; add survey nonces; add capability checks to admin/AJAX mutations; escape output by context.
2. **Data integrity:** stop deleting data on deactivation; move deletion to an opt-in uninstall routine; add schema indexes/constraints and versioned migrations; validate IDs against server-side state.
3. **PHP/WordPress compatibility:** replace or isolate qTranslate; remove `safe_mode`, global time-limit changes, suppression operators, and dynamic properties; remove hard-coded table names; declare supported WP/PHP versions only after testing.
4. **Performance:** replace native sessions and session options with a dedicated indexed store or bounded transients; scope hooks/assets; replace `ORDER BY RAND()` and wildcard option cleanup.
5. **Architecture:** introduce namespaced controllers, repositories, renderers, and integration adapters; separate survey state from HTML generation; move seed data to structured, resumable imports.
6. **Coding standards and testing:** adopt WPCS and PHPCompatibilityWP; add unit/integration tests for authorization, survey state, migrations, and multilingual behavior; add CI against supported WordPress/PHP versions.

## Development Notes

- Preserve production data before activation/deactivation testing. The current deactivation hook calls `survey_module::destroy()`.
- Do not expose `survey_mgmt_admin_stats_export.php`; replace it with an authenticated `admin-post.php` action.
- Do not modify table names or answer relationships without a tested migration and rollback plan.
- `survey_mgmt_schatz.php` and the large `survey_mgmt_schatz_v*.php`/`schatz_data/` files contain installation-specific seed content. Confirm which source is authoritative before editing or deleting them.
- Changes to qTranslate encoding affect stored post content, titles, terms, and answer strings. Plan a content migration before replacing the multilingual dependency.
- The taxonomy-meta library is vendored legacy code. Security fixes there may affect media fields and stored `tax_meta_{term_id}` options.
- The teaching integration is optional in some paths but its table is assumed in utility functions. Guard all integration calls and queries explicitly.
- Prefer incremental security patches followed by migrations; a one-step rewrite risks breaking legacy surveys and reporting data.
- Keep this document updated when hooks, tables, dependencies, or migration requirements change.
