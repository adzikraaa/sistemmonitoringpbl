<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\DummyKelompokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        $demoIdentifiers = [
            'mhs1' => '9900000001',
            'mhs2' => '9900000002',
            'mhs3' => '9900000003',
            'mhs4' => '9900000004',
            'dosen1' => '9900000011',
            'dosen2' => '9900000012',
            'dosen3' => '9900000013',
            'koor1' => '9900000021',
        ];
        $demoIdentifier = $demoIdentifiers[strtolower(trim($request->identifier))] ?? $request->identifier;
        if (in_array($demoIdentifier, $demoIdentifiers, true)) {
            return $this->loginDemo($request, $demoIdentifier, $remember);
        }

        // ─── 1. Coba Koordinator (lokal) ──────────────────────────────────────
        if (Auth::guard('koordinator')->attempt([
            'nidn' => $request->identifier,
            'password' => $request->password,
        ], $remember)) {
            $request->session()->regenerate();

            return redirect()->route('koordinator.dashboard');
        }

        // ─── 2. Coba Dosen (lokal) ────────────────────────────────────────────
        if (Auth::guard('dosen')->attempt([
            'nidn' => $request->identifier,
            'password' => $request->password,
        ], $remember)) {
            $request->session()->regenerate();

            return redirect()->route('dosen.pilih-semester');
        }

        // ─── 3. Coba Mahasiswa (lokal khusus E2E, tanpa SIAKAD live) ─────────
        if (app()->environment('e2e')) {
            if (Auth::guard('mahasiswa')->attempt([
                'nim' => $request->identifier,
                'password' => $request->password,
            ], $remember)) {
                $mahasiswa = Auth::guard('mahasiswa')->user();

                if ($mahasiswa instanceof Mahasiswa) {
                    app(DummyKelompokService::class)->ensureDummyKelompok($mahasiswa);
                }

                if ($mahasiswa?->kelompokPeriodeAktifNonaktif()) {
                    return $this->tolakMahasiswaKelompokNonaktif($request);
                }

                $request->session()->regenerate();

                return redirect()->route('mahasiswa.pilih-semester');
            }

            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'NIM/Password salah.']);
        }

        // ─── 4. Coba Mahasiswa via SIAKAD ────────────────────────────────────
        return $this->loginViaSiakad($request, $remember);
    }

    private function loginDemo(Request $request, string $identifier, bool $remember): RedirectResponse
    {
        [$guard, $identityColumn, $email, $destination] = match ($identifier) {
            '9900000021' => ['koordinator', 'nidn', 'koordinator@demo.sim-pbl.test', 'koordinator.dashboard'],
            '9900000011', '9900000012', '9900000013' => ['dosen', 'nidn', $identifier.'@demo.sim-pbl.test', 'dosen.pilih-semester'],
            default => ['mahasiswa', 'nim', $identifier.'@demo.sim-pbl.test', 'mahasiswa.pilih-semester'],
        };
        $credentials = [
            $identityColumn => $identifier,
            'email' => $email,
            'password' => $request->password,
        ];
        if ($guard !== 'koordinator') {
            $credentials['is_aktif'] = true;
        }

        if (app()->environment('local') && Auth::guard($guard)->attempt($credentials, $remember)) {
            if ($guard === 'mahasiswa' && Auth::guard('mahasiswa')->user()->kelompokPeriodeAktifNonaktif()) {
                return $this->tolakMahasiswaKelompokNonaktif($request);
            }

            $request->session()->regenerate();

            return redirect()->route($destination);
        }

        return back()
            ->withInput($request->only('identifier'))
            ->withErrors(['identifier' => 'Username atau password salah.']);
    }

    /**
     * Autentikasi mahasiswa melalui API SIAKAD Polinema.
     * Step 1: GET halaman login untuk ambil cookie & CSRF token.
     * Step 2: POST login dengan cookie & token tersebut.
     */
    private function loginViaSiakad(Request $request, bool $remember = false)
    {
        $nim = $request->identifier;
        $password = $request->password;
        $baseUrl = 'https://siakad.polinema.ac.id';

        try {
            // Step 1: GET halaman login untuk mendapatkan session cookie & CSRF token
            $getResponse = Http::withoutVerifying()
                ->timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])
                ->get("{$baseUrl}/login");

            // Ambil cookie dari response GET (session cookie SIAKAD)
            $cookies = $getResponse->cookies()->toArray();
            $cookieStr = collect($cookies)->map(fn ($c) => "{$c['Name']}={$c['Value']}")->implode('; ');

            // Coba ekstrak CSRF token dari HTML (jika ada)
            $csrfToken = null;
            if (preg_match('/name=["\']csrf_token["\'][^>]*value=["\'](.*?)["\']/i', $getResponse->body(), $m)) {
                $csrfToken = $m[1];
            } elseif (preg_match('/value=["\'](.*?)["\']\\s+name=["\']csrf_token["\']/i', $getResponse->body(), $m)) {
                $csrfToken = $m[1];
            }

            // Step 2: POST login
            $postData = [
                'username' => $nim,
                'password' => $password,
            ];
            if ($csrfToken) {
                $postData['csrf_token'] = $csrfToken;
            }

            $response = Http::withoutVerifying()
                ->asForm()
                ->timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Referer' => "{$baseUrl}/login",
                    'Cookie' => $cookieStr,
                    'Accept' => 'application/json, text/plain, */*',
                    'Origin' => $baseUrl,
                    'X-Requested-With' => 'XMLHttpRequest',
                ])
                ->post("{$baseUrl}/login", $postData);

            $data = $response->json();

            // Log untuk debug (hapus di production)
            \Log::info('SIAKAD Login Response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'data' => $data,
            ]);

            // SIAKAD mengembalikan {"output":"ok"} jika login berhasil
            if (! $response->successful() || ($data['output'] ?? '') !== 'ok') {
                return back()
                    ->withInput($request->only('identifier'))
                    ->withErrors(['identifier' => 'NIM/Password salah.']);
            }
        } catch (\Exception $e) {
            \Log::error('SIAKAD Login Error', ['message' => $e->getMessage()]);

            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'NIM/Password salah.']);
        }

        // Cari mahasiswa di database lokal berdasarkan NIM
        // Jika belum ada, buat akun otomatis dari data SIAKAD
        $mahasiswa = Mahasiswa::firstOrCreate(
            ['nim' => $nim],
            [
                'nama' => 'Mahasiswa '.$nim, // sementara, bisa diupdate nanti
                'email' => $nim.'@student.polinema.ac.id',
                'password' => bcrypt(Str::random(32)), // password random (login via SIAKAD)
                'kelas_id' => null,
            ]
        );

        // Pastikan kelompok dummy otomatis terbentuk jika belum memiliki kelompok pada periode aktif
        app(DummyKelompokService::class)->ensureDummyKelompok($mahasiswa);

        if ($mahasiswa->kelompokPeriodeAktifNonaktif()) {
            return $this->tolakMahasiswaKelompokNonaktif($request);
        }

        // Login mahasiswa ke guard 'mahasiswa'
        \Log::info('SIM-PBL Mahasiswa Login', [
            'input_nim' => $nim,
            'mahasiswa_id' => $mahasiswa->id,
            'mahasiswa_nim' => $mahasiswa->nim,
            'mahasiswa_nama' => $mahasiswa->nama,
        ]);
        Auth::guard('mahasiswa')->login($mahasiswa, $remember);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.pilih-semester');
    }

    private function tolakMahasiswaKelompokNonaktif(Request $request): RedirectResponse
    {
        Auth::guard('mahasiswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'kelompok' => 'Kelompok Anda telah dinonaktifkan oleh koordinator.',
        ]);
    }

    public function logout(Request $request)
    {
        $guards = ['mahasiswa', 'dosen', 'koordinator'];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
