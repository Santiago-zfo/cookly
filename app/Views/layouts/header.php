<?php


$titulo = $titulo ?? 'Cookly';
$usuarioHeader = Auth::user();
$paginaActiva = basename($_SERVER['PHP_SELF'] ?? '');
$base_url = Path::baseUrl();
$esAdminHeader = Auth::isAdmin();
$navE = static function($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };

$navItems = [ 
    ['index.php','Mis recetas','home'], 
    ['recetas.php','Explorar','search'], 
    ['receta_crear.php','Nueva receta','plus'] 
];

if ($esAdminHeader && is_file(Path::appRoot().'/public/pages/admin.php')) {
    $navItems[] = ['admin.php','Administrar','shield'];
}

$navItems[] = ['manual.php','Manual de Usuario','book'];
$navItems[] = ['anexos.php','Anexos','folder'];

$nombreHeader = $usuarioHeader['nombre'] ?? '';
$partesNombre = preg_split('/\s+/u', trim($nombreHeader), -1, PREG_SPLIT_NO_EMPTY);
$iniciales = '';
foreach (array_slice($partesNombre ?: ['C'], 0, 2) as $parte) $iniciales .= function_exists('mb_substr') ? mb_substr($parte,0,1,'UTF-8') : substr($parte,0,1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $navE($titulo) ?> · Cookly</title>
<link rel="icon" type="image/png" href="<?= $navE(Path::asset('IMG/logo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $navE(Path::asset('css/main.css')) ?>">
<link rel="stylesheet" href="<?= $navE(Path::asset('css/navegacion.css')) ?>?v=20261110">
<?php foreach (($estilosPagina ?? []) as $estilo): ?><link rel="stylesheet" href="<?= $navE(Path::url($estilo)) ?>"><?php endforeach; ?>
<script src="<?= $navE(Path::asset('JS/navegacion.js')) ?>?v=20261110" defer></script>
<?php foreach (($scriptsPagina ?? []) as $script): ?><script src="<?= $navE(Path::url($script)) ?>"></script><?php endforeach; ?>
</head>
<body class="<?= $navE($claseBody ?? '') ?>">
<div class="page-shell">
<header class="topbar cookly-nav <?= $esAdminHeader ? 'cookly-nav-admin' : '' ?>">
    <a href="<?= $navE(Path::page('index.php')) ?>" class="brand-wrap cookly-brand" aria-label="Cookly, volver al inicio">
        <img class="brand-logo" src="<?= $navE(Path::asset('IMG/logo.png')) ?>" alt="Logo de Cookly" width="44" height="44">
        <div><h1>Cookly</h1><p class="brand-kicker"><?= $esAdminHeader ? 'Espacio de administración' : 'Recetas para compartir' ?></p></div>
    </a>
    <?php if ($usuarioHeader): ?>
    <details class="cookly-nav-menu" id="cookly-menu" open>
        <summary aria-label="Menú de navegación"><?= Ui::icon('menu') ?><span>Menú</span></summary>
        <nav class="top-actions" aria-label="Navegación principal">
        <?php foreach ($navItems as [$pagina,$label,$icono]): $activa = $paginaActiva === $pagina || ($pagina === 'admin.php' && $paginaActiva === 'admin_receta_editar.php'); ?>
            <a class="nav-btn <?= $activa ? 'active' : '' ?> <?= $pagina==='admin.php' ? 'cookly-nav-control' : '' ?>" href="<?= $navE(Path::page($pagina)) ?>" <?= $activa ? 'aria-current="page"' : '' ?>><?= Ui::icon($icono) ?><span><?= $navE($label) ?></span></a>
        <?php endforeach; ?>
        </nav>
    </details>
    <details class="cookly-account" id="cookly-account">
        <summary aria-label="Opciones de cuenta: <?= $navE($nombreHeader) ?>">
            <span class="cookly-avatar" aria-hidden="true"><?= $navE($iniciales) ?></span>
            <span class="cookly-account-label"><strong title="<?= $navE($nombreHeader) ?>"><?= $navE($nombreHeader) ?></strong><small><?= $esAdminHeader ? 'Administrador' : 'Mi cuenta' ?></small></span>
            <?= Ui::icon('chevron') ?>
        </summary>
        <div class="cookly-account-dropdown">
            <p><?= $navE($nombreHeader) ?><small><?= $esAdminHeader ? 'Cuenta administradora' : 'Cuenta de usuario' ?></small></p>
            <a href="<?= $navE(Path::page('perfil.php')) ?>"><?= Ui::icon('user') ?>Mi perfil</a>
            
            <!-- ENLACE DE ANEXOS EN EL MENÚ DESPLEGABLE -->
            <a href="<?= $navE(Path::page('anexos.php')) ?>"><?= Ui::icon('folder') ?>Anexos y Documentos</a>

            <?php if ($esAdminHeader && is_file(Path::appRoot().'/public/pages/reportes.php')): ?><a href="<?= $navE(Path::page('reportes.php')) ?>"><?= Ui::icon('chart') ?>Reportes</a><?php endif; ?>
            <?php if ($esAdminHeader && is_file(Path::appRoot().'/public/pages/logs.php')): ?><a href="<?= $navE(Path::page('logs.php')) ?>"><?= Ui::icon('logs') ?>Registro del sistema</a><?php endif; ?>
            <?php if (is_file(Path::appRoot().'/public/pages/video.php')): ?><a href="<?= $navE(Path::page('video.php')) ?>"><?= Ui::icon('video') ?>Video de presentación</a><?php endif; ?>
            
            <a class="cookly-account-logout" href="<?= $navE(Path::page('Logout.php')) ?>"><?= Ui::icon('logout') ?>Cerrar sesión</a>
        </div>
    </details>
    <?php elseif ($paginaActiva === 'manual.php'): ?>
    <nav class="cookly-guest-nav" aria-label="Navegación principal"><a href="<?= $navE(Path::page('Login.php')) ?>">Iniciar sesión</a><a href="<?= $navE(Path::page('registro.php')) ?>">Crear cuenta</a><a class="active" href="<?= $navE(Path::page('manual.php')) ?>" aria-current="page">Manual de Usuario</a></nav>
    <?php endif; ?>
</header>
<main class="dashboard">
<?php Flash::render(); ?>
