<?php

namespace App\Models;

use Database\Factories\EquipementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Equipement extends Model
{
    /** @use HasFactory<EquipementFactory> */
    use HasFactory;

    protected $fillable = ['nom', 'slug'];

    public function logements(): BelongsToMany
    {
        return $this->belongsToMany(Logement::class)->withTimestamps();
    }
}
