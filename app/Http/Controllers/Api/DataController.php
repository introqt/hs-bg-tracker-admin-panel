<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CardResource;
use App\Http\Resources\CompResource;
use App\Models\Card;
use App\Models\Comp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Full dataset in ScrapedData format for Electron app.
     */
    public function index(): JsonResponse
    {
        $comps = Comp::with(['coreCards', 'addonCards'])->get();
        $cards = Card::all();

        // Cards as object keyed by dbfId (string keys)
        $cardsMap = [];
        foreach ($cards as $card) {
            $cardsMap[(string) $card->dbf_id] = (new CardResource($card))->resolve();
        }

        return response()->json([
            'comps' => CompResource::collection($comps),
            'cards' => $cardsMap,
            'scrapedAt' => now()->toISOString(),
        ]);
    }

    /**
     * List comps with optional filters.
     */
    public function comps(Request $request): JsonResponse
    {
        $query = Comp::with(['coreCards', 'addonCards']);

        if ($request->has('tier')) {
            $query->where('tier', $request->integer('tier'));
        }

        if ($request->has('hidden')) {
            $query->where('hidden', $request->boolean('hidden'));
        }

        return response()->json(CompResource::collection($query->get()));
    }

    /**
     * Single comp with cards.
     */
    public function comp(Comp $comp): JsonResponse
    {
        $comp->load(['coreCards', 'addonCards']);

        return response()->json(new CompResource($comp));
    }

    /**
     * List cards with optional filters.
     */
    public function cards(Request $request): JsonResponse
    {
        $query = Card::query();

        if ($request->has('tech_level')) {
            $query->where('tech_level', $request->integer('tech_level'));
        }

        if ($request->has('race')) {
            $query->where('race', $request->input('race'));
        }

        return response()->json(CardResource::collection($query->get()));
    }

    /**
     * Single card by dbfId.
     */
    public function card(int $dbfId): JsonResponse
    {
        $card = Card::where('dbf_id', $dbfId)->firstOrFail();

        return response()->json(new CardResource($card));
    }
}
