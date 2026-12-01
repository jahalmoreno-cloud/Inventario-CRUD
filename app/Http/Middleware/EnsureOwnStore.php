<?php

namespace App\Http\Middleware;

use App\Models\Store;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnStore
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        $storeParam = $request->route('store');
        $store = $storeParam instanceof Store
            ? $storeParam
            : Store::where('slug', $storeParam)->orWhere('id', $storeParam)->first();

        if (!$store || (int) $user->store_id !== (int) $store->id) {
            abort(403, 'Solo tienes permiso para ver y gestionar tu tienda asignada.');
        }

        return $next($request);
    }
}