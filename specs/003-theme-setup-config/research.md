# Research: Phase 2 – Theme Setup & Configuration

**Branch**: `003-theme-setup-config` | **Date**: 2026-03-30

All decisions below are settled. No NEEDS CLARIFICATION items remain from the spec or clarification session.

---

## Decision 1: Google Fonts API Version and URL Format

**Decision**: Use Google Fonts API v2 (`css2`) with a single combined URL for both Playfair Display and Montserrat, with `display=swap`.

**Exact URL format**:
```
https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap
```

**Rationale**: API v2 (`css2`) is the current Google Fonts standard and supports the `wght` axis for variable-weight requests. A single URL combining both families minimises HTTP requests. The `display=swap` parameter sets `font-display: swap` which prevents invisible text during font load — strongly recommended for business sites where text content must be immediately readable. API v1 (`css`) used `400,600,700` syntax and required separate URLs per family; it is still functional but not recommended for new work.

**Alternatives considered**:
- Two separate v1 `css` requests — rejected: extra HTTP request; deprecated query syntax.
- Self-hosted fonts — rejected: out of scope for Phase 2; would require font files in `assets/` which don't exist yet.

---

## Decision 2: Preconnect Output Mechanism

**Decision**: Use `add_action( 'wp_head', 'egyptian_limestones_preconnect_fonts', 1 )` at priority `1` to output two `<link rel="preconnect">` tags before the Google Fonts stylesheet.

**Exact output** (two tags):
```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
```

**Rationale**: Priority `1` (lower number = earlier execution) ensures preconnect hints appear in `<head>` before WordPress's own stylesheet `<link>` tags (which fire at default priority `10`). This is required for the browser to establish the connection before the font request arrives. The `crossorigin` attribute on `fonts.gstatic.com` is mandatory — font files are served from a different origin than the stylesheet, and the preconnect must match the CORS mode of the actual font fetch.

**Alternatives considered**:
- `wp_enqueue_style()` with a custom preconnect handle — rejected: `wp_enqueue_style()` outputs `<link rel="stylesheet">`, not `<link rel="preconnect">`. Preconnect hints cannot be expressed via the standard enqueue API.
- `wp_add_inline_style()` — rejected: attaches to an existing stylesheet handle; cannot produce a standalone `<link>` tag in `<head>`.
- `wp_resource_hints` filter — valid alternative but more complex; `wp_head` action is simpler, more transparent, and widely used in core themes.

---

## Decision 3: Script `defer` Attribute via WordPress 6.0

**Decision**: Use the WordPress 6.0 `$args` array parameter in `wp_enqueue_script()` to add the `defer` strategy.

**Exact call pattern**:
```php
wp_enqueue_script(
    'egyptian-limestones-script',
    get_template_directory_uri() . '/assets/js/main.js',
    array(),
    EGYPTIAN_LIMESTONES_VERSION,
    array(
        'strategy'  => 'defer',
        'in_footer' => true,
    )
);
```

**Rationale**: WordPress 6.0 added native support for `defer` and `async` strategies via the `$args` array as the fifth parameter of `wp_enqueue_script()`. This is the official, forward-compatible method. WordPress outputs `<script defer src="...">` automatically; the theme does not need to filter the tag string.

**Alternatives considered**:
- `wp_script_add_data( 'handle', 'defer', true )` — works in older WordPress but is an unofficial use of the `data` store; using the native `$args` array is cleaner on WP 6.0+.
- `script_loader_tag` filter to add `defer` string — rejected: fragile string manipulation; replaced by the native strategy API on WP 6.0+.

---

## Decision 4: Breadcrumb Structured Data Format

**Decision**: Output JSON-LD in a `<script type="application/ld+json">` block alongside the visible HTML breadcrumb navigation, within the same `egyptian_limestones_breadcrumbs()` function.

**Output structure** (per function call):
```html
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="breadcrumbs__item">
            <a class="breadcrumbs__link" href="[HOME_URL]">Home</a>
        </li>
        <!-- ... intermediate items ... -->
        <li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
            [Current Page Title]
        </li>
    </ol>
</nav>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "[HOME_URL]" },
    { "@type": "ListItem", "position": N, "name": "[Current Title]" }
  ]
}
</script>
```

**Rationale**: JSON-LD is Google's preferred structured data format (documented in Google Search Central). It is decoupled from the visible HTML, making it easier to maintain. The last breadcrumb item in JSON-LD omits the `item` property (URL) per schema.org specification for the current page. Both Microdata and JSON-LD satisfy schema.org/BreadcrumbList — JSON-LD is chosen for maintainability.

**HTML structure decision**: Use BEM class naming (`breadcrumbs`, `breadcrumbs__list`, `breadcrumbs__item`, `breadcrumbs__link`) consistent with PLAN.md BEM convention for CSS.

**Alternatives considered**:
- Microdata inline attributes (`itemprop`, `itemscope`) — valid but tightly couples structured data to HTML; harder to maintain; rejected.
- JSON-LD only (no visible HTML) — rejected: breadcrumbs must be visible to users, not just search engines.

---

## Decision 5: Customizer Transport Mode

**Decision**: Use `'refresh'` transport for all 8 customizer settings. `'postMessage'` transport is deferred to a future phase.

**Rationale**: `'refresh'` transport reloads the customizer preview pane when a setting changes. This requires zero JavaScript beyond what WordPress provides. `'postMessage'` transport enables live real-time preview without a reload but requires a dedicated JavaScript file that mirrors each setting change in the preview — this is significant additional scope. Since Phase 2 templates do not yet exist to preview, `'refresh'` is the correct choice now. `'postMessage'` can be added in Phase 3+ once templates exist.

**Alternatives considered**:
- `'postMessage'` for all settings now — rejected: requires JavaScript that manipulates Phase 3 DOM elements that don't exist yet; premature.
- Mixed transports (postMessage for text, refresh for URL) — rejected: inconsistent behaviour adds cognitive overhead for no current benefit.

---

## Decision 6: Sanitization Callbacks

**Decision**: Use the following sanitization callbacks for customizer settings:

| Field Type | Callback | Reason |
|---|---|---|
| Plain text fields (6 fields) | `sanitize_text_field` | Strips HTML tags, removes extra whitespace, encodes special characters; ideal for single-line text |
| URL field (`hero_button_url`) | `esc_url_raw` | Sanitizes URL for database storage (not for output); rejects malformed URLs; safe for `get_permalink()`-style retrieval |
| Email field (`contact_email`) | `sanitize_email` | Strips invalid email characters while preserving valid address format |

**Rationale**: These are the WordPress VIP-recommended sanitization callbacks for each data type. `sanitize_text_field` is appropriate for all single-line text inputs where HTML is undesirable. `esc_url_raw` is distinct from `esc_url()` — the raw variant is for storage, while `esc_url()` is for output (applied at template render time). `sanitize_email` is purpose-built for email validation.

**Alternatives considered**:
- `wp_kses_post()` for text fields — overkill for plain text; would allow some HTML tags; rejected.
- `esc_url()` for the URL setting — incorrect: `esc_url()` is for output, not storage; `esc_url_raw()` is the correct storage sanitizer.

---

## Decision 7: SVG Icon Implementation

**Decision**: Implement `egyptian_limestones_get_svg_icon( $icon_name )` using a PHP `switch` statement with hardcoded SVG strings. Validate `$icon_name` against the whitelist; return `''` for unknown names. No filesystem reads per call.

**Icon set** (7 icons defined in Phase 2):
- `menu` — hamburger / three-line menu icon
- `close` — × close / dismiss icon
- `search` — magnifying glass icon
- `arrow-right` — right-pointing arrow / chevron
- `phone` — telephone handset icon
- `email` — envelope icon
- `location` — map pin / location marker icon

**Security model**: `$icon_name` is validated by the `switch` — any value not matching a case falls to `default: return ''`. The SVG strings themselves are hardcoded developer-authored markup, not user input, so no `wp_kses()` filtering is required on the return value. This is consistent with how WordPress core outputs its own SVG icons in the admin.

**Rationale**: Hardcoded strings avoid filesystem I/O on every call. The `switch` whitelist is the security gate — it prevents any attacker-controlled string from affecting the output path. SVG files loaded from disk would require additional escaping and file-existence checks; hardcoded strings are simpler and faster for a small fixed set.

**Alternatives considered**:
- Load SVG from `assets/images/` files — rejected: requires filesystem reads; files don't exist in Phase 2; adds error handling complexity.
- Use a sprite sheet — rejected: requires asset pipeline not established until Phase 3.
- `wp_kses()` filtering on output — unnecessary (markup is developer-authored, not user-supplied); adds overhead; rejected.

---

## Decision 8: Helper Function String Translation

**Decision**: All user-visible string literals in `inc/helpers.php` MUST be wrapped in `__()` or `esc_html__()` with text domain `'egyptian-limestones'`.

**Strings requiring translation wrappers**:
- `'Posted on'` (posted_on)
- `'by'` (posted_by)
- `'Categories:'` (entry_footer)
- `'Tags:'` (entry_footer)
- `'Home'` (breadcrumbs)
- `'Search Results'` (breadcrumbs)
- `'Breadcrumb'` (breadcrumbs `aria-label`)

**Machine-readable values NOT wrapped** (not translated):
- `datetime` attribute values (ISO 8601 format)
- URLs / hrefs
- Schema.org type strings

**Rationale**: The PLAN.md immutable constraint states "All text must be translation-ready with `__()` or `esc_html__()`". Helper output labels are presented to site visitors and must be localizable. Machine-readable values (dates, URLs, schema strings) are not displayed as prose and must not be translated.
