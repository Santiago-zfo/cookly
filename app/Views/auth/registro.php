<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cookly · Registro</title>
    <link rel="stylesheet" href="<?= Path::asset('css/auth.css') ?>">
</head>
<body>
<main class="auth">
    <div class="logo-panel">
        <img class="logo" src="<?= Path::asset('IMG/logo.png') ?>" alt="Cookly">
    </div>
    <section class="vista">
        <h1>Crea tu cuenta</h1>
        <?php if ($error): ?><p class="estado error" role="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="POST" id="form-registro">
            <?= Security::csrfField() ?>
            <div class="campo">
                <label for="reg-usuario">Nombre</label>
                <input id="reg-usuario" type="text" name="usuario" required
                       value="<?= htmlspecialchars($valores['usuario'] ?? '') ?>"
                       class="<?= !empty($errores['usuario']) ? 'invalido' : '' ?>"
                       aria-invalid="<?= !empty($errores['usuario']) ? 'true' : 'false' ?>">
                <?php if (!empty($errores['usuario'])): ?><p class="error" role="alert"><?= htmlspecialchars($errores['usuario']) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="reg-correo">Correo</label>
                <input id="reg-correo" type="email" name="correo" required
                       value="<?= htmlspecialchars($valores['correo'] ?? '') ?>"
                       class="<?= !empty($errores['correo']) ? 'invalido' : '' ?>"
                       aria-invalid="<?= !empty($errores['correo']) ? 'true' : 'false' ?>">
                <?php if (!empty($errores['correo'])): ?><p class="error" role="alert"><?= htmlspecialchars($errores['correo']) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="reg-clave">Contraseña</label>
                <div class="con-boton">
                    <input id="reg-clave" type="password" name="clave" required autocomplete="new-password"
                           class="<?= !empty($errores['clave']) ? 'invalido' : '' ?>"
                           aria-invalid="<?= !empty($errores['clave']) ? 'true' : 'false' ?>">
                    <button type="button" class="ver" aria-controls="reg-clave" aria-pressed="false">Mostrar</button>
                </div>
                <?php if (!empty($errores['clave'])): ?><p class="error" role="alert"><?= htmlspecialchars($errores['clave']) ?></p><?php endif; ?>
                <div class="medidor" id="medidor-clave" data-nivel="0" aria-live="polite">
                    <div class="medidor-barra" role="progressbar" aria-label="Seguridad de la contraseña"
                         aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <div class="medidor-barra-relleno"></div>
                    </div>
                    <div class="medidor-barras" aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <p class="medidor-texto">Escribe una contraseña para ver su seguridad</p>
                </div>
                <details class="requisitos-panel" open>
                    <summary>Requisitos de la contraseña</summary>
                    <ul class="requisitos" id="requisitos-clave">
                        <li data-regla="longitud">Mínimo 8 caracteres</li>
                        <li data-regla="mayuscula">Una mayúscula</li>
                        <li data-regla="minuscula">Una minúscula</li>
                        <li data-regla="numero">Un número</li>
                        <li data-regla="simbolo">Un símbolo</li>
                    </ul>
                </details>
            </div>
            <div class="campo">
                <label for="reg-confirmar">Confirmar contraseña</label>
                <div class="con-boton">
                    <input id="reg-confirmar" type="password" name="confirmar" required autocomplete="new-password"
                           class="<?= !empty($errores['confirmar']) ? 'invalido' : '' ?>"
                           aria-invalid="<?= !empty($errores['confirmar']) ? 'true' : 'false' ?>">
                    <button type="button" class="ver" aria-controls="reg-confirmar" aria-pressed="false">Mostrar</button>
                </div>
                <?php if (!empty($errores['confirmar'])): ?><p class="error" role="alert"><?= htmlspecialchars($errores['confirmar']) ?></p><?php endif; ?>
            </div>

            <div class="campo terminos" id="bloque-terminos">
                <button type="button" class="terminos-toggle" id="terminos-toggle"
                        aria-expanded="false" aria-controls="terminos-panel">
                    <span>Términos y condiciones</span>
                    <span class="terminos-flecha" aria-hidden="true">▾</span>
                </button>
                <p class="terminos-aviso" id="terminos-aviso" role="status" aria-live="polite">
                    Abre «Términos y condiciones» y léelos hasta el final para poder aceptarlos.
                </p>
                <div class="terminos-panel" id="terminos-panel" hidden>
                    <p class="ayuda">Última actualización: noviembre de 2026.</p>
                    <div class="terminos-caja" id="terminos-contenido" tabindex="0" role="region"
                         aria-label="Términos y condiciones de Cookly" aria-describedby="terminos-aviso">
                    <h3>1. Sobre el servicio</h3>
                    <p>Cookly es una plataforma para crear, guardar y compartir recetas de cocina. Su uso es gratuito y personal. Al registrarte aceptas estos términos y te comprometes a utilizar el servicio de forma responsable.</p>
                    <h3>2. Tu cuenta</h3>
                    <p>Debes proporcionar datos verdaderos y mantener tu contraseña en secreto. Eres responsable de toda la actividad que ocurra desde tu cuenta y debes avisarnos si sospechas de un acceso no autorizado.</p>
                    <h3>3. Uso permitido</h3>
                    <p>No está permitido publicar contenido ilegal, ofensivo o que infrinja derechos de terceros, enviar spam, intentar acceder a otras cuentas ni alterar el funcionamiento de Cookly.</p>
                    <h3>4. Tus recetas</h3>
                    <p>Las recetas que publiques siguen siendo tuyas. Al compartirlas nos das permiso para mostrarlas dentro de Cookly. Puedes editarlas o eliminarlas cuando quieras desde tu cuenta.</p>
                    <h3>5. Información de las recetas</h3>
                    <p>Los ingredientes pueden contener alérgenos y los tiempos de preparación son orientativos. Revisa siempre cada receta antes de cocinar: Cookly no se responsabiliza de problemas derivados de su preparación.</p>
                    <h3>6. Privacidad</h3>
                    <p>Usamos tu nombre y correo electrónico únicamente para gestionar tu cuenta. No vendemos ni compartimos tus datos personales con terceros para fines publicitarios.</p>
                    <h3>7. Cambios en el servicio</h3>
                    <p>Podemos actualizar Cookly o estos términos. Cualquier cambio se publicará en esta misma sección. Si no estás de acuerdo, puedes dejar de usar el servicio y eliminar tu cuenta.</p>
                    <h3>8. Cierre de cuenta</h3>
                    <p>Puedes eliminar tu cuenta desde tu perfil. Al hacerlo se borran de forma permanente tus recetas, ingredientes y datos asociados.</p>
                    <h3>9. Contacto</h3>
                    <p>Si tienes dudas sobre estos términos, escríbenos a soporte@cookly.com.</p>
                    </div>
                </div>
                <?php $terminosAceptados = !empty($valores['acepta_terminos']); ?>
                <label class="terminos-aceptar" for="reg-terminos">
                    <input type="checkbox" id="reg-terminos" name="acepta_terminos" value="1" required
                           <?= $terminosAceptados ? 'checked' : '' ?>
                           aria-describedby="terminos-aviso">
                    <span>He leído y acepto los términos y condiciones.</span>
                </label>
                <p class="error" id="error-terminos" role="alert" <?= !empty($errores['terminos']) ? '' : 'hidden' ?>><?= htmlspecialchars($errores['terminos'] ?? '') ?></p>
            </div>

            <button class="principal" type="submit">Crear cuenta</button>
        </form>
        <p class="enlaces"><a href="<?= Path::page('Login.php') ?>">¿Ya tienes cuenta? Inicia sesión</a></p>
    </section>
</main>
<script src="<?= Path::asset('JS/auth.js') ?>" defer></script>
</body>
</html>
