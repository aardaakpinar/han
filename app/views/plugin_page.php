<?php
$pageTitle = page_title($pluginPage['title']);
require __DIR__ . '/../../includes/header.php';
echo '<div class="page-header"><div class="page-header-title"><h1>' . e($pluginPage['title']) . '</h1></div></div>';
echo $pluginPage['render']();
require __DIR__ . '/../../includes/footer.php';
