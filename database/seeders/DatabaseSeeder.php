<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\InstagramPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@feryfadly.com'],
            [
                'name' => 'Fery Fadly Achmad',
                'password' => Hash::make('password'),
            ]
        );

        // Profile
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Fery Fadly Achmad, S.E., M.H., CTP, CTL, CPTT, CHRMP, CIRM, CIRP, CNHC, CPFI, CPLA',
                'title' => 'Tax Consultant & Founder of Tax Advisory Partners',
                'photo_path' => 'uploads/profile_default.jpg', // Will use downloaded instagram photo
                'about_me' => 'Saya adalah seorang konsultan pajak profesional dengan pengalaman bertahun-tahun membantu wajib pajak pribadi maupun badan dalam mengoptimalkan kepatuhan pajak mereka secara legal. Sebagai founder dari Tax Advisory Partners, saya berkomitmen memberikan solusi perpajakan terbaik, transparan, dan terpercaya bagi kemajuan bisnis Anda.',
                'instagram_url' => 'https://www.instagram.com/feryfadly_achmad/',
                'company_url' => 'https://www.taxadvisory-partners.com/',
                'email' => 'taxadvisorypartners@gmail.com',
                'phone' => '082333300347',
                'office_address' => "Kantor Jakarta:\nSudirman Park C17, 3&4 floor Jl. K.H. Mas Mansyur No.Kav. 35, RT.12/RW.11, Karet Tengsin, Tanah Abang, Central Jakarta City, Jakarta 10220\n\nKantor Makassar:\nJalan Pengayoman Komp. Akik Hijau Blok E No. 7, Masale, Pannakukkang, Sulawesi Selatan - 90231"
            ]
        );

        // Default Instagram Posts (Mocks)
        InstagramPost::truncate();
        InstagramPost::create([
            'post_url' => 'https://www.instagram.com/p/DW5ZHFkigyI/',
            'image_path' => 'uploads/ig_post_1.jpg',
            'caption' => 'Jakarta – Wacana pembentukan Undang-Undang Konsultan Pajak kembali menguat. Ia datang dengan janji yang terdengar meyakinkan kepastian hukum, perlindungan profesi, dan peningkatan kualitas layanan perpajakan kepada Wajib Pajak.'
        ]);
        InstagramPost::create([
            'post_url' => 'https://www.instagram.com/feryfadly_achmad/',
            'image_path' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'caption' => 'Edukasi Pajak: Cara menghitung PPh Badan dengan mudah dan tepat sasaran. Simak tips selengkapnya! #edukasipajak #taxadvisory'
        ]);
        InstagramPost::create([
            'post_url' => 'https://www.instagram.com/feryfadly_achmad/',
            'image_path' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=600&q=80',
            'caption' => 'Diskusi santai mengenai reformasi perpajakan Indonesia bersama tim Tax Advisory Partners. Bersiap untuk masa depan finansial yang lebih baik. #taxdiscussion'
        ]);
    }
}
