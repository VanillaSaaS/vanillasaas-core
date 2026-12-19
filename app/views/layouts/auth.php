<?php
/**
 * =============================================================================
 *  app/views/layouts/auth.php — LAYOUT FOR SIGNED-OUT PAGES
 * =============================================================================
 *  A centred card: sign in, register, password reset, error pages.
 *
 *  Variables:
 *    $title    page title (string)
 *    $content  the rendered page, injected by view()
 *
 *  Note: no inline <script> or style="" anywhere. Our Content-Security-Policy
 *  blocks them (deliberately — see app/lib/http.php).
 * =============================================================================
 */
$appName = (string) config('app.name');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <?php if (!empty($baseHref)): ?>
        <!-- Set only on error pages: makes the relative links below resolve
             from the app's own folder, whatever address the error is shown at. -->
        <base href="<?= e($baseHref) ?>">
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Dark mode is supported: says so before the CSS arrives, to help avoid a white flash. -->
    <meta name="color-scheme" content="light dark">
    <meta name="robots" content="noindex">
    <title><?= e($title ?? $appName) ?> · <?= e($appName) ?></title>
    <!-- The tab icon. Replace both files in public/ with your own. -->
    <link rel="icon" href="favicon.ico" sizes="32x32">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <!-- asset_url() adds a version number, so visitors get your changes straight away. -->
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
    <script src="<?= e(asset_url('assets/js/app.js')) ?>" defer></script>
</head>
<body class="layout-auth">
    <?php if (empty($baseHref)): ?>
        <!-- Not on error pages: their <base> would send #main to the home page,
             and there's no menu to skip. -->
        <a class="skip-link" href="#main">Skip to content</a>
    <?php endif; ?>

    <header class="auth-header">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true"></span>
            <?= e($appName) ?>
        </a>
    </header>

    <main id="main" class="auth-main">
        <div class="auth-card">
            <?= partial('flash') ?>
            <?= $content /* already escaped by the page template */ ?>
        </div>
    </main>

    <footer class="auth-footer">
        &copy; <?= date('Y') ?> <?= e($appName) ?>
    </footer>
</body>
</html>
