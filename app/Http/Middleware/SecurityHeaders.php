<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan untuk halaman publik. Panel admin Filament memakai
 * kebijakannya sendiri dan tidak melewati middleware ini.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // CATATAN: Livewire/Alpine saat ini membutuhkan 'unsafe-inline' dan 'unsafe-eval'
        // pada script-src. Perketat dengan nonce / build Alpine CSP setelah stack terpasang.
        // Saat `npm run dev` / `composer run dev` berjalan (file public/hot ada) di lingkungan
        // lokal, izinkan server Vite agar CSS/JS dev tidak diblokir. Tidak berlaku di production.
        $vite = '';
        if (app()->environment('local') && is_file(public_path('hot'))) {
            $hot = trim((string) file_get_contents(public_path('hot')));
            $host = parse_url($hot, PHP_URL_HOST);
            $port = parse_url($hot, PHP_URL_PORT) ?: 5173;
            if ($host && preg_match('/^[\w.\[\]:-]+$/', $host)) {
                $vite = " http://{$host}:{$port} ws://{$host}:{$port}";
            }
        }

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'{$vite}",
            "style-src 'self' 'unsafe-inline'{$vite}",
            "img-src 'self' data: blob:",
            "font-src 'self' data:{$vite}",
            "connect-src 'self'{$vite}",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ]);

        $headers = [
            'Content-Security-Policy' => $csp,
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'X-Permitted-Cross-Domain-Policies' => 'none',
        ];

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
