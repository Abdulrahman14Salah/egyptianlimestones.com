# Egyptian Limestones WordPress Theme - Phased Specification

## Project Constitution

**Project Name:** Egyptian Limestones Theme  
**Domain:** egyptianlimestones.com  
**Email:** info@egyptianlimestones.com  
**Industry:** Egyptian Limestone Supplier & Exporter

### Immutable Principles

- NO Elementor or any page builder
- NO pre-made themes or starter themes
- Follow WordPress Coding Standards strictly
- Escape all outputs (esc_html, esc_url, esc_attr)
- Use wp_enqueue_scripts for all assets
- Mobile-first responsive design
- Semantic HTML5 structure
- BEM naming convention for CSS

### Target Keywords

- Egyptian Limestone
- Egyptian Limestone Tiles
- Egyptian Limestone Supplier
- Egyptian Limestone Paving

### Design Tokens

```
Colors:
- Limestone Beige: #D4C5A9
- Warm Sand: #E8DCC8
- Cream White: #FAF8F5
- Pure White: #FFFFFF
- Charcoal Gray: #2D2D2D
- Dark Slate: #1A1A1A
- Accent Gold: #B8956B
- Muted Gray: #6B6B6B

Typography:
- Headings: Playfair Display (Google Fonts)
- Body: Montserrat (Google Fonts)

Breakpoints:
- Mobile: < 576px
- Tablet: 576px - 992px
- Desktop: > 992px
- Large: > 1200px
```

-----

# PHASE 1: Theme Foundation & Structure

## /speckit.specify Phase 1

```
Build the foundational structure for a custom WordPress theme called "Egyptian Limestones Theme" for egyptianlimestones.com - an Egyptian limestone supplier website.

Create the complete theme folder structure and core configuration files:

FOLDER STRUCTURE:
/egyptian-limestones-theme
├── /assets
│   ├── /css
│   │   └── (empty, will add files later)
│   ├── /js
│   │   └── (empty, will add files later)
│   └── /images
│       └── (empty, placeholder directory)
├── /template-parts
│   ├── /sections
│   │   └── (empty, will add files later)
│   ├── /pages
│   │   └── (empty, will add files later)
│   └── /components
│       └── (empty, will add files later)
├── /inc
│   └── (empty, will add files later)
├── style.css
├── functions.php
└── index.php

FILE 1 - style.css:
Create theme header with:
- Theme Name: Egyptian Limestones
- Theme URI: https://egyptianlimestones.com
- Author: Egyptian Limestones
- Author URI: https://egyptianlimestones.com
- Description: Custom theme for Egyptian Limestones - Premium Egyptian limestone supplier and exporter
- Version: 1.0.0
- License: GNU General Public License v2 or later
- Text Domain: egyptian-limestones
- Tags: limestone, business, custom-theme, responsive

FILE 2 - functions.php:
Create main functions file that:
- Defines theme version constant: SUSPENDED_VERSION = '1.0.0'
- Defines theme directory constant
- Requires these files from /inc folder (files created in Phase 2):
  - inc/setup.php
  - inc/enqueue.php
  - inc/custom-post-types.php
  - inc/helpers.php
  - inc/customizer.php

FILE 3 - index.php:
Create fallback template with:
- get_header()
- Main content area with the_loop
- get_sidebar()
- get_footer()
- Use semantic HTML5 (main, article tags)
- Escape all outputs properly

CONSTRAINTS:
- Follow WordPress Coding Standards
- Use proper file headers with documentation
- No inline CSS or JavaScript
- All text must be translation-ready with __() or esc_html__()
```

### Phase 1 Acceptance Criteria

- [ ] All folders created with correct structure
- [ ] style.css has valid theme header
- [ ] functions.php includes files correctly (no errors expected until Phase 2)
- [ ] index.php has proper fallback template
- [ ] All code follows WordPress standards
- [ ] Text domain is ‘egyptian-limestones’

-----

# PHASE 2: Theme Setup & Configuration

## /speckit.specify Phase 2

```
Create the theme setup and configuration files in the /inc folder for Egyptian Limestones WordPress theme.

FILE 1 - /inc/setup.php:
Create theme setup file with egyptian_limestones_setup() function hooked to 'after_setup_theme':

Theme Supports:
- title-tag
- post-thumbnails
- html5 (search-form, comment-form, comment-list, gallery, caption, style, script)
- custom-logo (height: 80, width: 250, flex-height, flex-width)
- automatic-feed-links
- customize-selective-refresh-widgets

Register Navigation Menus:
- primary: 'Primary Menu'
- footer: 'Footer Menu'
- mobile: 'Mobile Menu'

Custom Image Sizes:
- 'product-thumbnail': 400x300, true
- 'product-large': 800x600, true
- 'hero-image': 1920x800, true

Set content width to 1200.

FILE 2 - /inc/enqueue.php:
Create enqueue file with egyptian_limestones_scripts() function hooked to 'wp_enqueue_scripts':

Styles to enqueue:
1. Google Fonts (Playfair Display weights 400,600,700 and Montserrat weights 400,500,600,700)
2. Main stylesheet: assets/css/main.css (dependency: google-fonts)
3. Responsive stylesheet: assets/css/responsive.css (dependency: main stylesheet)

Scripts to enqueue:
1. Main script: assets/js/main.js (no jQuery dependency, in footer, defer)

Add preconnect for Google Fonts in wp_head.

FILE 3 - /inc/helpers.php:
Create helper functions:

1. egyptian_limestones_posted_on() - Display post date with proper escaping
2. egyptian_limestones_posted_by() - Display post author with proper escaping
3. egyptian_limestones_entry_footer() - Display categories and tags
4. egyptian_limestones_get_svg_icon($icon_name) - Return SVG icon markup
5. egyptian_limestones_breadcrumbs() - Display breadcrumb navigation with schema markup

FILE 4 - /inc/customizer.php:
Create customizer settings with egyptian_limestones_customize_register() function:

Section: 'egyptian_limestones_options' (Title: Theme Options)

Settings:
1. hero_title - Hero section title (default: 'Premium Egyptian Limestone')
2. hero_subtitle - Hero subtitle (default: 'Direct from the Quarries of Egypt')
3. hero_button_text - CTA button text (default: 'View Products')
4. hero_button_url - CTA button URL
5. contact_phone - Phone number
6. contact_email - Email (default: info@egyptianlimestones.com)
7. contact_address - Business address
8. footer_text - Footer copyright text

All settings must use proper sanitization callbacks.

CONSTRAINTS:
- All functions must be prefixed with 'egyptian_limestones_'
- Use proper hooks (after_setup_theme priority 10)
- Escape all outputs
- Sanitize all inputs
- Add proper PHPDoc comments
```

### Phase 2 Acceptance Criteria

- [ ] Theme supports registered correctly
- [ ] Three navigation menus registered
- [ ] Custom image sizes added
- [ ] Google Fonts enqueued with preconnect
- [ ] CSS files enqueued with proper dependencies
- [ ] JS file enqueued in footer with defer
- [ ] Helper functions work correctly
- [ ] Customizer settings save and retrieve properly
- [ ] All functions properly prefixed
- [ ] All outputs escaped

-----

# PHASE 3: Header & Footer Templates

## /speckit.specify Phase 3

```
Create the header and footer template files for Egyptian Limestones WordPress theme.

FILE 1 - header.php:
Create site header template with:

DOCTYPE and HTML structure:
- HTML5 doctype
- html tag with language_attributes()
- head section with:
  - charset meta
  - viewport meta (width=device-width, initial-scale=1)
  - wp_head()

Body structure:
- body tag with body_class()
- wp_body_open()
- Skip to content link for accessibility

Header element (.site-header):
- Top bar section (.header-top-bar):
  - Contact info (phone, email from customizer)
  - Social media links placeholder
  
- Main header (.header-main):
  - Site branding (.site-branding):
    - Custom logo with the_custom_logo() or site title fallback
    - Site description (tagline)
  
  - Primary navigation (.main-navigation):
    - Nav element with aria-label
    - wp_nav_menu for 'primary' location
    - Menu args: container class, menu_class, fallback_cb false
  
  - Mobile menu toggle button (.menu-toggle):
    - Hamburger icon (three spans)
    - aria-controls and aria-expanded attributes
    - Screen reader text

- Mobile navigation container (.mobile-nav-container):
  - Hidden by default
  - wp_nav_menu for 'mobile' location

FILE 2 - footer.php:
Create site footer template with:

Footer element (.site-footer):

- Footer widgets area (.footer-widgets):
  - 4 column grid layout
  - Column 1: About/Logo + brief description
  - Column 2: Quick Links (dynamic_sidebar or wp_nav_menu)
  - Column 3: Products (hardcoded links to product categories)
  - Column 4: Contact Info (from customizer settings)

- Footer bottom (.footer-bottom):
  - Copyright text (from customizer with current year)
  - Footer menu (wp_nav_menu for 'footer' location)

- Back to top button (.back-to-top):
  - Hidden by default
  - Arrow up icon

Close body and html tags.
Include wp_footer() before closing body.

STYLING NOTES (for CSS reference):
- Header should be sticky on scroll (class added via JS)
- Mobile menu slides in from right
- Footer has dark slate background (#1A1A1A)
- Footer text is light colored

CONSTRAINTS:
- All URLs escaped with esc_url()
- All text escaped with esc_html() or esc_attr()
- Include proper ARIA labels for accessibility
- All text translation-ready
- Semantic HTML5 structure
```

### Phase 3 Acceptance Criteria

- [ ] Valid HTML5 structure
- [ ] wp_head() and wp_footer() included
- [ ] Skip to content link present
- [ ] Custom logo displays or fallback works
- [ ] Primary navigation renders
- [ ] Mobile menu toggle has ARIA attributes
- [ ] Footer has 4 widget areas
- [ ] Customizer values display correctly
- [ ] All outputs properly escaped
- [ ] Accessibility requirements met

-----

# PHASE 4: Products Custom Post Type

## /speckit.specify Phase 4

```
Create the Products Custom Post Type and taxonomy for Egyptian Limestones WordPress theme.

FILE 1 - /inc/custom-post-types.php:
Create CPT registration file with:

FUNCTION 1: egyptian_limestones_register_product_cpt()
Hook to 'init' action.

Register Custom Post Type 'product':

Labels:
- name: 'Products'
- singular_name: 'Product'
- menu_name: 'Products'
- add_new: 'Add New Product'
- add_new_item: 'Add New Product'
- edit_item: 'Edit Product'
- new_item: 'New Product'
- view_item: 'View Product'
- search_items: 'Search Products'
- not_found: 'No products found'
- not_found_in_trash: 'No products found in trash'
- all_items: 'All Products'
- archives: 'Product Archives'

Args:
- public: true
- publicly_queryable: true
- show_ui: true
- show_in_menu: true
- menu_position: 5
- menu_icon: 'dashicons-store'
- supports: array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields')
- has_archive: true
- rewrite: array('slug' => 'products', 'with_front' => false)
- show_in_rest: true (for Gutenberg compatibility)
- capability_type: 'post'

FUNCTION 2: egyptian_limestones_register_product_taxonomy()
Hook to 'init' action.

Register Taxonomy 'product_category':

Labels:
- name: 'Product Categories'
- singular_name: 'Product Category'
- search_items: 'Search Categories'
- all_items: 'All Categories'
- parent_item: 'Parent Category'
- parent_item_colon: 'Parent Category:'
- edit_item: 'Edit Category'
- update_item: 'Update Category'
- add_new_item: 'Add New Category'
- new_item_name: 'New Category Name'
- menu_name: 'Categories'

Args:
- hierarchical: true
- public: true
- show_ui: true
- show_admin_column: true
- show_in_nav_menus: true
- show_in_rest: true
- rewrite: array('slug' => 'product-category', 'with_front' => false)

FUNCTION 3: egyptian_limestones_flush_rewrite_rules()
Hook to 'after_switch_theme' action.
Call flush_rewrite_rules() to register permalinks.

DEFAULT CATEGORIES (add via activation or manual):
- Tiles
- Paving
- Blocks
- Slabs
- Custom Cuts

CONSTRAINTS:
- All labels must be translation-ready
- Use proper capability types
- Enable REST API for Gutenberg
- Proper rewrite rules without 'with_front'
```

### Phase 4 Acceptance Criteria

- [ ] Product CPT registers without errors
- [ ] Product CPT appears in admin menu
- [ ] Product CPT supports required features
- [ ] Product Category taxonomy registers
- [ ] Taxonomy shows in admin column
- [ ] Archive page works at /products/
- [ ] Category archive works at /product-category/[term]/
- [ ] REST API enabled for both
- [ ] Permalinks work after activation

-----

# PHASE 5: Homepage Template (front-page.php)

## /speckit.specify Phase 5

```
Create the homepage template and all homepage section template parts for Egyptian Limestones WordPress theme.

FILE 1 - front-page.php:
Create homepage template that:
- Calls get_header()
- Has main element with id="main" and class="site-main"
- Loads each section using get_template_part():
  - get_template_part('template-parts/sections/hero')
  - get_template_part('template-parts/sections/about')
  - get_template_part('template-parts/sections/products')
  - get_template_part('template-parts/sections/why-choose-us')
  - get_template_part('template-parts/sections/cta')
  - get_template_part('template-parts/sections/contact-preview')
- Calls get_footer()

FILE 2 - /template-parts/sections/hero.php:
Create hero section with:
- Section tag with class "section-hero"
- Background image container with overlay
- Content container (.hero-content):
  - H1 with hero_title from customizer (or default: "Premium Egyptian Limestone")
  - Subtitle paragraph with hero_subtitle from customizer
  - CTA buttons container:
    - Primary button: "View Products" linking to /products/
    - Secondary button: "Contact Us" linking to /contact/
- Scroll indicator animation (down arrow)

FILE 3 - /template-parts/sections/about.php:
Create about preview section with:
- Section tag with class "section-about"
- Container div
- Two-column layout (.about-grid):
  - Left: Image placeholder with limestone texture
  - Right: Content area:
    - Eyebrow text: "About Us"
    - H2: "Supplying Premium Egyptian Limestone Since 1995"
    - Two paragraphs of placeholder text about the company
    - Stats row: "25+ Years", "50+ Countries", "1000+ Projects"
    - "Learn More" link to /about/

FILE 4 - /template-parts/sections/products.php:
Create products showcase section with:
- Section tag with class "section-products"
- Container div
- Section header (centered):
  - Eyebrow: "Our Products"
  - H2: "Premium Limestone Collection"
  - Subtitle paragraph
- Products grid (.products-grid):
  - Query 6 latest products from 'product' CPT
  - For each product, use get_template_part('template-parts/components/product-card')
  - Pass product data to template part
  - If no products, show placeholder message
- "View All Products" button linking to /products/

FILE 5 - /template-parts/sections/why-choose-us.php:
Create features section with:
- Section tag with class "section-features"
- Container div
- Section header (centered):
  - Eyebrow: "Why Choose Us"
  - H2: "The Egyptian Limestones Difference"
- Features grid (3x2 or 2x3):
  - Feature 1: Premium Quality - icon + title + description
  - Feature 2: Direct from Quarry - icon + title + description
  - Feature 3: Global Shipping - icon + title + description
  - Feature 4: Competitive Pricing - icon + title + description
  - Feature 5: Custom Cuts - icon + title + description
  - Feature 6: Expert Support - icon + title + description
- Each feature card has: icon placeholder, H3 title, paragraph

FILE 6 - /template-parts/sections/cta.php:
Create CTA banner section with:
- Section tag with class "section-cta"
- Background with limestone texture/pattern
- Container with centered content:
  - H2: "Ready to Transform Your Project?"
  - Paragraph: "Get in touch with our experts for a free consultation"
  - CTA button: "Request a Quote" linking to /contact/

FILE 7 - /template-parts/sections/contact-preview.php:
Create contact preview section with:
- Section tag with class "section-contact-preview"
- Container div
- Two-column layout:
  - Left column: Contact information
    - H2: "Get In Touch"
    - Address (from customizer)
    - Phone (from customizer)
    - Email (from customizer)
    - Business hours
  - Right column: Mini contact form placeholder
    - Form fields: Name, Email, Message
    - Submit button
    - Note: "For full functionality, use Contact Form 7"

CONSTRAINTS:
- All sections must have unique IDs for anchor links
- Use proper heading hierarchy (H1 only in hero, H2 for section titles)
- All images must have alt attributes
- All links escaped with esc_url()
- All text escaped appropriately
- Include schema.org LocalBusiness markup in contact section
```

### Phase 5 Acceptance Criteria

- [ ] front-page.php loads all sections
- [ ] Hero displays customizer values
- [ ] About section has proper layout
- [ ] Products query works and displays cards
- [ ] Features grid shows 6 items
- [ ] CTA section has full-width background
- [ ] Contact section shows customizer values
- [ ] Proper heading hierarchy maintained
- [ ] All outputs escaped
- [ ] Schema markup present

-----

# PHASE 6: Product Card & Reusable Components

## /speckit.specify Phase 6

```
Create reusable component template parts for Egyptian Limestones WordPress theme.

FILE 1 - /template-parts/components/product-card.php:
Create product card component that:
- Accepts product post object (expects to be inside a loop or have $args passed)
- Article tag with class "product-card"
- Product image container:
  - If has thumbnail: display with 'product-thumbnail' size
  - Else: display placeholder image
  - Overlay on hover with "View Product" text
- Product content:
  - Product category badges (get terms from 'product_category')
  - H3 with product title (linked to single product)
  - Excerpt (trimmed to 100 characters)
  - "Learn More" link
- Entire card is clickable (link wrapper or JS)

FILE 2 - /template-parts/components/section-header.php:
Create reusable section header component:
- Accepts args: eyebrow, title, subtitle, alignment (left/center/right)
- Div with class "section-header section-header--{alignment}"
- If eyebrow: span with class "section-header__eyebrow"
- H2 with class "section-header__title"
- If subtitle: p with class "section-header__subtitle"
- All text properly escaped

FILE 3 - /template-parts/components/button.php:
Create reusable button component:
- Accepts args: text, url, style (primary/secondary/outline), size (sm/md/lg), icon (optional)
- Anchor tag with classes: "btn btn--{style} btn--{size}"
- If icon: include SVG icon before or after text
- Proper escaping for URL and text

FILE 4 - /template-parts/components/feature-card.php:
Create feature card component:
- Accepts args: icon, title, description
- Div with class "feature-card"
- Icon container with SVG or placeholder
- H3 with title
- Paragraph with description
- Hover animation class

FILE 5 - /template-parts/components/stat-item.php:
Create stat item component:
- Accepts args: number, label
- Div with class "stat-item"
- Span with class "stat-item__number" for the number
- Span with class "stat-item__label" for the label

FILE 6 - /template-parts/components/contact-info.php:
Create contact info component:
- Div with class "contact-info"
- Schema.org LocalBusiness markup
- Address with icon (itemscope itemtype="https://schema.org/LocalBusiness")
- Phone with icon (itemprop="telephone")
- Email with icon (itemprop="email")
- Each item properly linked (tel: for phone, mailto: for email)

FILE 7 - Update hero.php, about.php, etc. to use these components:
Refactor existing sections to use get_template_part() for components:
- Hero buttons use button.php component
- About stats use stat-item.php component
- Products use product-card.php component
- Why Choose Us uses feature-card.php component
- Contact preview uses contact-info.php component

PASSING ARGUMENTS TO TEMPLATE PARTS:
Use the third parameter of get_template_part() for args:
get_template_part('template-parts/components/button', null, array(
    'text' => 'View Products',
    'url' => '/products/',
    'style' => 'primary',
    'size' => 'lg'
));

Access in component with $args['text'], etc.

CONSTRAINTS:
- All components must be self-contained
- Default values for all optional arguments
- Proper escaping for all outputs
- BEM naming convention for CSS classes
- Components should work independently
```

### Phase 6 Acceptance Criteria

- [ ] Product card displays all product info
- [ ] Product card handles missing thumbnail
- [ ] Section header supports all alignments
- [ ] Button component renders all styles
- [ ] Feature card displays correctly
- [ ] Stat item shows number and label
- [ ] Contact info has schema markup
- [ ] All components receive args properly
- [ ] Homepage sections use components
- [ ] All outputs properly escaped

-----

# PHASE 7: Page Templates

## /speckit.specify Phase 7

```
Create page templates for About, Services, Contact, and Products pages for Egyptian Limestones WordPress theme.

FILE 1 - page-about.php:
Template Name: About

Structure:
- get_header()
- Page hero section (smaller than homepage):
  - Background with overlay
  - H1: Page title (the_title())
  - Breadcrumbs using helper function
- About content section:
  - get_template_part('template-parts/pages/about/content-about')
- get_footer()

FILE 2 - /template-parts/pages/about/content-about.php:
About page content:
- Company Story section:
  - Two-column: Image + Content
  - H2: "Our Story"
  - Multiple paragraphs about company history
  - Founded year, growth, achievements

- Mission & Vision section:
  - Two cards side by side
  - Mission card with icon, H3, paragraph
  - Vision card with icon, H3, paragraph

- Our Values section:
  - Grid of 4 value cards
  - Quality, Integrity, Innovation, Customer Focus

- Team section (optional):
  - H2: "Meet Our Team"
  - Grid of team member cards
  - Photo placeholder, name, position

- CTA section:
  - Use get_template_part('template-parts/sections/cta')

FILE 3 - page-services.php:
Template Name: Services

Structure:
- get_header()
- Page hero section
- Services content:
  - get_template_part('template-parts/pages/services/content-services')
- get_footer()

FILE 4 - /template-parts/pages/services/content-services.php:
Services page content:
- Services overview section:
  - Intro paragraph about services

- Services grid:
  - Service 1: Limestone Supply
  - Service 2: Custom Cutting
  - Service 3: Project Consultation
  - Service 4: International Shipping
  - Service 5: Installation Support
  - Service 6: Sample Service
  - Each service: icon, H3 title, description, link

- Process section:
  - H2: "How We Work"
  - Timeline/Steps (4 steps):
    1. Consultation
    2. Selection
    3. Processing
    4. Delivery

- FAQ section:
  - H2: "Frequently Asked Questions"
  - Accordion with 5-6 FAQs
  - Questions about ordering, shipping, quality, etc.

FILE 5 - page-contact.php:
Template Name: Contact

Structure:
- get_header()
- Page hero section
- Contact content:
  - get_template_part('template-parts/pages/contact/content-contact')
- get_footer()

FILE 6 - /template-parts/pages/contact/content-contact.php:
Contact page content:
- Contact section:
  - Two-column layout
  - Left: Contact form
    - Form placeholder for Contact Form 7
    - Shortcode display: [contact-form-7]
    - Fallback HTML form if CF7 not active
  - Right: Contact information
    - Use contact-info component
    - Business hours
    - Response time note

- Map section:
  - Full-width container
  - Google Maps embed placeholder
  - Address below map

- Office/Showroom section (optional):
  - Photos of office/quarry
  - Brief description

FILE 7 - page-products.php:
Template Name: Products

Structure:
- get_header()
- Page hero section
- Products archive content:
  - get_template_part('template-parts/pages/products/content-products')
- get_footer()

FILE 8 - /template-parts/pages/products/content-products.php:
Products listing page content:
- Filter section:
  - Category filter (product_category terms)
  - Layout toggle (grid/list) - optional

- Products grid:
  - Query all products
  - Use product-card component
  - 3-4 column grid
  - Pagination

- No products fallback message

CONSTRAINTS:
- Each template must have proper "Template Name:" header
- Use semantic HTML5 structure
- Proper heading hierarchy per page
- Breadcrumbs on all pages
- All content properly escaped
- Forms must be CF7 compatible
```

### Phase 7 Acceptance Criteria

- [ ] All page templates have Template Name header
- [ ] Templates appear in page editor dropdown
- [ ] About page displays all sections
- [ ] Services page shows services grid and FAQ
- [ ] Contact page has form and info
- [ ] Products page queries and displays products
- [ ] Breadcrumbs work on all pages
- [ ] Page hero sections display correctly
- [ ] All outputs properly escaped
- [ ] Pages are responsive

-----

# PHASE 8: Single & Archive Templates

## /speckit.specify Phase 8

```
Create single product, archive templates, and utility templates for Egyptian Limestones WordPress theme.

FILE 1 - single-product.php:
Single product template:
- get_header()
- Breadcrumbs
- Main article element

Product layout:
- Two-column layout (.product-single):
  - Left column (.product-gallery):
    - Main image (featured image, large size)
    - Thumbnail gallery (if ACF gallery or multiple images attached)
    - Lightbox functionality class
  
  - Right column (.product-info):
    - Product categories (badges/links)
    - H1: Product title
    - Product excerpt/short description
    - Specifications table (if custom fields exist):
      - Material
      - Finish
      - Dimensions
      - Color variations
      - Usage (interior/exterior)
    - Inquiry CTA button (link to contact with product name)
    - Share buttons (optional)

- Full description section:
  - H2: "Product Details"
  - the_content()

- Related products section:
  - H2: "Related Products"
  - Query 3-4 products from same category
  - Use product-card component
  - Exclude current product

- CTA section:
  - get_template_part('template-parts/sections/cta')

- get_footer()

FILE 2 - archive-product.php:
Products archive template:
- get_header()
- Archive hero:
  - H1: "Our Products" (or term name if category archive)
  - Archive description
  - Breadcrumbs

- Filter/Sort bar:
  - Category filter dropdown
  - Sort options (newest, alphabetical)

- Products grid:
  - Loop through products
  - Use product-card component
  - 3 columns desktop, 2 tablet, 1 mobile

- Pagination:
  - the_posts_pagination() with proper args
  - Previous/Next labels

- get_footer()

FILE 3 - archive.php:
Default archive template:
- get_header()
- Archive header:
  - the_archive_title()
  - the_archive_description()
  - Breadcrumbs

- Posts loop:
  - Article cards for each post
  - Thumbnail, title, excerpt, date, author
  - Read more link

- Pagination

- Sidebar (get_sidebar())
- get_footer()

FILE 4 - single.php:
Default single post template:
- get_header()
- Breadcrumbs
- Article element:
  - Post header:
    - Categories
    - H1: Post title
    - Meta: date, author
    - Featured image
  - Post content:
    - the_content()
  - Post footer:
    - Tags
    - Author bio box
    - Post navigation (prev/next)
  - Comments section:
    - comments_template()

- Related posts (optional)
- Sidebar (get_sidebar())
- get_footer()

FILE 5 - page.php:
Default page template:
- get_header()
- Breadcrumbs
- Main content:
  - H1: Page title
  - the_content()
- Sidebar (optional, conditional)
- get_footer()

FILE 6 - 404.php:
Not found template:
- get_header()
- Error section (centered):
  - Large "404" text
  - H1: "Page Not Found"
  - Helpful message
  - Search form (get_search_form())
  - "Back to Home" button
- get_footer()

FILE 7 - search.php:
Search results template:
- get_header()
- Search header:
  - H1: "Search Results for: [query]"
  - Results count
  - Search form for new search

- Results loop:
  - If results: display as cards
  - If no results: helpful message with search form

- Pagination
- get_footer()

FILE 8 - searchform.php:
Custom search form:
- Form with role="search"
- Label (screen-reader-text)
- Input with placeholder "Search..."
- Submit button with search icon
- Proper accessibility attributes

FILE 9 - sidebar.php:
Sidebar template:
- Aside element with class "sidebar"
- dynamic_sidebar('sidebar-1') or default widgets

CONSTRAINTS:
- Single product must handle missing gallery gracefully
- Archive must handle empty results
- Proper schema markup on single product
- All templates must be responsive
- Pagination must be accessible
- All outputs properly escaped
```

### Phase 8 Acceptance Criteria

- [ ] Single product displays all fields
- [ ] Product gallery works (or graceful fallback)
- [ ] Related products query works
- [ ] Product archive displays grid correctly
- [ ] Category filtering works
- [ ] Pagination works on archives
- [ ] 404 page displays correctly
- [ ] Search form and results work
- [ ] Default page template works
- [ ] Sidebar displays widgets

-----

# PHASE 9: Main Stylesheet (CSS)

## /speckit.specify Phase 9

```
Create the main stylesheet for Egyptian Limestones WordPress theme with complete styling.

FILE: /assets/css/main.css

Structure the CSS file with these sections (use CSS comments as separators):

/* ==========================================================================
   TABLE OF CONTENTS
   1. CSS Custom Properties (Variables)
   2. Reset & Base Styles
   3. Typography
   4. Layout & Container
   5. Header & Navigation
   6. Footer
   7. Buttons & Links
   8. Forms
   9. Cards & Components
   10. Homepage Sections
   11. Page Templates
   12. Single Product
   13. Archive & Blog
   14. Sidebar & Widgets
   15. Utilities
   ========================================================================== */

SECTION 1 - CSS Custom Properties:
:root {
  /* Colors */
  --color-limestone-beige: #D4C5A9;
  --color-warm-sand: #E8DCC8;
  --color-cream-white: #FAF8F5;
  --color-pure-white: #FFFFFF;
  --color-charcoal: #2D2D2D;
  --color-dark-slate: #1A1A1A;
  --color-accent-gold: #B8956B;
  --color-muted-gray: #6B6B6B;
  
  /* Typography */
  --font-heading: 'Playfair Display', Georgia, serif;
  --font-body: 'Montserrat', -apple-system, sans-serif;
  
  /* Spacing */
  --space-xs: 0.25rem;
  --space-sm: 0.5rem;
  --space-md: 1rem;
  --space-lg: 1.5rem;
  --space-xl: 2rem;
  --space-2xl: 3rem;
  --space-3xl: 4rem;
  --space-section: 5rem;
  
  /* Sizes */
  --container-width: 1200px;
  --header-height: 80px;
  
  /* Transitions */
  --transition-fast: 0.2s ease;
  --transition-base: 0.3s ease;
  
  /* Shadows */
  --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
  --shadow-md: 0 4px 12px rgba(0,0,0,0.15);
  --shadow-lg: 0 8px 24px rgba(0,0,0,0.2);
}

SECTION 2 - Reset & Base:
- Modern CSS reset (box-sizing, margins, etc.)
- Smooth scroll behavior
- Body defaults (font-family, color, background)

SECTION 3 - Typography:
- Heading styles (h1-h6) with Playfair Display
- Paragraph styles
- Link styles
- List styles
- Blockquote styles

SECTION 4 - Layout:
- Container class (.container) with max-width and padding
- Section class (.section) with vertical padding
- Grid utilities
- Flexbox utilities

SECTION 5 - Header:
- .site-header (sticky, background, shadow on scroll)
- .header-top-bar (dark background, small text)
- .header-main (flex layout)
- .site-branding (logo styles)
- .main-navigation (horizontal menu)
- .menu-toggle (hamburger button)
- .mobile-nav-container (slide-in menu)

SECTION 6 - Footer:
- .site-footer (dark slate background)
- .footer-widgets (4-column grid)
- .footer-bottom (flex, centered)
- .back-to-top button

SECTION 7 - Buttons:
- .btn base styles
- .btn--primary (gold background)
- .btn--secondary (outline style)
- .btn--outline (border only)
- Size variants (--sm, --md, --lg)
- Hover and focus states

SECTION 8 - Forms:
- Input, textarea, select styles
- Label styles
- Form group spacing
- Focus states with gold accent
- Error states
- Submit button

SECTION 9 - Cards & Components:
- .product-card (hover lift effect)
- .feature-card (icon top, content bottom)
- .stat-item (number + label)
- .section-header (eyebrow, title, subtitle)
- .contact-info (icon list)

SECTION 10 - Homepage Sections:
- .section-hero (full viewport, centered content)
- .section-about (two-column, image left)
- .section-products (grid layout)
- .section-features (2x3 grid)
- .section-cta (full-width, background)
- .section-contact-preview (two-column)

SECTION 11 - Page Templates:
- .page-hero (smaller hero for inner pages)
- Breadcrumb styles
- About page specific styles
- Services page (process timeline, FAQ accordion)
- Contact page (form + info layout)

SECTION 12 - Single Product:
- .product-single (two-column)
- .product-gallery (main + thumbnails)
- .product-info (specs table, CTA)
- Related products grid

SECTION 13 - Archive:
- Archive header styles
- Filter bar
- Post/product grid
- Pagination styles

SECTION 14 - Sidebar:
- .sidebar container
- Widget styles
- Widget title styles

SECTION 15 - Utilities:
- Text alignment classes
- Display classes
- Spacing classes (margin, padding)
- Screen reader only class

CONSTRAINTS:
- Use CSS custom properties for all colors/spacing
- BEM naming convention
- No !important unless absolutely necessary
- Mobile styles as base (will be enhanced in responsive.css)
- Logical property order (position, display, box model, typography, visual)
- Minimum 60 characters line length for readability
```

### Phase 9 Acceptance Criteria

- [ ] All CSS custom properties defined
- [ ] Reset normalizes browser defaults
- [ ] Typography matches design system
- [ ] Header styles complete including mobile toggle
- [ ] Footer 4-column layout works
- [ ] All button variants styled
- [ ] Form elements styled with focus states
- [ ] All card components styled
- [ ] Homepage sections have proper spacing
- [ ] BEM naming used consistently

-----

# PHASE 10: Responsive Stylesheet

## /speckit.specify Phase 10

```
Create the responsive stylesheet for Egyptian Limestones WordPress theme with mobile-first breakpoints.

FILE: /assets/css/responsive.css

Structure with mobile-first approach (min-width media queries):

/* ==========================================================================
   RESPONSIVE STYLES
   Mobile First: Base styles in main.css are mobile
   This file adds enhancements for larger screens
   
   Breakpoints:
   - sm: 576px (Tablet portrait)
   - md: 768px (Tablet landscape)
   - lg: 992px (Desktop)
   - xl: 1200px (Large desktop)
   ========================================================================== */

/* Small devices (576px and up) */
@media (min-width: 576px) {
  
  /* Container */
  - Increase container padding
  
  /* Typography */
  - Slightly larger headings
  
  /* Header */
  - Header top bar shows more info
  
  /* Homepage Sections */
  - Products grid: 2 columns
  - Features grid: 2 columns
  - About section: still stacked but larger image
  
  /* Cards */
  - Product cards side by side
  
  /* Footer */
  - Footer widgets: 2 columns
}

/* Medium devices (768px and up) */
@media (min-width: 768px) {
  
  /* Typography */
  - Increase heading sizes again
  - Larger body text
  
  /* Layout */
  - Wider container
  
  /* Header */
  - Larger logo
  - More spacing in header
  
  /* Homepage */
  - Hero: larger text, positioned buttons
  - About: two-column layout activates
  - Products: 2-3 columns
  - Features: 3 columns
  - Contact preview: two columns
  
  /* Pages */
  - Page hero: taller
  - Service cards: 2 columns
  - Contact: side-by-side layout
  
  /* Single Product */
  - Two-column layout activates
  
  /* Footer */
  - Footer: 3 columns
}

/* Large devices (992px and up) */
@media (min-width: 992px) {
  
  /* Container */
  - Max-width: 960px
  
  /* Header */
  - .main-navigation: display flex (show desktop nav)
  - .menu-toggle: display none (hide hamburger)
  - .mobile-nav-container: display none
  - Navigation: horizontal with dropdowns
  - Dropdown menus on hover
  
  /* Homepage */
  - Hero: full viewport height, left-aligned text option
  - Products grid: 3-4 columns
  - Features: 3 columns with more spacing
  
  /* Pages */
  - Larger section padding
  - Service process: horizontal timeline
  
  /* Single Product */
  - Gallery with thumbnails below
  - Related products: 4 columns
  
  /* Archive */
  - Sidebar layout (main + sidebar)
  - Products: 3 columns
  
  /* Footer */
  - Footer widgets: 4 columns
}

/* Extra large devices (1200px and up) */
@media (min-width: 1200px) {
  
  /* Container */
  - Max-width: 1140px or 1200px
  
  /* Typography */
  - Final heading sizes (H1: 56px, H2: 42px, etc.)
  
  /* Hero */
  - Extra padding
  - Larger buttons
  
  /* Grids */
  - More comfortable spacing
  - Products: 4 columns max
  
  /* Single Product */
  - Larger gallery
  - More info spacing
}

/* Extra extra large (1400px and up) - optional */
@media (min-width: 1400px) {
  /* Container */
  - Max-width: 1320px
  
  /* Very large screens adjustments */
}

/* MOBILE MENU SPECIFIC STYLES */
/* Menu open state (controlled via JS class on body) */
body.menu-open {
  - overflow: hidden (prevent scroll)
}

body.menu-open .mobile-nav-container {
  - transform: translateX(0) (slide in from right)
}

/* PRINT STYLES */
@media print {
  - Hide header navigation
  - Hide footer widgets
  - Hide sidebar
  - Simple typography
  - No backgrounds
  - Show URLs after links
}

/* REDUCED MOTION */
@media (prefers-reduced-motion: reduce) {
  - Disable animations
  - Disable transitions
  - Disable smooth scroll
}

/* HIGH CONTRAST MODE */
@media (prefers-contrast: high) {
  - Increase contrast ratios
  - Stronger borders
}

/* DARK MODE (optional, if implementing) */
@media (prefers-color-scheme: dark) {
  - Alternative color scheme
}

CONSTRAINTS:
- Must use min-width (mobile-first) approach
- All breakpoints must be consistent with design system
- Navigation must transition smoothly between mobile/desktop
- Touch targets minimum 44px on mobile
- Test each breakpoint thoroughly
- Include print and accessibility media queries
```

### Phase 10 Acceptance Criteria

- [ ] Mobile layout is default (no media query needed)
- [ ] Navigation switches at 992px breakpoint
- [ ] Grids adapt correctly at each breakpoint
- [ ] Typography scales appropriately
- [ ] Hero section responsive
- [ ] Product grids: 1→2→3→4 columns
- [ ] Footer: 1→2→3→4 columns
- [ ] Touch targets adequate on mobile
- [ ] Print styles work
- [ ] Reduced motion respected

-----

# PHASE 11: JavaScript Functionality

## /speckit.specify Phase 11

```
Create the main JavaScript file for Egyptian Limestones WordPress theme with vanilla JavaScript (no jQuery).

FILE: /assets/js/main.js

Structure with IIFE and modules:

/* ==========================================================================
   Egyptian Limestones Theme JavaScript
   Vanilla JS - No jQuery dependency
   ========================================================================== */

(function() {
  'use strict';
  
  /* ==========================================================================
     DOM Elements Cache
     ========================================================================== */
  
  Cache commonly used elements on DOMContentLoaded:
  - header
  - menuToggle
  - mobileNavContainer
  - backToTopButton
  
  /* ==========================================================================
     1. Mobile Menu Toggle
     ========================================================================== */
  
  Function: initMobileMenu()
  - Toggle 'menu-open' class on body when hamburger clicked
  - Toggle aria-expanded attribute on button
  - Close menu when clicking outside
  - Close menu when pressing Escape key
  - Close menu when clicking a menu link
  - Trap focus within mobile menu when open
  
  /* ==========================================================================
     2. Sticky Header
     ========================================================================== */
  
  Function: initStickyHeader()
  - Add 'scrolled' class to header when scrolled past 100px
  - Remove class when back at top
  - Use requestAnimationFrame for performance
  - Throttle scroll event
  
  /* ==========================================================================
     3. Back to Top Button
     ========================================================================== */
  
  Function: initBackToTop()
  - Show button when scrolled past 500px
  - Hide when near top
  - Smooth scroll to top on click
  - Use CSS class for visibility (not inline styles)
  
  /* ==========================================================================
     4. Smooth Scroll for Anchor Links
     ========================================================================== */
  
  Function: initSmoothScroll()
  - Select all anchor links with hash (#)
  - On click, prevent default
  - Smooth scroll to target element
  - Account for sticky header height
  - Update URL hash after scroll
  
  /* ==========================================================================
     5. FAQ Accordion
     ========================================================================== */
  
  Function: initAccordion()
  - Select all accordion items (.faq-item)
  - Toggle 'active' class on question click
  - Slide answer open/closed
  - Close other items when opening one (optional)
  - Set proper ARIA attributes (aria-expanded, aria-controls)
  - Keyboard support (Enter/Space to toggle)
  
  /* ==========================================================================
     6. Product Gallery (Single Product)
     ========================================================================== */
  
  Function: initProductGallery()
  - If gallery exists:
    - Clicking thumbnail updates main image
    - Add 'active' class to selected thumbnail
    - Optional: lightbox on main image click
  
  /* ==========================================================================
     7. Filter/Sort (Products Archive)
     ========================================================================== */
  
  Function: initProductFilter()
  - Category filter dropdown:
    - On change, redirect to category archive URL
    - Or use AJAX to filter (advanced)
  
  /* ==========================================================================
     8. Animation on Scroll (Intersection Observer)
     ========================================================================== */
  
  Function: initScrollAnimations()
  - Select elements with class 'animate-on-scroll'
  - Use IntersectionObserver
  - Add 'animated' class when element enters viewport
  - Threshold: 0.1 (10% visible)
  - Only animate once (unobserve after)
  
  /* ==========================================================================
     9. Form Validation (Contact Form Fallback)
     ========================================================================== */
  
  Function: initFormValidation()
  - If Contact Form 7 not active:
    - Basic HTML5 validation enhancement
    - Show error messages
    - Prevent submission if invalid
  
  /* ==========================================================================
     10. Lazy Load Enhancement
     ========================================================================== */
  
  Function: initLazyLoad()
  - Add loading="lazy" to images without it
  - Or use IntersectionObserver for better control
  
  /* ==========================================================================
     Initialize All
     ========================================================================== */
  
  Function: init()
  - Call all init functions
  - Check if elements exist before initializing
  
  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
  
})();

HELPER FUNCTIONS:
- throttle(func, limit) - Throttle function calls
- debounce(func, wait) - Debounce function calls
- slideDown(element) - Animate element open
- slideUp(element) - Animate element closed
- slideToggle(element) - Toggle slide animation

CONSTRAINTS:
- No jQuery - vanilla JavaScript only
- ES6+ syntax (will work in modern browsers)
- Progressive enhancement (site works without JS)
- All event listeners use delegation where possible
- Proper error handling (check if elements exist)
- Performance optimized (throttle scroll events)
- Accessibility compliant (ARIA, keyboard support)
- Well-commented code
```

### Phase 11 Acceptance Criteria

- [ ] Mobile menu toggles correctly
- [ ] Menu closes on Escape key
- [ ] Header becomes sticky on scroll
- [ ] Back to top button shows/hides correctly
- [ ] Smooth scroll works for anchor links
- [ ] FAQ accordion opens/closes
- [ ] Product gallery thumbnail switching works
- [ ] Scroll animations trigger correctly
- [ ] All features work without errors
- [ ] Console is error-free

-----

# PHASE 12: Widget Areas & Final Setup

## /speckit.specify Phase 12

```
Create widget areas, final configurations, and finishing touches for Egyptian Limestones WordPress theme.

FILE 1 - /inc/widgets.php:
Register widget areas:

Function: egyptian_limestones_widgets_init()
Hook to 'widgets_init' action.

Register these sidebars:

1. sidebar-1:
   - name: 'Main Sidebar'
   - id: 'sidebar-1'
   - description: 'Add widgets for blog sidebar'
   - before_widget, after_widget, before_title, after_title

2. footer-1:
   - name: 'Footer Column 1'
   - id: 'footer-1'
   - description: 'Footer widget area - About section'

3. footer-2:
   - name: 'Footer Column 2'
   - id: 'footer-2'
   - description: 'Footer widget area - Quick Links'

4. footer-3:
   - name: 'Footer Column 3'
   - id: 'footer-3'
   - description: 'Footer widget area - Products'

5. footer-4:
   - name: 'Footer Column 4'
   - id: 'footer-4'
   - description: 'Footer widget area - Contact'

Widget wrapper HTML:
- before_widget: '<div id="%1$s" class="widget %2$s">'
- after_widget: '</div>'
- before_title: '<h4 class="widget-title">'
- after_title: '</h4>'

FILE 2 - Update footer.php:
Update footer to use dynamic sidebars:
- If sidebar is active, use dynamic_sidebar()
- Else show default content

FILE 3 - /inc/customizer.php additions:
Add more customizer options:

Social Media Section:
- facebook_url
- instagram_url
- linkedin_url
- twitter_url
- youtube_url

Contact Section (if not already added):
- contact_phone
- contact_email
- contact_address
- contact_hours

FILE 4 - screenshot.png:
Create instructions for screenshot:
- Dimensions: 1200x900 pixels
- Show homepage design mockup
- Clean, professional appearance

FILE 5 - Theme activation setup:
Add to functions.php or setup.php:

Function: egyptian_limestones_activation()
Hook to 'after_switch_theme':
- Flush rewrite rules
- Set default options if not exist
- Create default pages (optional):
  - Home (with front-page template)
  - About (with about template)
  - Services (with services template)
  - Products (with products template)
  - Contact (with contact template)
- Set static front page and posts page

FILE 6 - README.md:
Create theme documentation:

# Egyptian Limestones Theme

## Description
Custom WordPress theme for Egyptian limestone supplier.

## Requirements
- WordPress 6.0+
- PHP 8.0+

## Installation
1. Upload theme folder to /wp-content/themes/
2. Activate theme in WordPress admin
3. Set up navigation menus
4. Configure customizer options
5. Install recommended plugins

## Recommended Plugins
- Contact Form 7 (contact forms)
- Yoast SEO or RankMath (SEO)
- WP Super Cache (caching)
- Smush (image optimization)

## Customizer Options
- Hero section content
- Contact information
- Social media links
- Footer text

## Custom Post Types
- Products (with Product Categories)

## Menus
- Primary Menu
- Footer Menu
- Mobile Menu

## Widget Areas
- Main Sidebar
- Footer Columns 1-4

## Page Templates
- Default
- About
- Services
- Contact
- Products

## Credits
- Fonts: Google Fonts (Playfair Display, Montserrat)
- Icons: (your icon source)

## Changelog
### 1.0.0
- Initial release

FILE 7 - Final code review checklist:
Create checklist file for developer:

## Pre-Launch Checklist

### Code Quality
- [ ] All PHP files have proper headers
- [ ] All functions prefixed with egyptian_limestones_
- [ ] No PHP errors or warnings
- [ ] No JavaScript console errors
- [ ] All outputs escaped properly
- [ ] All inputs sanitized

### Functionality
- [ ] Theme activates without errors
- [ ] All menus work
- [ ] All widgets work
- [ ] All customizer options save
- [ ] Products CPT works
- [ ] All page templates work
- [ ] Search works
- [ ] 404 page works
- [ ] Comments work (if needed)

### Design
- [ ] Matches design system
- [ ] All breakpoints tested
- [ ] Print stylesheet works
- [ ] Favicon works

### Performance
- [ ] PageSpeed score > 90
- [ ] Images optimized
- [ ] CSS/JS minified (for production)
- [ ] No render-blocking resources

### SEO
- [ ] All pages have proper titles
- [ ] Heading hierarchy correct
- [ ] Schema markup present
- [ ] No broken links

### Accessibility
- [ ] WCAG 2.1 AA compliant
- [ ] Keyboard navigation works
- [ ] Screen reader tested
- [ ] Color contrast adequate
- [ ] Focus states visible

### Security
- [ ] No hardcoded sensitive data
- [ ] Proper escaping everywhere
- [ ] Prepared statements for queries

CONSTRAINTS:
- Widget areas must match footer layout
- All social links must open in new tab
- Theme must be child-theme ready
- Documentation must be comprehensive
```

### Phase 12 Acceptance Criteria

- [ ] All 5 widget areas registered
- [ ] Footer uses dynamic sidebars
- [ ] Social media customizer options work
- [ ] Theme activation sets defaults
- [ ] README documentation complete
- [ ] Pre-launch checklist created
- [ ] No PHP errors on activation
- [ ] Theme passes Theme Check plugin
- [ ] All features functional
- [ ] Ready for production use

-----

# Summary: Execution Order

Execute each phase with `/speckit.specify`:

|Phase|Description               |Dependencies  |
|-----|--------------------------|--------------|
|1    |Foundation & Structure    |None          |
|2    |Setup & Configuration     |Phase 1       |
|3    |Header & Footer           |Phase 2       |
|4    |Products CPT              |Phase 2       |
|5    |Homepage Template         |Phases 3, 4   |
|6    |Reusable Components       |Phase 5       |
|7    |Page Templates            |Phases 3, 6   |
|8    |Single & Archive Templates|Phases 4, 6   |
|9    |Main Stylesheet           |Phases 1-8    |
|10   |Responsive Stylesheet     |Phase 9       |
|11   |JavaScript                |Phases 3, 7, 8|
|12   |Widgets & Final Setup     |All previous  |

-----

## Usage Instructions

1. Copy this entire file to your project as `SPECIFICATION.md`
1. For each phase, copy the content inside the `/speckit.specify` code block
1. Run with Claude or your AI agent:
   
   ```
   /speckit.specify [paste phase content]
   ```
1. After specification, run:
   
   ```
   /speckit.plan
   ```
1. Then generate tasks:
   
   ```
   /speckit.tasks
   ```
1. Finally implement:
   
   ```
   /speckit.implement
   ```
1. Move to next phase and repeat

-----

*Specification Version: 2.0*  
*Last Updated: March 2026*  
*Total Phases: 12*