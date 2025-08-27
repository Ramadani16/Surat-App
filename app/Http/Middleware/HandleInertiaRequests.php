<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        $ruangan_id = null;
        $ruangan_nama = null;

        if ($user) {
            // Ambil biodata pegawai berdasarkan email
            $biodata = DB::table('biodata_pegawai')
                ->leftJoin('ruangan', 'biodata_pegawai.ruangan_id', '=', 'ruangan.id')
                ->where('biodata_pegawai.email', $user->email)
                ->select('biodata_pegawai.ruangan_id', 'ruangan.nama_ruangan')
                ->first();

            if ($biodata) {
                $ruangan_id = $biodata->ruangan_id;
                $ruangan_nama = $biodata->nama_ruangan;
            }
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? [
                    'id'           => $user->id,
                    'name'         => $user->name,
                    'email'        => $user->email,
                    'ruangan_id'   => $ruangan_id,
                    'ruangan_nama' => $ruangan_nama,
                ] : null,
            ],
        ]);
    }
}
