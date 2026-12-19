# Changelog

Every entry says what changed, which files changed, and whether the database changed, so you can apply it to an app you've already built. The steps are in `UPGRADE.md`.

How to read an entry:

- **Security** entries state how serious the problem is. Apply them straight away.
- **Files** lists every changed file. Files in `app/lib/` are replaced whole. For a file you own (`public/`, `app/views/`, `app/config.php`), the entry shows the lines before and after, so you can make the same edit by hand.
- **Database** names any new migration. "None" means there's nothing to run.

## 1.2.0 — 2026-12-19

**Visitors see your CSS and JavaScript changes straight away.** Browsers keep these files for a week, so a change could take that long to reach returning visitors unless you remembered to add `?v=2` by hand. A new feature, so this release is optional. Not a security release.

- The new `asset_url()` function adds a version number made from the file's contents, such as `app.css?v=44ffc19452`. It changes only when the file does, so unchanged files still come from the browser's cache.
- Both layouts use it for `app.css` and `app.js`. You can use it for your own files too.

**Before you update:** search your own code for `function asset_url`. If you already have a function with that name, rename yours first, or the whole app stops with a "Cannot redeclare" error.

**Files:** `app/lib/helpers.php` (replace), `VERSION`, and the documentation. The layouts are yours, so edit them by hand, and only after replacing `helpers.php`: they need the new function. `public/.htaccess` has a comment change only. **Database:** none.

In both `app/views/layouts/app.php` and `auth.php`:

```php
// before
<link rel="stylesheet" href="assets/css/app.css">
<script src="assets/js/app.js" defer></script>
// after
<link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
<script src="<?= e(asset_url('assets/js/app.js')) ?>" defer></script>
```

If you added `?v=2` or similar to those lines, it goes: the version number is automatic now.

**Optional: `AGENTS.md`.** Its helper list now includes `asset_url()`. Add it to yours so AI assistants use it.

## 1.1.0 — 2026-12-19

**Trusted Types, a site icon, and dark mode declared sooner.** New features, so this release is optional. Not a security release.

- **Trusted Types setting.** With `security.trusted_types` on, the browser refuses JavaScript that turns text into HTML, such as `element.innerHTML = "..."`. That's a common way for attackers to get code into a page. It's on in new downloads. In an existing app it stays off until you add the setting, because it could stop scripts you've written.
- **A site icon.** Browsers ask for `/favicon.ico` by themselves, and without one each request built a whole "Page not found" page.
- **Dark mode is declared in the HTML**, before the CSS arrives, to help avoid a white flash.

**Files:** `app/lib/http.php` (replace), `VERSION`, and the documentation. New: `public/favicon.svg` and `public/favicon.ico`. The edits below are in files you own, so make them by hand. Each one works without the others. **Database:** none.

**1. Trusted Types (optional).** First search your own JavaScript for `innerHTML`, `outerHTML`, `insertAdjacentHTML`, `document.write`, `srcdoc`, `DOMParser`, `eval`, and code that sets a script's `src` or text. Trusted Types blocks all of them. Core's own script uses none. Then add this to the `security` section of `app/config.php`, and click through your app with the browser's console open:

```php
        // Trusted Types: the browser refuses JavaScript that turns text into HTML
        // (element.innerHTML = "..."), a common way for attackers to get code into
        // a page. Use textContent or createElement() instead. Browsers without
        // Trusted Types ignore this.
        'trusted_types' => true,
```

If something breaks, set it to `false` while you fix the script.

**2. Site icon.** Copy the two new files into `public/`, unless you have your own. In both `app/views/layouts/app.php` and `auth.php`, add this above the `<link rel="stylesheet"` line:

```html
    <link rel="icon" href="favicon.ico" sizes="32x32">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
```

**3. Dark mode.** In both layouts, add this below the `<meta name="viewport"` line. Skip it if you removed dark mode from `app.css`.

```html
    <meta name="color-scheme" content="light dark">
```

**4. Optional: `AGENTS.md`.** It now tells AI assistants not to put data into `innerHTML`. Copy that rule into yours, especially if you turn Trusted Types on.

## 1.0.3 — 2026-12-19

**Accessibility fixes.** Not a security release. These make an app easier to use with a keyboard, a screen reader or low vision:

- The Sign out button had no name for screen readers on screens 820px wide or less.
- The focus ring and the edges of inputs were too faint (under the 3:1 minimum), and the focus ring disappeared in Windows high contrast mode. Inputs and secondary buttons now have visibly darker edges.
- "Skip to content" on error pages opened the home page. Those pages have no menu to skip, so it's gone from them.
- Password hints are linked to their fields, and the Show/Hide button no longer announces two states at once.
- After a failed submit, the cursor goes to the first field with an error.
- A long name with no spaces made the dashboard and settings pages scroll sideways.

**Files:** `app/lib/helpers.php` (replace), `VERSION`, and the documentation. Everything below is in files you own, so make the edits by hand. Each numbered edit works without the others. **Database:** none.

**1. Sign out button and long names.** In `public/assets/css/app.css`, inside `@media (max-width: 820px)`:

```css
  .sidebar-logout .nav-link span {
    display: none;
  } /* icon only */
```

becomes

```css
  /* Icon only, but screen readers still need the words: hide them from view
     instead of removing them with display: none. */
  .sidebar-logout .nav-link span {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip-path: inset(50%);
    white-space: nowrap;
  }
```

Add these lines to the existing `.topbar-user-name` and `.welcome h2` rules:

```css
.topbar-user-name {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.welcome h2 {
  overflow-wrap: anywhere;
}
```

**2. Focus ring and borders.** In `public/assets/css/app.css`. If you changed the colours to your own, keep yours for `--border-strong` but check it has at least 3:1 contrast with `--surface`.

```css
/* before, in the first :root */
--border-strong: #cfd4df;
--focus-ring: 0 0 0 3px rgb(79 70 229 / 0.35);
/* after */
--border-strong: #7d8698;
--focus-ring: 0 0 0 2px var(--surface), 0 0 0 4px var(--primary);

/* before, in the dark mode :root */
--border-strong: #353e50;
--focus-ring: 0 0 0 3px rgb(129 140 248 / 0.45);
/* after: delete the --focus-ring line, it now follows dark mode by itself */
--border-strong: #6b7690;

/* before, in both :focus-visible and input:focus, select:focus, textarea:focus */
outline: none;
/* after */
outline: 2px solid transparent;
```

In `@media (max-width: 820px)`, add `padding: 4px;` to `.sidebar-nav`, so the ring isn't cut off.

**3. Skip link.** In `app/views/layouts/auth.php`:

```php
<a class="skip-link" href="#main">Skip to content</a>
```

becomes

```php
<?php if (empty($baseHref)): ?>
    <a class="skip-link" href="#main">Skip to content</a>
<?php endif; ?>
```

**4. Forms.** In `app/views/pages/register.php` and `reset-password.php`:

```php
// before
field_attrs($errors, 'password')
<p class="hint">
// after
field_attrs($errors, 'password', 'password-hint')
<p class="hint" id="password-hint">
```

In `app/views/pages/settings.php`:

```php
// before
field_attrs($pw, 'new_password')
<p class="hint">
// after
field_attrs($pw, 'new_password', 'new_password-hint')
<p class="hint" id="new_password-hint">
```

In `public/assets/js/app.js`, delete the two lines that start with `button.setAttribute("aria-pressed"`, and add this above the comment "If the user comes BACK to this page":

```js
document.querySelector('[aria-invalid="true"]')?.focus();
```

**5. Optional: `AGENTS.md`.** It now says AI assistants may run `npx modern-web-guidance` to look up current guidance, because that adds nothing to your app. To allow it in yours, copy the "Agent tooling is not a dependency" rule.

## 1.0.2 — 2026-10-11

**Two Core apps on one computer no longer sign each other out.** Every Core app used the same session cookie name, `app_session`. Browsers keep cookies per host, not per folder, so two apps at `http://localhost/app-one/` and `http://localhost/app-two/` overwrote each other's cookie: signing in to one signed you out of the other, with no error to explain it. A live site rarely hits this, since it usually has a domain to itself. Anyone with more than one app on their own computer hits it straight away.

- `session.name` may now be empty. When it is, the cookie name is made from the project's folder path (`app_` plus 10 characters of a SHA-256 hash), so every app gets its own with nothing to set.
- The empty value is the new default in `app/config.php`. An app that already has `'name' => 'app_session'` keeps it and behaves exactly as before.
- Moving a project to a different folder changes the generated name, which signs everyone out once. Set `session.name` yourself if that matters.

**Files:** `app/lib/session.php` (replace), `VERSION`, `README.md`, `UPGRADE.md`. `app/config.php` is yours; to take the new default, change one line under `session`:

```php
// before
'name' => 'app_session',
// after
'name' => '',
```

Or set your own name, such as `'dogwalker_session'`. **Database:** none.

## 1.0.1 — 2026-10-06

**SQLite now applies new migrations by itself.** In 1.0.0 a SQLite database created its tables on the first request, but a migration added later needed `php bin/install.php`. On a host with no command line there was no way to run it, and SQLite has no phpMyAdmin to fall back on. Now a file in `database/migrations/sqlite/` is applied on the first request that uses the database after the file appears.

- All pending migrations run in one transaction. If any statement fails, nothing is changed, the error is shown and written to `storage/logs/app.log`, and the next request tries again once you've fixed the file.
- A file lock stops two simultaneous visitors applying the same migration twice.
- The check costs one folder listing and one small query per request.
- MySQL is unchanged: run `php bin/install.php` or import the file in phpMyAdmin.

One thing to check before you update: if `database/migrations/sqlite/` holds a file you have deliberately not applied, it will be applied. Move it out of the folder first.

**Files:** `app/lib/db.php` and `bin/install.php` (replace; the second is a comment change only), `VERSION`, `README.md`, `UPGRADE.md`, `database/migrations/README.md`. **Database:** none.

## 1.0.0 — 2026-10-02

First release of VanillaSaaS Core.

- Registration, sign-in, sign-out, forgot/reset password, account settings, account deletion
- Hardened sessions with idle and absolute timeouts; sign out other devices on password change
- CSRF protection, database-backed rate limiting, Argon2id hashing with bcrypt fallback
- Content-Security-Policy and security headers; private folders outside the web root
- SQLite (auto-installed) and MySQL/MariaDB schemas, with run-once migrations for later changes
- Responsive dashboard layout with automatic dark mode
- Core's code (`app/lib/`) kept separate from yours (`app/custom.php`, `public/`, `app/views/`) so updates are file replacements
- MIT licence

**Files:** all new. **Database:** baseline schema, no migrations.
