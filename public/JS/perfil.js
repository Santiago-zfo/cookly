/* ============================================================
   public/JS/perfil.js
   Mejoras de la página Mi perfil: vista previa del avatar,
   contador de biografía, visibilidad y fuerza de contraseña
   y diálogo de confirmación para eliminar la cuenta.
   ============================================================ */
(function () {
    'use strict';

    function byId(id) {
        return document.getElementById(id);
    }

    document.addEventListener('DOMContentLoaded', function () {
        /* ---------- Avatar: vista previa ---------- */
        var fileInput  = byId('pf-avatar-file');
        var avatarBox  = byId('pf-avatar-box');
        var avatarImg  = byId('pf-avatar-img');
        var fileName   = byId('pf-file-name');
        var quitar     = byId('pf-quitar-avatar');
        var urlInput   = byId('pf-avatar-url');
        var originalSrc = avatarImg && !avatarImg.hidden ? avatarImg.getAttribute('src') : '';
        var objectUrl = null;

        function limpiarPreview() {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        }

        function mostrarAvatar(src) {
            if (!avatarBox || !avatarImg) return;
            if (src) {
                avatarImg.src = src;
                avatarImg.hidden = false;
                avatarBox.classList.add('has-photo');
            } else {
                avatarImg.hidden = true;
                avatarBox.classList.remove('has-photo');
            }
        }

        if (avatarImg) {
            avatarImg.addEventListener('error', function () {
                avatarImg.hidden = true;
                if (avatarBox) avatarBox.classList.remove('has-photo');
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                var archivo = fileInput.files && fileInput.files[0];
                limpiarPreview();

                if (!archivo) {
                    if (fileName) fileName.textContent = 'Ningún archivo seleccionado';
                    mostrarAvatar(quitar && quitar.checked ? '' : originalSrc);
                    return;
                }

                if (fileName) fileName.textContent = archivo.name;

                if (archivo.type && archivo.type.indexOf('image/') !== 0) {
                    mostrarAvatar(originalSrc);
                    return;
                }

                objectUrl = URL.createObjectURL(archivo);
                mostrarAvatar(objectUrl);
                if (quitar) quitar.checked = false;
                if (urlInput) urlInput.value = '';
            });
        }

        if (quitar) {
            quitar.addEventListener('change', function () {
                if (quitar.checked) {
                    if (fileInput) fileInput.value = '';
                    if (fileName) fileName.textContent = 'Ningún archivo seleccionado';
                    if (urlInput) urlInput.value = '';
                    limpiarPreview();
                    mostrarAvatar('');
                } else {
                    mostrarAvatar(originalSrc);
                }
            });
        }

        if (urlInput) {
            urlInput.addEventListener('input', function () {
                var valor = urlInput.value.trim();
                if (!valor) {
                    if (!quitar || !quitar.checked) mostrarAvatar(originalSrc);
                    return;
                }
                if (/^https?:\/\//i.test(valor)) {
                    mostrarAvatar(valor);
                    if (quitar) quitar.checked = false;
                }
            });
        }

        /* ---------- Contador de biografía ---------- */
        var bio = byId('pf-bio');
        var bioCount = byId('pf-bio-count');
        if (bio && bioCount) {
            var actualizarBio = function () {
                bioCount.textContent = bio.value.length;
            };
            bio.addEventListener('input', actualizarBio);
            actualizarBio();
        }

        /* ---------- Mostrar / ocultar contraseñas ---------- */
        Array.prototype.forEach.call(document.querySelectorAll('.pf-pass-toggle'), function (boton) {
            boton.addEventListener('click', function () {
                var input = byId(boton.getAttribute('data-target') || '');
                if (!input) return;

                var ver = input.type === 'password';
                input.type = ver ? 'text' : 'password';
                boton.textContent = ver ? 'Ocultar' : 'Ver';
                boton.setAttribute('aria-pressed', ver ? 'true' : 'false');
            });
        });

        /* ---------- Fuerza y coincidencia de contraseña ---------- */
        var passNueva = byId('pf-pass-nueva');
        var passConfirmar = byId('pf-pass-confirmar');
        var strength = byId('pf-strength');
        var strengthText = byId('pf-pass-help');
        var matchHint = byId('pf-match-hint');
        var reglas = document.querySelectorAll('.pf-rules [data-rule]');

        function marcarRegla(nombre, cumple) {
            Array.prototype.forEach.call(reglas, function (item) {
                if (item.getAttribute('data-rule') === nombre) {
                    item.classList.toggle('ok', cumple);
                }
            });
        }

        function evaluarPassword() {
            if (!passNueva || !strength) return;

            var valor = passNueva.value;
            var largo = valor.length >= 8;
            var letra = /\p{L}/u.test(valor);
            var numero = /\d/.test(valor);

            marcarRegla('length', largo);
            marcarRegla('letter', letra);
            marcarRegla('number', numero);

            var nivel = 0;
            if (valor.length > 0) {
                nivel = 1;
                if (largo && letra) nivel = 2;
                if (largo && letra && numero) nivel = 3;
            }

            strength.setAttribute('data-level', String(nivel));

            if (strengthText) {
                var mensajes = [
                    'Usa 8 caracteres o más, con letras y números.',
                    'Contraseña débil: añade más caracteres, letras y números.',
                    'Contraseña aceptable: ya cumple los requisitos mínimos.',
                    'Contraseña fuerte: cumple todos los requisitos.'
                ];
                strengthText.textContent = mensajes[nivel];
            }

            actualizarCoincidencia();
        }

        function actualizarCoincidencia() {
            if (!passNueva || !passConfirmar || !matchHint) return;

            var confirmar = passConfirmar.value;
            matchHint.classList.remove('ok', 'bad');

            if (!confirmar) {
                matchHint.textContent = '';
                return;
            }

            if (confirmar === passNueva.value) {
                matchHint.textContent = 'Las contraseñas coinciden.';
                matchHint.classList.add('ok');
            } else {
                matchHint.textContent = 'Las contraseñas no coinciden.';
                matchHint.classList.add('bad');
            }
        }

        if (passNueva) passNueva.addEventListener('input', evaluarPassword);
        if (passConfirmar) passConfirmar.addEventListener('input', actualizarCoincidencia);
        if (passNueva) evaluarPassword();

        /* ---------- Eliminar cuenta (confirmar con contraseña) ---------- */
        var dialog    = byId('pf-delete-dialog');
        var abrir     = byId('pf-delete-open');
        var cerrar    = byId('pf-delete-close');
        var cancelar  = byId('pf-delete-cancel');
        var claveBaja = byId('pf-delete-pass');
        var confirmar = byId('pf-delete-confirm');
        var formEliminar = byId('form-eliminar-cuenta');

        function reiniciarDialogo() {
            if (claveBaja) {
                claveBaja.value = '';
                claveBaja.type = 'password';
            }
            var toggleBaja = dialog ? dialog.querySelector('.pf-pass-toggle[data-target="pf-delete-pass"]') : null;
            if (toggleBaja) {
                toggleBaja.textContent = 'Ver';
                toggleBaja.setAttribute('aria-pressed', 'false');
            }
            if (confirmar) confirmar.disabled = true;
        }

        function eliminarCuenta() {
            if (formEliminar) formEliminar.submit();
        }

        if (abrir) {
            abrir.addEventListener('click', function () {
                if (dialog && typeof dialog.showModal === 'function') {
                    reiniciarDialogo();
                    dialog.showModal();
                    if (claveBaja) claveBaja.focus();
                } else {
                    var respuesta = window.prompt('Esta acción borrará TODAS tus recetas y no se puede deshacer.\n\nPara confirmar, escribe tu contraseña actual:');
                    if (respuesta !== null && respuesta !== '') {
                        if (claveBaja) claveBaja.value = respuesta;
                        eliminarCuenta();
                    } else if (respuesta !== null) {
                        window.alert('No se ha escrito la contraseña. Tu cuenta está a salvo.');
                    }
                }
            });
        }

        if (cerrar) cerrar.addEventListener('click', function () { if (dialog) dialog.close(); });
        if (cancelar) cancelar.addEventListener('click', function () { if (dialog) dialog.close(); });

        if (dialog) {
            dialog.addEventListener('close', reiniciarDialogo);
            dialog.addEventListener('click', function (evento) {
                if (evento.target === dialog) dialog.close();
            });
        }

        if (claveBaja && confirmar) {
            claveBaja.addEventListener('input', function () {
                confirmar.disabled = claveBaja.value.length === 0;
            });
            claveBaja.addEventListener('keydown', function (evento) {
                if (evento.key === 'Enter' && !confirmar.disabled) {
                    evento.preventDefault();
                    confirmar.click();
                }
            });
        }

        if (confirmar) {
            confirmar.addEventListener('click', function () {
                confirmar.disabled = true;
                eliminarCuenta();
            });
        }

        /* ---------- Evita dobles envíos ---------- */
        function bloquearEnvio(idForm, idBoton, texto) {
            var form = byId(idForm);
            var boton = byId(idBoton);
            if (!form || !boton) return;

            form.addEventListener('submit', function () {
                boton.disabled = true;
                boton.textContent = texto;
            });
        }

        bloquearEnvio('form-perfil', 'pf-save', 'Guardando…');
        bloquearEnvio('form-password', 'pf-pass-save', 'Actualizando…');
    });
})();
