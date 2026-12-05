<?php
$pageTitle = 'PDF Tool | Finwert';
require __DIR__ . '/includes/header.php';

$toolHtml = file_get_contents(__DIR__ . '/pdf-tool/index.html');
if ($toolHtml === false) {
    http_response_code(500);
    echo '<main class="container" style="padding:160px 0"><h1>PDF Tool is unavailable.</h1></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Reuse the tool interface while leaving its standalone header and footer behind.
$toolHtml = preg_replace('~^.*?(<main id="homeView")~s', '$1', $toolHtml, 1);
$toolHtml = preg_replace('~<footer class="footer">.*?</footer>~s', '', $toolHtml, 1);
$toolHtml = preg_replace('~</body>.*$~s', '', $toolHtml, 1);
$toolHtml = str_replace(
    ['src="vendor/', "workerSrc = 'vendor/", 'src="icons.js?v=16"', 'src="app.js?v=16"'],
    ['src="pdf-tool/vendor/', "workerSrc = 'pdf-tool/vendor/", 'src="pdf-tool/icons.js?v=16"', 'src="pdf-tool/app.js?v=16"'],
    $toolHtml
);
?>
<link rel="stylesheet" href="pdf-tool/style.css?v=16">
<style>
    /* Restore Finwert typography and background outside the self-contained tool. */
    body.corporate-consulting-page { background: #fff; font-family: "Poppins", Arial, sans-serif; }
    .finwert-pdf-tool-shell { min-height: 70vh; padding: 42px 0 70px; background: #f7faff; color: #16284f; font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
    .finwert-pdf-tool-shell .home,
    .finwert-pdf-tool-shell .tool-view { min-height: auto; }
</style>
<div class="finwert-pdf-tool-shell">
    <?php echo $toolHtml; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
