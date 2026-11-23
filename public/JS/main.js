document.addEventListener('DOMContentLoaded', () => {

    /* 1. Confirmar eliminación (enlaces antiguos y formularios POST) */
    document.querySelectorAll('a[data-confirm]').forEach(link => {
        link.addEventListener('click', e => {
            const msg = link.getAttribute('data-confirm') || '¿Eliminar esta receta?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            const msg = form.getAttribute('data-confirm') || '¿Eliminar esta receta?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    /* 2. Formulario dinámico de ingredientes */
    const contenedor = document.getElementById('ings');
    const btnAgregar = document.getElementById('add-ing');

    const UNIDADES = ['gramos','kilogramos','libras','onzas','mililitros','litros','tazas','cucharadas','cucharaditas','pizcas','unidad','unidades','dientes','atados','rodajas','hojas','latas','sobres','ramas'];

    function crearFilaIngrediente(datos = {}) {
        const row = document.createElement('div');
        row.className = 'ing-row';

        const inputNombre = document.createElement('input');
        inputNombre.type = 'text';
        inputNombre.name = 'ing_nombre[]';
        inputNombre.placeholder = 'Ingrediente';
        inputNombre.value = datos.nombre || '';

        const inputCantidad = document.createElement('input');
        inputCantidad.type = 'number';
        inputCantidad.name = 'ing_cantidad[]';
        inputCantidad.placeholder = 'Cant.';
        inputCantidad.step = '0.01';
        inputCantidad.min = '0.1';
        // AGREGA ESTA LÍNEA: Para que por defecto la cantidad sea 1 y no se envíe vacío
        inputCantidad.value = datos.cantidad || '1'; 

        const selectUnidad = document.createElement('select');
        selectUnidad.name = 'ing_unidad[]';
        UNIDADES.forEach(u => {
            const opt = document.createElement('option');
            opt.value = u;
            opt.textContent = u;
            if (datos.unidad_medida === u) opt.selected = true;
            selectUnidad.appendChild(opt);
        });

        const btnQuitar = document.createElement('button');
        btnQuitar.type = 'button';
        btnQuitar.className = 'remove-ing';
        btnQuitar.innerHTML = '&times;';
        btnQuitar.title = 'Quitar';
        btnQuitar.addEventListener('click', () => {
            if (contenedor.children.length > 1) {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(() => row.remove(), 300);
            } else {
                inputNombre.value = '';
                inputCantidad.value = '1'; // También resetea a 1
                selectUnidad.selectedIndex = 0;
            }
        });

        row.append(inputNombre, inputCantidad, selectUnidad, btnQuitar);
        return row;
    }

    if (contenedor && btnAgregar) {
        btnAgregar.addEventListener('click', () => {
            contenedor.appendChild(crearFilaIngrediente());
        });

        contenedor.querySelectorAll('.ing-row').forEach(row => {
            if (row.querySelector('.remove-ing')) return;
            const btnQuitar = document.createElement('button');
            btnQuitar.type = 'button';
            btnQuitar.className = 'remove-ing';
            btnQuitar.innerHTML = '&times;';
            btnQuitar.addEventListener('click', () => {
                if (contenedor.children.length > 1) row.remove();
                else {
                    row.querySelectorAll('input[type="text"]').forEach(i => i.value = '');
                    row.querySelectorAll('input[type="number"]').forEach(i => i.value = '1');
                }
            });
            row.appendChild(btnQuitar);
        });
    }

    /* 2b. Tiempo de preparación: conversión en vivo a minutos */
    const tiempoCantidad = document.getElementById('tiempo_cantidad');
    const tiempoUnidad = document.getElementById('tiempo_unidad');
    const tiempoOculto = document.getElementById('tiempo_preparacion');

    if (tiempoCantidad && tiempoUnidad && tiempoOculto) {
        const equivalente = document.getElementById('tiempo_equivalente');
        const textoEquivalente = document.getElementById('tiempo_equivalente_texto');
        const numeroMinutos = document.getElementById('tiempo_minutos');
        const sufijoMinutos = document.getElementById('tiempo_equivalente_sufijo');
        const formatoMinutos = new Intl.NumberFormat('es-ES');
        const formatoCantidad = new Intl.NumberFormat('es-ES', { maximumFractionDigits: 2 });

        function datosUnidad() {
            const opcion = tiempoUnidad.selectedOptions[0];
            return {
                factor: Number(opcion ? opcion.dataset.factor : 0),
                singular: opcion ? (opcion.dataset.singular || opcion.textContent.trim().toLowerCase()) : '',
                plural: opcion ? opcion.textContent.trim().toLowerCase() : '',
                esMinuto: tiempoUnidad.value === 'minuto'
            };
        }

        function cantidadElegida() {
            const cantidad = Number(String(tiempoCantidad.value).trim().replace(',', '.'));
            return Number.isFinite(cantidad) && cantidad > 0 ? cantidad : null;
        }

        function minutosElegidos() {
            const cantidad = cantidadElegida();
            if (cantidad === null) return null;

            const unidad = datosUnidad();
            if (!Number.isFinite(unidad.factor) || unidad.factor <= 0) return null;

            const minutos = Math.round(cantidad * unidad.factor);
            if (minutos <= 0 || minutos > 525600) return null;
            return minutos;
        }

        function actualizarEquivalente() {
            const minutos = minutosElegidos();
            const unidad = datosUnidad();

            if (minutos === null) {
                tiempoOculto.value = '';
                equivalente.classList.add('is-invalido');
                textoEquivalente.textContent = 'Tiempo no válido';
                numeroMinutos.textContent = '';
                sufijoMinutos.textContent = '';
                return;
            }

            tiempoOculto.value = String(minutos);
            equivalente.classList.remove('is-invalido');
            numeroMinutos.textContent = formatoMinutos.format(minutos);

            if (unidad.esMinuto) {
                textoEquivalente.textContent = 'Equivale a';
                sufijoMinutos.textContent = minutos === 1 ? 'minuto' : 'minutos';
            } else {
                const cantidad = cantidadElegida();
                const etiqueta = cantidad === 1 ? unidad.singular : unidad.plural;
                textoEquivalente.textContent = formatoCantidad.format(cantidad) + ' ' + etiqueta + ' =';
                sufijoMinutos.textContent = 'minutos';
            }
        }

        tiempoCantidad.addEventListener('input', actualizarEquivalente);
        tiempoUnidad.addEventListener('change', actualizarEquivalente);
        tiempoUnidad.addEventListener('input', actualizarEquivalente);

        tiempoCantidad.form.addEventListener('submit', function(e) {
            if (minutosElegidos() === null) {
                e.preventDefault();
                actualizarEquivalente();
                tiempoCantidad.focus();
            }
        });

        actualizarEquivalente();
    }

    /* 3. Animación en cascada para las tarjetas de recetas */
    const cards = document.querySelectorAll('.recipe-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    /* 4. Loader en formularios */
    const recipeForms = document.querySelectorAll('form[enctype="multipart/form-data"]');
    recipeForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (e.defaultPrevented) return;
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<span class="spinner"></span> Guardando...';
                submitBtn.disabled = true;
            }
        });
    });

    /* 5. BUSCADOR EN TIEMPO REAL (AJAX) */
    const searchInput = document.getElementById('input-busqueda');
    const contenedorRecetas = document.getElementById('contenedor-recetas');

    if (searchInput && contenedorRecetas) {
        const htmlOriginal = contenedorRecetas.innerHTML;
        let timeoutId;

        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            const query = this.value.trim();

            if (query === '') {
                contenedorRecetas.innerHTML = htmlOriginal;
                return;
            }

            timeoutId = setTimeout(() => {
                const endpoint = `${window.COOKLY?.pagesUrl || ''}/ajax_buscar.php`;
                fetch(`${endpoint}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.html === '') {
                            contenedorRecetas.innerHTML = htmlOriginal;
                        } else {
                            contenedorRecetas.innerHTML = `<div class="recipe-grid">${data.html}</div>`;
                        }
                    })
                    .catch(err => console.error('Error en búsqueda:', err));
            }, 300); 
        });
    }

});

/* 6. Función para el Menú Hamburguesa (fuera del DOMContentLoaded para que sea global) */
function toggleMenu() {
    const nav = document.getElementById('nav-container');
    if (nav) {
        nav.classList.toggle('active');
    }
}