# Couch CMS blog - setup on another computer

Branch: `couch-blog-integration`. The repo root is the website root.

## What is in git and what is not
| In git | NOT in git (create / copy it yourself) |
|---|---|
| Site pages and assets | `couch/config.php` (database password) |
| `blog.php`, `assets/blog.css` | The **database** (blog posts, users) |
| `couch/` (CMS core) and `couch/snippets/blog-*.html` | `couch/uploads/image/` (client images) |

## Run it locally (XAMPP)
1. Install XAMPP; start Apache and MySQL.
2. Put this repo folder at `C:\xampp\htdocs\ameinar\` (or clone it there).
3. In phpMyAdmin create a database, e.g. `ameinar_cms` (utf8mb4_general_ci).
4. Copy `couch/config.example.php` to `couch/config.php` and set
   `K_DB_NAME`, `K_DB_USER` (`root`), `K_DB_PASSWORD` (empty), `K_DB_HOST` (`127.0.0.1`).
   On a live server also set `K_SITE_URL`, `K_EMAIL_TO`, `K_EMAIL_FROM`.
5. In `C:\xampp\php\php.ini` enable `extension=gd` (needed for image upload), restart Apache.
6. Open `http://localhost/ameinar/couch/`, run the installer, create the admin user.
7. While logged in, open `http://localhost/ameinar/blog.php` once. This registers the Blog template.
8. Blog -> Add New to write posts. The default "Default page for blog.php" row is required by Couch; visitors never see it.

To get the existing posts, import a database export (`.sql`) shared privately, and copy `couch/uploads/image/`. Do not commit them.

## Notes
- Blog links (`blog.php`) need a PHP host. Vercel cannot run PHP, so `couch` and `blog.php` are listed in `.vercelignore`
  and this branch should not be deployed as the Vercel production site.
- The free Couch licence requires the "Powered by CouchCMS" credit.
- `blog-head/header/footer.html` in `couch/snippets/` are copies of the site head, header and footer.
  If the site header or footer changes, update those three files too.
