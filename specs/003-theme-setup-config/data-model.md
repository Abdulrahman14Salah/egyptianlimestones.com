# Data Model: Phase 2 – Theme Setup & Configuration

**Branch**: `003-theme-setup-config` | **Date**: 2026-03-30

---

## Entities

### 1. Theme Setup State

**Represents**: The WordPress capability and UI configuration loaded by `inc/setup.php` during the `after_setup_theme` action. Once registered, these values persist for the lifetime of every WordPress request.

**Theme Supports** (declared via `add_theme_support()`):

| Capability | Arguments | Effect |
|---|---|---|
| `title-tag` | none | WordPress outputs `<title>` element; theme must not hard-code it |
| `post-thumbnails` | none | "Featured Image" meta box appears in post/page editor |
| `html5` | `['search-form','comment-form','comment-list','gallery','caption','style','script']` | WordPress outputs these elements as HTML5 |
| `custom-logo` | `['height'=>80,'width'=>250,'flex-height'=>true,'flex-width'=>true]` | Logo upload field in Customize › Site Identity; max display 250×80px |
| `automatic-feed-links` | none | RSS feed `<link>` tags added to `<head>` automatically |
| `customize-selective-refresh-widgets` | none | Widgets support live refresh in the customizer |

**Navigation Menu Locations** (registered via `register_nav_menus()`):

| Slug | Label | Usage |
|---|---|---|
| `primary` | `Primary Menu` | Main site navigation (header) |
| `footer` | `Footer Menu` | Footer links |
| `mobile` | `Mobile Menu` | Off-canvas / hamburger navigation |

**Custom Image Sizes** (registered via `add_image_size()`):

| Name | Width | Height | Hard Crop | Usage |
|---|---|---|---|---|
| `product-thumbnail` | 400 | 300 | `true` | Product listing cards |
| `product-large` | 800 | 600 | `true` | Single product image |
| `hero-image` | 1920 | 800 | `true` | Full-width hero banners |

**Content Width**: `$content_width = 1200` — global variable WordPress uses to constrain embedded media.

**Relationships**: All registrations depend on the `after_setup_theme` action having fired. `EGYPTIAN_LIMESTONES_DIR` constant (Phase 1) is not used by `setup.php` directly; `setup.php` uses only WordPress core functions.

---

### 2. Enqueued Asset

**Represents**: A stylesheet or script entry registered with WordPress's dependency queue via `inc/enqueue.php`. WordPress outputs the corresponding HTML tag (`<link>` or `<script>`) on the front end.

| Handle | Type | Source | Dependencies | Version | Load Position |
|---|---|---|---|---|---|
| `egyptian-limestones-fonts` | Stylesheet | Google Fonts API v2 URL | none | `false` (external; no version pinned) | `<head>` |
| `egyptian-limestones-main` | Stylesheet | `assets/css/main.css` | `['egyptian-limestones-fonts']` | `EGYPTIAN_LIMESTONES_VERSION` | `<head>` |
| `egyptian-limestones-responsive` | Stylesheet | `assets/css/responsive.css` | `['egyptian-limestones-main']` | `EGYPTIAN_LIMESTONES_VERSION` | `<head>` |
| `egyptian-limestones-script` | Script | `assets/js/main.js` | `[]` (no deps) | `EGYPTIAN_LIMESTONES_VERSION` | Footer, `defer` |

**Google Fonts URL**:
```
https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap
```

**Preconnect Tags** (output via `wp_head` at priority 1, before the fonts `<link>`):
```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
```

**Constraints**:
- `assets/css/main.css` and `assets/css/responsive.css` do not physically exist in Phase 2. WordPress will enqueue the handle, but the browser will receive a 404 for those URLs. No PHP error occurs.
- `assets/js/main.js` does not physically exist in Phase 2. Same behaviour as CSS files above.
- Version `false` on Google Fonts handle prevents WordPress from appending a `?ver=` query string to the external URL.

---

### 3. Theme Modification (Theme Mod)

**Represents**: Eight administrator-configurable key-value pairs stored in the WordPress options table under the active theme's settings. Set via the Customizer; retrieved in templates with `get_theme_mod( $key, $default )`.

| Setting Key | Default Value | Input Type | Sanitization Callback | Usage |
|---|---|---|---|---|
| `hero_title` | `Premium Egyptian Limestone` | `text` | `sanitize_text_field` | Hero section headline |
| `hero_subtitle` | `Direct from the Quarries of Egypt` | `text` | `sanitize_text_field` | Hero section subheadline |
| `hero_button_text` | `View Products` | `text` | `sanitize_text_field` | CTA button label |
| `hero_button_url` | *(empty string)* | `url` | `esc_url_raw` | CTA button href |
| `contact_phone` | *(empty string)* | `text` | `sanitize_text_field` | Phone number display |
| `contact_email` | `info@egyptianlimestones.com` | `email` | `sanitize_email` | Contact email display |
| `contact_address` | *(empty string)* | `text` | `sanitize_text_field` | Business address display |
| `footer_text` | *(empty string)* | `text` | `sanitize_text_field` | Footer copyright text |

**Customizer Section**: ID = `egyptian_limestones_options`, Title = `Theme Options`, registered under `customize_register` hook.

**State Transitions**:
- *Unsaved*: Browser preview shows live values via `'refresh'` transport (full page reload in preview pane).
- *Published*: Values committed to `wp_options`; `get_theme_mod()` returns them on all subsequent requests.
- *Reset*: Clicking "Reset" in Customize reverts to defaults shown in the table above.

**Retrieval pattern** (used in Phase 3+ templates):
```php
$hero_title = get_theme_mod( 'hero_title', __( 'Premium Egyptian Limestone', 'egyptian-limestones' ) );
echo esc_html( $hero_title );
```

---

### 4. SVG Icon Registry

**Represents**: The hardcoded mapping from a validated icon name to its SVG markup string, implemented as a `switch` statement inside `egyptian_limestones_get_svg_icon()`.

| Icon Name | Description | Used In |
|---|---|---|
| `menu` | Three horizontal lines (hamburger) | Mobile navigation toggle |
| `close` | × symbol (dismiss / close) | Mobile menu close button |
| `search` | Magnifying glass | Search toggle in header |
| `arrow-right` | Right-pointing chevron/arrow | CTA buttons, links |
| `phone` | Telephone handset | Contact section, footer |
| `email` | Envelope | Contact section, footer |
| `location` | Map pin / location marker | Contact section, footer |

**Function signature**:
```
egyptian_limestones_get_svg_icon( string $icon_name ) : string
```

**Validation rules**:
- `$icon_name` MUST match one of the 7 registered names above (exact string match).
- Any unrecognised `$icon_name` returns `''` (empty string) with no PHP error.
- The function MUST return markup, not echo it.
- All SVG markup is hardcoded developer-authored strings — no user input flows into the output.

**SVG markup standard** (all icons follow this structure):
```html
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <!-- icon-specific path/shape elements -->
</svg>
```
- `aria-hidden="true"` and `focusable="false"` prevent screen readers and keyboard from interacting with decorative icons.
- When an icon is used in a functional context (e.g., a button with no text), the calling template is responsible for adding an `aria-label` to the parent element — this is not the icon function's responsibility.

---

### 5. Breadcrumb Item

**Represents**: A single step in the navigation trail output by `egyptian_limestones_breadcrumbs()`. Multiple Breadcrumb Items form the full trail.

| Attribute | Type | Rules |
|---|---|---|
| `label` | string | Display text; escaped with `esc_html()`; translation-wrapped for static strings |
| `url` | string\|null | Absolute URL or `null` for current page; escaped with `esc_url()` when output |
| `position` | int | 1-based sequential index; used in JSON-LD `ListItem.position` |
| `is_current` | bool | `true` for the last item; rendered as plain text, not a link; has `aria-current="page"` |

**Trail rules by page context** (per Clarification Session 2026-03-30):

| Context | Trail |
|---|---|
| Homepage | `Home` (1 item, no link needed — is_current=true) |
| Single post, has category | `Home` › `[Primary Category]` › `[Post Title]` |
| Single post, no category | `Home` › `[Post Title]` |
| Page, no parent | `Home` › `[Page Title]` |
| Page, has parent | `Home` › `[Parent Page Title]` › `[Page Title]` |
| Category archive | `Home` › `[Category Name]` |
| Tag archive | `Home` › `[Tag Name]` |
| Date archive | `Home` › `[Formatted Date Range]` |
| Search results | `Home` › `Search Results` |

**Constraints**:
- All items except the last are output as `<a>` elements with `href` linking to the item URL.
- The last item is output as plain text (no `<a>` tag) with `aria-current="page"`.
- JSON-LD is output in a `<script type="application/ld+json">` block after the visible `<nav>`.
- The last JSON-LD `ListItem` omits the `item` property (per schema.org specification).

---

### 6. Helper Function Contracts

**Represents**: The five public PHP functions in `inc/helpers.php` and their output contracts.

| Function | Returns | Outputs | Escaping | i18n |
|---|---|---|---|---|
| `egyptian_limestones_posted_on()` | `void` | Date in `<time datetime="[ISO]">[Human Date]</time>` | `esc_attr()` on datetime, `esc_html()` on display date | `'Posted on'` label translated |
| `egyptian_limestones_posted_by()` | `void` | Author name in `<a href="[author_url]">[name]</a>` | `esc_url()` on href, `esc_html()` on name | `'by'` label translated |
| `egyptian_limestones_entry_footer()` | `void` | Category list + tag list as `<a>` links | `esc_url()` on hrefs, `esc_html()` on term names | `'Categories:'`, `'Tags:'` translated |
| `egyptian_limestones_get_svg_icon( $icon_name )` | `string` | Nothing (returns markup) | Hardcoded developer markup; no user input | No labels (icons are visual only) |
| `egyptian_limestones_breadcrumbs()` | `void` | `<nav>` + `<ol>` breadcrumb list + JSON-LD `<script>` | `esc_url()` on hrefs, `esc_html()` on labels | `'Home'`, `'Search Results'`, `'Breadcrumb'` translated |

**PHPDoc requirement**: Every function MUST have a complete PHPDoc block with `@return` tag. Functions with parameters (`get_svg_icon`) MUST also have a `@param` tag.

**Calling context**: All five functions are designed to be called from within the WordPress loop or from a template file. They rely on global WordPress state (`$post`, `get_the_title()`, etc.). They MUST NOT be called outside of a WordPress request context.
