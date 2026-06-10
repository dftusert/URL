<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLinkRequest;
use App\Services\LinkService;
use Illuminate\Http\JsonResponse;

class LinkController extends Controller
{
    public function __construct(
        private readonly LinkService $linkService
    ) {}

    public function store(CreateLinkRequest $request): JsonResponse
    {
        $link = $this->linkService->createOrGetExisting($request->url);

        return response()->json([
            'code' => $link->code,
            'short_url' => url($link->code)
        ], 201);
    }

    public function stats(string $code): JsonResponse
    {
        $link = $this->linkService->findByCode($code);

        if (!$link) {
            return response()->json([
                'error' => 'Link not found'
            ], 404);
        }

        return response()->json([
            'url' => $link->url,
            'code' => $link->code,
            'clicks' => $link->clicks,
            'created_at' => $link->created_at->toISOString()
        ]);
    }
}
