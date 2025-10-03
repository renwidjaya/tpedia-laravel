<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class SessionUserCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        $loginTime = session('login_time');
        $timeout = 120;

        if ($loginTime) {
            $elapsedMinutes = Carbon::parse($loginTime)->diffInMinutes(now());

            if ($elapsedMinutes > $timeout) {
                session()->forget(['userData', 'login_time']);
                return redirect('/login')->withErrors(['error' => 'Sesi berakhir, silakan login kembali.']);
            }
        } else {
            return redirect('/login');
        }

        return $next($request);
    }
}