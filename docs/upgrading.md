# Upgrading and Roadmap

This file covers upgrade steps between releases, the planned roadmap, technical debt, and the release checklist.

---

## Updating an existing site

1. Export your settings first: Appearance > Theme Options > Tools > Export.
2. Upload the new zip from Appearance > Themes > Add New > Upload Theme and choose "Replace active with uploaded". By FTP, show hidden files and upload to a temporary folder in `wp-content/themes/`, such as `abrahamic-new`. Send its `.htaccess` files first, so on Apache their rules apply to each file as it arrives. Public assets stay readable, as on the live site, and Nginx relies on its server block rules instead. Then rename the old folder away and the new one into place, one straight after the other, with the admin closed in between.
3. Load one admin page as an administrator. It writes the error pages, and runs the starter content seeder if the release raised `ABR_SEED_VERSION`. The `.htaccess` sections are checked at most hourly, on an admin page: inside that hour they wait for the first admin page after it, or for a save of a changed Theme Option.
4. Read the note below for the version you are moving to. Most releases need nothing else.

---

## Upgrading from 2.96.22 to 2.96.23

Replace the theme files. The seed version rises from 112 to 113, so the next admin page load refreshes the Islam page, the FAQ and three articles, unless you edited them. For one you edited, open Theme Options, Tools to compare it with the new text.

## Upgrading from 2.96.21 to 2.96.22

Replace the theme files. Nothing else to do.

## Upgrading from 2.96.20 to 2.96.21

Replace the theme files. The seed version rises from 111 to 112, so the next admin page load adds a pull quote to each starter article you have not edited.

Articles you edited or wrote keep their stored text and are given a pull quote as they are shown. To choose the sentence yourself, add a Pullquote block.

## Upgrading from 2.96.19 to 2.96.20

Replace the theme files. Nothing else to do.

What changed for you: a starter page or article you edited is no longer overwritten when the theme ships new text, whichever Starter content choice you made. Open Theme Options, Tools to see the items that have a newer bundled text, with a diff. Choose "Take the bundled text" or "Keep mine" for each. "Run the review now" applies the bundled text to the items you have not edited without waiting for a seed version.

To retire an item behind a replacement, add a pair to `inc/seed/supersedes.json`, for example `{ "post": { "old-slug": "new-slug" } }`, and run `php bin/seed-checksums.php`. The map ships empty.

After editing `inc/seed/content.json` or `supersedes.json`, run `php bin/seed-checksums.php`. Without it the guard holds removals and the redirect, and Tools says why.

## Upgrading from 2.96.18 to 2.96.19

Replace the theme files. The seed version rises from 110 to 111, so the next admin page load runs the seeder. In the default `replace` mode it writes the new text of the Bible, Donate and Thank-you pages over the stored text and keeps the old text in a WordPress revision. An owner edit to those three pages is therefore replaced; restore it from the revision. With `keep` mode, only pages that still match their fingerprint refresh. The seeder creates the new article as Scheduled for 5 January 2027.

Open items for the owner:
- The Islam and Mandaeism sections rest on sources other than Davidson (al-Azami, Sahih al-Bukhari 4986 and 4987, Drower, Buckley) and need a human check.
- Davidson's page numbers are the printed pages of Project Gutenberg eBook 30132.

## Upgrading from 2.96.17 to 2.96.18

Replace the theme files. If Theme Options shows a notice about a saved donation link, the old link is not used and has not been changed; the Donate page now opens the site's PayPal link.

## Upgrading from 2.96.16 to 2.96.17

Replace the theme files. Nothing else to do.

## Upgrading from 2.96.15 to 2.96.16

Replace the theme files. Nothing else to do.

## Upgrading from 2.96.14 to 2.96.15

Replace the theme files. Nothing else to do.

Accessibility issue register for this release (WCAG 2.2 AA, measured with axe-core, a keyboard walk, target-size and text-spacing probes):

| Id | Severity | Criterion | Where | Status |
|---|---|---|---|---|
| A11Y-1 | Major | 2.1.1 | Scrolling tables on pages | Fixed |
| A11Y-2 | Major | 1.4.11, 2.4.7 | Focus ring, gold on ivory 2.58:1 | Fixed |
| A11Y-3 | Major | 1.4.11 | Search and newsletter field edges | Fixed |
| A11Y-4 | Major | 2.5.8 | Header submenu toggle 10 by 10 | Fixed |
| A11Y-5 | Minor | 4.1.3 | Copy citation status | Fixed |
| A11Y-6 | Manual | Various | Screen reader smoke test | Open: needs a human with NVDA or VoiceOver |

## Upgrading from 2.96.13 to 2.96.14

Replace the theme files. The new file is `assets/js/lead-list.js`. The Colours tab gains a Lead and list card with category tabs and arrows and motion on, and no accent override. Nothing else to do.

## Upgrading from 2.96.12 to 2.96.13

Replace the theme files. Nothing else changes. On a site in a subfolder, put a copy of `assets/images/favicon.ico` in the domain root, since browsers ask for `/favicon.ico` there.

## Upgrading from 2.96.11 to 2.96.12

Replace the theme files. The new files are `inc/lead-list.php`, `assets/css/lead-list.css` and `tests/lead-list-test.php`. If you edited the Journal or archive template in the Site Editor, your copy wins and shows no lead and list; reset the template to see it, or add the Lead and list block above the query. Nothing else to do.

---

## Upgrading from 2.96.10 to 2.96.11

Replace the theme files, `.htaccess` files included. The new files are `inc/favicon.php` and five in `assets/images/`: `favicon.ico`, `favicon.svg`, `icon-512.png`, `icon-maskable-512.png` and `site.webmanifest`. Load one admin page so the error pages are written again with the icon. Nothing else to do.

If a `favicon.ico` file sits in the site root, the web server sends it and the theme's never runs. Delete it to let the theme answer.

---

## Upgrading from 2.96.9 to 2.96.10

Replace the theme files. The new files are `LICENSE`, `inc/article-parts.php`, `assets/css/article.css` and `tests/article-parts-test.php`. The theme is now licensed GNU GPL version 3 or later; nothing to do for that.

Two switches join the General tab, both on: the "In short" box and the next step in the middle of long articles. Nothing shows in the box until an article has key points; type them in the Key points and review box on its edit screen, with the review date if you want the review note.

---

## Upgrading from 2.96.8 to 2.96.9

Documentation only. Replace the theme files; nothing else to do.

---

## Upgrading from 2.96.7 to 2.96.8

Upload the whole theme folder, the new `.htaccess` files in it included. FTP clients often hide files whose names begin with a dot; turn on "show hidden files" (in FileZilla: Server, Force showing hidden files) before the upload. The new files are `inc/dev-files.php`, `tests/live-logs-test.php` and the `.htaccess` in `tests/` and `bin/`.

On the first page load afterwards the theme removes `.git`, `.claude` and `tests` from its folder on the server. To keep them on a live site run from a git working copy, add `define( 'ABR_KEEP_DOTFILES', true );` to `wp-config.php` first.

The first admin page writes the "Abrahamic: deny direct core files" section into the site's `.htaccess`. If a plugin or the host needs one of those files by address, add `define( 'ABR_ALLOW_CORE_FILES', true );` to `wp-config.php`; the next admin page within the hour takes the section out.

---

## Upgrading from 2.95.0 to 2.96.0

Replace the theme files and load any admin page once as an administrator. Up to 2.95.0 the theme wrote the maintenance notice into `wp-content/php-error.php` and `wp-content/db-error.php` as well as `maintenance.php`, so a fatal error or a database outage told visitors the site was down for maintenance. That first admin page rewrites the theme's own copies with the right page and shows a notice naming the files it repaired. If `wp-content` is not writable, the notice says so; fix the permissions and press Install error pages on Theme Options > Tools. To use the static pages for server errors, add the `ErrorDocument` lines shown on the Tools tab to `.htaccess`.

---

## Upgrading from 2.94.2 to 2.95.0

Replace the theme files. The reading progress bar is on for articles; switch it off or choose more post types on Theme Options > General. With readable search addresses on (Theme Options > Search, the default) and pretty permalinks in use, the first load after the update rebuilds the rewrite rules once. With either off, nothing is rebuilt. If Reading Progress Bar, Unlist Posts & Pages or Pretty Search Permalinks is still active, the theme leaves that feature to the plugin; deactivate the plugin to use the theme's version.

---

## Upgrading from 2.86.1 to 2.88.0

Replace the theme files and load any admin page once. Seed version 104 applies all starter-content changes below (Islamic Dilemma wording, capitalised headings, the Deuteronomy 18 move).

### Security tab

Replace the theme files. The Security tab is on by default: XML-RPC, application passwords and REST writes from outside the browser stop at once.

After the October 2026 attack, the owner checklist:

1. Change the password of every administrator to a long random one used nowhere else, then Log Out Everywhere Else (Users > Profile), or press "Log out all sessions" on the Security tab.
2. Create a new administrator whose name is not the site name, log in as it, and delete the old account, attributing its content to the new one.
3. Press "Revoke all application passwords".
4. Check Plugins for anything not installed by you (auto-posting, AI writers, remote management) and remove it. Check Users for unknown accounts.
5. Run the spam scan, select the results, move them to the trash, then delete the empty spam categories.
6. Purge any page cache, then resubmit the sitemap in Google Search Console.
7. Nothing to do at the server: on Apache the theme writes a "Block xmlrpc.php" section into .htaccess itself, repairs it hourly from the admin, and removes it when XML-RPC is switched back on or the site moves to a theme outside the seven sister themes. Jetpack needs XML-RPC; if Jetpack is ever used, switch "Turn off XML-RPC" off.

If a lock breaks a tool you rely on, `define( 'ABR_SECURITY_LOCK', false );` in wp-config.php turns the three locks off without changing the options.

### Starter content

Replace the theme files and load any admin page once. The seed renames the Deuteronomy 18 article to /journal/prophet-like-moses/, and the old address redirects to it. The sister-site link list in `inc/data/network-links.json` still names the old address, which redirects.

Replace the theme files and load any admin page once. The seed refreshes the Places, Figures and Tanakh pages; with `seed_mode` set to `keep`, an edited page keeps its heading and needs the capital by hand.



---

## Upgrading from 2.86.0 to 2.86.1

Replace the theme files and load any admin page once. Seed version 102 refreshes the Islamic Dilemma page with its new wording, keeping the previous text as a revision (under `seed_mode` `keep`, only an unedited copy is refreshed).

---

## Upgrading from 2.85.1 to 2.86.0

Replace the theme files and load any admin page once. Seed version 101 refreshes the Islamic Dilemma page and retires the two Journal posts on the subject. A post whose text is unchanged moves to the trash, where Posts > Trash can restore it; its address then redirects to the page. A post an editor has changed is left published and counted as "kept" on the Tools tab: it still duplicates the page, so move it to the trash by hand if it should go, and the redirect takes over. With `seed_mode` set to `keep`, an edited Islamic Dilemma page keeps its text and needs the merge by hand. Clear page caches.

---

## Upgrading from 2.84.1 to 2.84.2

Replace the theme files and load any admin page once. Seed version 99 refreshes four articles and one page; with `seed_mode` set to `keep`, an edited item keeps its text and needs the corrections by hand.

---

## Upgrading from 2.84.0 to 2.84.1

Replace the theme files. `assets/fonts/kfgqpc-hafs-uthmanic-script.ttf` gives way to `kfgqpc-hafs-uthmanic-script.woff2`; an upload over the old folder leaves the TTF behind, which nothing reads and which can be deleted. Clear page and CDN caches so visitors fetch the new `theme.css`.

---

## Upgrading from 2.47.0 to 2.47.1

Replace the theme files. A template change only; nothing to reseed.

---

## Upgrading from 2.80.0 to 2.81.0

Replace the theme files, load any page, then open any admin page once to write the new articles' Rank Math fields and tags.

---

## Upgrading from 2.79.1 to 2.80.0

Replace the theme files, load any page, then open any admin page once: that writes the focus keywords, search titles, descriptions and alt text into Rank Math. Clear any page cache. Seventeen articles have new, shorter addresses; their old addresses redirect permanently, but submit the XML sitemap again in Search Console so Google picks up the new ones sooner. Anything you have typed into Rank Math yourself is kept.

---

## Upgrading from 2.79.0 to 2.79.1

Replace the theme files and open any admin page once: the overlapping tag is removed and its articles filed under Interfaith studies.

---

## Upgrading from 2.78.0 to 2.79.0

Replace the theme files, then open any admin page once: that creates the tags and tags every article. Tags you have added yourself are kept.

---

## Upgrading from 2.77.2 to 2.78.0

Replace the theme files, load any page, then open any admin page once to write the new focus keywords.

---

## Upgrading from 2.77.1 to 2.77.2

Replace the theme files and open any admin page once to apply the refined focus keywords.

---

## Upgrading from 2.77.0 to 2.77.1

Replace the theme files and clear any page cache. Check a page or two in Google's Rich Results Test.

---

## Upgrading from 2.76.0 to 2.77.0

Replace the theme files, then open any admin page once: that writes the focus keywords to every article and principal page that has none. Recommended in Rank Math > Titles & Meta > Global Meta: set the separator to "|", so that titles you write in Rank Math follow the same branding as the theme's.

---

## Upgrading from 2.75.1 to 2.76.0

Replace the theme files and clear any page cache. Titles and descriptions you have set in Rank Math are kept exactly as they are; pages without them get the theme's defaults. If you set the Home page title in Theme Options earlier, check it is 37 characters or fewer.

---

## Upgrading from 2.75.0 to 2.75.1

Replace the theme files; the titles change at once. With Rank Math active, also clear any page cache so the new titles are served. Optionally, in Settings > General, set the tagline to "Judaism, Mandaeism, Christianity and Islam" so it follows the site's order where WordPress shows it.

---

## Upgrading from 2.74.2 to 2.75.0

Replace the theme files and load any page. Then check a few pages in Google's Rich Results Test and the Search Console enhancement reports.

---

## Upgrading from 2.74.1 to 2.74.2

Replace the theme files and load any page. Seed version 86 refreshes the FAQ where unedited.

---

## Upgrading from 2.74.0 to 2.74.1

Replace the theme files and load any page. Seed version 85 refreshes Comparative studies and the FAQ where unedited.

---

## Upgrading from 2.73.2 to 2.74.0

Replace the theme files and load any page. Seed version 84 refreshes the FAQ where unedited.

---

## Upgrading from 2.73.1 to 2.73.2

Replace the theme files. No settings change.

---

## Upgrading from 2.73.0 to 2.73.1

Replace the theme files. No settings change.

---

## Upgrading from 2.72.1 to 2.73.0

Replace the theme files and load any page. Seed version 83 adds the two pieces.

---

## Upgrading from 2.72.0 to 2.72.1

Replace the theme files and load any page. Seed version 81 adds the link where the two pages are unedited.

---

## Upgrading from 2.71.0 to 2.72.0

Replace the theme files and load any page. Seed version 80 adds the article, the reference page and the FAQ answer, and refreshes the seven articles of 2.71.0 with corrected quotation marks where unedited.

---

## Upgrading from 2.70.0 to 2.71.0

Replace the theme files and load any page. Seed version 78 adds the seven articles with their featured images, and refreshes five articles' further-reading lines and the Copyright and DMCA page where unedited.

---

## Upgrading from 2.69.0 to 2.70.0

Replace the theme files and load any page. Seed version 76 refreshes the FAQ, Comparative studies, the Glossary and the population article where unedited.

---

## Upgrading from 2.68.1 to 2.69.0

Replace the theme files and load any page. The banners appear on the home page at once; switch them off under Theme Options > Navigation > Home page journey. Seed version 74 adds the banner photographs to the Copyright and DMCA page.

---

## Upgrading from 2.68.0 to 2.68.1

Replace the theme files. The Journal shows twelve articles a page at once; the Reading setting no longer affects it.

---

## Upgrading from 2.67.0 to 2.68.0

Replace the theme files. The section bar appears on the home page at once; edit or switch it off under Theme Options > Navigation > Home page section bar.

---

## Upgrading from 2.66.0 to 2.67.0

Replace the theme files. The front page takes its new order at once.

---

## Upgrading from 2.65.0 to 2.66.0

Replace the theme files and load any page. Seed version 73 runs the starter-content check again, which adds the missing featured images. If an image cannot be added, the check retries every five minutes, and the reason appears under Theme Options > Tools.

---

## Upgrading from 2.64.0 to 2.65.0

Replace the theme files and load any page. Seed version 71 refreshes the Places page and the Copyright and DMCA page where unedited.

---

## Upgrading from 2.63.4 to 2.64.0

Replace the theme files, then open any admin page once: that writes the three maintenance drop-ins to wp-content. Theme Options shows nothing new. If the server does not let WordPress write to wp-content, the drop-ins are skipped and the rest of the theme works as before.

---

## Upgrading from 2.63.3 to 2.63.4

Replace the theme files. The two footer labels change on the first page load.

---

## Upgrading from 2.63.2 to 2.63.3

Replace the theme files. No settings change.

---

## Upgrading from 2.63.1 to 2.63.2

Replace the theme files and load any page. The Knowledge base link in the main menu becomes KB once, with Knowledge Base shown on hover.

---

## Upgrading from 2.63.0 to 2.63.1

Replace the theme files and load any page. The main-menu label changes to Editorial once; the page itself keeps its title.

---

## Upgrading from 2.62.0 to 2.63.0

Replace the theme files and load any page. Seed version 70 refreshes the five site pages where you have not edited them. Then set a contact address under Theme Options > Footer: until one is set, the Contact us page shows visitors no address. Use an address in the site's own name, never a personal one.

---

## Upgrading from 2.61.1 to 2.62.0

Replace the theme files and load any page. Editorial policy and Knowledge base are added once to the end of your main menu if it has room for them; edit them under Theme Options > Navigation.

---

## Upgrading from 2.61.0 to 2.61.1

Replace the theme files. The six site pages now appear in the footer's bottom row; edit them under Theme Options > Navigation > Footer links.

---

## Upgrading from 2.60.0 to 2.61.0

Replace the theme files. The top bar appears at once. Then check two settings the theme does not change on its own:

1. Appearance > Theme Options > Header: if the Donate link points to a personal payment page, replace it with a payment account opened in the site's name, or with @donate.
2. Users > Profile: set the display name to something that does not identify you, and leave the Biographical Info empty.

---

## Upgrading from 2.59.0 to 2.60.0

Replace the theme files and load any page. Seed version 69 adds the article and refreshes the Hajj article and the Copyright and DMCA page.

---

## Upgrading from 2.58.0 to 2.59.0

Replace the theme files and load any page. Seed version 67 adds the article and refreshes two Abraham articles and the Copyright and DMCA page.

---

## Upgrading from 2.57.3 to 2.58.0

Replace the theme files and load any page. Seed version 66 adds the article and refreshes the Nicaea and five-sees articles and the Copyright and DMCA page.

---

## Upgrading from 2.57.2 to 2.57.3

Replace the theme files and load any page. Seed version 65 refreshes the Nicaea article.

---

## Upgrading from 2.57.1 to 2.57.2

Replace the theme files and load any page. Seed version 64 refreshes the Nicaea article.

---

## Upgrading from 2.57.0 to 2.57.1

Replace the theme files and load any page. Seed version 63 adds the article and refreshes the Nicaea article.

---

## Upgrading from 2.56.3 to 2.57.0

Replace the theme files and load any page. Seed version 62 adds the Nicaea article and refreshes "Jesus across the traditions" and the Copyright and DMCA page.

---

## Upgrading from 2.56.2 to 2.56.3

Replace the theme files and load any page. Seed version 61 refreshes the Copyright and DMCA page.

---

## Upgrading from 2.56.1 to 2.56.2

Replace the theme files and load any page. Seed version 60 refreshes the Copyright and DMCA page.

---

## Upgrading from 2.56.0 to 2.56.1

Replace the theme files and load any page. Seed version 59 refreshes the Copyright and DMCA page.

---

## Upgrading from 2.55.3 to 2.56.0

Replace the theme files and load any page. Seed version 58 refreshes the Copyright and DMCA page.

---

## Upgrading from 2.55.2 to 2.55.3

Replace the theme files. The first page load clears any stale pattern cache, so a blank front page recovers at once.

---

## Upgrading from 2.55.1 to 2.55.2

Replace the theme files and load any page. Seed version 57 refreshes the family-tree article's caption.

---

## Upgrading from 2.55.0 to 2.55.1

Replace the theme files and load any page. Seed version 55 refreshes the family-tree article.

---

## Upgrading from 2.54.2 to 2.55.0

Replace the theme files and load any page. Seed version 54 adds the article and refreshes "Who was Abraham?" and the Copyright and DMCA page. The new redirects take effect at once.

---

## Upgrading from 2.54.1 to 2.54.2

Replace the theme files and load any page. Seed version 53 runs the starter-content check once, which replaces the theme's featured photographs whose files are empty or missing on the server.

Optional, for Apache servers: to serve AVIF images in the media library with the proper type as well, add these lines to the `.htaccess` file in the WordPress folder, above the `# BEGIN WordPress` block:

```
<IfModule mod_mime.c>
	AddType image/avif .avif
</IfModule>
```

---

## Upgrading from 2.54.0 to 2.54.1

Replace the theme files and load any page. Seed version 52 runs the starter-content check once, which puts back any featured photograph missing from the media library. If an image still does not appear, Theme Options > Tools lists the reason.

---

## Upgrading from 2.53.2 to 2.54.0

Replace the theme files and load any admin page. Seed version 51 adds the article and refreshes The Sabians of the Qur'an and the Copyright and DMCA page.

---

## Upgrading from 2.53.1 to 2.53.2

Replace the theme files. If wp-config.php contains `define( 'ABR_DISABLE_LOGIN_ADDRESS', true );`, replace it with `define( 'ABR_HIDE_LOGIN', false );`.

---

## Upgrading from 2.53.0 to 2.53.1

Replace the theme files. The login screen switches to the centred layout; choose "Photograph beside the form" on the Login tab to keep the 2.53.0 look.

---

## Upgrading from 2.52.2 to 2.53.0

Replace the theme files, then deactivate Login Logo, WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks if they are installed. The theme takes each feature over with the plugin's own setting: the WPS Hide Login address, the unlisted items, and the search word. A logo placed as `wp-content/login-logo.png` keeps working. If the private login address is lost, add `define( 'ABR_HIDE_LOGIN', false );` to wp-config.php, log in at wp-login.php, and remove the line.

---

## Upgrading from 2.52.1 to 2.52.2

Replace the theme files and load any admin page. Seed version 50 refreshes the revised pages and articles.

---

## Upgrading from 2.52.0 to 2.52.1

Replace the theme files and load any admin page. Seed version 49 refreshes the reworded pages and articles.

---

## Upgrading from 2.51.1 to 2.52.0

Replace the theme files and load any admin page. Seed version 48 adds the article and refreshes the Amman Message article and the Copyright and DMCA page.

---

## Upgrading from 2.51.0 to 2.51.1

Replace the theme files and load any admin page. Seed version 47 refreshes the population article.

---

## Upgrading from 2.50.0 to 2.51.0

Replace the theme files. Styles only; nothing to reseed.

---

## Upgrading from 2.49.1 to 2.50.0

Replace the theme files and load any admin page. Seed version 46 adds the new article with its photographs and refreshes Understanding the Bible and the Qur'an in historical context and the Copyright and DMCA page.

---

## Upgrading from 2.49.0 to 2.49.1

Replace the theme files and load any admin page. The header menu updates automatically if it is still the theme's own default; a customised menu is untouched.

---

## Upgrading from 2.48.0 to 2.49.0

Replace the theme files and load any admin page. Seed version 45 adds the new article with its photographs and refreshes the Copyright and DMCA page.

---

## Upgrading from 2.47.1 to 2.48.0

Replace the theme files and load any admin page. Seed version 44 adds the new article with its photographs and refreshes The king and the Pharaoh and the Copyright and DMCA page.

---

## Upgrading from 2.46.1 to 2.47.0

Replace the theme files. Styles and scripts only; nothing to reseed. The 404 page's and search-results page's full search boxes are unrelated core blocks and are unchanged.

---

## Upgrading from 2.46.0 to 2.46.1

Replace the theme files. Styles only; nothing to reseed.

---

## Upgrading from 2.45.0 to 2.46.0

Replace the theme files and load any admin page. Seed version 42 refreshes the Islam page, the Glossary, and the Amman Message article and its photograph.

---

## Upgrading from 2.44.1 to 2.45.0

Replace the theme files, then load any admin page. New featured-image copies are created as AVIF automatically for any post whose thumbnail was cleared beforehand; without that, existing WebP featured images already in the media library are left as they are; only the bundled [abr_photo] images in page and article content switch to AVIF immediately, since those are served directly from the theme rather than the media library.

If the hosting server's PHP cannot process AVIF (no GD or Imagick AVIF support), the upload and display of new featured images still work; only their automatic thumbnail crops are skipped, and the media library serves the full-size original in their place.

---

## Upgrading from 2.44.0 to 2.44.1

Replace the theme files and load any admin page. Seed version 40 refreshes the Sabians article and the Copyright and DMCA page.

---

## Upgrading from 2.43.0 to 2.44.0

Replace the theme files and load any admin page. Seed version 39 refreshes every Journal article's images and the Copyright and DMCA page's credits.

---

## Upgrading from 2.42.3 to 2.43.0

Replace the theme files. No content changes; nothing to reseed.

---

## Upgrading from 2.42.2 to 2.42.3

Replace the theme files and load any admin page. Seed version 37 refreshes the Donate page.

---

## Upgrading from 2.42.1 to 2.42.2

Replace the theme files and load any admin page. Seed version 36 refreshes the reworded pages.

---

## Upgrading from 2.42.0 to 2.42.1

Replace the theme files and load any admin page. Seed version 35 refreshes the reworded pages.

---

## Upgrading from 2.41.1 to 2.42.0

Replace the theme files and load any admin page. Seed version 34 refreshes the affected pages, including their SEO meta descriptions, on any site still on the theme's own wording; a description you have written yourself is kept.

---

## Upgrading from 2.41.0 to 2.41.1

Replace the theme files and load any admin page. Seed version 33 refreshes the affected footnotes.

---

## Upgrading from 2.40.0 to 2.41.0

Replace the theme files and load any admin page. Seed version 32 refreshes the reordered pages; the header and footer menus update automatically if they are still the theme's own default, and are left alone if customised.

---

## Upgrading from 2.39.0 to 2.40.0

Replace the theme files and load the site once. Seed version 31 refreshes the pages and articles with their new links. Pages you have edited yourself are left as they are.

---

## Upgrading from 2.38.2 to 2.39.0

Replace the theme files and load the site once. Seed version 30 adds the article with its featured image and refreshes the Figures and Copyright and DMCA pages.

---

## Upgrading from 2.38.1 to 2.38.2

Replace the theme files and load the site once. Seed version 29 refreshes the John the Baptist article.

---

## Upgrading from 2.38.0 to 2.38.1

Replace the theme files. Styles only.

---

## Upgrading from 2.37.0 to 2.38.0

Replace the theme files and load the site once. Seed version 28 adds the Sabians article and refreshes the Mandaeism page.

---

## Upgrading from 2.36.0 to 2.37.0

Replace the theme files and load the site once. Seed version 27 refreshes the revised pages and articles.

---

## Upgrading from 2.35.2 to 2.36.0

Replace the theme files and load the site once. Seed version 26 adds two Journal articles with their featured images and refreshes the Copyright and DMCA page.

---

## Upgrading from 2.35.1 to 2.35.2

Replace the theme files and load the site once. Seed version 25 refreshes the Mandaeism and Copyright and DMCA pages.

---

## Upgrading from 2.35.0 to 2.35.1

Replace the theme files and load the site once. Seed version 24 refreshes the Mandaeism, Places and Glossary pages.

---

## Upgrading from 2.34.0 to 2.35.0

Replace the theme files and load the site once. Seed version 23 refreshes the pages and articles that gained Mandaean material and updates three category descriptions that still carry the original wording. Two FAQ anchors changed; nothing in the theme links to the old ones.

---

## Upgrading from 2.33.0 to 2.34.0

Replace the theme files. No starter content changes; the seed version stays at 22.

---

## Upgrading from 2.32.3 to 2.33.0

Replace the theme files and load the site once. Seed version 22 refreshes eight pages with their new photographs and the credits section, and sets a featured image on each starter article that has none. The images are copied into the media library, where they can be replaced like any other upload. Articles that already have a featured image keep it.

---

## Upgrading from 2.32.2 to 2.32.3

Replace the theme files. The only change is the preview image in Appearance > Themes.

---

## Upgrading from 2.32.1 to 2.32.2

Replace the theme files and load the site once. Seed version 21 tightens two sentences on the Privacy policy and Comparative studies pages.

---

## Upgrading from 2.32.0 to 2.32.1

Replace the theme files. Nothing else is needed: any starter content your site is missing arrives on the next visit to the site, and the admin screens report what was added. If your site has been showing the four traditions on the front page without a Mandaeism page, this release fixes exactly that.

---

## Upgrading from 2.31.x to 2.32.0

Replace the theme files and load any admin page. Seed version 20 revises Comparative studies, the FAQ and the Glossary. Nothing existing is removed.

---

## Upgrading from 2.30.x to 2.31.0

Replace the theme files. No data changes; article pages take the new presentation at once.

---

## Upgrading from 2.29.x to 2.30.0

Replace the theme files. No data changes. Pages take the wider column and the larger reading size at once. Custom CSS that assumed a 760px content width should be checked.

---

## Upgrading from 2.28.x to 2.29.0

Replace the theme files and load any admin page. Seed version 19 revises the Mandaeism page. The header changes are stylistic and need nothing from you.

---

## Upgrading from 2.28.0 to 2.28.1

Replace the theme files and load any admin page, which is what creates the Mandaeism page if your site does not have it yet. Until that page exists the front page now omits the links to it instead of showing links that answer "not found". If you deleted the page earlier, restore it from Theme Options > Tools > Starter content.

---

## Upgrading from 2.27.x to 2.28.0

Replace the theme files and load any admin page. Seed version 18 revises the Judaism, Christianity and Islam pages.

---

## Upgrading from 2.26.x to 2.27.0

Replace the theme files and load any admin page. Seed version 17 retitles the starter pages and articles in sentence case; addresses are unchanged, so no redirects are needed. An unedited menu takes the new labels. The tagline is only set on a new site, so change yours under Settings > General if you want the shorter version.

---

## Upgrading from 2.25.x to 2.26.0

Replace the theme files and load any admin page. Seed version 16 revises the Islam, Sacred Texts and Comparative Studies pages.

---

## Upgrading from 2.24.x to 2.25.0

Replace the theme files and load any admin page. Seed version 15 adds the full comparison table to the Comparative Studies page. The front page section shortens by itself; if you customised the front page in the Site Editor, the long table stays in your copy until you reset that template.

---

## Upgrading from 2.23.x to 2.24.0

Replace the theme files and load any admin page. Seed version 14 creates the Mandaeism page and revises the Religions hub, About, the FAQ, the Glossary, Figures and Sacred Texts. An unedited menu gains Mandaeism under Religions and in the footer. This version also corrects the starter content version number, so a site that missed the Tanakh, Christian Bible and Qur'an pages receives them now.

---

## Upgrading from 2.23.0 to 2.23.1

Replace the theme files. An unedited main menu loses the Topics submenu under Journal. If you customised the menu, remove the `- Topics | @topics` line yourself.

---

## Upgrading from 2.22.x to 2.23.0

Replace the theme files. No data changes. If you use tags, their archives take the new layout and articles show the tags they carry; if you use none, nothing changes.

---

## Upgrading from 2.22.0 to 2.22.1

Replace the theme files. No data changes; the header search field behaves correctly on narrow screens.

---

## Upgrading from 2.21.x to 2.22.0

Replace the theme files and load any admin page. The search index is built for every published page and article on the next seeder run, and from Theme Options > Tools if you want it at once. Editing a page updates its entry. If search returns nothing after the upgrade, rebuild the index from Tools.

---

## Upgrading from 2.20.x to 2.21.0

Replace the theme files and load any admin page. Seed version 13 adds three pages beneath Sacred Texts and links them from it. Nothing else changes.

---

## Upgrading from 2.19.x to 2.20.0

Replace the theme files and load any admin page. Seed version 12 renames the section to Journal and moves articles to `/journal/{slug}/` and topics to `/journal/topics/{slug}/`. Earlier addresses redirect. Update any of your own links that point at `/insights/`, and submit the sitemap again in Search Console.

---

## Upgrading from 2.18.x to 2.19.0

Replace the theme files and load any admin page.

1. **Starter pages now take the shipped version.** Where you had edited one, the current version replaces it and your text is kept in that page's revisions (Editor, then the revisions panel).
2. **Retired starter pages move to the trash,** where they can be restored.
3. **To keep your edits instead,** set Theme Options > Tools > "When the theme ships new starter content" to "Keep my edits" before the next update.
4. **Pages you created yourself are never touched,** nor are pages the seeder adopted because they already existed at the same address.

---

## Upgrading from 2.17.x to 2.18.0

Replace the theme files and load any admin page. Seed version 11 rewrites Mecca and Medina as Makkah and Madinah where you have not edited the page. Links to `/reference/places/#mecca` become `#makkah`; update any of your own links that used the old anchors.

---

## Upgrading from 2.16.x to 2.17.0

Replace the theme files and load any admin page. Seed version 10 revises the About page, the Editorial Policy and the article on Kedar where you have not edited them. An edited copy keeps your text; the new wording is in `inc/seed/content.json`.

---

## Upgrading from 2.16.0 to 2.16.1

Replace the theme files and load any admin page. Seed version 9 renames the Site Map page to Sitemap and moves it to `/sitemap/`; `/site-map/` redirects. An unedited secondary menu takes the new label.

---

## Upgrading from 2.15.x to 2.16.0

Replace the theme files and load any admin page. Seed version 8 runs once: the Judaism, Christianity and Islam pages, the Abraham and Jerusalem articles, the Privacy Policy and About take their revised text where you have not edited them, and four new items are created (two articles, the Copyright and DMCA page, and the Thank You page under Donate). Anything you have edited keeps your text; compare it with `inc/seed/content.json` if you want the revisions. Addresses from the site's earlier years now redirect to the pages that carry that material.

---

## Upgrading from 2.14.x to 2.15.0

Replace the theme files. No data changes. The home page hero and three of the sacred places cards now show photographs from `assets/images/photos/`. To use your own, replace the files of the same name, keeping the proportions (hero 6:5, cards 16:10), or edit the `[abr_photo]` calls in Appearance > Editor > Patterns.

---

## Upgrading from 2.13.x to 2.14.0

Replace the theme files. No data changes. The header gains a light and dark switch, and small gold labels take a slightly darker gold in light mode. To remove the switch, or to start visitors in dark, use Theme Options > Header. Custom CSS that sets colours directly will not follow dark mode; move those declarations onto the theme's `--abr-` variables.

---

## Upgrading from 2.13.0 to 2.13.1

Replace the theme files. No data changes. If you had customised the front page in the Site Editor before this release, the old guidance line may be saved inside your copy; delete that line from the hero panel, or reset the Front Page template.

---

## Upgrading from 2.12.x to 2.13.0

Replace the theme files. No data changes. The shared heritage section gains a faint symbols watermark; to remove it, add `.abr-heritage::after { display: none; }` to Additional CSS.

---

## Upgrading from 2.12.0 to 2.12.1

Replace the theme files. On the next page load the header Donate button, if still set to `@donate`, switches once to the owner's payment page. An empty Donation link now falls back to that address. To send the header button to the Donate page, set its link to `@donate` again; it will stay.

---

## Upgrading from 2.11.x to 2.12.0

Replace the theme files and load any admin page. Seed version 7 creates the Donate page at `/donate/`. The red Donate button appears in the header at once; add your payment link under Theme Options > Header so the Donate page shows a Donate now button. The bar above the header is gone; the same site links remain in the footer. An unedited secondary menu gains Donate.

---

## Upgrading from 2.10.x to 2.11.0

Replace the theme files and load any admin page. Unedited menus switch to the new arrangement: content in the main menu, site links in the secondary menu (shown above the header, in the footer's bottom row and in the phone menu). If you customised a menu, move About, Contact, policy and Knowledge Base links into the Secondary menu field and remove them from the footer columns. The Terms page is retitled if unedited.

---

## Upgrading from 2.9.x to 2.10.0

Replace the theme files and load any admin page. Seed version 5 runs once.

1. **Addresses change.** Articles move from `/articles/…` to `/insights/…`, topics to `/insights/topics/…`, and the reference pages from `/knowledge-base/…` to `/reference/…`. Every earlier address answers with a 301. Sites using a custom permalink structure keep it; only the two pages are renamed.
2. **Titles change** on the Articles page (now Insights) and the Knowledge Base page (now Reference), if you have not edited them. If you have, rename them yourself for consistency.
3. **Menus.** Unedited menus switch to the new defaults, including the Knowledge Base link to knowislam.wiki. If you customised a menu, replace `Articles` with Insights, `Knowledge Base` with Reference, and add `Knowledge Base | https://knowislam.wiki/` where you want it.
4. **Links in your own pages** that point to earlier addresses still work through redirects. Theme Options > Tools lists them; choose Update links.
5. **Search Console.** Submit the sitemap again so the new addresses are crawled promptly.

---

## Upgrading from 2.8.x to 2.9.0

Replace the theme files and load any admin page. Seed version 4 refreshes About, Editorial Policy, Research, Comparative Studies and Sacred Texts where unedited. If you edited About or Editorial Policy, compare them with the new starter text in `inc/seed/content.json`. To show a Further reading list on articles, add links under Theme Options > Navigation.

---

## Upgrading from 2.7.x to 2.8.0

Replace the theme files and load any admin page. The seeder runs once for seed version 3: the Judaism, Sacred Texts and Glossary pages take their revised text if unedited; edited copies keep their text. Hebrew already on the site switches from the visitor's system font to the bundled Noto Serif Hebrew.

---

## Upgrading from 2.6.x to 2.7.0

Replace the theme files. No data changes. `eb-garamond-translit*.woff2` are replaced by `eb-garamond-supplement*.woff2`; a server cache or CDN that pinned the old file names should be cleared. The two new block styles appear in the editor's Styles panel for paragraphs, quotes and headings.

---

## Upgrading from 2.5.x to 2.6.0

Replace the theme files. No data changes. The AR mark appears beside the site name in the header and footer. To keep the text-only logo, choose "Name only" under Theme Options > Header. If the site has a Site Icon, browsers keep showing it; otherwise the AR mark becomes the browser icon.

---

## Upgrading from 2.4.x to 2.5.0

Replace the theme files. No data changes.

1. **Main menu.** If you never edited the header menu, the new five-link menu with dropdowns appears automatically. If you did, the site shows your first five top-level links; open Theme Options > Navigation, where a notice explains, and place the rest under a parent with a leading dash or in the secondary menu.
2. **Secondary menu.** A slim bar above the header shows quick links from 1024 pixels up. Empty the Secondary menu field to hide it.
3. **Tablet landscape.** Between 1024 and 1279 pixels the menu now shows inline; the overlay panel appears below 1024 pixels.

---

## Upgrading from 2.3.x to 2.4.0

Replace the theme files and load any admin page. The seeder runs once for seed version 2.

1. **Addresses change.** Starter pages move into their sections (for example `/judaism/` becomes `/religions/judaism/`, `/glossary/` becomes `/knowledge-base/glossary/`, `/contact/` becomes `/about/contact/`). Articles move to `/articles/{slug}/` and topics to `/articles/topics/{slug}/` when the site has no published articles of its own. Every earlier address answers with a 301 to the new one.
2. **Your edits are kept.** Starter items you edited keep their text; only their address and parent change. Unedited items take the revised text. Pages you created yourself are not moved.
3. **The Guides page becomes Religions** at `/religions/`.
4. **Five pages are added:** Knowledge Base, History and Timeline, Frequently Asked Questions, Topics and Site Map.
5. **Old links inside edited pages** still work through redirects. Open Theme Options > Tools, where a notice lists them, and choose Update links.
6. **Menus.** The header menu and footer columns now come from Theme Options > Navigation. If you had customised the header menu in the Site Editor, copy your links into the Navigation tab.
7. **Search.** If Yoast SEO, Rank Math or another SEO plugin is active, the theme leaves search output to it. Otherwise review the Search tab and submit `/wp-sitemap.xml` in Google Search Console.
8. **Custom permalinks.** If your site uses its own structure, the theme leaves it alone and System information says so. The theme's links still work, because they follow the pages.

---

## Upgrading from 2.2.x to 2.3.0

Replace the theme files. On the next admin page load, the starter content seeder runs once.

1. **Pages and articles** listed in `ssot.md`, section 12, are created where no page or post with the same address exists. Existing pages with those addresses are kept unchanged and recorded, so they are never replaced later.
2. **Permalinks** change to post names only if the site still uses plain permalinks.
3. **WordPress's sample post and page** move to the trash only if never edited.
4. **Front page and posts page** are set only if the site shows latest posts and has no front page chosen.
5. **To upgrade without starter content**, first add a must-use plugin (for example `wp-content/mu-plugins/abrahamic-no-seed.php`) containing:
   ```php
   <?php
   add_filter( 'abr_seed_enabled', '__return_false' );
   ```
6. Review the result under Appearance > Theme Options > Tools > Starter content. Anything deleted there stays deleted.
7. Set the contact address under Theme Options > Footer; until then the Contact page shows no address to visitors.

---

## Upgrading from 2.2.0 to 2.2.1

Replace the theme files. The Sabon font files are renamed only in part: the four Latin files keep their names, and four `-ext` files are added. Clear any page or CDN cache so visitors receive the new `@font-face` rules.

---

## Upgrading from 2.1.x to 2.2.0

1. Replace the theme files. Saved options carry over.
2. The settings screen is now Appearance > Theme Options. Bookmarks to the old address redirect.
3. The logo, header button and footer wording now come from Theme Options. Their defaults match the 2.1 text, so the site looks the same after upgrading.
4. If the header or footer was edited in the Site Editor, the edited copy is stored in the database and keeps its old fixed text. To use the new options, open the part in Appearance > Editor and choose Reset, or replace the logo, button, footer brand and bottom-line blocks with Custom HTML blocks holding `[abr_logo]`, `[abr_header_cta]`, `[abr_footer_brand]`, `[abr_copyright]` and `[abr_footer_note]`.
5. Custom admin code that read `abrSchemes` should read `abrOptions.schemes`.

---

## Upgrading from 2.1.0 to 2.1.1

Replace the theme files. Only licence metadata and documentation changed.

---

## Upgrading from 2.0.x to 2.1.0

Replace the theme files. Facebook, X, Instagram and YouTube URLs saved under 2.0 keep their keys and need no action. Any custom CSS that targeted `.abr-social a` directly should allow for the new list markup (`ul.abr-social > li > a`).

---

## Upgrading from 2.0.0 to 2.0.1

Replace the theme files. No settings, templates or identifiers changed.

---

## Upgrading from 1.x to 2.0.0

Version 2.0.0 renames the theme, so WordPress treats it as a new theme in a new folder.

1. Upload `abrahamic-2.94.0.zip` (or any 2.x package) under Appearance > Themes > Add New > Upload Theme. It installs to `wp-content/themes/abrahamic/`.
2. Activate **Abrahamic**. Saved settings are copied from `ar_options` to `abr_options` automatically.
3. Check Appearance > Abrahamic and confirm the colour scheme, newsletter and social values.
4. Site Editor changes are stored against the theme slug and do not carry over. If the front page, header or footer was edited under 1.x:
   - switch back to "Abrahamic Religions" temporarily;
   - in Appearance > Editor, open each edited template or part and copy its blocks;
   - switch to Abrahamic and paste them into the same template or part.
5. Navigation menus created in the Site Editor are stored separately and remain available in the Navigation block's menu picker.
6. Once satisfied, delete the old theme under Appearance > Themes.
7. The legacy option row stays in the database for rollback. Remove it when no longer needed:
   ```
   wp option delete ar_options
   ```
8. Any custom CSS or code that targeted `ar-` classes, `ar_` functions or `[ar_…]` shortcodes must be updated to the `abr` prefix. See `ssot.md`, section 2.

---

## Mobile-first audit, 2.96.17

Measured with Playwright at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels on 16 page types (home, article, long-title article, category, Journal, search with and without results, 404, login, timeline, comparisons, figures, Qur'an, FAQ, contact, donate). Axe 4 with WCAG 2.0 to 2.1 AA and best-practice tags.

| Finding | Severity | Risk of the fix | Status |
|---|---|---|---|
| Long article title, excerpt and links widened the page (34 px at 320; 380 to 643 px at 768 to 1280) | High | Low | Fixed |
| "Back to top", article-head category, topic and tag links, next-post link under 24 px high | Medium | Low | Fixed |
| Footnote back-arrow relies on colour alone (axe `link-in-text-block`) | Medium | Low | Fixed |
| Menu button has no `aria-expanded` | Medium | Medium (JS) | Fixed |
| Header and sub-navigation fill a third of a landscape phone | Low | Medium | Fixed |
| Search field lacks `enterkeyhint` | Low | Low | Fixed |
| Card heading links, some footer links and menu items are 24 to 43 px high | Low | Medium | Open |
| Kickers and labels at 12.5 to 12.8 px, card paragraphs at 15.5 px, footer text at 14.2 px | Low | Medium | Open |
| Several `max-width` blocks in `theme.css` (about lines 203, 331, 760, 891, 1037, 1043) could be mobile-first `min-width` blocks | Low | High | Open |
| Login screen: password field and reveal button overlap; axe landmark and region notes | Low | None (core) | Not ours |

Overflowing pages, before and after, out of 16:

| Width | 320 | 360 | 375 | 390 | 414 | 480 | 768 | 1024 | 1280 |
|---|---|---|---|---|---|---|---|---|---|
| Before | 1 | 0 | 0 | 0 | 0 | 0 | 1 | 1 | 1 |
| After | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |

Targets under 24 px (all pages): 28 before, 16 after at phone widths (the remainder are the hidden skip link and inline links). Layout shift stayed at 0.0008 or less. No new axe violation appeared.

### For manual review

- The landscape rule in `theme.css` (`max-height: 480px` and landscape) sets the header and `.abr-subnav` to `position: static`. Check it on a real phone in landscape and on a short desktop window.
- The `aria-expanded` observer at the end of `assets/js/theme.js` watches the `is-menu-open` class of the core navigation overlay. A WordPress release that renames that class stops the sync without any other effect.
- Colour contrast on the footer tagline and text reads low in some axe runs, taken while the scroll-reveal fade is in progress. Re-test once at rest.
- Raising the 12.5 to 15.5 px labels and card text to 16 px changes the look of the cards. The owner decides.

### Remaining risks

- Targets between 24 and 44 px pass WCAG 2.2 AA but fall short of the 44 px comfort size.
- The converted `min-width` queries are a larger change and carry desktop risk, so each needs its own before and after at 1024 and 1280.

---

## Roadmap

These are plans, not promises. Each item rests on something on record: the code, the server logs, a documented limit, or a feature another of the owner's themes already has. Items leave this list when they ship and go into `changelog.md`. GitHub had no open issues or pull requests when this list was last checked (2026-11-05).

### Next

- Convert the remaining desktop-first `max-width` blocks in `theme.css` to `min-width`, one block at a time, with 1024 and 1280 screenshots before and after. Found in the 2.96.17 audit.
- Lift card heading links, footer links and menu items to 44 px on touch screens. Found in the 2.96.17 audit.
- Keep the root `.htaccess` sections on a network when one site leaves the theme. `abr_sec_remove_htaccess()` runs on any site's `switch_theme`, so the shared file loses both sections until another site's hourly check puts them back.
- Security headers on front-end responses (`X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`, with HSTS as an opt-in). The bestofislam theme sends them from `inc/security-headers.php`; this theme sends none.
- A translation template, `languages/abrahamic.pot`, for the settings screen and shortcode strings. The strings are already wrapped; the injil.help and compelling-evidence themes ship a `languages/` folder and this one does not.

### Later

- Server-rendered blocks for the option and structure shortcodes, so the Site Editor shows a preview. The `abrahamic/lead-list` block (2.96.12) has the same gap: the editor shows a placeholder for it. Waits on a block registration layer; the bestofislam theme has one in `blocks/` to learn from. Listed under technical debt below.
- Licence terms for Arslan Wessam, or an OFL Diwani face in its place. Waits on the font's author; needed before the theme goes anywhere beyond this site.
- 3.0.0: remove `abr_migrate_legacy_options()` and every reference to `ar_options`, and raise the PHP floor. Waits until no site still carries a 1.x settings row.
- An accessibility audit against WCAG 2.2 AA, gold on ivory in every colour scheme included. Carried over from the earlier 2.11.x plan; no audit is on record yet.

### Ideas

- An automatic contents list built from the headings, for articles written without the authored `.abr-toc` block. The islamicdilemma and compelling-evidence themes build theirs server-side.
- Notes from the WordPress Footnotes block in the Article's `citation`. `abr_schema_notes()` reads only the `abr-notes` list the starter articles use.
- Glossary terms linked in the running text. The bestofislam and compelling-evidence themes do this; here the Glossary is a page of its own.
- Share links under articles, as the injil.help theme has (`inc/share.php`).
- Answer the bare `/wp-json/oembed/1.0/embed` probes earlier. The October and November 2026 logs show 381 of them answering 404 with a full WordPress load each.
- Editors reorder the footer's social icons from the Social tab. Today the order is fixed by the registry in `inc/social.php`.
- Glossary, Figures and Places as their own post types with archives, feeding the front page cards. Weigh against the rule of one owner page per subject.

---

## Technical debt

| Item | Location | Priority | Notes |
|---|---|---|---|
| Placeholder links remain inside the header Navigation block | `parts/header.html` | Low | The site replaces them from Theme Options; editing the block in the Site Editor has no effect on the live menu |
| Pattern copy is not wrapped for translation | `patterns/*.php` | Low | English-only site; revisit if a Malay or Arabic edition is planned |
| Overlay fix depends on `:has()` | `assets/css/theme.css` | Low | Browsers without `:has()` (Safari before 15.4) show the menu confined to the header bar |
| Arslan Wessam carries no licence terms | `assets/fonts/arslan-wessam.woff2` | Medium | Confirm terms with the author, or replace it with an OFL Diwani or Thuluth face, before distributing the theme beyond this site |
| Edited starter items never receive revised text | `inc/seed.php` | Low | By design; a side-by-side comparison in Tools would let editors merge revisions by hand |
| Scheme colours are printed as an inline style block | `functions.php` | Low | House rule prefers no inline CSS; consider writing the scheme to a generated stylesheet in uploads |
| Option-driven and structure shortcodes show as text in the Site Editor | `parts/`, `templates/` | Low | On the roadmap under Later |
| Legacy redirects look up earlier addresses on each 404 | `inc/redirects.php`, `inc/seed/legacy-paths.json` | Low | 48 entries in `legacy-paths.json`; cache the map if the list grows |
| Legacy option row | database | Low | Removed by hand (see step 7 above); code removal scheduled for 3.0.0 |

---

## Release checklist

1. Update every version location listed in `ssot.md`, section 3.
2. Add the release to `changelog.md` and to the `== Changelog ==` section of `readme.txt`.
3. Update `ssot.md`: current version, release date, and any changed identifiers, tokens, breakpoints, settings or decisions.
4. Update this file: move delivered roadmap items out, add new debt, and add upgrade steps if anything breaks compatibility.
5. Update `readme.md` where structure, requirements or behaviour changed.
6. Lint every PHP file (`php -l`) and every script (`node --check`), and run every test: `for t in tests/*.php; do php "$t" || exit 1; done`.
7. If starter content changed, add the new items with a new `since` value, raise `ABR_SEED_VERSION`, and update the inventory in `ssot.md`, section 12. Never rename an existing seed key.
8. Confirm the package holds the eight Sabon files in `assets/fonts/` and that Tools > System information reports "Bundled (8 files)".
9. Render the front page at 320, 390, 768, 1024, 1280 and 1440 pixels; confirm no horizontal overflow and a single-row header; open and close the overlay menu on phone and tablet widths.
10. Run the seeder on a fresh WordPress install, crawl the site, and confirm: every internal link returns 200; one `h1`, a unique title and a unique description of 130 characters or fewer on every page; a canonical address and breadcrumbs on every inner page; valid structured data; robots.txt and every sitemap address; a 404 status on the 404 page. Repeat on a site upgraded from the previous release and confirm the earlier addresses redirect.
11. If `assets/images/logo-mark.svg` changed, regenerate `logo.png`, `icon-192.png`, `icon-512.png`, `icon-maskable-512.png`, `apple-touch-icon.png`, `favicon-32.png` and `favicon.ico` from it, copy it to `favicon.svg`, and refresh `screenshot.png`.
12. Package the theme with `git archive --format=zip --prefix=abrahamic/ -o abrahamic-x.y.z.zip HEAD`. `.gitattributes` leaves `.claude/` out; check with `unzip -l` that no `CLAUDE.md` or `FARUQI.md` is in it.
