<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serves the Vue SPA shell for every non-API URL.
 *
 * A real controller (not a route closure) so `php artisan route:cache`
 * works in production. Settings are inlined into the shell so the SPA
 * brands itself on first paint with no /api/settings round trip, and
 * the Home route chunk is preloaded on `/`. The shell is briefly
 * cacheable: hashed /build assets are immutable and old asset files
 * are kept on deploy, while 60s keeps admin setting changes visible
 * almost immediately.
 */
class SpaController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $response = response()->view('app', [
            'siteSettings' => rescue(fn () => Setting::allCached(), []),
            'homeAssets' => $request->is('/') ? $this->homeAssets() : [],
        ]);
        $response->setCache([
            'public' => true,
            'max_age' => 60,
            's_maxage' => 60,
            'stale_while_revalidate' => 300,
        ]);

        return $response;
    }

    /**
     * [kind, href] pairs to preload the Home chunk (+ its CSS/imports)
     * in parallel with the main bundle instead of waiting for the
     * router to request it.
     */
    private function homeAssets(): array
    {
        $manifestPath = public_path('build/manifest.json');
        $manifest = is_file($manifestPath)
            ? json_decode((string) file_get_contents($manifestPath), true)
            : null;
        $home = $manifest['resources/js/views/Home.vue'] ?? null;
        if (! $home) {
            return [];
        }

        $assets = [['modulepreload', '/build/'.$home['file']]];
        foreach ($home['css'] ?? [] as $css) {
            $assets[] = ['preload-style', '/build/'.$css];
        }
        foreach ($home['imports'] ?? [] as $import) {
            if (! empty($manifest[$import]['file'])) {
                $assets[] = ['modulepreload', '/build/'.$manifest[$import]['file']];
            }
            foreach ($manifest[$import]['css'] ?? [] as $css) {
                $assets[] = ['preload-style', '/build/'.$css];
            }
        }

        return $assets;
    }
}
