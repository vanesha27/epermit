<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckHSE
{
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna memiliki role 'HSE'
        if ( Auth::check() && Auth::user()->role === 'HSE') {
            return $next($request);
        }

        // Jika tidak, redirect ke halaman yang sesuai atau berikan pesan error
        return redirect('/AccessDenied');
    }
}
