<?php
/**
 * Reusable Category Card Component
 * @var array $cat
 */
if (isset($cat)):
?>
<a href="<?= base_url('category.php?slug=' . urlencode($cat['slug'])) ?>" class="kk-category-card">
    <div class="kk-category-icon-circle">
        <span class="material-symbols-outlined kk-category-icon"><?= htmlspecialchars($cat['icon']) ?></span>
    </div>
    <span class="kk-category-label"><?= htmlspecialchars($cat['name']) ?></span>
</a>
<?php endif; ?>
