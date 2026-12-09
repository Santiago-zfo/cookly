<div class="ca-root">
<div class="ca-breadcrumb">COOKLY <span>/</span> ADMINISTRACIÓN <span>/</span> EDITAR RECETA</div>
<header class="ca-hero"><div><p class="ca-eyebrow">CONTROL DE CONTENIDO</p><h1>Editar receta<span>.</span></h1><p>Corrige la preparación y decide en qué estado debe quedar.</p></div><a class="ca-button" href="<?= Path::page('admin.php') ?>">← Volver al panel</a></header>
<?php if($error): ?><div class="ca-alert ca-alert-error" role="alert"><?= AdminRecipeService::e($error) ?> <a href="<?= Path::page('admin_receta_editar.php') ?>?id=<?= $id ?>">Recargar la versión guardada</a></div><?php endif; ?>
<section class="ca-edit-card"><div class="ca-edit-owner"><strong>Autor original:</strong> <?= AdminRecipeService::e($receta['autor']) ?> · Receta #<?= $id ?>. El autor se conserva al guardar.</div>
<form method="post" enctype="multipart/form-data" action="<?= Path::page('admin_receta_editar.php') ?>?id=<?= $id ?>">
<input type="hidden" name="_csrf" value="<?= AdminRecipeService::e(AdminRecipeService::token()) ?>"><input type="hidden" name="version" value="<?= AdminRecipeService::e($version) ?>">
<div class="form-grid">
<label class="full-width">Título<input type="text" name="titulo" value="<?= AdminRecipeService::e($form['titulo']) ?>" maxlength="120" required></label>
<label>Categoría<select name="id_categoria" required><?php foreach($catalogos['categorias'] as $c): ?><option value="<?= (int)$c['id_categoria'] ?>" <?= (string)$c['id_categoria']===(string)$form['id_categoria']?'selected':'' ?>><?= AdminRecipeService::e($c['nombre']) ?></option><?php endforeach; ?></select></label>
<label>Estado<select name="estado" required><?php foreach(AdminRecipeService::states() as $state): ?><option value="<?= AdminRecipeService::e($state) ?>" <?= $state===$form['estado']?'selected':'' ?>><?= AdminRecipeService::e($state) ?></option><?php endforeach; ?></select></label>
<label>Tiempo de preparación (minutos)<input type="number" name="tiempo_preparacion" value="<?= AdminRecipeService::e($form['tiempo_preparacion']) ?>" min="1" max="2147483647" step="1" required></label>
<label>Porciones<input type="number" name="porciones" value="<?= AdminRecipeService::e($form['porciones']) ?>" min="1" max="2147483647" step="1" required></label>
<label>Dificultad<select name="dificultad"><?php foreach(['Fácil','Media','Difícil'] as $d): ?><option value="<?= AdminRecipeService::e($d) ?>" <?= $d===$form['dificultad']?'selected':'' ?>><?= AdminRecipeService::e($d) ?></option><?php endforeach; ?></select></label>
<label class="full-width">Descripción<textarea name="descripcion" rows="3" maxlength="20000"><?= AdminRecipeService::e($form['descripcion']??'') ?></textarea></label>
<label class="full-width">Imagen (URL o ruta existente)<input type="text" name="imagen_url" value="<?= AdminRecipeService::e($form['imagen_url']??'') ?>" maxlength="255" placeholder="https://… o public/IMG/…"></label>
<label class="full-width">Reemplazar la imagen con un archivo<input type="file" name="imagen_file" accept="image/jpeg,image/png,image/webp,image/gif"><span class="ca-edit-help">JPG, PNG, WEBP o GIF, hasta 5 MB. Si eliges un archivo válido, se usará en lugar de la dirección anterior. Para quitar la imagen, deja la dirección vacía y no adjuntes un archivo.</span></label>
<?php if($receta['imagen_url']): ?><div class="full-width"><p class="ca-edit-help">Imagen guardada actualmente</p><img class="ca-edit-image" src="<?= AdminRecipeService::e(Path::media($receta['imagen_url'])) ?>" alt="Imagen actual de la receta"></div><?php endif; ?>
<label class="full-width">Preparación paso a paso<textarea name="instrucciones" rows="7" maxlength="20000" required><?= AdminRecipeService::e($form['instrucciones']) ?></textarea></label>
</div>
<h2>Ingredientes</h2><p class="ca-edit-help">Revisa nombre, cantidad y unidad. Usa una sola fila por ingrediente.</p>
<div id="ings"><?php foreach($formIngs?:[['nombre'=>'','cantidad'=>'','unidad_medida'=>'gramos']] as $ing): ?><div class="ing-row"><input type="text" name="ing_nombre[]" value="<?= AdminRecipeService::e($ing['nombre']) ?>" maxlength="80" placeholder="Ingrediente" aria-label="Nombre del ingrediente"><input type="number" name="ing_cantidad[]" value="<?= AdminRecipeService::e($ing['cantidad']) ?>" min="0.01" max="99999999.99" step="0.01" placeholder="Cantidad" aria-label="Cantidad"><select name="ing_unidad[]" aria-label="Unidad de medida"><?php foreach(AdminRecipeService::units() as $unit): ?><option value="<?= AdminRecipeService::e($unit) ?>" <?= $unit===$ing['unidad_medida']?'selected':'' ?>><?= AdminRecipeService::e($unit) ?></option><?php endforeach; ?></select></div><?php endforeach; ?></div>
<button class="ca-button" type="button" id="add-ing">+ Ingrediente</button>
<p class="ca-edit-help">Una receta «Aceptado» se mantiene visible en Explorar. Puedes dejarla «Pendiente» o «Rechazado» si debe retirarse de la lista pública.</p>
<div class="ca-edit-actions"><a class="ca-button" href="<?= Path::page('admin.php') ?>">Cancelar</a><button type="submit" class="ca-button ca-primary">Guardar cambios de la receta</button></div>
</form>
</section></div>
