<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VilleResource;
use App\Models\Ville;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VilleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $villes = Ville::query()
            ->withCount('logements')
            ->orderBy('nom')
            ->paginate(10);

        return VilleResource::collection($villes);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ville $ville): VilleResource
    {
        $ville->loadCount('logements');

        return new VilleResource($ville);
    }
}
