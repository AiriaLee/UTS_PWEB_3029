<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    // Data Stok Global (disimpan di session untuk sementara)
    private function getStokData() {
        // Jika belum ada data di session, inisialisasi dengan data default
        if (!Session::has('stokTelur')) {
            Session::put('stokTelur', [
                ['id' => 1, 'jenis' => 'Telur Ayam Ras', 'stok' => 120, 'satuan' => 'kg', 'harga' => 28000],
                ['id' => 2, 'jenis' => 'Telur Kampung', 'stok' => 60, 'satuan' => 'kg', 'harga' => 45000],
            ]);
        }

        if (!Session::has('stokPakan')) {
            Session::put('stokPakan', [
                ['id' => 1, 'jenis' => 'Pakan Ayam Broiler', 'stok' => 40, 'satuan' => 'sak', 'harga' => 180000],
                ['id' => 2, 'jenis' => 'Pakan Ayam Petelur', 'stok' => 30, 'satuan' => 'sak', 'harga' => 175000],
            ]);
        }

        return [
            'stokTelur' => Session::get('stokTelur'),
            'stokPakan' => Session::get('stokPakan'),
        ];
    }

    // [FUNGSI LOGIN & AUTH - tetap sama]
    public function login()
    {
        if (Session::has('username')) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (($username == 'admin' || $username == 'pembeli') && $password == 'password') {
            Session::put('username', $username);
            Session::put('role', $username);

            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        } else {
            return redirect()->route('login')->with('error', 'Login gagal. Username: admin/pembeli, Password: password');
        }
    }

    public function dashboard()
    {
        if (!Session::has('username')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $username = Session::get('username');
        $role = ($username === 'admin') ? 'Admin' : 'Pembeli';
        $data = $this->getStokData();

        return view('dashboard', array_merge([
            'username' => ucfirst($username),
            'role' => $role
        ], $data));
    }

    public function pengelolaan()
    {
        if (!Session::has('username')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $username = Session::get('username');
        $data = $this->getStokData();

        return view('pengelolaan', array_merge([
            'username' => ucfirst($username)
        ], $data));
    }

    public function profile()
    {
        if (!Session::has('username')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $username = Session::get('username');
        $role = ($username === 'admin') ? 'Admin' : 'Pembeli';
        $username = ucfirst($username);

        return view('profile', compact('username', 'role'));
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }

    // [FUNGSI CRUD STOK TELUR]
    public function tambahStokTelur(Request $request)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokTelur = Session::get('stokTelur', []);
        $newId = count($stokTelur) > 0 ? max(array_column($stokTelur, 'id')) + 1 : 1;

        $stokTelur[] = [
            'id' => $newId,
            'jenis' => $request->jenis,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga' => $request->harga
        ];

        Session::put('stokTelur', $stokTelur);

        return redirect()->route('pengelolaan')->with('success', 'Stok telur berhasil ditambahkan!');
    }

    public function updateStokTelur(Request $request, $id)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokTelur = Session::get('stokTelur', []);

        foreach ($stokTelur as &$telur) {
            if ($telur['id'] == $id) {
                $telur['jenis'] = $request->jenis;
                $telur['stok'] = $request->stok;
                $telur['satuan'] = $request->satuan;
                $telur['harga'] = $request->harga;
                break;
            }
        }

        Session::put('stokTelur', $stokTelur);

        return redirect()->route('pengelolaan')->with('success', 'Stok telur berhasil diupdate!');
    }

    public function hapusStokTelur($id)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokTelur = Session::get('stokTelur', []);
        $stokTelur = array_filter($stokTelur, function($telur) use ($id) {
            return $telur['id'] != $id;
        });

        Session::put('stokTelur', array_values($stokTelur));

        return redirect()->route('pengelolaan')->with('success', 'Stok telur berhasil dihapus!');
    }

    // [FUNGSI CRUD STOK PAKAN]
    public function tambahStokPakan(Request $request)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokPakan = Session::get('stokPakan', []);
        $newId = count($stokPakan) > 0 ? max(array_column($stokPakan, 'id')) + 1 : 1;

        $stokPakan[] = [
            'id' => $newId,
            'jenis' => $request->jenis,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga' => $request->harga
        ];

        Session::put('stokPakan', $stokPakan);

        return redirect()->route('pengelolaan')->with('success', 'Stok pakan berhasil ditambahkan!');
    }

    public function updateStokPakan(Request $request, $id)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokPakan = Session::get('stokPakan', []);

        foreach ($stokPakan as &$pakan) {
            if ($pakan['id'] == $id) {
                $pakan['jenis'] = $request->jenis;
                $pakan['stok'] = $request->stok;
                $pakan['satuan'] = $request->satuan;
                $pakan['harga'] = $request->harga;
                break;
            }
        }

        Session::put('stokPakan', $stokPakan);

        return redirect()->route('pengelolaan')->with('success', 'Stok pakan berhasil diupdate!');
    }

    public function hapusStokPakan($id)
    {
        if (!Session::has('username') || Session::get('username') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $stokPakan = Session::get('stokPakan', []);
        $stokPakan = array_filter($stokPakan, function($pakan) use ($id) {
            return $pakan['id'] != $id;
        });

        Session::put('stokPakan', array_values($stokPakan));

        return redirect()->route('pengelolaan')->with('success', 'Stok pakan berhasil dihapus!');
    }
}
