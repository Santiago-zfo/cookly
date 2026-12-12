<?php
$h = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');

$iconPaths = [
    'book'   => '<path d="M12 5v16M12 5C8 2 3 4 3 4v15s5-2 9 2c4-4 9-2 9-2V4s-5-2-9 1Z"/>',
    'check'  => '<path d="m5 12 5 5L20 7"/>',
    'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'folder' => '<path d="M4 4h6l2 3h8v12H4z"/>',
    'lock'   => '<rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
    'trash'  => '<path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>',
    'plus'   => '<path d="M12 5v14M5 12h14"/>',
];
$icono = static function (string $name) use ($iconPaths): string {
    $path = $iconPaths[$name] ?? $iconPaths['book'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
};

$nombre = trim((string) ($perfil['nombre'] ?? ''));
$correo = (string) ($perfil['correo_electronico'] ?? '');
$bio    = trim((string) ($perfil['biografia'] ?? ''));
$rol    = (string) ($perfil['rol'] ?? 'usuario');
$esAdmin = $rol === 'admin';

$avatarUrl = trim((string) ($perfil['avatar_url'] ?? ''));
$avatarSrc = $avatarUrl !== '' ? Path::media($avatarUrl) : '';

$partes = preg_split('/\s+/u', $nombre, -1, PREG_SPLIT_NO_EMPTY) ?: ['C'];
$iniciales = '';
foreach (array_slice($partes, 0, 2) as $parte) {
    $iniciales .= function_exists('mb_substr') ? mb_substr($parte, 0, 1, 'UTF-8') : substr($parte, 0, 1);
}
$iniciales = $iniciales !== ''
    ? (function_exists('mb_strtoupper') ? mb_strtoupper($iniciales, 'UTF-8') : strtoupper($iniciales))
    : '?';

$totalRecetas = (int) ($estadisticas['total'] ?? 0);
$aceptadas    = (int) ($estadisticas['aceptadas'] ?? 0);
$pendientes   = (int) ($estadisticas['pendientes'] ?? 0);
$rechazadas   = (int) ($estadisticas['rechazadas'] ?? 0);
$categorias   = (int) ($estadisticas['categorias'] ?? 0);
$largoBio     = function_exists('mb_strlen') ? mb_strlen($bio) : strlen($bio);
?>
<section class="pf-root" aria-labelledby="pf-title">
    <nav class="pf-breadcrumb" aria-label="Ruta de navegación">COOKLY <span>/</span> MI PERFIL</nav>

    <header class="pf-hero">
        <div class="pf-identity">
            <div class="pf-avatar<?= $avatarSrc !== '' ? ' has-photo' : '' ?>" id="pf-avatar-box">
                <span class="pf-avatar-fallback" id="pf-avatar-fallback" aria-hidden="true"><?= $h($iniciales) ?></span>
                <img id="pf-avatar-img" <?= $avatarSrc !== '' ? 'src="' . $h($avatarSrc) . '"' : '' ?>
                     alt="Foto de perfil de <?= $h($nombre) ?>" <?= $avatarSrc !== '' ? '' : 'hidden' ?>>
            </div>
            <div class="pf-identity-copy">
                <p class="pf-eyebrow">TU CUENTA</p>
                <h1 id="pf-title"><?= $h($nombre) ?><span>.</span></h1>
                <p class="pf-meta">
                    <span class="pf-role<?= $esAdmin ? ' pf-role--admin' : '' ?>"><?= $esAdmin ? 'Administrador' : 'Miembro' ?></span>
                    <span aria-hidden="true">·</span>
                    <span class="pf-mail"><?= $h($correo) ?></span>
                </p>
                <?php if ($bio !== ''): ?>
                    <p class="pf-bio"><?= nl2br($h($bio)) ?></p>
                <?php else: ?>
                    <p class="pf-bio pf-bio--empty">Aún no has escrito tu biografía. Añádela para que la comunidad te conozca.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="pf-hero-actions">
            <a class="pf-btn pf-btn-outline" href="<?= Path::page('index.php') ?>"><?= $icono('book') ?>Mis recetas</a>
            <a class="pf-btn pf-btn-primary" href="<?= Path::page('receta_crear.php') ?>"><?= $icono('plus') ?>Nueva receta</a>
        </div>
    </header>

    <section class="pf-stats" aria-label="Resumen de tu actividad">
        <article class="pf-stat pf-stat--recipes">
            <span class="pf-stat-icon" aria-hidden="true"><?= $icono('book') ?></span>
            <p>Recetas publicadas</p>
            <strong><?= $totalRecetas ?></strong>
            <small><?= $aceptadas ?> aceptadas · <?= $rechazadas ?> rechazadas</small>
        </article>
        <article class="pf-stat pf-stat--ok">
            <span class="pf-stat-icon" aria-hidden="true"><?= $icono('check') ?></span>
            <p>Recetas aceptadas</p>
            <strong><?= $aceptadas ?></strong>
            <small>Visibles para la comunidad</small>
        </article>
        <article class="pf-stat pf-stat--warn">
            <span class="pf-stat-icon" aria-hidden="true"><?= $icono('clock') ?></span>
            <p>Pendientes de revisión</p>
            <strong><?= $pendientes ?></strong>
            <small>En espera de administración</small>
        </article>
        <article class="pf-stat pf-stat--cats">
            <span class="pf-stat-icon" aria-hidden="true"><?= $icono('folder') ?></span>
            <p>Categorías exploradas</p>
            <strong><?= $categorias ?></strong>
            <small>Distintas en tus recetas</small>
        </article>
    </section>

    <?php if ($totalRecetas === 0): ?>
        <div class="pf-empty">
            <div>
                <strong>Todavía no has publicado ninguna receta.</strong>
                <p>Comparte tu primera preparación y empieza a aparecer en los reportes de la comunidad.</p>
            </div>
            <a class="pf-btn pf-btn-primary" href="<?= Path::page('receta_crear.php') ?>"><?= $icono('plus') ?>Crear mi primera receta</a>
        </div>
    <?php endif; ?>

    <div class="pf-layout">
        <section class="pf-card pf-card--main" aria-labelledby="pf-datos-title">
            <div class="pf-card-head">
                <div>
                    <h2 id="pf-datos-title">Datos personales</h2>
                    <p>Así te verán los demás miembros de Cookly.</p>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data" class="pf-form" id="form-perfil">
                <?= Security::csrfField() ?>
                <input type="hidden" name="accion" value="perfil">

                <div class="pf-grid-2">
                    <label class="pf-field">
                        <span>Nombre completo</span>
                        <input type="text" name="nombre" value="<?= $h($nombre) ?>" maxlength="100"
                               autocomplete="name" required>
                    </label>
                    <label class="pf-field">
                        <span>Correo electrónico</span>
                        <input type="email" name="correo" value="<?= $h($correo) ?>" maxlength="150"
                               autocomplete="email" required>
                    </label>
                </div>

                <fieldset class="pf-avatar-field">
                    <legend>Foto de perfil</legend>
                    <p class="pf-help">JPG, PNG o WEBP · máximo 3 MB. La vista previa se actualiza en la cabecera.</p>

                    <div class="pf-file-row">
                        <label class="pf-file">
                            <input type="file" name="avatar_file" id="pf-avatar-file" accept="image/jpeg,image/png,image/webp">
                            <span class="pf-file-btn">Elegir imagen</span>
                        </label>
                        <span class="pf-file-name" id="pf-file-name" aria-live="polite">Ningún archivo seleccionado</span>
                    </div>

                    <details class="pf-details">
                        <summary>O usar una URL de imagen</summary>
                        <p class="pf-help">Si pegas una URL se usará en lugar de la foto actual. Déjala vacía para conservarla.</p>
                        <label class="pf-field">
                            <span>Dirección de la imagen</span>
                            <input type="url" name="avatar_url" id="pf-avatar-url" value=""
                                   placeholder="https://ejemplo.com/mifoto.jpg">
                        </label>
                    </details>

                    <?php if ($avatarSrc !== ''): ?>
                        <label class="pf-check">
                            <input type="checkbox" name="quitar_avatar" id="pf-quitar-avatar" value="1">
                            <span>Quitar la foto actual</span>
                        </label>
                    <?php endif; ?>
                </fieldset>

                <label class="pf-field pf-field--full">
                    <span>Biografía</span>
                    <textarea name="biografia" id="pf-bio" rows="4" maxlength="500"
                              placeholder="Cuéntanos un poco sobre ti, qué te gusta cocinar..."><?= $h($bio) ?></textarea>
                    <small class="pf-counter"><span id="pf-bio-count"><?= $largoBio ?></span>/500</small>
                </label>

                <div class="pf-form-actions">
                    <button type="submit" class="submit-btn" id="pf-save">Guardar cambios</button>
                </div>
            </form>
        </section>

        <aside class="pf-side">
            <section class="pf-card" aria-labelledby="pf-seguridad-title">
                <div class="pf-card-head pf-card-head--icon">
                    <span class="pf-card-icon" aria-hidden="true"><?= $icono('lock') ?></span>
                    <div>
                        <h2 id="pf-seguridad-title">Seguridad</h2>
                        <p>Cambia tu contraseña cuando lo necesites.</p>
                    </div>
                </div>

                <form method="POST" class="pf-form" id="form-password">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="accion" value="password">

                    <label class="pf-field">
                        <span>Contraseña actual</span>
                        <span class="pf-pass-wrap">
                            <input type="password" name="pass_actual" id="pf-pass-actual"
                                   autocomplete="current-password" required>
                            <button type="button" class="pf-pass-toggle" data-target="pf-pass-actual"
                                    aria-pressed="false">Ver</button>
                        </span>
                    </label>

                    <label class="pf-field">
                        <span>Nueva contraseña</span>
                        <span class="pf-pass-wrap">
                            <input type="password" name="pass_nueva" id="pf-pass-nueva"
                                   autocomplete="new-password" required aria-describedby="pf-pass-help">
                            <button type="button" class="pf-pass-toggle" data-target="pf-pass-nueva"
                                    aria-pressed="false">Ver</button>
                        </span>
                    </label>

                    <div class="pf-strength" id="pf-strength" data-level="0" aria-hidden="true"><span></span></div>
                    <p class="pf-strength-text" id="pf-pass-help" aria-live="polite">Usa 8 caracteres o más, con letras y números.</p>

                    <ul class="pf-rules" aria-label="Requisitos de la nueva contraseña">
                        <li data-rule="length">8 caracteres o más</li>
                        <li data-rule="letter">Al menos una letra</li>
                        <li data-rule="number">Al menos un número</li>
                    </ul>

                    <label class="pf-field">
                        <span>Confirmar nueva contraseña</span>
                        <span class="pf-pass-wrap">
                            <input type="password" name="pass_confirmar" id="pf-pass-confirmar"
                                   autocomplete="new-password" required aria-describedby="pf-match-hint">
                            <button type="button" class="pf-pass-toggle" data-target="pf-pass-confirmar"
                                    aria-pressed="false">Ver</button>
                        </span>
                    </label>

                    <p class="pf-hint" id="pf-match-hint" aria-live="polite"></p>

                    <button type="submit" class="submit-btn" id="pf-pass-save">Actualizar contraseña</button>
                </form>
            </section>

            <section class="pf-card pf-card--danger" aria-labelledby="pf-danger-title">
                <div class="pf-card-head pf-card-head--icon">
                    <span class="pf-card-icon" aria-hidden="true"><?= $icono('trash') ?></span>
                    <div>
                        <h2 id="pf-danger-title">Zona de peligro</h2>
                        <p>Acciones permanentes sobre tu cuenta.</p>
                    </div>
                </div>
                <p class="pf-danger-text">
                    Si eliminas tu cuenta, <strong>todas tus recetas e ingredientes se borrarán para siempre</strong>.
                    Esta acción no se puede deshacer y te pediremos tu contraseña para confirmarla.
                </p>
                <button type="button" class="pf-danger-btn" id="pf-delete-open">Eliminar mi cuenta</button>

                <form method="POST" id="form-eliminar-cuenta" hidden>
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="accion" value="eliminar_cuenta">
                </form>
            </section>
        </aside>
    </div>

    <dialog class="pf-dialog" id="pf-delete-dialog" aria-labelledby="pf-delete-title" aria-describedby="pf-delete-desc">
        <div class="pf-dialog-head">
            <h2 id="pf-delete-title">Eliminar tu cuenta</h2>
            <button type="button" class="pf-dialog-close" id="pf-delete-close" aria-label="Cerrar">×</button>
        </div>
        <p id="pf-delete-desc">Esta acción es permanente. Se borrarán tu perfil, tus recetas y sus ingredientes asociados. Para confirmar, introduce tu contraseña actual.</p>
        <label class="pf-field">
            <span>Contraseña actual</span>
            <span class="pf-pass-wrap">
                <input type="password" id="pf-delete-pass" name="pass_confirmar_baja"
                       form="form-eliminar-cuenta" autocomplete="current-password"
                       aria-describedby="pf-delete-desc">
                <button type="button" class="pf-pass-toggle" data-target="pf-delete-pass"
                        aria-pressed="false">Ver</button>
            </span>
        </label>
        <div class="pf-dialog-actions">
            <button type="button" class="pf-btn pf-btn-outline" id="pf-delete-cancel">Cancelar</button>
            <button type="button" class="pf-danger-btn" id="pf-delete-confirm" disabled>Eliminar definitivamente</button>
        </div>
    </dialog>
</section>
