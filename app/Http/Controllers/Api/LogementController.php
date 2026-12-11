<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LogementResource;
use App\Models\Logement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LogementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $logements = Logement::query()
            ->with(['user', 'ville', 'equipements'])
            ->withCount('equipements')
            ->when(
                $request->query('ville'),
                fn ($query, $slug) => $query->whereHas(
                    'ville',
                    fn ($query) => $query->where('slug', $slug),
                ),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return LogementResource::collection($logements);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Logement $logement): LogementResource
    {
        $logement->load(['user', 'ville', 'equipements']);

        return new LogementResource($logement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Logement $logement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Logement $logement)
    {
        //
    }
}
