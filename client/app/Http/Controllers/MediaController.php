<?php

namespace App\Http\Controllers;

use App\Services\TechStoreApi;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class MediaController extends Controller
{
    public function show(string $path, TechStoreApi $api): Response
    {
        $cleanPath = ltrim($path, '/');

        if (str_contains($cleanPath, '..')) {
            abort(403);
        }

        try {
            $remoteUrl = $api->serverUrl() . '/' . $cleanPath;
            $response = Http::timeout(10)->get($remoteUrl);

            if ($response->successful()) {
                return response($response->body(), 200, [
                    'Content-Type' => $response->header('Content-Type') ?: 'application/octet-stream',
                    'Cache-Control' => 'public, max-age=3600',
                ]);
            }
        } catch (\Throwable) {
            // Fall through to local placeholder
        }

        $fallback = public_path('images/products/placeholder.svg');

        return response(file_get_contents($fallback), 200, [
            'Content-Type' => 'image/svg+xml',
        ]);
    }
}
