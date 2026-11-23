<?php
$iconPaths = [
    'print'    => '<path d="M7 9V3h10v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 17h10v4H7z"/>',
    'download' => '<path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M4 17v3h16v-3"/>',
    'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
    'book'     => '<path d="M12 5v16M12 5C8 2 3 4 3 4v15s5-2 9 2c4-4 9-2 9-2V4s-5-2-9 1Z"/>',
    'folder'   => '<path d="M4 4h6l2 3h8v12H4z"/>',
    'chart'    => '<path d="M4 3v18h17M8 16v-5M13 16V7M18 16V4"/>',
    'check'    => '<path d="m5 12 5 5L20 7"/>',
    'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'x'        => '<path d="M6 6l12 12M18 6 6 18"/>',
    'shield'   => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6z"/><path d="m8 12 3 3 5-6"/>',
];
$icono = static function (string $name) use ($iconPaths): string {
    $path = $iconPaths[$name] ?? $iconPaths['chart'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
};

$totalRecetas  = (int) $stats['total_recetas'];
$totalUsuarios = (int) $stats['total_usuarios'];
$totalCategorias = (int) $stats['total_categorias'];
$promedioRecetas = $totalUsuarios > 0 ? round($totalRecetas / $totalUsuarios, 1) : 0;

$estados = ['Aceptado' => 0, 'Pendiente' => 0, 'Rechazado' => 0];
foreach ($stats['recetas_por_estado'] as $e) {
    $estados[$e['estado']] = (int) $e['cantidad'];
}
$porcentaje = static fn(int $n): float => $totalRecetas > 0 ? round($n / $totalRecetas * 100, 1) : 0;

$tiempoPromedio = (int) $stats['tiempo_promedio'];
$usuariosConRecetas = (int) $stats['usuarios_con_recetas'];
$categoriasConRecetas = (int) $stats['categorias_con_recetas'];
$totalIngredientes = (int) $stats['total_ingredientes'];
$usosIngredientes = (int) $stats['relaciones_ingredientes'];

$maxTop = 0;
foreach ($stats['top_usuarios'] as $u) {
    $maxTop = max($maxTop, (int) $u['cantidad']);
}

$estadoMeta = [
    'Aceptado'  => ['label' => 'Aceptadas',  'clase' => 'ok',   'icono' => 'check'],
    'Pendiente' => ['label' => 'Pendientes', 'clase' => 'warn', 'icono' => 'clock'],
    'Rechazado' => ['label' => 'Rechazadas', 'clase' => 'bad',  'icono' => 'x'],
];
?>
<div class="rp-root" data-fecha="<?= date('d/m/Y') ?>">
    <nav class="rp-breadcrumb" aria-label="Ruta de navegación">
        COOKLY <span>/</span> <?= !empty($es_admin) ? 'ADMINISTRACIÓN <span>/</span> ' : '' ?>REPORTES
    </nav>

    <header class="rp-hero">
        <div>
            <p class="rp-eyebrow">PANEL DE ESTADÍSTICAS</p>
            <h1>Reportes<span>.</span></h1>
            <p>Una vista clara del estado de la comunidad: recetas, autores, categorías y actividad general.</p>
        </div>
        <div class="rp-actions">
            <button type="button" class="rp-btn rp-btn-outline" id="rp-print">
                <?= $icono('print') ?><span>Guardar PDF</span>
            </button>
            <?php if (!empty($es_admin)): ?>
                <a class="rp-btn rp-btn-primary" href="<?= cookly_page('exportar_excel.php') ?>">
                    <?= $icono('download') ?><span>Descargar Excel</span>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <section class="rp-kpis" aria-label="Indicadores principales">
        <article class="rp-kpi rp-kpi--users">
            <span class="rp-kpi-icon" aria-hidden="true"><?= $icono('user') ?></span>
            <p class="rp-kpi-label">Usuarios registrados</p>
            <strong class="rp-kpi-value"><?= $totalUsuarios ?></strong>
            <p class="rp-kpi-note"><?= $usuariosConRecetas ?> han publicado recetas</p>
        </article>
        <article class="rp-kpi rp-kpi--recipes">
            <span class="rp-kpi-icon" aria-hidden="true"><?= $icono('book') ?></span>
            <p class="rp-kpi-label">Recetas publicadas</p>
            <strong class="rp-kpi-value"><?= $totalRecetas ?></strong>
            <p class="rp-kpi-note"><?= $promedioRecetas ?> por usuario en promedio</p>
        </article>
        <article class="rp-kpi rp-kpi--categories">
            <span class="rp-kpi-icon" aria-hidden="true"><?= $icono('folder') ?></span>
            <p class="rp-kpi-label">Categorías activas</p>
            <strong class="rp-kpi-value"><?= $totalCategorias ?></strong>
            <p class="rp-kpi-note"><?= $categoriasConRecetas ?> con al menos una receta</p>
        </article>
        <article class="rp-kpi rp-kpi--ingredients">
            <span class="rp-kpi-icon" aria-hidden="true"><?= $icono('chart') ?></span>
            <p class="rp-kpi-label">Ingredientes</p>
            <strong class="rp-kpi-value"><?= $totalIngredientes ?></strong>
            <p class="rp-kpi-note"><?= $usosIngredientes ?> usos en recetas</p>
        </article>
    </section>

    <div class="rp-grid">
        <section class="rp-card rp-card--half" aria-labelledby="rp-estado-title">
            <h2 id="rp-estado-title">Estado de las recetas</h2>
            <p class="rp-subtitle">Distribución según la revisión de administración.</p>
            <div class="rp-status-grid">
                <?php foreach ($estadoMeta as $clave => $meta): $n = $estados[$clave] ?? 0; ?>
                    <div class="rp-status rp-status--<?= $meta['clase'] ?>">
                        <span class="rp-status-icon" aria-hidden="true"><?= $icono($meta['icono']) ?></span>
                        <strong><?= $n ?></strong>
                        <span><?= $meta['label'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="rp-stack" aria-hidden="true">
                <?php foreach ($estadoMeta as $clave => $meta): $n = $estados[$clave] ?? 0; ?>
                    <?php if ($n > 0): ?><span class="rp-stack-seg rp-stack-seg--<?= $meta['clase'] ?>" style="width:<?= $porcentaje($n) ?>%"></span><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <ul class="rp-legend">
                <?php foreach ($estadoMeta as $clave => $meta): $n = $estados[$clave] ?? 0; ?>
                    <li><span class="rp-dot rp-dot--<?= $meta['clase'] ?>"></span><?= $meta['label'] ?> <strong><?= $porcentaje($n) ?>%</strong></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="rp-card rp-card--half" aria-labelledby="rp-actividad-title">
            <h2 id="rp-actividad-title">Actividad de la comunidad</h2>
            <p class="rp-subtitle">Promedios y cobertura de la plataforma.</p>
            <dl class="rp-facts">
                <div><dt>Recetas por usuario</dt><dd><?= $promedioRecetas ?></dd></div>
                <div><dt>Tiempo medio de preparación</dt><dd><?= $tiempoPromedio > 0 ? $tiempoPromedio . ' min' : '—' ?></dd></div>
                <div><dt>Usuarios que publican</dt><dd><?= $usuariosConRecetas ?> de <?= $totalUsuarios ?></dd></div>
                <div><dt>Categorías con recetas</dt><dd><?= $categoriasConRecetas ?> de <?= $totalCategorias ?></dd></div>
            </dl>
        </section>

        <section class="rp-card rp-card--third" aria-labelledby="rp-cat-title">
            <h2 id="rp-cat-title">Recetas por categoría</h2>
            <p class="rp-subtitle">Participación sobre el total publicado.</p>
            <ul class="rp-bars">
                <?php if (!$stats['recetas_por_categoria']): ?>
                    <li class="rp-empty">Aún no hay datos.</li>
                <?php else: foreach ($stats['recetas_por_categoria'] as $c): $n = (int) $c['cantidad']; ?>
                    <li>
                        <div class="rp-bar-head"><span><?= htmlspecialchars($c['nombre']) ?></span><strong><?= $n ?></strong></div>
                        <div class="rp-bar-track" aria-hidden="true"><?php if ($n > 0): ?><span class="rp-bar-fill" style="width:<?= $porcentaje($n) ?>%"></span><?php endif; ?></div>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        </section>

        <section class="rp-card rp-card--third" aria-labelledby="rp-dif-title">
            <h2 id="rp-dif-title">Recetas por dificultad</h2>
            <p class="rp-subtitle">Cómo se reparte el esfuerzo de las recetas.</p>
            <ul class="rp-bars">
                <?php if (!$stats['recetas_por_dificultad']): ?>
                    <li class="rp-empty">Aún no hay datos.</li>
                <?php else: foreach ($stats['recetas_por_dificultad'] as $d): $n = (int) $d['cantidad']; ?>
                    <li>
                        <div class="rp-bar-head"><span><?= htmlspecialchars($d['dificultad']) ?></span><strong><?= $n ?></strong></div>
                        <div class="rp-bar-track" aria-hidden="true"><?php if ($n > 0): ?><span class="rp-bar-fill rp-bar-fill--alt" style="width:<?= $porcentaje($n) ?>%"></span><?php endif; ?></div>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        </section>

        <section class="rp-card rp-card--third" aria-labelledby="rp-top-title">
            <h2 id="rp-top-title">Autores destacados</h2>
            <p class="rp-subtitle">Quienes más recetas han compartido.</p>
            <ol class="rp-rank">
                <?php if (!$stats['top_usuarios']): ?>
                    <li class="rp-empty">Aún no hay datos.</li>
                <?php else: foreach ($stats['top_usuarios'] as $i => $u): $n = (int) $u['cantidad']; ?>
                    <li>
                        <span class="rp-rank-index"><?= $i + 1 ?></span>
                        <span class="rp-rank-name"><?= htmlspecialchars($u['nombre']) ?></span>
                        <span class="rp-rank-count"><?= $n ?></span>
                        <span class="rp-rank-bar" aria-hidden="true"><span style="width:<?= $maxTop > 0 ? round($n / $maxTop * 100) : 0 ?>%"></span></span>
                    </li>
                <?php endforeach; endif; ?>
            </ol>
        </section>
    </div>

    <p class="rp-note"><?= $icono('shield') ?>Los datos se calculan en tiempo real a partir de las recetas y usuarios registrados.</p>
    <a class="rp-back" href="<?= cookly_page('index.php') ?>">← Volver al inicio</a>
</div>
<script>
document.getElementById('rp-print')?.addEventListener('click', function () { window.print(); });
</script>
