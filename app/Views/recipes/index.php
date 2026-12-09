<section class="panel">
    <div class="section-heading">
        <h2>Mis recetas</h2>
        <a class="submit-btn" href="<?= Path::page('receta_crear.php') ?>">+ Nueva receta</a>
    </div>

    <?php if (empty($mis_recetas)): ?>
        <div class="empty-state"><p>🍽️ Aún no has publicado recetas.</p></div>
    <?php else: ?>
        <div class="recipe-grid">
            <?php foreach ($mis_recetas as $r): ?>
                <article class="recipe-card">
                    <div class="recipe-image-wrap">
                        <?php if (!empty($r['imagen_url'])): ?>
                            <img src="<?= htmlspecialchars(Path::media($r['imagen_url'])) ?>" alt="Imagen">
                        <?php else: ?>
                            🍲
                        <?php endif; ?>
                    </div>
                    <div class="recipe-body">
                        <div class="recipe-topline">
                            <span class="pill"><?= htmlspecialchars($r['categoria']) ?></span>
                            <span class="rating" style="color: <?= $r['estado'] === 'Aceptado' ? 'var(--success)' : ($r['estado'] === 'Rechazado' ? 'var(--error)' : '#F59E0B') ?>;">
                                <?= htmlspecialchars($r['estado']) ?>
                            </span>
                        </div>
                        <h4><?= htmlspecialchars($r['titulo']) ?></h4>
                        <p><?= htmlspecialchars(mb_strimwidth($r['descripcion'] ?? '', 0, 80, '…')) ?></p>
                        <div class="acciones">
                            <a href="<?= Path::page('receta_detalle.php') ?>?id=<?= $r['id_receta'] ?>">Ver</a>
                            <a href="<?= Path::page('receta_editar.php') ?>?id=<?= $r['id_receta'] ?>">Editar</a>
                            <form method="POST" action="<?= Path::page('receta_eliminar.php') ?>" class="accion-eliminar-form"
                                  data-confirm="¿Eliminar esta receta? Esta acción no se puede deshacer.">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int) $r['id_receta'] ?>">
                                <button type="submit" class="accion-eliminar">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
