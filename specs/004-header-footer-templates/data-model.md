# Data Model: Phase 3 – Header & Footer Templates

**Branch**: `004-header-footer-templates` | **Date**: 2026-03-30

---

## Entities

### 1. Header Template (`header.php`)

**Represents**: The WordPress template partial loaded by `get_header()` in every page template. Opens the HTML document and renders the site header. Once loaded, all WordPress hooks (`wp_head`, `wp_body_open`) fire in sequence.

**Structural sections and their output contracts**:

| Section | HTML Element | Class / ID | Content Source |
|---|---|---|---|
| Document opener | `<!DOCTYPE html>` + `<html>` + `<head>` | `language_attributes()` | WordPress core |
| Document head | `<head>` | — | `wp_head()` hook; static meta tags |
| Body opener | `<body>` | `body_class()` | WordPress core |
| WordPress body hook | — | — | `wp_body_open()` |
| Skip link | `<a>` | `.skip-link` | Static translated text; `href="#main-content"` |
| Site header wrapper | `<header>` | `.site-header` | Contains all header sub-sections |
| Top bar | `<div>` | `.header-top-bar` | Customizer values + static social placeholders |
| Main header row | `<div>` | `.header-main` | Site branding + primary nav + mobile toggle |
| Site branding | `<div>` | `.site-branding` | Custom logo OR site title + tagline |
| Primary navigation | `<nav>` | `.main-navigation` | `wp_nav_menu()` — `primary` location |
| Mobile toggle | `<button>` | `.menu-toggle` | Three `<span>` bars + screen-reader text |
| Mobile nav container | `<div>` | `.mobile-nav-container` / `#mobile-navigation` | `wp_nav_menu()` — `mobile` location |

**Hook dependencies** (must fire before any template output):
- `wp_head()` — inside `<head>`; outputs enqueued styles, scripts meta (from Phase 2)
- `wp_body_open()` — immediately after `<body>`; fires plugins/theme integrations

---

### 2. Footer Template (`footer.php`)

**Represents**: The WordPress template partial loaded by `get_footer()` in every page template. Renders the site footer and closes the HTML document.

**Structural sections and their output contracts**:

| Section | HTML Element | Class / ID | Content Source |
|---|---|---|---|
| Site footer wrapper | `<footer>` | `.site-footer` | Contains all footer sub-sections |
| Widgets area | `<div>` | `.footer-widgets` | Four `.footer-col` children |
| Footer col 1 | `<div>` | `.footer-col` | Custom logo / site title + static description |
| Footer col 2 | `<div>` | `.footer-col` | `wp_nav_menu()` — `footer` location |
| Footer col 3 | `<div>` | `.footer-col` | Hardcoded product category links (4 items) |
| Footer col 4 | `<div>` | `.footer-col` | Customizer: phone, email, address + SVG icons |
| Footer bottom | `<div>` | `.footer-bottom` | Copyright paragraph + footer menu nav |
| Back to top | `<a>` | `.back-to-top` | `href="#main-content"` + `arrow-right` SVG icon |
| WordPress footer hook | — | — | `wp_footer()` |
| Document closer | `</body></html>` | — | Static |

---

### 3. Customizer Value (Theme Mod, read-only in this phase)

**Represents**: A runtime-configurable key-value pair stored in the WordPress options table, registered in Phase 2 (`inc/customizer.php`). These templates only read values via `get_theme_mod()`.

| Setting Key | Default Value | Retrieved In | Conditional? |
|---|---|---|---|
| `contact_phone` | `''` | `header.php` top bar + `footer.php` col 4 | Yes — omit element when empty |
| `contact_email` | `'info@egyptianlimestones.com'` | `header.php` top bar + `footer.php` col 4 | Yes — omit element when empty |
| `contact_address` | `''` | `footer.php` col 4 | Yes — omit element when empty |
| `footer_text` | `''` | `footer.php` bottom bar | Yes — use default copyright when empty |

**Retrieval pattern**:
```php
$phone = get_theme_mod( 'contact_phone', '' );
if ( $phone ) {
    echo '<a href="' . esc_url( 'tel:' . $phone ) . '">' . esc_html( $phone ) . '</a>';
}
```

---

### 4. Navigation Menu Location (read-only in this phase)

**Represents**: A named slot registered in Phase 2 (`inc/setup.php`) via `register_nav_menus()`. Templates call `wp_nav_menu()` against these locations to output menus assigned by the admin.

| Slug | Used In | `fallback_cb` | Container | `menu_class` |
|---|---|---|---|---|
| `primary` | `header.php` `.main-navigation` | `false` | `'div'` / `.nav-menu-wrapper` | `'nav-menu'` |
| `mobile` | `header.php` `.mobile-nav-container` | `false` | `false` | `'mobile-menu'` |
| `footer` | `footer.php` col 2 + `.footer-bottom` | `false` | `false` | `'footer-nav-list'` |

**Behavior when no menu is assigned**: `fallback_cb => false` causes `wp_nav_menu()` to return nothing — no markup is output.

---

### 5. SVG Icon (read-only in this phase)

**Represents**: A decorative inline SVG returned by `egyptian_limestones_get_svg_icon( $name )` (registered in Phase 2, `inc/helpers.php`). Templates call the function and echo the returned string.

| Icon Name | Used In | Usage Context |
|---|---|---|
| `phone` | `header.php` top bar; `footer.php` col 4 | Before phone number text |
| `email` | `header.php` top bar; `footer.php` col 4 | Before email address text |
| `location` | `footer.php` col 4 | Before address text |
| `arrow-right` | `footer.php` `.back-to-top` | Up-arrow (rotated via CSS in assets phase) |

**Output pattern**:
```php
echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
```
The `phpcs:ignore` is required because the function returns developer-authored SVG markup, not user input. This mirrors the pattern established in Phase 2 `inc/helpers.php`.

---

### 6. HTML Document Boundary Contract

**Represents**: The implicit contract between `header.php` and `footer.php` — together they wrap every page in a complete, valid HTML5 document.

| Opened in | Closed in | Element |
|---|---|---|
| `header.php` | `footer.php` | `<html>` |
| `header.php` | `footer.php` | `<body>` |
| `header.php` (implicit via hook) | `footer.php` (implicit via hook) | Enqueued styles/scripts (`wp_head` → `wp_footer`) |

**Constraint**: No PHP template may call `wp_head()` or `wp_footer()` — only `header.php` and `footer.php` respectively. Any template that outputs `<body>` or `</body>` bypasses this contract and violates the theme structure.

---

### 7. Static Hardcoded Links (footer col 3 – Products)

**Represents**: Four unchanging product category anchor elements in footer column 3. These are not driven by any Customizer setting or menu location in this phase.

| Label | Placeholder `href` |
|---|---|
| Limestone Tiles | `home_url('/')` (placeholder) |
| Limestone Paving | `home_url('/')` (placeholder) |
| Limestone Blocks | `home_url('/')` (placeholder) |
| Limestone Slabs | `home_url('/')` (placeholder) |

**Note**: URLs are placeholders pointing to the home URL because product category archive URLs depend on the CPT and taxonomy registered in Phase 4. They will be updated in that phase.

---

### 8. Social Placeholder Links (header top bar)

**Represents**: Three static social media anchor elements in `.header-top-bar`. They are visual placeholders only — no Customizer setting backs them in this phase.

| Platform | `aria-label` | `href` |
|---|---|---|
| Facebook | `'Facebook'` (translated) | `'#'` |
| Instagram | `'Instagram'` (translated) | `'#'` |
| LinkedIn | `'LinkedIn'` (translated) | `'#'` |
