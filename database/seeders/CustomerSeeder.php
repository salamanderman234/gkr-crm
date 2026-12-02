<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gkr.co.id')->first() ?? User::first();
        if (!$admin) {
            return;
        }

        $customers = [
            [
                'name' => 'Nadia Permata',
                'company_brand' => 'Nusa Botanical Skincare',
                'whatsapp_number' => '6281234567890',
                'email' => 'nadia@nusabotanical.id',
                'address' => 'Jl. Sunset Road No. 45, Kuta, Badung, Bali',
                'notes' => 'Klien prioritas maklon skincare organik.',
            ],
            [
                'name' => 'Raka Mahendra',
                'company_brand' => 'Svara Resort & Spa',
                'whatsapp_number' => '6281987654321',
                'email' => 'procurement@svararesort.com',
                'address' => 'Jl. Raya Ubud No. 102, Ubud, Gianyar, Bali',
                'notes' => 'Repeat order amenities sabun hotel setiap kuartal.',
            ],
            [
                'name' => 'Clarissa Wijaya',
                'company_brand' => 'Kala Wellness Studio',
                'whatsapp_number' => '6281355509988',
                'email' => 'clarissa@kalawellness.id',
                'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
                'notes' => 'Kolaborasi produk wellness edisi terbatas.',
            ],
            [
                'name' => 'Dimas Pratama',
                'company_brand' => 'Surya Herbal Mandiri',
                'whatsapp_number' => '6281122334455',
                'email' => 'dimas@suryaherbal.co.id',
                'address' => 'Jl. Malioboro No. 77, Yogyakarta',
                'notes' => 'Fokus produk sabun herbal dan lulur tradisional.',
            ],
            [
                'name' => 'Putri Maharani',
                'company_brand' => 'Dewata Pure Living',
                'whatsapp_number' => '6281233445566',
                'email' => 'putri@dewatapure.id',
                'address' => 'Jl. Bypass Ngurah Rai No. 210, Sanur, Denpasar',
                'notes' => 'Membutuhkan kemasan ramah lingkungan.',
            ],
            [
                'name' => 'Andi Kurniawan',
                'company_brand' => 'Alami Care Indonesia',
                'whatsapp_number' => '6281566778899',
                'email' => 'andi@alamicare.id',
                'address' => 'Jl. Dago Pakar No. 12, Bandung',
                'notes' => 'Maklon body wash dan body lotion.',
            ],
            [
                'name' => 'Sinta Dewi',
                'company_brand' => 'Kencana Spa Collection',
                'whatsapp_number' => '6281788990011',
                'email' => 'sinta@kencanaspa.com',
                'address' => 'Jl. Seminyak No. 88, Badung, Bali',
                'notes' => 'Pesanan rutin minyak pijat aromaterapi.',
            ],
            [
                'name' => 'Bagus Santosa',
                'company_brand' => 'Tropika Naturals',
                'whatsapp_number' => '6281899001122',
                'email' => 'bagus@tropikanaturals.id',
                'address' => 'Jl. Basuki Rahmat No. 54, Surabaya',
                'notes' => 'Pengembangan sample serum wajah.',
            ],
            [
                'name' => 'Maya Anggraini',
                'company_brand' => 'Lestari Glow',
                'whatsapp_number' => '6281911223344',
                'email' => 'maya@lestariglow.id',
                'address' => 'Jl. Sudirman Kav. 25, Jakarta Pusat',
                'notes' => 'Klien baru maklon rangkaian skincare.',
            ],
            [
                'name' => 'Reza Firmansyah',
                'company_brand' => 'Bumi Aromatherapy',
                'whatsapp_number' => '6282122334455',
                'email' => 'reza@bumiaroma.id',
                'address' => 'Jl. Pajajaran No. 33, Bogor',
                'notes' => 'Permintaan khusus essential oil cendana & serai.',
            ],
            [
                'name' => 'Tiara Kusuma',
                'company_brand' => 'Cantika Holistic',
                'whatsapp_number' => '6282233445566',
                'email' => 'tiara@cantikaholistic.id',
                'address' => 'Jl. Pandanaran No. 19, Semarang',
                'notes' => 'Sample sabun batang susu kambing & madu.',
            ],
            [
                'name' => 'Yoga Mahesa',
                'company_brand' => 'Nusantara Villa Group',
                'whatsapp_number' => '6282344556677',
                'email' => 'purchasing@nusantaravilla.com',
                'address' => 'Jl. Pantai Berawa No. 9, Canggu, Bali',
                'notes' => 'Kontrak amenities villa untuk 6 properti.',
            ],
        ];

        foreach ($customers as $data) {
            Customer::firstOrCreate(
                ['whatsapp_number' => $data['whatsapp_number']],
                array_merge($data, ['created_by' => $admin->id])
            );
        }
    }
}
