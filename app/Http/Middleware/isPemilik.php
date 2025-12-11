<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RoleUser;

class isPemilik
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        $userIsPemilik = RoleUser::where('iduser', $user->iduser)
                             ->where('idrole', 5)
                             ->exists();

        if ($userIsPemilik) {
            return $next($request);
        }

        abort(403, 'Akses Ditolak. Halaman ini khusus Pemilik Hewan.');
    }
}