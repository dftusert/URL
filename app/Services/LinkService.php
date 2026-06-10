<?php

namespace App\Services;

use App\Models\Link;
use Illuminate\Support\Str;

class LinkService
{
    private const CODE_LENGTH = 6;
    private const MAX_GENERATION_ATTEMPTS = 10;

    public function createOrGetExisting(string $url): Link
    {
        $existingLink = Link::where('url', $url)->first();
        
        if ($existingLink) {
            return $existingLink;
        }

        return Link::create([
            'code' => $this->generateUniqueCode(),
            'url' => $url,
            'clicks' => 0
        ]);
    }

    public function findByCode(string $code): ?Link
    {
        return Link::where('code', $code)->first();
    }

    public function incrementClicks(Link $link): void
    {
        $link->increment('clicks');
    }

    private function generateUniqueCode(): string
    {
        $attempts = 0;
        
        do {
            $code = Str::random(self::CODE_LENGTH);
            $attempts++;
            
            if ($attempts > self::MAX_GENERATION_ATTEMPTS) {
                throw new \RuntimeException('Unable to generate unique code');
            }
        } while (Link::where('code', $code)->exists());

        return $code;
    }
}