<?php
$pageTitle = page_title('Members');
$__nav = 'members';
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-header">
    <div class="page-header-title">
        <h1>Members</h1>
        <p class="lead">The 100 most active people, ranked by threads and replies.</p>
    </div>
</div>
<ol class="member-list">
    <?php foreach ($members as $m): ?>
    <li>
        <?= avatar($m['username']) ?>
        <div>
            <a href="<?= e(url('profile/' . rawurlencode($m['username']))) ?>"><?= e($m['username']) ?></a>
            <?= role_badge($m['role']) ?>
            <small>Joined <?= time_tag((int)$m['created_at']) ?></small>
        </div>
        <span><strong><?= compact_number((int)$m['threads']) ?></strong> threads</span>
        <span><strong><?= compact_number((int)$m['replies']) ?></strong> replies</span>
    </li>
    <?php endforeach; ?>
</ol>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
