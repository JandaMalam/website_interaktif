Website Interaktif - Fixed version
- Location: extract to htdocs/website_interaktif
- DB config: config/koneksi.php (DB name should be db_website_interaktif)
- Uploads folder: uploads/ (writable)
- Admin: /admin/* pages require login (login.php)
- Changes made: standardized includes, added about.php, protected admin pages with session checks, fixed delete image paths, added search+pagination in blog.php, sidebar categories in detail.php.
- Next: run SQL migration to add 'status' column if you want publish/draft.
