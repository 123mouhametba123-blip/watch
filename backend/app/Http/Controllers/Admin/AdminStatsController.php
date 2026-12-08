<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminStatsController extends Controller
{
    public function index(): JsonResponse
    {
        $statutsVentes = [Order::STATUT_CONFIRMEE, Order::STATUT_PAYEE];

        $topProduits = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.statut', $statutsVentes)
            ->select(
                'order_items.nom',
                DB::raw('SUM(order_items.quantite) as quantite'),
                DB::raw('SUM(order_items.prix * order_items.quantite) as montant'),
            )
            ->groupBy('order_items.nom')
            ->orderByDesc('quantite')
            ->limit(5)
            ->get();

        return response()->json([
            'chiffre_affaires' => (int) Order::query()->whereIn('statut', $statutsVentes)->sum('total'),
            'commandes_total' => Order::query()->count(),
            'commandes_en_attente' => Order::query()->where('statut', Order::STATUT_EN_ATTENTE)->count(),
            'produits_total' => Product::query()->count(),
            'stock_faible' => Product::query()
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->limit(6)
                ->get(['id', 'nom', 'stock', 'image']),
            'top_produits' => $topProduits,
            'avis_en_attente' => Review::query()->where('approuve', false)->count(),
        ]);
    }
}
