<?php

use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminStatsController;
use App\Http\Controllers\Admin\AdminUploadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SandboxController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/produits', [ProductController::class, 'index'])->name('produits.index');
    Route::get('/produits/{product}', [ProductController::class, 'show'])->name('produits.show');
    Route::get('/produits/{product}/similaires', [ProductController::class, 'similaires'])->name('produits.similaires');
    Route::get('/produits/{product}/avis', [ReviewController::class, 'index'])->name('produits.avis.index');

    Route::post('/promotions/verifier', [PromotionController::class, 'verifier'])
        ->middleware('throttle:30,1')
        ->name('promotions.verifier');

    Route::post('/auth/inscription', [AuthController::class, 'inscription'])
        ->middleware('throttle:10,1')
        ->name('auth.inscription');
    Route::post('/auth/connexion', [AuthController::class, 'connexion'])
        ->middleware('throttle:10,1')
        ->name('auth.connexion');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/auth/moi', [AuthController::class, 'moi'])->name('auth.moi');
        Route::post('/auth/deconnexion', [AuthController::class, 'deconnexion'])->name('auth.deconnexion');

        Route::post('/produits/{product}/avis', [ReviewController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('produits.avis.store');

        Route::post('/commandes', [OrderController::class, 'store'])
            ->middleware('throttle:30,1')
            ->name('commandes.store');
        Route::get('/mes-commandes', [OrderController::class, 'mesCommandes'])->name('commandes.mes');
        Route::get('/commandes/{order:numero}', [OrderController::class, 'show'])->name('commandes.show');

        Route::post('/commandes/{order:numero}/paiement', [PaymentController::class, 'initier'])
            ->name('paiements.initier');
    });

    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function (): void {
        Route::get('/produits', [AdminProductController::class, 'index'])->name('admin.produits.index');
        Route::post('/produits', [AdminProductController::class, 'store'])->name('admin.produits.store');
        Route::match(['put', 'patch'], '/produits/{product}', [AdminProductController::class, 'update'])
            ->name('admin.produits.update');
        Route::delete('/produits/{product}', [AdminProductController::class, 'destroy'])
            ->name('admin.produits.destroy');

        Route::get('/commandes', [AdminOrderController::class, 'index'])->name('admin.commandes.index');
        Route::patch('/commandes/{order:numero}/statut', [AdminOrderController::class, 'changerStatut'])
            ->name('admin.commandes.statut');

        Route::get('/avis', [AdminReviewController::class, 'index'])->name('admin.avis.index');
        Route::patch('/avis/{review}', [AdminReviewController::class, 'moderer'])->name('admin.avis.moderer');
        Route::delete('/avis/{review}', [AdminReviewController::class, 'destroy'])->name('admin.avis.destroy');

        Route::get('/statistiques', [AdminStatsController::class, 'index'])->name('admin.statistiques');
        Route::post('/upload-image', [AdminUploadController::class, 'store'])->name('admin.upload');
    });

    Route::get('/paiements/retour', [PaymentController::class, 'retour'])->name('paiements.retour');
    Route::post('/paiements/ipn', [PaymentController::class, 'ipn'])->name('paiements.ipn');

    Route::get('/paiements/sandbox/{token}', [SandboxController::class, 'page'])
        ->name('paiements.sandbox.page');
    Route::post('/paiements/sandbox/{token}/payer', [SandboxController::class, 'payer'])
        ->name('paiements.sandbox.payer');
    Route::post('/paiements/sandbox/{token}/annuler', [SandboxController::class, 'annuler'])
        ->name('paiements.sandbox.annuler');
});
