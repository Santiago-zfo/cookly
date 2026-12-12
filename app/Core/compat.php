<?php
/**
 * Compatibilidad temporal: delega helpers procedurales antiguos a clases OOP.
 * Permite migración gradual sin romper vistas o scripts existentes.
 */

function registrar_log($mensaje, $tipo = 'ERROR') { Logger::log((string)$mensaje, (string)$tipo); }

function csrf_token(): string { return Security::csrfToken(); }
function csrf_field(): string { return Security::csrfField(); }
function csrf_valid($token): bool { return Security::csrfValid($token); }
function csrf_rotate(): void { Security::csrfRotate(); }

function estaAutenticado(): bool { return Auth::check(); }
function requerirLogin(): void { Auth::requireLogin(); }
function esAdmin(): bool { return Auth::isAdmin(); }
function requerirAdmin(): void { Auth::requireAdmin(); }
function usuarioActual(): ?array { return Auth::user(); }
function cerrarSesion(): void { Auth::logout(); }

function set_flash_message($tipo, $mensaje) { Flash::set((string)$tipo, (string)$mensaje); }
function mostrar_flash_message() { Flash::render(); }

function cookly_app_root(): string { return Path::appRoot(); }
function cookly_base_url(): string { return Path::baseUrl(); }
function cookly_url(string $path = ''): string { return Path::url($path); }
function cookly_page(string $page = ''): string { return Path::page($page); }
function cookly_asset(string $path): string { return Path::asset($path); }
function cookly_media_url($url): string { return Path::media($url); }
function cookly_e($value): string { return Path::e($value); }

function cookly_nav_icon(string $name): string { return Ui::icon($name); }

function __cookly_recipe_model(): Recipe { static $m = null; if (!$m) $m = new Recipe(); return $m; }
function __cookly_user_model(): User { static $m = null; if (!$m) $m = new User(); return $m; }

function listar_categorias() { return __cookly_recipe_model()->categories(); }
function listar_mis_recetas($id_usuario) { return __cookly_recipe_model()->listByUser((int)$id_usuario); }
function listar_todas_las_recetas($limite = 6, $offset = 0) { return __cookly_recipe_model()->listPublic((int)$limite, (int)$offset); }
function contar_todas_las_recetas() { return __cookly_recipe_model()->countPublic(); }
function buscar_recetas_ajax($termino) { return __cookly_recipe_model()->searchAjax((string)$termino); }
function obtener_receta($id) { return __cookly_recipe_model()->find((int)$id); }
function obtener_ingredientes_receta($id_receta) { return __cookly_recipe_model()->ingredients((int)$id_receta); }
function buscar_o_crear_ingrediente($nombre) { return __cookly_recipe_model()->findOrCreateIngredient((string)$nombre); }
function receta_pertenece_a_usuario($id_receta, $id_usuario) { return __cookly_recipe_model()->belongsToUser((int)$id_receta, (int)$id_usuario); }
function unidades_tiempo_preparacion(): array { return Recipe::timeUnits(); }
function convertir_tiempo_preparacion($cantidad, $unidad): ?int { return Recipe::convertTimeToMinutes($cantidad, $unidad); }
function desglosar_tiempo_preparacion($minutos): array { return Recipe::splitTimeFromMinutes($minutos); }
function guardar_receta($datos, $ingredientes, $id = null) { return __cookly_recipe_model()->save((array)$datos, (array)$ingredientes, $id !== null ? (int)$id : null); }
function eliminar_receta($id) { return __cookly_recipe_model()->delete((int)$id); }
function obtener_estadisticas_generales() { return __cookly_recipe_model()->generalStats(); }
function listar_recetas_pendientes() { return __cookly_recipe_model()->pending(); }
function cambiar_estado_receta($id_receta, $nuevo_estado) { return __cookly_recipe_model()->changeStatus((int)$id_receta, (string)$nuevo_estado); }

function crear_usuario($nombre, $correo, $password) { return __cookly_user_model()->create((string)$nombre, (string)$correo, (string)$password); }
function obtener_usuario_por_correo($correo) { return __cookly_user_model()->findByEmail((string)$correo); }
function obtener_usuario_por_id($id) { return __cookly_user_model()->findById((int)$id); }
function verificar_credenciales($correo, $password) { return __cookly_user_model()->verifyCredentials((string)$correo, (string)$password); }
function actualizar_perfil($id, $nombre, $correo, $avatar, $bio) { return __cookly_user_model()->updateProfile((int)$id, (string)$nombre, (string)$correo, (string)$avatar, (string)$bio); }
function actualizar_password($id, $nueva_password) { return __cookly_user_model()->updatePassword((int)$id, (string)$nueva_password); }
function obtener_estadisticas_usuario($id) { return __cookly_user_model()->stats((int)$id); }
function eliminar_usuario($id) { return __cookly_user_model()->delete((int)$id); }

function __cookly_admin_service(): AdminRecipeService { static $s = null; if (!$s) $s = new AdminRecipeService(); return $s; }
function ca_e($value): string { return AdminRecipeService::e($value); }
function ca_string($value): string { return AdminRecipeService::str($value); }
function ca_len(string $value): int { return AdminRecipeService::len($value); }
function ca_id($value): int { return AdminRecipeService::id($value); }
function ca_states(): array { return AdminRecipeService::states(); }
function ca_units(): array { return AdminRecipeService::units(); }
function ca_token(): string { return AdminRecipeService::token(); }
function ca_check_token($value): void { AdminRecipeService::checkToken($value); }
function ca_flash(string $message): void { AdminRecipeService::flash($message); }
function ca_take_flash(): string { return AdminRecipeService::takeFlash(); }
function ca_log(string $message): void { AdminRecipeService::log($message); }
function ca_filters(array $input): array { return AdminRecipeService::filters($input); }
function ca_url(array $filters, array $changes = []): string { return AdminRecipeService::url($filters, $changes); }
function ca_hidden(array $filters): void { AdminRecipeService::hidden($filters); }
function ca_catalogs(): array { return __cookly_admin_service()->catalogs(); }
function ca_statistics(): array { return __cookly_admin_service()->statistics(); }
function ca_listing(array $f): array { return __cookly_admin_service()->listing($f); }
function ca_recipe(int $id, bool $lock = false): ?array { return __cookly_admin_service()->recipe($id, $lock); }
function ca_ingredients(int $id, bool $lock = false): array { return __cookly_admin_service()->ingredients($id, $lock); }
function ca_signature(array $r, ?array $ingredients = null): string { return AdminRecipeService::signature($r, $ingredients); }
function ca_change_state(int $id, string $state, string $version): void { __cookly_admin_service()->changeState($id, $state, $version); }
function ca_prepare_delete(int $id): array { return __cookly_admin_service()->prepareDelete($id); }
function ca_delete(int $id, string $nonce): void { __cookly_admin_service()->delete($id, $nonce); }
function ca_validate_recipe(array $input): array { return __cookly_admin_service()->validateRecipe($input); }
function ca_save_recipe(int $id, array $d, string $version, array $files): void { __cookly_admin_service()->saveRecipe($id, $d, $version, $files); }
