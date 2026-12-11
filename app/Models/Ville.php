<?php

namespace App\Models;

use Database\Factories\VilleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ville extends Model
{
    /** @use HasFactory<VilleFactory> */
    use HasFactory;

    protected $fillable = ['nom', 'slug'];

    public function logements(): HasMany
    {
        return $this->hasMany(Logement::class);
    }
}
