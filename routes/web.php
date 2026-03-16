<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Caissier\CatalogController;
use App\Http\Controllers\Caissier\DashboardController as CaissierDashboardController;
use App\Http\Controllers\Caissier\SalesController;
use App\Http\Controllers\Gestionnaire\DashboardController as GestionnaireDashboardController;
use App\Http\Controllers\Gestionnaire\ProductController as GestionnaireProductController;
use App\Http\Controllers\Gestionnaire\StockController as GestionnaireStockController;
use Illuminate\Support\Facades\Route;

// ============================================
// PAGE D'ACCUEIL — Redirige vers login
// ============================================
Route::get('/', function () {
    if (auth()->check()) {
        // Si déjà connecté, rediriger selon le rôle
        return match (auth()->user()->role) {
            'admin'        => redirect()->route('admin.dashboard'),
            'gestionnaire' => redirect()->route('gestionnaire.dashboard'),
            'caissier'     => redirect()->route('caissier.dashboard'),
            default        => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
})->name('home');

// ============================================
// AUTHENTIFICATION
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============================================
// ROUTES ADMIN
// ============================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Utilisateurs
    Route::get('/users',              [AdminController::class, 'users'])->name('users');
    Route::get('/users/create',       [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',             [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit',    [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}',         [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}',      [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Produits
    Route::get('/products',           [AdminProductController::class, 'index'])->name('products');
    Route::get('/products/create',    [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products',          [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}',      [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}',   [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Catégories
    Route::get('/categories',                 [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create',          [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories',                [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}',      [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}',      [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}',   [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Stock
    Route::get('/stock',                         [AdminStockController::class, 'index'])->name('stock');
    Route::get('/stock/history',                 [AdminStockController::class, 'history'])->name('stock.history');
    Route::get('/stock/alerts',                  [AdminStockController::class, 'alerts'])->name('stock.alerts');
    Route::get('/stock/{product}',               [AdminStockController::class, 'show'])->name('stock.show');
    Route::patch('/stock/{product}/adjust',      [AdminStockController::class, 'adjust'])->name('stock.adjust');
    Route::patch('/stock/{product}/threshold',   [AdminStockController::class, 'updateThreshold'])->name('stock.threshold');
    Route::patch('/alerts/{alert}/resolve',      [AdminStockController::class, 'resolveAlert'])->name('stock.alert.resolve');
    Route::post('/alerts/resolve-all',           [AdminStockController::class, 'resolveAllAlerts'])->name('stock.alerts.resolve-all');
    Route::delete('/movements/{movement}',       [AdminStockController::class, 'destroyMovement'])->name('stock.movement.destroy');

    // Achats
    Route::get('/purchases',        [AdminController::class, 'purchases'])->name('purchases');
    Route::get('/purchases/create', [AdminController::class, 'createPurchase'])->name('purchases.create');
    Route::post('/purchases',       [AdminController::class, 'storePurchase'])->name('purchases.store');
    Route::get('/purchases/{id}',   [AdminController::class, 'showPurchase'])->name('purchases.show');

    // Ventes
    Route::get('/sales',      [AdminController::class, 'sales'])->name('sales');
    Route::get('/sales/{id}', [AdminController::class, 'showSale'])->name('sales.show');

    // Rapports
    Route::get('/reports',           [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/sales',     [AdminController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/purchases', [AdminController::class, 'purchasesReport'])->name('reports.purchases');
    Route::get('/reports/inventory', [AdminController::class, 'inventoryReport'])->name('reports.inventory');

    // Paramètres
    Route::get('/settings',        [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings',        [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/cache', [SettingsController::class, 'clearCache'])->name('settings.cache.clear');
    Route::post('/settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');

    Route::get('/activity-logs',           [ActivityLogController::class, 'index'])->name('activity-logs');
    Route::delete('/activity-logs/all',    [ActivityLogController::class, 'destroyAll'])->name('activity-logs.destroy-all');
    Route::delete('/activity-logs/{id}',   [ActivityLogController::class, 'destroy'])->name('activity-logs.destroy');
});

// ============================================
// ROUTES GESTIONNAIRE
// ============================================
Route::middleware(['auth'])->prefix('gestionnaire')->name('gestionnaire.')->group(function () {

    Route::get('/dashboard', [GestionnaireDashboardController::class, 'index'])->name('dashboard');

    // Stock — ordre important : routes fixes avant {product}
    Route::get('/stock',                    [GestionnaireStockController::class, 'index'])->name('stock');
    Route::get('/stock/history',            [GestionnaireStockController::class, 'history'])->name('stock.history');
    Route::get('/stock/alerts',             [GestionnaireStockController::class, 'alerts'])->name('stock.alerts');
    Route::get('/stock/create',             [GestionnaireStockController::class, 'create'])->name('stock.create');
    Route::post('/stock',                   [GestionnaireStockController::class, 'store'])->name('stock.store');
    Route::get('/stock/{product}',          [GestionnaireStockController::class, 'show'])->name('stock.show');
    Route::patch('/stock/{product}/adjust', [GestionnaireStockController::class, 'adjust'])->name('stock.adjust');
    Route::patch('/alerts/{alert}/resolve', [GestionnaireStockController::class, 'resolveAlert'])->name('stock.alert.resolve');

    // Produits (lecture seule)
    Route::get('/products',   [GestionnaireProductController::class, 'index'])->name('products.index');
    Route::get('/categories', fn() => redirect()->route('admin.categories.index'))->name('categories.index');

    // Rapports
    Route::get('/reports', fn() => view('gestionnaire.reports'))->name('reports');
});

// ============================================
// ROUTES CAISSIER
// ============================================
Route::middleware(['auth'])->prefix('caissier')->name('caissier.')->group(function () {

    // ✅ Dashboard caissier — son propre controller
    Route::get('/dashboard', [CaissierDashboardController::class, 'index'])->name('dashboard');

    // Ventes
    Route::get('/sales',           [SalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/create',    [SalesController::class, 'create'])->name('sales.create');
    Route::post('/sales',          [SalesController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}',    [SalesController::class, 'show'])->name('sales.show');
    Route::delete('/sales/{sale}', [SalesController::class, 'destroy'])->name('sales.destroy');

    // Catalogue produits disponibles
    Route::get('/catalog',           [CatalogController::class, 'index'])->name('catalog');
    Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::get('/products',          [CatalogController::class, 'index'])->name('products');

    // Rapports
    Route::get('/reports', fn() => view('caissier.reports'))->name('reports');
});
