<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;

class SessionUserAdminCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        $userData = session('userData');
        $loginTime = session('login_time');
        $timeout = 120; // menit

        // Cek login
        if (!$userData) {
            return redirect('/tpmanagement');
        }

        // Cek role admin
        if ($userData->role !== 'ADMIN') {
            session()->forget(['userData', 'login_time']);
            return redirect('/')->withErrors(['error' => 'Anda tidak memiliki akses admin.']);
        }

        // Cek timeout session
        if ($loginTime && Carbon::parse($loginTime)->diffInMinutes(now()) > $timeout) {
            session()->forget(['userData', 'login_time']);
            return redirect('/tpmanagement')->withErrors(['error' => 'Sesi berakhir, silakan login kembali.']);
        }

        return $next($request);
    }
}