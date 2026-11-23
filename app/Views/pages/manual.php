<?php
/**
 * app/Views/pages/manual.php
 * Guía de uso de Cookly escrita para quien nunca ha usado la aplicación.
 * Las capturas muestran la versión actual de cada pantalla.
 */
?>
<div class="mu-root">

    <header class="mu-portada">
        <p class="mu-kicker">Guía para empezar</p>
        <h1>Manual de usuario de Cookly</h1>
        <p class="mu-bajada">
            Aprende a crear tu cuenta, publicar recetas, encontrar ideas y cuidar tu perfil.
            Sigue los pasos en orden y compara cada imagen con lo que ves en tu pantalla.
            No necesitas saber nada especial para usar esta guía.
        </p>
        <div class="mu-chips">
            <span>Pasos sencillos</span>
            <span>Imágenes actualizadas</span>
            <span>Pensado para todos</span>
        </div>
    </header>

    <div class="mu-wrap">

        <nav class="mu-side" aria-label="Contenido del manual">
            <p class="mu-side-titulo">En este manual</p>
            <a href="#empezar">1. Antes de empezar</a>
            <a href="#cuenta">2. Crear tu cuenta</a>
            <a href="#entrar">3. Entrar y salir de Cookly</a>
            <a href="#publicar">4. Publicar una receta</a>
            <a href="#ver">5. Ver una receta</a>
            <a href="#editar">6. Editar una receta</a>
            <a href="#eliminar">7. Eliminar una receta</a>
            <a href="#explorar">8. Explorar y buscar recetas</a>
            <a href="#perfil">9. Cuidar tu perfil</a>
            <a href="#consejos">10. Consejos para tus recetas</a>
            <a href="#preguntas">11. Preguntas frecuentes</a>
        </nav>

        <div class="mu-content">

            <section class="mu-section" id="empezar">
                <h2>1. Antes de empezar</h2>
                <p>
                    Cookly es un lugar para guardar tus recetas y compartirlas con otras personas.
                    Para publicar recetas necesitas tener una cuenta. Entrar es gratis y solo te llevará unos minutos.
                </p>

                <h3>Lo que verás al entrar</h3>
                <p>
                    En la parte de arriba está el menú principal. Desde ahí puedes ir a:
                </p>
                <ul class="mu-lista">
                    <li><strong>Mis recetas:</strong> las recetas que has publicado.</li>
                    <li><strong>Explorar:</strong> las recetas que ya están disponibles para todos.</li>
                    <li><strong>Nueva receta:</strong> el espacio para escribir una receta nueva.</li>
                    <li><strong>Manual de Usuario:</strong> esta guía.</li>
                    <li><strong>Anexos:</strong> documentos y materiales de apoyo.</li>
                </ul>
                <p>
                    A la derecha del todo verás tu nombre. Al pulsarlo se abre un menú con opciones como
                    <strong>Mi perfil</strong> y <strong>Cerrar sesión</strong>.
                </p>

                <div class="mu-aviso">
                    <strong>Una idea importante:</strong> cuando publicas una receta nueva, primero aparece con la
                    etiqueta <strong>Pendiente</strong>. Después, una persona de Cookly la revisa y la deja visible en
                    la galería si todo está en orden. Mientras tanto, tú sí puedes verla en <strong>Mis recetas</strong>.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/mis-recetas.jpg') ?>"
                         alt="Pantalla Mis recetas con varias recetas publicadas" width="1440" height="900" loading="lazy">
                    <figcaption>Así se ve la pantalla <strong>Mis recetas</strong> cuando ya has publicado algunas recetas.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="cuenta">
                <h2>2. Crear tu cuenta</h2>
                <p>
                    Si todavía no tienes cuenta, abre la pantalla de acceso y pulsa el enlace
                    <strong>¿No tienes cuenta? Regístrate</strong>. También puedes entrar directamente en la pantalla
                    <strong>Crea tu cuenta</strong> desde el menú de invitados.
                </p>

                <h3>Paso a paso</h3>
                <ol class="mu-pasos">
                    <li>Escribe tu <strong>Nombre</strong>. Usa al menos 3 caracteres.</li>
                    <li>Escribe tu <strong>Correo</strong>. Debe ser un correo que uses normalmente.</li>
                    <li>Escribe una <strong>Contraseña</strong> con al menos 8 caracteres, una mayúscula, una minúscula,
                        un número y un símbolo. Pulsa <strong>Mostrar</strong> si quieres comprobar lo que has escrito.</li>
                    <li>Ojo con el medidor que aparece debajo: te dice si tu contraseña es suficientemente segura.</li>
                    <li>Escribe la misma contraseña otra vez en <strong>Confirmar contraseña</strong>.</li>
                    <li>Abre <strong>Términos y condiciones</strong> y léelos hasta el final. Cuando termines, marca la
                        casilla <strong>He leído y acepto los términos y condiciones</strong>.</li>
                    <li>Pulsa el botón <strong>Crear cuenta</strong>.</li>
                </ol>

                <p>
                    Después verás un mensaje que te confirmará que la cuenta se ha creado. Vuelve a la pantalla de
                    acceso, escribe tu correo y tu contraseña, y pulsa <strong>Iniciar sesión</strong>.
                </p>

                <div class="mu-consejo mu-aviso">
                    <strong>Consejo:</strong> elige una contraseña que solo tú sepas y no la compartas con nadie.
                    Si quieres verla mientras escribes, usa el botón <strong>Mostrar</strong>.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/registro.jpg') ?>"
                         alt="Pantalla para crear una cuenta en Cookly" width="1440" height="900" loading="lazy">
                    <figcaption>Pantalla de registro: completa los campos y acepta los términos para continuar.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="entrar">
                <h2>3. Entrar y salir de Cookly</h2>

                <h3>Entrar</h3>
                <ol class="mu-pasos">
                    <li>En la pantalla de acceso, escribe tu <strong>Correo electrónico</strong>.</li>
                    <li>Escribe tu <strong>Contraseña</strong>. Pulsa <strong>Mostrar</strong> si necesitas verla.</li>
                    <li>Pulsa <strong>Iniciar sesión</strong>.</li>
                </ol>
                <p>
                    Si aparece un mensaje en rojo, revisa que el correo esté bien escrito y que la contraseña sea la
                    correcta. Fíjate también en que la tecla de mayúsculas no esté activada sin querer.
                </p>

                <h3>Salir</h3>
                <p>
                    Pulsa tu nombre en la esquina superior derecha y elige <strong>Cerrar sesión</strong>.
                    Volverás a la pantalla de acceso. Esto es útil si usas un equipo compartido.
                </p>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/acceso.jpg') ?>"
                         alt="Pantalla de inicio de sesión de Cookly" width="1440" height="900" loading="lazy">
                    <figcaption>Pantalla de acceso: escribe tu correo y contraseña y pulsa el botón principal.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="publicar">
                <h2>4. Publicar una receta</h2>
                <p>
                    Pulsa <strong>Nueva receta</strong> en el menú principal, o el botón <strong>+ Nueva receta</strong>
                    que aparece en <strong>Mis recetas</strong>. Se abrirá una pantalla con varios campos.
                </p>

                <h3>Datos de la receta</h3>
                <ol class="mu-pasos">
                    <li><strong>Título:</strong> escribe el nombre del plato, por ejemplo «Arroz con pollo».</li>
                    <li><strong>Categoría:</strong> elige la opción que mejor encaje, como Desayunos o Postres.</li>
                    <li><strong>Tiempo de preparación:</strong> escribe la cantidad y elige la unidad: <strong>Minutos</strong>,
                        <strong>Horas</strong>, <strong>Días</strong> o <strong>Semanas</strong>. En cuanto elijas la unidad,
                        verás al lado del campo el equivalente en minutos, sin tener que guardar. Por ejemplo, si escribes
                        2 y eliges <strong>Horas</strong>, aparecerá «2 horas = 120 minutos».</li>
                    <li><strong>Dificultad:</strong> elige Fácil, Media o Difícil.</li>
                    <li><strong>Porciones:</strong> indica para cuántas personas es la receta.</li>
                    <li><strong>Imagen:</strong> puedes elegir una foto desde tu equipo o pegar un enlace a una imagen.
                        Si haces las dos cosas, se usará la foto que elegiste desde tu equipo. Si no pones imagen, se
                        mostrará un dibujo de plato.</li>
                    <li><strong>Descripción:</strong> cuenta brevemente de qué trata el plato. Este campo es opcional.</li>
                    <li><strong>Instrucciones:</strong> escribe los pasos de la preparación. Pulsa <strong>Intro</strong>
                        para separar cada paso en una línea.</li>
                </ol>

                <h3>Ingredientes</h3>
                <p>
                    Verás una primera fila con tres partes:
                </p>
                <ul class="mu-lista">
                    <li><strong>Ingrediente:</strong> escribe el nombre, por ejemplo «pollo» o «sal».</li>
                    <li><strong>Cant.:</strong> escribe la cantidad. Viene con el valor 1 puesto, pero puedes cambiarlo.</li>
                    <li><strong>Unidad:</strong> elige gramos, tazas, cucharadas, unidades, dientes, hojas, etc.</li>
                </ul>
                <p>
                    Cuando necesites más ingredientes, pulsa el botón <strong>+ Ingrediente</strong>. Se añadirá una fila
                    nueva. Repite lo mismo hasta terminar. Si sobra alguna fila vacía, no pasa nada: Cookly la ignorará.
                </p>

                <p>Por último, pulsa <strong>Guardar</strong>. Verás el mensaje:</p>
                <p><strong>«¡Receta creada con éxito! Está pendiente de aprobación.»</strong></p>

                <div class="mu-aviso">
                    <strong>Qué significa ese mensaje:</strong> tu receta ya está guardada en <strong>Mis recetas</strong>,
                    pero todavía no aparece en la galería de todos. Deja que la revisen antes de esperar a verla en
                    <strong>Explorar</strong>.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/nueva-receta.jpg') ?>"
                         alt="Pantalla para crear una receta nueva" width="1440" height="900" loading="lazy">
                    <figcaption>Pantalla de nueva receta: elige la unidad del tiempo, rellena los datos, añade ingredientes y pulsa Guardar.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="ver">
                <h2>5. Ver una receta</h2>
                <p>
                    Puedes abrir una receta desde <strong>Mis recetas</strong> o desde <strong>Explorar</strong>.
                    Solo tienes que pulsar el enlace <strong>Ver</strong> de la tarjeta que te interese.
                </p>
                <p>En la pantalla de la receta verás, en este orden:</p>
                <ul class="mu-lista">
                    <li>La <strong>categoría</strong>, la <strong>dificultad</strong> y, si aún no está disponible para
                        todos, la etiqueta de revisión.</li>
                    <li>El <strong>título</strong> del plato.</li>
                    <li>La <strong>foto</strong>, si la receta la tiene.</li>
                    <li>El nombre de quien la publicó, el <strong>tiempo en minutos</strong> y las <strong>porciones</strong>.</li>
                    <li>La <strong>descripción</strong>.</li>
                    <li>La lista de <strong>Ingredientes</strong> con sus cantidades.</li>
                    <li>La <strong>Preparación</strong>, con los pasos tal como los escribió la persona autora.</li>
                </ul>
                <p>Para volver a la lista anterior, pulsa <strong>← Volver</strong>.</p>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/detalle-receta.jpg') ?>"
                         alt="Pantalla con el detalle de una receta" width="1440" height="900" loading="lazy">
                    <figcaption>Detalle de una receta: ingredientes a la izquierda y preparación a la derecha.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="editar">
                <h2>6. Editar una receta</h2>
                <p>
                    Si quieres corregir un dato, mejorar una foto o cambiar los ingredientes, ve a
                    <strong>Mis recetas</strong> y pulsa <strong>Editar</strong> en la tarjeta de la receta.
                    También puedes pulsar <strong>Editar</strong> dentro de la pantalla de la receta.
                </p>
                <ol class="mu-pasos">
                    <li>Se abrirá la misma pantalla de publicación, pero con tus datos ya escritos.</li>
                    <li>Cambia lo que necesites: el título, la categoría, el tiempo, las porciones, la imagen, la
                        descripción o las instrucciones.</li>
                    <li>Para añadir ingredientes usa <strong>+ Ingrediente</strong>. Para quitar uno, borra el texto de
                        su fila y déjala vacía.</li>
                    <li>Pulsa <strong>Guardar</strong>.</li>
                </ol>

                <div class="mu-aviso">
                    <strong>Después de editar:</strong> la receta vuelve a aparecer como <strong>Pendiente</strong> en
                    <strong>Mis recetas</strong>. Es normal: Cookly la revisa otra vez para asegurarse de que los cambios
                    son correctos antes de mostrarla en la galería.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/editar-receta.jpg') ?>"
                         alt="Pantalla de edición de una receta" width="1440" height="900" loading="lazy">
                    <figcaption>Pantalla de edición: los datos de la receta aparecen ya rellenos.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="eliminar">
                <h2>7. Eliminar una receta</h2>
                <p>
                    En <strong>Mis recetas</strong>, pulsa <strong>Eliminar</strong> en la tarjeta de la receta que
                    quieres retirar. También puedes hacerlo desde la pantalla de la receta.
                </p>
                <ol class="mu-pasos">
                    <li>Aparecerá una pregunta de confirmación: <strong>«¿Eliminar esta receta? Esta acción no se puede
                        deshacer.»</strong></li>
                    <li>Lee bien el título antes de aceptar.</li>
                    <li>Si estás seguro, confirma. Si no, elige cancelar y la receta seguirá ahí.</li>
                </ol>

                <div class="mu-aviso">
                    <strong>Atención:</strong> al confirmar se borran la receta y sus ingredientes.
                    No hay forma de recuperarla desde Cookly. Si solo querías corregir algo, usa <strong>Editar</strong>.
                </div>
            </section>

            <section class="mu-section" id="explorar">
                <h2>8. Explorar y buscar recetas</h2>
                <p>
                    Pulsa <strong>Explorar</strong> en el menú principal. Ahí verás las recetas que ya han sido revisadas
                    y están disponibles para todos.
                </p>

                <h3>Buscar una receta</h3>
                <ol class="mu-pasos">
                    <li>Pulsa el recuadro que dice <strong>«Buscar por título, categoría o autor...»</strong>.</li>
                    <li>Escribe una palabra. Por ejemplo: <strong>pollo</strong>, <strong>postres</strong> o el nombre
                        de la persona que publicó la receta.</li>
                    <li>No hace falta pulsar ningún botón de búsqueda: las tarjetas se van cambiando mientras escribes.</li>
                    <li>Si borras lo que has escrito, vuelven a aparecer todas las recetas de la galería.</li>
                </ol>

                <p>
                    Si hay muchas recetas, al final de la página verás <strong>«Anterior»</strong> y
                    <strong>«Siguiente»</strong> para pasar de una página a otra.
                </p>

                <div class="mu-consejo mu-aviso">
                    <strong>Consejo:</strong> si no encuentras lo que buscas, prueba con otra palabra más corta o comprueba
                    que la receta no esté todavía pendiente de revisión en tu apartado <strong>Mis recetas</strong>.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/explorar.jpg') ?>"
                         alt="Galería de recetas con el buscador arriba" width="1440" height="900" loading="lazy">
                    <figcaption>Galería de recetas: escribe en el buscador superior para filtrar las tarjetas.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="perfil">
                <h2>9. Cuidar tu perfil</h2>
                <p>
                    Pulsa tu nombre en la esquina superior derecha y elige <strong>Mi perfil</strong>.
                    Arriba verás tu foto o tus iniciales, tu nombre, tu biografía y un resumen de tus recetas.
                </p>

                <h3>Cambiar tus datos</h3>
                <ol class="mu-pasos">
                    <li>En <strong>Datos personales</strong>, revisa tu <strong>Nombre completo</strong> y tu
                        <strong>Correo electrónico</strong>.</li>
                    <li>En <strong>Foto de perfil</strong>, pulsa <strong>Elegir imagen</strong> para buscar una foto en
                        tu equipo. Usa una foto pequeña, de hasta 3 MB; Cookly te avisará si no sirve.</li>
                    <li>Si lo prefieres, abre la opción desplegable de la foto y pega allí un enlace a tu imagen.</li>
                    <li>Si ya tenías foto y quieres quitarla, marca la casilla <strong>Quitar la foto actual</strong>.</li>
                    <li>En <strong>Biografía</strong>, escribe algo sobre ti. Puedes usar hasta 500 caracteres; debajo
                        verás cuántos has escrito.</li>
                    <li>Pulsa <strong>Guardar cambios</strong>.</li>
                </ol>

                <h3>Cambiar tu contraseña</h3>
                <ol class="mu-pasos">
                    <li>En el bloque <strong>Seguridad</strong>, escribe tu <strong>Contraseña actual</strong>.</li>
                    <li>Escribe la <strong>Nueva contraseña</strong>. Debe tener 8 caracteres o más, al menos una letra
                        y al menos un número. La barra y la lista de requisitos te irán indicando si cumple.</li>
                    <li>Vuelve a escribirla en <strong>Confirmar nueva contraseña</strong>.</li>
                    <li>Los botones <strong>Ver</strong> te permiten comprobar lo que has escrito. Si pulsas <strong>Ocultar</strong>,
                        la contraseña vuelve a esconderse.</li>
                    <li>Pulsa <strong>Actualizar contraseña</strong>.</li>
                </ol>

                <h3>Eliminar tu cuenta</h3>
                <p>
                    En la parte inferior, dentro de <strong>Zona de peligro</strong>, pulsa
                    <strong>Eliminar mi cuenta</strong>. Se abrirá una ventana que te pedirá tu <strong>contraseña
                    actual</strong> para confirmar. Escribe tu contraseña y pulsa <strong>Eliminar definitivamente</strong>.
                    Si no quieres continuar, pulsa <strong>Cancelar</strong> o la X de la ventana.
                </p>

                <div class="mu-aviso">
                    <strong>Antes de continuar:</strong> eliminar tu cuenta borra también todas tus recetas y sus
                    ingredientes. No se puede deshacer. Si solo querías dejar de usar Cookly temporalmente, basta con
                    <strong>Cerrar sesión</strong>.
                </div>

                <figure class="mu-imagen">
                    <img src="<?= cookly_asset('IMG/manual/mi-perfil.jpg') ?>"
                         alt="Pantalla Mi perfil con datos personales, seguridad y zona de peligro" width="1440" height="900" loading="lazy">
                    <figcaption>Tu perfil: datos personales a la izquierda y opciones de seguridad a la derecha.</figcaption>
                </figure>
            </section>

            <section class="mu-section" id="consejos">
                <h2>10. Consejos para tus recetas</h2>
                <ul class="mu-lista">
                    <li><strong>Pon un título claro:</strong> «Pancakes caseros esponjosos» dice más que «Postre».</li>
                    <li><strong>Usa medidas concretas:</strong> es mejor «1 cucharadita de sal» que «un poco de sal».</li>
                    <li><strong>Escribe los pasos en orden:</strong> empieza por lo primero que hay que hacer y termina por
                        cómo servir el plato.</li>
                    <li><strong>Una línea por paso:</strong> así será más fácil seguir la preparación desde el móvil.</li>
                    <li><strong>Cuida la foto:</strong> una imagen con buena luz ayuda a que otras personas se animen a
                        probar tu receta.</li>
                    <li><strong>Relee antes de guardar:</strong> una revisión rápida evita errores en los ingredientes o
                        en los tiempos.</li>
                </ul>
            </section>

            <section class="mu-section" id="preguntas">
                <h2>11. Preguntas frecuentes</h2>

                <div class="mu-pregunta">
                    <h3>¿Por qué no veo mi receta en Explorar?</h3>
                    <p>
                        Porque todavía está pendiente de revisión. Ve a <strong>Mis recetas</strong> y mira la etiqueta de
                        la tarjeta. Si dice <strong>Pendiente</strong>, espera a que la revisen. Si dice
                        <strong>Aceptado</strong>, ya aparece en la galería. Si dice <strong>Rechazado</strong>, puedes
                        abrirla, corregirla y volver a guardarla.
                    </p>
                </div>

                <div class="mu-pregunta">
                    <h3>¿Puedo cambiar mi foto cuando quiera?</h3>
                    <p>
                        Sí. Entra en <strong>Mi perfil</strong>, elige otra imagen en <strong>Foto de perfil</strong> y
                        pulsa <strong>Guardar cambios</strong>. También puedes quitar la foto desde esa misma pantalla.
                    </p>
                </div>

                <div class="mu-pregunta">
                    <h3>¿Olvidé mi contraseña?</h3>
                    <p>
                        Si recuerdas la contraseña actual, cámbiala desde <strong>Mi perfil &gt; Seguridad</strong>.
                        Si no la recuerdas, pide ayuda a la persona que administra Cookly para que te ayude a recuperar
                        el acceso a tu cuenta.
                    </p>
                </div>

                <div class="mu-pregunta">
                    <h3>¿Al eliminar mi cuenta se borran mis recetas?</h3>
                    <p>
                        Sí. Al confirmar la eliminación con tu contraseña, se borran tu perfil, tus recetas y los
                        ingredientes de esas recetas. Por eso Cookly te pide una confirmación antes de hacerlo.
                    </p>
                </div>

                <div class="mu-pregunta">
                    <h3>¿Tengo que rellenar todos los espacios de ingredientes?</h3>
                    <p>
                        No. Rellena solo los ingredientes que lleva tu receta. Las filas que dejes vacías no se tendrán
                        en cuenta.
                    </p>
                </div>

                <div class="mu-pregunta">
                    <h3>¿Puedo buscar recetas por el nombre de quien las publicó?</h3>
                    <p>
                        Sí. En <strong>Explorar</strong>, escribe el nombre en el buscador. Las tarjetas se irán filtrando
                        mientras escribes.
                    </p>
                </div>
            </section>

            <div class="mu-final">
                <strong>¡Ya estás listo para cocinar con Cookly!</strong>
                <p>Si tienes dudas, vuelve a esta guía cuando quieras. ¡Buen provecho!</p>
            </div>

        </div>
    </div>
</div>
