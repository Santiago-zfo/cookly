<?php
/**
 * Campo reutilizable de tiempo de preparación.
 * Variables esperadas: $tiempoCantidad, $tiempoUnidad, $tiempoMinutos.
 */
$tiempoCantidad = $tiempoCantidad ?? 1;
$tiempoUnidad   = $tiempoUnidad ?? 'minuto';
$tiempoMinutos  = $tiempoMinutos ?? convertir_tiempo_preparacion($tiempoCantidad, $tiempoUnidad) ?? 1;
$unidadesTiempo = unidades_tiempo_preparacion();
$singulares     = ['minuto' => 'minuto', 'hora' => 'hora', 'dia' => 'día', 'semana' => 'semana'];
$etiquetaUnidad = $singulares[$tiempoUnidad] ?? strtolower($unidadesTiempo[$tiempoUnidad]['label'] ?? 'minuto');
?>
<div class="tiempo-control" data-tiempo>
    <div class="tiempo-cabecera">
        <label class="tiempo-label" for="tiempo_cantidad">Tiempo de preparación</label>

        <p class="tiempo-equivalente" id="tiempo_equivalente" aria-live="polite">
            <?php if ($tiempoUnidad === 'minuto'): ?>
                <span id="tiempo_equivalente_texto">Equivale a</span>
                <strong><span id="tiempo_minutos"><?= (int) $tiempoMinutos ?></span> <span id="tiempo_equivalente_sufijo"><?= (int) $tiempoMinutos === 1 ? 'minuto' : 'minutos' ?></span></strong>
            <?php else: ?>
                <span id="tiempo_equivalente_texto"><?= htmlspecialchars((string) $tiempoCantidad, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($etiquetaUnidad, ENT_QUOTES, 'UTF-8') ?> =</span>
                <strong><span id="tiempo_minutos"><?= (int) $tiempoMinutos ?></span> <span id="tiempo_equivalente_sufijo">minutos</span></strong>
            <?php endif; ?>
        </p>
    </div>

    <div class="tiempo-fila">
        <input type="number"
               id="tiempo_cantidad"
               name="tiempo_cantidad"
               value="<?= htmlspecialchars((string) $tiempoCantidad, ENT_QUOTES, 'UTF-8') ?>"
               min="0.01"
               step="any"
               inputmode="decimal"
               required
               aria-describedby="tiempo_equivalente">

        <select id="tiempo_unidad"
                name="tiempo_unidad"
                aria-label="Unidad del tiempo de preparación">
            <?php foreach ($unidadesTiempo as $clave => $info): ?>
                <option value="<?= htmlspecialchars($clave, ENT_QUOTES, 'UTF-8') ?>"
                        data-factor="<?= (int) $info['factor'] ?>"
                        data-singular="<?= htmlspecialchars($singulares[$clave] ?? strtolower($info['label']), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $clave === $tiempoUnidad ? 'selected' : '' ?>>
                    <?= htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <input type="hidden" name="tiempo_preparacion" id="tiempo_preparacion" value="<?= (int) $tiempoMinutos ?>">
</div>
