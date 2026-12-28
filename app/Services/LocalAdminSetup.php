<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

final class LocalAdminSetup
{
    /**
     * Initial administrator setup is only for direct loopback development
     * requests. Never expose it on a published or reverse-proxied site.
     */
    public static function directLocal(Request $request): bool
    {
        if (!app()->environment('local') ||
            !in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true) ||
            !in_array($request->ip(), ['127.0.0.1', '::1'], true) ||
            !in_array(strtolower($request->getHost()), ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            return false;
        }

        foreach (['Forwarded', 'X-Forwarded-For', 'X-Forwarded-Host', 'X-Forwarded-Proto', 'X-Forwarded-Port', 'X-Real-IP'] as $header) {
            if ($request->headers->has($header)) {
                return false;
            }
        }

        return true;
    }

    public static function available(Request $request): bool
    {
        return self::directLocal($request) && !User::where('role', 'admin')->exists();
    }
}
