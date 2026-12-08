<?php

namespace App\Models;

use Database\Factories\PromotionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    /** @use HasFactory<PromotionFactory> */
    use HasFactory;

    public const TYPE_POURCENTAGE = 'pourcentage';

    public const TYPE_FIXE = 'fixe';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'libelle',
        'type',
        'valeur',
        'minimum',
        'actif',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valeur' => 'integer',
            'minimum' => 'integer',
            'actif' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Recherche un code utilisable maintenant.
     */
    public static function trouverActif(?string $code): ?self
    {
        $code = strtoupper(trim((string) $code));

        if ($code === '') {
            return null;
        }

        return self::query()
            ->whereRaw('UPPER(code) = ?', [$code])
            ->where('actif', true)
            ->where(fn (Builder $query): Builder => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->first();
    }

    /**
     * Montant de la remise pour un sous-total donné.
     */
    public function remisePour(int $sousTotal): int
    {
        if ($sousTotal < $this->minimum) {
            return 0;
        }

        $remise = $this->type === self::TYPE_FIXE
            ? $this->valeur
            : (int) round($sousTotal * ($this->valeur / 100));

        return max(0, min($remise, $sousTotal));
    }
}
