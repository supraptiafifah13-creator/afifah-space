<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordPageVisit
{
    private const EXCLUDED_PATHS = [
        'admin',
        'login',
        'logout',
        'register',
        'password',
        'api',
        'up',
        'storage',
    ];

    private const STATIC_EXTENSIONS = [
        'css', 'js', 'mjs', 'map', 'json', 'xml', 'txt',
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'ico',
        'woff', 'woff2', 'ttf', 'otf', 'eot',
        'pdf', 'zip', 'gz', 'mp4', 'webm', 'mp3', 'wav',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response->getStatusCode() >= 400 || ! $this->shouldRecord($request)) {
            return $response;
        }

        $userAgent = trim((string) $request->userAgent());
        $referer = $request->headers->get('referer');
        $refererHost = $this->externalRefererHost($referer, $request->getHost());
        $visitedAt = now();

        PageVisit::create([
            'path' => '/' . ltrim($request->path(), '/'),
            'method' => 'GET',
            'referer' => $referer,
            'referer_host' => $refererHost,
            'visitor_hash' => hash_hmac(
                'sha256',
                $request->ip() . '|' . $visitedAt->toDateString(),
                (string) config('app.key')
            ),
            'device_type' => $this->deviceType($userAgent),
            'browser' => $this->browser($userAgent),
            'platform' => $this->platform($userAgent),
            'user_agent' => $userAgent,
            'visited_at' => $visitedAt,
        ]);

        return $response;
    }

    private function shouldRecord(Request $request): bool
    {
        if (! $request->isMethod('GET')
            || $request->user()
            || $request->ajax()
            || $request->expectsJson()
            || $request->isJson()
            || $this->isPrefetch($request)) {
            return false;
        }

        $path = trim($request->path(), '/');
        $segments = array_filter(explode('/', strtolower($path)));

        foreach (self::EXCLUDED_PATHS as $excludedPath) {
            if (in_array($excludedPath, $segments, true)) {
                return false;
            }
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (in_array($extension, self::STATIC_EXTENSIONS, true)) {
            return false;
        }

        $userAgent = trim((string) $request->userAgent());
        if ($userAgent === '' || preg_match(
            '/bot|crawler|spider|slurp|bingpreview|facebookexternalhit|preview|headlesschrome|lighthouse|pagespeed/i',
            $userAgent
        )) {
            return false;
        }

        return true;
    }

    private function isPrefetch(Request $request): bool
    {
        foreach (['purpose', 'sec-purpose', 'x-moz', 'x-purpose'] as $header) {
            if (preg_match('/prefetch|prerender/i', (string) $request->headers->get($header))) {
                return true;
            }
        }

        return false;
    }

    private function externalRefererHost(?string $referer, string $requestHost): ?string
    {
        if (! $referer) {
            return null;
        }

        $host = parse_url($referer, PHP_URL_HOST);
        if (! is_string($host) || $host === '' || strcasecmp($host, $requestHost) === 0) {
            return null;
        }

        return mb_substr($host, 0, 255);
    }

    private function deviceType(string $userAgent): string
    {
        if (preg_match('/ipad|tablet|kindle|silk|android(?!.*mobile)/i', $userAgent)) {
            return 'tablet';
        }

        if (preg_match('/mobile|iphone|ipod|windows phone|android.*mobile/i', $userAgent)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function browser(string $userAgent): ?string
    {
        return match (true) {
            preg_match('/edg(e|a|ios)?\//i', $userAgent) === 1 => 'Edge',
            preg_match('/opr\//i', $userAgent) === 1 => 'Opera',
            preg_match('/firefox\//i', $userAgent) === 1 => 'Firefox',
            preg_match('/chrome\//i', $userAgent) === 1 => 'Chrome',
            preg_match('/safari\//i', $userAgent) === 1 => 'Safari',
            default => null,
        };
    }

    private function platform(string $userAgent): ?string
    {
        return match (true) {
            preg_match('/windows/i', $userAgent) === 1 => 'Windows',
            preg_match('/android/i', $userAgent) === 1 => 'Android',
            preg_match('/iphone|ipad|ipod/i', $userAgent) === 1 => 'iOS',
            preg_match('/macintosh|mac os/i', $userAgent) === 1 => 'macOS',
            preg_match('/cros/i', $userAgent) === 1 => 'Chrome OS',
            preg_match('/linux/i', $userAgent) === 1 => 'Linux',
            default => null,
        };
    }
}
