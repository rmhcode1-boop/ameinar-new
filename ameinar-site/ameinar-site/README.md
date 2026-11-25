# Ameinar Site plugin

Ports the Ameinar VS Code website into your existing WordPress site as 8 self-contained
pages (Home, About Us, Services, Global Sourcing, Supplier Quality and Development,
Engineering Services, BIM / TEKLA Services, Contact Us) with the exact same design,
content, images, fonts, spacing and animations as the original - regardless of what
theme or Elementor setup your WordPress site already uses.

**How it works:** each page is a complete, self-contained template (its own header, nav,
page content, and footer) that bypasses your active theme entirely when WordPress
serves it, so it looks and behaves exactly like the original VS Code site. It is **not**
Elementor-editable - you asked for pixel-exact fidelity over editability, so these pages
render from PHP + the original CSS/images rather than Elementor's drag-and-drop builder.
Any other pages on your site (ones this plugin didn't create) keep using your normal
theme, completely unaffected.

## Install (step by step)

1. **Zip the plugin folder.** This `ameinar-site` folder (the one this README is in)
   needs to become `ameinar-site.zip` with `ameinar-site/` as the top-level folder
   inside it. If you received this as `ameinar-site.zip` already, skip to step 2.

2. **Upload it to WordPress.**
   - *Option A - WP Admin:* Plugins -> Add New -> Upload Plugin -> choose
     `ameinar-site.zip` -> Install Now -> Activate.
   - *Option B - FTP / hosting file manager* (use this if your host's upload limit is
     smaller than this zip - it bundles every image used across all 8 pages, so it's
     around 45-50MB): unzip it locally, then upload the whole `ameinar-site` folder into
     `wp-content/plugins/` on your server, so you end up with
     `wp-content/plugins/ameinar-site/ameinar-site.php`. Then in WP Admin go to
     Plugins, find "Ameinar Site", and click Activate.

3. **Create the pages.** Activating the plugin creates all 8 pages automatically. If
   you ever need to re-run this (e.g. you deactivated and reactivated, or a page's
   template got reset), go to **Settings -> Ameinar Site Setup** and click
   "Create / Update Ameinar Pages". This is safe to click any time - it never deletes
   or overwrites a page that already exists, it only creates missing ones and makes
   sure each has the right template assigned.

4. **Check each page.** On that same Settings -> Ameinar Site Setup screen, click
   "View" next to each page to open it and confirm it looks right.

5. **Set your homepage (optional).** If you want the Ameinar Home page to be your
   site's actual homepage: Settings -> Reading -> "Your homepage displays" -> A static
   page -> Homepage: "Home". (Skip this if you want to keep a different homepage and
   just link to these pages from elsewhere.)

6. **Link to these pages from your existing site (optional).** Each of these 8 pages
   already has its own complete navbar (Home / About Us / Services / Contact Us) and
   footer built in, so visitors can navigate between all 8 Ameinar pages without ever
   touching your site's regular menu. If you also want your *existing* site menu
   (Appearance -> Menus) to link to them, add them there the normal WordPress way -
   Pages panel -> check the ones you want -> Add to Menu.

## What to double-check after installing

- **Images load correctly.** They're served straight from this plugin's own `assets/`
  folder (not your Media Library), so there's nothing to re-upload - but do click
  through all 8 pages once to confirm nothing 404s, in case your host blocks direct
  file access to plugin subfolders.
- **Animations work.** A few pages use a small `assets/reveal.js` script for
  scroll-in animations; if your theme or a caching/minify plugin strips or delays
  inline `<script>` tags, those animations may not run. Scroll-and-reveal is a visual
  nicety, not required content, so this is low-risk.
- **Pre-existing content note:** the header's phone number displays
  "+91 94432 48492" but its `tel:` link was already pointing at a different number
  in the original site (an existing bug, not something introduced by this
  conversion) - worth fixing in `includes/header.php` if you want the click-to-call
  link to match.
- **Contact form.** The Contact Us page's form was built with the MetForm plugin on
  the original WordPress site this was exported from. It's carried over as inert
  markup (the fields display, but submission needs MetForm active to actually work).
  Install the free MetForm plugin and re-link the form if you need it to send
  submissions.

## File map

```
ameinar-site/
  ameinar-site.php        Plugin bootstrap: registers the 8 page templates,
                           creates the pages on activation, Settings page.
  includes/
    helpers.php            ameinar_url() (slug -> permalink) and the shared
                            nav-item renderer.
    header.php              Shared navbar (logo, menu, phone, Get in Touch).
    footer.php               Shared footer.
  templates/
    page-home.php, page-about-us.php, page-services.php,
    page-global-sourcing.php, page-supplier-quality-and-development.php,
    page-engineering-services.php, page-bim-tekla-services.php,
    page-contact-us.php      One full page template per page - header include +
                              that page's own unique content + footer include.
  assets/                   Full copy of the site's images, CSS and JS (self
                             contained - nothing here depends on your theme).
```

## Why not a native Elementor import?

The original site's HTML carries Elementor markup from a theme/plugin set
("goat" theme + a custom widget-addon plugin) that your WordPress site doesn't have
installed, so importing it as Elementor's own JSON format would only work if those
exact same theme/plugin files were installed first - and even then, hand-reconstructing
Elementor's internal data format from rendered HTML (rather than exporting it from a
live Elementor instance) is unreliable. This plugin instead renders the exact same
HTML/CSS output directly, which is guaranteed to look right on any WordPress install.
