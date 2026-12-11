<?php

namespace App\Models;

use Database\Factories\LogementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Logement extends Model
{
    /** @use HasFactory<LogementFactory> */
    use HasFactory;

    protected $fillable = [
        'ville_id',
        'titre',
        'description',
        'loyer',
        'surface',
        'nombre_chambres',
        'disponible_le',
        'meuble',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function equipements(): BelongsToMany
    {
        return $this->belongsToMany(Equipement::class)->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'loyer' => 'decimal:2',
            'surface' => 'integer',
            'nombre_chambres' => 'integer',
            'disponible_le' => 'date',
            'meuble' => 'boolean',
        ];
    }
}
