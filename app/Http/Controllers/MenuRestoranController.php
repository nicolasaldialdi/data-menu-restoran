<?php

namespace App\Http\Controllers;

use App\Models\MenuRestoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuRestoranController extends Controller
{
    private string $settingsPath = 'restaurant_settings.json';

    /**
     * Mengambil pengaturan beranda & profil restoran.
     */
    private function getSettings(): array
    {
        $defaults = [
            'home' => [
                'badge'          => 'Selamat Datang di Wok & Chopstick',
                'title'          => 'Cita Rasa Chinese Food Hangat & Autentik',
                'subtitle'       => 'Dari tumisan wok beraroma bawang putih dan cabai pilihan, dimsum kukus hangat, hingga minuman segar—semua disiapkan untuk menemani santap bersama keluarga dan teman.',
                'featured_count' => 6,
                'featured_label' => 'Menu Pilihan',
            ],
            'profile' => [
                'badge'          => 'Cerita & Identitas Dapur',
                'title'          => 'Profil Wok & Chopstick',
                'subtitle'       => 'Mengenal lebih dekat konsep dapur, racikan bumbu, serta layanan hidangan Chinese Food kami.',
                'about_1'        => 'Wok & Chopstick menghadirkan perpaduan hidangan klasik Chinese Food dengan bahan segar harian—mulai dari nasi & mie goreng, olahan ayam dan bebek, dimsum kukus, hingga sup hangat dan minuman penutup.',
                'about_2'        => 'Setiap menu ditandai dengan tingkat kepedasan yang jelas agar tamu mudah menyesuaikan pilihan sesuai selera, baik untuk santap siang cepat maupun makan malam bersama.',
                'brand_name'     => 'Wok & Chopstick',
                'specialty'      => 'Chinese Food & Dimsum',
                'hours'          => 'Setiap Hari, 10.00 – 22.00 WIB',
                'location'       => 'Jl. Melati Raya No. 88, Jakarta',
                'contact'        => '(021) 555-0188',
            ],
        ];

        if (Storage::disk('local')->exists($this->settingsPath)) {
            $raw = json_decode(Storage::disk('local')->get($this->settingsPath), true);
            if (is_array($raw)) {
                return [
                    'home'    => array_merge($defaults['home'], $raw['home'] ?? []),
                    'profile' => array_merge($defaults['profile'], $raw['profile'] ?? []),
                ];
            }
        }

        return $defaults;
    }

    private function saveSettings(array $settings): void
    {
        Storage::disk('local')->put(
            $this->settingsPath,
            json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Halaman Beranda publik.
     */
    public function home()
    {
        $settings = $this->getSettings();
        $home = $settings['home'];
        $count = max(1, min(15, (int) ($home['featured_count'] ?? 6)));
        $featuredMenus = MenuRestoran::orderBy('id')->take($count)->get();

        return view('home', compact('featuredMenus', 'home'));
    }

    /**
     * Halaman Profil restoran publik.
     */
    public function profile()
    {
        $settings = $this->getSettings();
        $profile = $settings['profile'];

        return view('profile', compact('profile'));
    }

    /**
     * Halaman Katalog Menu publik (dapat diakses tanpa login).
     */
    public function landing(Request $request)
    {
        $categories = [
            'Nasi & Mie',
            'Ayam & Bebek',
            'Dimsum & Appetizer',
            'Sup & Sayuran',
            'Minuman & Dessert',
        ];

        $query = MenuRestoran::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->orderBy('id')->get();

        return view('landing', compact('menus', 'categories'));
    }

    /**
     * Halaman Dashboard ringkasan data di backend.
     */
    public function dashboard()
    {
        $menus = MenuRestoran::latest()->get();
        $categories = $menus->pluck('kategori')->filter()->unique()->values();

        return view('admin.dashboard', compact('menus', 'categories'));
    }

    /**
     * Tampilan siap cetak / Save as PDF untuk daftar menu restoran.
     */
    public function exportPdf()
    {
        $menus = MenuRestoran::orderBy('id')->get();
        $settings = $this->getSettings();
        $profile = $settings['profile'];

        return view('menus.export_pdf', compact('menus', 'profile'));
    }

    /**
     * Menampilkan daftar data menu di backend (DataTables).
     */
    public function index()
    {
        $categories = [
            'Nasi & Mie',
            'Ayam & Bebek',
            'Dimsum & Appetizer',
            'Sup & Sayuran',
            'Minuman & Dessert',
        ];

        $menus = MenuRestoran::orderBy('id')->get();

        return view('menus.index', compact('menus', 'categories'));
    }

    /**
     * Menampilkan form tambah data menu.
     */
    public function create()
    {
        $categories = [
            'Nasi & Mie',
            'Ayam & Bebek',
            'Dimsum & Appetizer',
            'Sup & Sayuran',
            'Minuman & Dessert',
        ];

        return view('menus.create', compact('categories'));
    }

    /**
     * Menyimpan data menu baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_menu'   => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['required', 'string'],
            'level_pedas' => ['required', 'string', 'max:50'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        MenuRestoran::create($validated);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data menu restoran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu menu restoran.
     */
    public function show(MenuRestoran $menu)
    {
        return view('menus.show', compact('menu'));
    }

    /**
     * Menampilkan form edit data menu.
     */
    public function edit(MenuRestoran $menu)
    {
        $categories = [
            'Nasi & Mie',
            'Ayam & Bebek',
            'Dimsum & Appetizer',
            'Sup & Sayuran',
            'Minuman & Dessert',
        ];

        return view('menus.edit', compact('menu', 'categories'));
    }

    /**
     * Memperbarui data menu di database.
     */
    public function update(Request $request, MenuRestoran $menu)
    {
        $validated = $request->validate([
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_menu'   => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['required', 'string'],
            'level_pedas' => ['required', 'string', 'max:50'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data menu restoran berhasil diperbarui.');
    }

    /**
     * Menghapus data menu dari database.
     */
    public function destroy(MenuRestoran $menu)
    {
        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data menu restoran berhasil dihapus.');
    }

    /**
     * Form kelola konten di Beranda (Admin).
     */
    public function editHomeContent()
    {
        $settings = $this->getSettings();
        $home = $settings['home'];

        return view('admin.home_content', compact('home'));
    }

    /**
     * Simpan perubahan konten di Beranda (Admin).
     */
    public function updateHomeContent(Request $request)
    {
        $validated = $request->validate([
            'badge'          => ['required', 'string', 'max:120'],
            'title'          => ['required', 'string', 'max:180'],
            'subtitle'       => ['required', 'string', 'max:500'],
            'featured_count' => ['required', 'integer', 'min:1', 'max:15'],
            'featured_label' => ['required', 'string', 'max:100'],
        ]);

        $settings = $this->getSettings();
        $settings['home'] = $validated;
        $this->saveSettings($settings);

        return redirect()
            ->route('admin.home.edit')
            ->with('success', 'Konten halaman Beranda berhasil diperbarui.');
    }

    /**
     * Form kelola informasi profil restoran (Admin).
     */
    public function editProfileContent()
    {
        $settings = $this->getSettings();
        $profile = $settings['profile'];

        return view('admin.profile_content', compact('profile'));
    }

    /**
     * Simpan perubahan informasi profil restoran (Admin).
     */
    public function updateProfileContent(Request $request)
    {
        $validated = $request->validate([
            'badge'      => ['required', 'string', 'max:120'],
            'title'      => ['required', 'string', 'max:180'],
            'subtitle'   => ['required', 'string', 'max:400'],
            'about_1'    => ['required', 'string', 'max:800'],
            'about_2'    => ['required', 'string', 'max:800'],
            'brand_name' => ['required', 'string', 'max:120'],
            'specialty'  => ['required', 'string', 'max:150'],
            'hours'      => ['required', 'string', 'max:150'],
            'location'   => ['required', 'string', 'max:200'],
            'contact'    => ['required', 'string', 'max:100'],
        ]);

        $settings = $this->getSettings();
        $settings['profile'] = $validated;
        $this->saveSettings($settings);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Informasi profil restoran berhasil diperbarui.');
    }
}