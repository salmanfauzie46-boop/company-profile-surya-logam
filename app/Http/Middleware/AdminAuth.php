<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $id = $request->session()->get('admin_id');

        if (! $id || ! User::whereKey($id)->exists()) {
            $request->session()->forget(['admin_id', 'admin_name']);

            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        $response = $next($request);

        // Halaman admin tidak disimpan di cache, jadi tombol Back setelah logout tidak menampilkannya
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
