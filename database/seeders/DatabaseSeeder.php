<?php

namespace Database\Seeders;

use App\Models\MenuRestoran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Restoran',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $menus = [
            // Kategori: Nasi & Mie (3 menu)
            [
                'gambar' => 'image/gambar1.jpg',
                'nama_menu' => 'Nasi Goreng Yangzhou',
                'kategori' => 'Nasi & Mie',
                'harga' => 32000,
                'deskripsi' => 'Nasi goreng klasik ala Tiongkok dengan udang kupas, suwiran ayam panggang, telur, dan kacang polong.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar2.jpg',
                'nama_menu' => 'Mie Goreng Sapi Lada Hitam',
                'kategori' => 'Nasi & Mie',
                'harga' => 38000,
                'deskripsi' => 'Mie telur kenyal ditumis dengan irisan daging sapi tenderloin, paprika, dan saus lada hitam khas.',
                'level_pedas' => 'Pedas Sedang',
            ],
            [
                'gambar' => 'image/gambar3.jpg',
                'nama_menu' => 'Kwetiau Siram Seafood',
                'kategori' => 'Nasi & Mie',
                'harga' => 40000,
                'deskripsi' => 'Kwetiau lebar disiram kuah kental gurih berisi udang, cumi, bakso ikan, dan sawi hijau segar.',
                'level_pedas' => 'Tidak Pedas',
            ],

            // Kategori: Ayam & Bebek (3 menu)
            [
                'gambar' => 'image/gambar4.jpg',
                'nama_menu' => 'Ayam Kung Pao Kacang Mete',
                'kategori' => 'Ayam & Bebek',
                'harga' => 38000,
                'deskripsi' => 'Potongan dada ayam tumis saus gurih manis dengan kacang mete sangrai, daun bawang, dan cabai kering.',
                'level_pedas' => 'Pedas Sedang',
            ],
            [
                'gambar' => 'image/gambar5.jpg',
                'nama_menu' => 'Bebek Panggang Madu Kanton',
                'kategori' => 'Ayam & Bebek',
                'harga' => 55000,
                'deskripsi' => 'Bebek panggang kulit renyah berbalut olesan madu dan bumbu ngohiong, disajikan dengan saus hoisin.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar6.jpg',
                'nama_menu' => 'Ayam Goreng Saus Szechuan',
                'kategori' => 'Ayam & Bebek',
                'harga' => 36000,
                'deskripsi' => 'Ayam fillet renyah disiram saus pedas mala khas Szechuan dengan aroma minyak cabai dan bawang putih.',
                'level_pedas' => 'Ekstra Pedas',
            ],

            // Kategori: Dimsum & Appetizer (3 menu)
            [
                'gambar' => 'image/gambar7.jpg',
                'nama_menu' => 'Siomay Ayam Udang Kukus',
                'kategori' => 'Dimsum & Appetizer',
                'harga' => 24000,
                'deskripsi' => 'Empat buah dimsum kukus lembut berisi cincangan paha ayam dan udang segar dengan topping tobiko.',
                'level_pedas' => 'Pedas Ringan',
            ],
            [
                'gambar' => 'image/gambar8.jpg',
                'nama_menu' => 'Hakau Udang Kristal',
                'kategori' => 'Dimsum & Appetizer',
                'harga' => 26000,
                'deskripsi' => 'Dimsum kulit transparan kenyal berisi udang utuh yang manis dan renyah saat digigit.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar9.jpg',
                'nama_menu' => 'Lumpia Kulit Tahu Goreng',
                'kategori' => 'Dimsum & Appetizer',
                'harga' => 25000,
                'deskripsi' => 'Gulungan kulit tahu renyah berisi adonan udang, ayam, dan daun kucai disajikan dengan saus asam manis.',
                'level_pedas' => 'Pedas Ringan',
            ],

            // Kategori: Sup & Sayuran (3 menu)
            [
                'gambar' => 'image/gambar10.jpg',
                'nama_menu' => 'Mapo Tofu Saus Mala',
                'kategori' => 'Sup & Sayuran',
                'harga' => 34000,
                'deskripsi' => 'Tahu sutra lembut dimasak dengan daging ayam cincang, pasta kacang fermentasi, dan cabai mala.',
                'level_pedas' => 'Ekstra Pedas',
            ],
            [
                'gambar' => 'image/gambar11.jpg',
                'nama_menu' => 'Sup Jagung Daging Kepiting',
                'kategori' => 'Sup & Sayuran',
                'harga' => 30000,
                'deskripsi' => 'Sup hangat bertekstur lembut dengan manis jagung pipil, suwiran daging kepiting, dan serabut telur.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar12.jpg',
                'nama_menu' => 'Buncis Tumis Bawang Putih Cabai',
                'kategori' => 'Sup & Sayuran',
                'harga' => 27000,
                'deskripsi' => 'Buncis segar ditumis cepat dengan bawang putih cincang, daging cincang, dan irisan cabai merah.',
                'level_pedas' => 'Pedas Sedang',
            ],

            // Kategori: Minuman & Dessert (3 menu)
            [
                'gambar' => 'image/gambar13.jpg',
                'nama_menu' => 'Es Teh Jasmine & Leci',
                'kategori' => 'Minuman & Dessert',
                'harga' => 15000,
                'deskripsi' => 'Seduhan teh melati dingin dengan buah leci manis dan es batu yang menyegarkan.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar14.jpg',
                'nama_menu' => 'Mango Sago Pomelo',
                'kategori' => 'Minuman & Dessert',
                'harga' => 22000,
                'deskripsi' => 'Dessert dingin khas Hong Kong dengan kuah mangga manis, sagu mutiara, dan bulir jeruk pomelo.',
                'level_pedas' => 'Tidak Pedas',
            ],
            [
                'gambar' => 'image/gambar15.jpg',
                'nama_menu' => 'Es Cincau Hitam Gula Aren',
                'kategori' => 'Minuman & Dessert',
                'harga' => 14000,
                'deskripsi' => 'Potongan cincau hitam kenyal berpadu susu segar dan sirup gula aren yang harum.',
                'level_pedas' => 'Tidak Pedas',
            ],
        ];

        foreach ($menus as $menu) {
            MenuRestoran::updateOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                $menu
            );
        }
    }
}