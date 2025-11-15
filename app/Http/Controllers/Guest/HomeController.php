<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Post;
use App\Models\Foto;


class HomeController extends Controller
{
    /**
     * 🏠 Halaman Utama (Home)
     * Menampilkan profil singkat sekolah, galeri, dan berita terbaru
     */
    public function index()
    {
        $profil = Profile::first();

        // Ambil 8 post dengan kategori "Galeri" + include galery dan foto di dalamnya
        $fotoTerbaru = Post::with([
            'kategori',
            'galery.foto' => function ($q) {
                $q->select('id', 'galery_id', 'file'); // ambil hanya field penting
            }
        ])
            ->whereHas('kategori', function ($query) {
                $query->where('judul', 'Galeri');
            })
            ->latest()
            ->take(8)
            ->get();

        // Ambil 4 post dengan kategori "Berita"
        $beritaTerbaru = Post::with(['kategori', 'petugas'])
            ->whereHas('kategori', function ($query) {
                $query->where('judul', 'Berita');
            })
            ->latest()
            ->take(4)
            ->get();

        return view('guest.home', compact('profil', 'fotoTerbaru', 'beritaTerbaru'));
    }


    /**
     * 🏫 Profil Sekolah
     * Menampilkan informasi detail tentang sekolah
     */
    public function profile()
    {
        $profil = Profile::first();
        return view('guest.profile', compact('profil'));
    }

    /**
     * 📞 Kontak Sekolah
     * Menampilkan alamat & informasi kontak dari profil sekolah
     */
}
