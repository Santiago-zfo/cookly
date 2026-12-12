<?php
/**
 * app/Views/layouts/footer.php
 * ------------------------------------------------------------
 * Pie de página HTML reutilizable.
 * Cierra el <main>, el .page-shell y el <body>.
 * ------------------------------------------------------------
 */

?>
    </main><!-- /dashboard -->
</div><!-- /page-shell -->

<footer class="site-footer">
    <p>© <?= date('Y') ?> Cookly · Comparte tu sazón 🍳</p>
</footer>

<script>window.COOKLY = {
    baseUrl: <?= json_encode(Path::baseUrl(), JSON_UNESCAPED_SLASHES) ?>,
    pagesUrl: <?= json_encode(Path::page(), JSON_UNESCAPED_SLASHES) ?>,
    assetsUrl: <?= json_encode(Path::url('public'), JSON_UNESCAPED_SLASHES) ?>
};</script>
<script src="<?= Path::asset('JS/main.js') ?>"></script>
</body>
</html>
