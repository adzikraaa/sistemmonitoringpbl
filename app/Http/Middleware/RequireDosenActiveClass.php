<?php

namespace App\Http\Middleware;

use App\Models\Kelas;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireDosenActiveClass
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $classId = $request->session()->get('dosen_active_class_id');
        $kelas = $classId ? Kelas::dapatDipilihDosen(
            $request->user('dosen'), $request->session()->get('dosen.semester_id')
        )->find($classId) : null;

        if (! $kelas) {
            $request->session()->forget('dosen_active_class_id');
            $request->session()->put('dosen.after_class_selection',
                $request->routeIs('dosen.kelompok', 'dosen.kelompok.*') ? 'dosen.kelompok' : 'dosen.laporan-aktivitas');

            return redirect()->route('dosen.pilih-kelas')->with('warning', 'Silakan pilih kelas terlebih dahulu.');
        }

        $request->attributes->set('kelasAktifDosen', $kelas);

        return $next($request);
    }
}
