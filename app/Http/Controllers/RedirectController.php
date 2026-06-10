<?php

namespace App\Http\Controllers;

use App\Services\LinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class RedirectController extends Controller
{
    public function __construct(
        private readonly LinkService $linkService
    ) {}

    public function redirect(string $code): RedirectResponse|Response
    {
        $link = $this->linkService->findByCode($code);

        if (!$link) {
            return response()->view('errors.404', [], 404);
        }

        $this->linkService->incrementClicks($link);

        return redirect()->away($link->url, 302);
    }
}