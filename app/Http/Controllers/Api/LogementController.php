<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogementRequest;
use App\Http\Requests\UpdateLogementRequest;
use App\Http\Resources\LogementResource;
use App\Models\Logement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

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
    public function store(StoreLogementRequest $request): JsonResponse
    {
        $logement = $request->user()->logements()->create(
            $request->safe()->except('equipements'),
        );
        $logement->equipements()->sync($request->validated('equipements') ?? []);
        $logement->load(['user', 'ville', 'equipements']);

        return (new LogementResource($logement))->response()->setStatusCode(201);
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
    public function update(UpdateLogementRequest $request, Logement $logement): LogementResource
    {
        $logement->update($request->safe()->except('equipements'));

        if ($request->has('equipements')) {
            $logement->equipements()->sync($request->validated('equipements') ?? []);
        }

        $logement->load(['user', 'ville', 'equipements']);

        return new LogementResource($logement);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Logement $logement): Response
    {
        Gate::authorize('delete', $logement);

        $logement->delete();

        return response()->noContent();
    }
}
