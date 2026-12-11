<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'loyer' => (float) $this->loyer,
            'surface' => $this->surface,
            'nombre_chambres' => $this->nombre_chambres,
            'meuble' => $this->meuble,
            'disponible_le' => $this->disponible_le?->toDateString(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'proprietaire' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'ville' => new VilleResource($this->whenLoaded('ville')),
            'equipements' => EquipementResource::collection($this->whenLoaded('equipements')),
        ];
    }
}
