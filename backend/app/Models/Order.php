<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_CONFIRMEE = 'confirmee';

    public const STATUT_PAYEE = 'payee';

    public const STATUT_ANNULEE = 'annulee';

    public const STATUT_ECHOUEE = 'echouee';

    public const PAIEMENT_LIVRAISON = 'livraison';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'numero',
        'nom_client',
        'telephone',
        'ville',
        'adresse',
        'paiement',
        'statut',
        'stock_reserve',
        'total',
        'devise',
        'reference_paiement',
        'payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock_reserve' => 'boolean',
            'total' => 'integer',
            'payload' => 'array',
        ];
    }

    public function estAccessiblePar(?User $utilisateur): bool
    {
        return $utilisateur !== null
            && ($utilisateur->estAdmin() || $this->user_id === $utilisateur->id);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<PaymentTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
