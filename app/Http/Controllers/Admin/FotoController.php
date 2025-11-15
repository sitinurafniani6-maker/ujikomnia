<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // tambahkan ini
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    protected $routePrefix = 'admin.foto';

    /**
     * Tampilkan semua foto
     */
    public function index()
    {
        $foto = Foto::with('galery')->latest()->get();
        $routePrefix = $this->routePrefix;

        return view('admin.foto.index', compact('foto', 'routePrefix'));
    }

    /**
     * Form tambah foto ke galeri
     */
    public function create(Galery $galeri)
    {
        $routePrefix = $this->routePrefix;
        return view('admin.foto.create', compact('galeri', 'routePrefix'));
    }

    /**
     * Simpan foto ke Cloudinary
     */
    public function store(Request $request, Galery $galeri)
    {
        $request->validate([
            'files.*' => 'required|image|max:4096', // 4MB per file
            'judul' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                try {
                    // upload ke Cloudinary
                    $response = Http::asMultipart()->post(
                        'https://api.cloudinary.com/v1_1/' . env('CLOUDINARY_CLOUD_NAME') . '/image/upload',
                        [
                            [
                                'name'     => 'file',
                                'contents' => fopen($file->getRealPath(), 'r'),
                                'filename' => $file->getClientOriginalName(),
                            ],
                            [
                                'name'     => 'upload_preset',
                                'contents' => env('CLOUDINARY_UPLOAD_PRESET', 'galeri'),
                            ],
                        ]
                    );

                    $result = $response->json();

                    if (isset($result['secure_url'])) {
                        $galeri->foto()->create([
                            'file' => $result['secure_url'],
                            'judul' => $request->judul ?? null,
                        ]);
                    } else {
                        return back()->withErrors([
                            'files' => 'Cloudinary upload error: ' . ($result['error']['message'] ?? 'Unknown error')
                        ]);
                    }
                } catch (\Exception $e) {
                    return back()->withErrors(['files' => 'Cloudinary error: ' . $e->getMessage()]);
                }
            }
        }

        return redirect()->route('admin.galeri.show', $galeri->id)
                         ->with('success', 'Foto berhasil ditambahkan ke Cloudinary.');
    }

    /**
     * Hapus foto dari Cloudinary & database
     */
    public function destroy(Foto $foto)
    {
        // ambil public_id dari URL Cloudinary
        // contoh URL: https://res.cloudinary.com/dbmbcXXXX/image/upload/v1731137112/galeri/abc123.jpg
        try {
            $parsedUrl = pathinfo($foto->file);
            $publicId = basename($parsedUrl['dirname']) . '/' . $parsedUrl['filename'];

            Http::withBasicAuth(env('CLOUDINARY_API_KEY'), env('CLOUDINARY_API_SECRET'))
                ->delete('https://api.cloudinary.com/v1_1/' . env('CLOUDINARY_CLOUD_NAME') . '/resources/image/upload', [
                    'public_ids' => [$publicId],
                ]);
        } catch (\Exception $e) {
            // abaikan jika gagal hapus di cloudinary
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    /**
     * Detail galeri
     */
    public function show(Galery $galeri)
    {
        $galeri->load('post', 'foto');
        $routePrefix = $this->routePrefix;

        return view('admin.galeri.show', compact('galeri', 'routePrefix'));
    }
}
