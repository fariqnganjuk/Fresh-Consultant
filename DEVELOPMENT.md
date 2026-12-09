# Development workflow

## Project and LocalWP

- The only Fresh Consultant theme source is `C:\Users\user\Local Sites\fresh-consultant\app\public\wp-content\themes\fresh-consultant`.
- In VS Code, choose **File > Open Folder...** and open that exact folder. Do not edit a copied theme or WordPress core files.
- Start the **fresh-consultant** site in LocalWP before testing.
- The verified local site URL is [http://localhost:10010/](http://localhost:10010/); the Dashboard is [http://localhost:10010/wp-admin/](http://localhost:10010/wp-admin/). If LocalWP assigns a different port, use its **Open Site** and **Admin** buttons.

## Editing code and content

- Edit PHP templates, `functions.php`, and `inc/` in this theme folder. WordPress reads these files directly from the active theme.
- Edit styles in `style.css` or `assets/css/`, and scripts in `assets/js/`. Theme assets are enqueued by `functions.php`; their version query uses the file modification time.
- WordPress content belongs in the Dashboard: **Pages**, **Posts**, **Pelatihan**, and **Aktivitas**. The article and training listings query published WordPress content rather than keeping those records in PHP.
- A PHP page template does not create its Dashboard page or URL. The Dashboard contains the `Beranda`, `Artikel`, `Aktivitas`, `Tentang Kami`, `Kontak`, and `Pendaftaran Pelatihan` pages used by the theme.
- Manage the assigned **Primary Menu** and **Footer Menu** under **Appearance > Menus**. The theme displays a built-in fallback when a location has no assigned menu.
- Templates follow WordPress hierarchy: `front-page.php` handles the front page, `archive-pelatihan.php` the training archive, `single-pelatihan.php` individual training records, `page-{slug}.php` matching pages, and `index.php` the general content fallback. The `Aktivitas` list is a WordPress Page because its URL is also the CPT rewrite base; individual activity records use the content loop in `index.php`.
- WordPress uses the published `Beranda` page as its static front page. `front-page.php` renders that page's Dashboard content and then loads the latest published training and article records from WordPress.
- Edit the homepage's editorial copy in **Pages > Beranda**, in its Custom HTML block. Keep layout changes in theme CSS/PHP; `front-page.php` renders the Dashboard copy plus dynamic training and article sections.
- Article and activity introductions are editable through their Page excerpts. Their listing cards come from published Posts and Aktivitas records; review drafts in the Dashboard before publishing them.
- Set each training's **Status Sertifikasi** in the Pelatihan editor; the menu filters use these terms. The `DEMO LOKAL` non-certification record exists only to verify the filter and is excluded from homepage recommendations and registration. Keep it out of production content.

## Verify changes

1. Save the edited file in VS Code and reload the corresponding page.
2. Hard-refresh with **Ctrl+F5** or **Ctrl+Shift+R**.
3. Open browser DevTools with **F12**. Check **Console** for JavaScript errors and **Network** for failed requests.
4. In **Network**, filter for CSS or JS, open the theme asset, and confirm its request succeeds and its `ver` query changes after the file is saved. The response should contain the latest saved code.
5. Confirm PHP changes in the rendered page or **View Page Source**; PHP source itself is not sent to the browser.

## Backup

Before a large change, create a site backup from the LocalWP site controls and verify the backup completed. This protects the site files and database without creating another theme source folder.
