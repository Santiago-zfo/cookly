<?php
/**
 * app/bootstrap.php
 * Punto único de arranque de la aplicación.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Core/Logger.php';
require_once __DIR__ . '/Core/Path.php';
require_once __DIR__ . '/Core/Security.php';
require_once __DIR__ . '/Core/Auth.php';
require_once __DIR__ . '/Core/Flash.php';
require_once __DIR__ . '/Core/Ui.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Core/Controller.php';

Security::startSession();

// Modelos (acceso a datos y lógica de negocio).
require_once __DIR__ . '/Models/PdoRepository.php';
require_once __DIR__ . '/Models/RecipeRepositoryInterface.php';
require_once __DIR__ . '/Models/UserRepositoryInterface.php';
require_once __DIR__ . '/Models/AdminRecipeServiceInterface.php';
require_once __DIR__ . '/Models/Recipe.php';
require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Models/AdminRecipeService.php';

// Controladores.
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/RecipeController.php';
require_once __DIR__ . '/Controllers/AdminController.php';
require_once __DIR__ . '/Controllers/ReportController.php';
require_once __DIR__ . '/Controllers/ProfileController.php';
require_once __DIR__ . '/Controllers/SystemController.php';
require_once __DIR__ . '/Controllers/PageController.php';

// Compatibilidad temporal para código existente que aún usa helpers procedurales.
require_once __DIR__ . '/Core/compat.php';
