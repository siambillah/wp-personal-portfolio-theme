# Siam Minimal Portfolio — WordPress Theme

A fast, minimalist editorial WordPress personal portfolio theme with a built-in SEO engine and a dedicated 1-page A4 Print CV layout.

## Key Features
- **Minimalist Editorial UI + Dark/Light Mode:** Clean typography (`Plus Jakarta Sans` + `JetBrains Mono`), responsive Bento grid, and persisted theme toggle.
- **Built-in SEO System (`inc/seo.php`):**
  - Per-post/page/project SEO Meta Box (SEO Title, Meta Description, Focus Keyword, `noindex` toggle).
  - Canonical URLs, Open Graph (`og:*`), and Twitter Cards (`summary_large_image`).
  - Automatic **Schema.org JSON-LD** (`Person`, `WebSite`, `BlogPosting`, `CreativeWork`).
  - Google Search Console verification & Google Analytics 4 (GA4) via Customizer.
  - Automatically defers to Yoast SEO or Rank Math if you install them later.
- **Portfolio Projects CPT (`inc/cpt-portfolio.php`):** Manage projects from **WP Admin → Portfolio Projects** with Live URL, Category Badge, and Tech Stack fields.
- **1-Page A4 Print CV (`template-parts/print-cv.php` + `page-cv.php`):** Clicking **Print A4 CV** (or pressing `Ctrl+P` / `Cmd+P`) formats a crisp 2-column A4 resume.

## Installation
1. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload `siam-minimal-portfolio.zip` and click **Activate**.
3. Go to **Appearance → Customize**:
   - **Portfolio Identity & Contact:** Update your name, bio, phone, email, location, and social links.
   - **SEO, Search Console & Analytics:** Set your homepage SEO title/description, OG image, GSC verification code, and GA4 ID.
4. Go to **Settings → Permalinks** and click **Save Changes** once to flush rewrite rules for `/projects/`.
