<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\CrmInteraction;
use App\Models\Customer;
use App\Models\Division;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\InvoiceRevision;
use App\Models\ItemStatus;
use App\Models\ItemStatusLog;
use App\Models\MessageTemplate;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\SequenceCounter;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // 1. Roles
        $roleAdmin = Role::firstOrCreate(
            ['code' => 'admin'],
            ['name' => 'Admin', 'description' => 'Akses penuh mengelola pelanggan, order, penugasan divisi, invoice, laporan, dan pengaturan sistem.']
        );
        $roleDivision = Role::firstOrCreate(
            ['code' => 'division'],
            ['name' => 'Divisi', 'description' => 'Melihat dan memperbarui progres item pesanan yang ditugaskan ke divisinya sendiri.']
        );
        $roleManagement = Role::firstOrCreate(
            ['code' => 'management'],
            ['name' => 'Manajemen', 'description' => 'Akses baca seluruh data operasional dan akses penuh laporan serta ekspor analitik.']
        );

        // 2. Divisions
        $divRnd = Division::firstOrCreate(['code' => 'rnd'], ['name' => 'Divisi R&D']);
        $divProduksi = Division::firstOrCreate(['code' => 'produksi'], ['name' => 'Divisi Produksi']);
        $divSabun = Division::firstOrCreate(['code' => 'sabun'], ['name' => 'Divisi Sabun']);
        $divMaklon = Division::firstOrCreate(['code' => 'maklon'], ['name' => 'Divisi Maklon / Kolaborasi']);

        // 3. Users
        $password = Hash::make('password123');

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gkr.co.id'],
            ['role_id' => $roleAdmin->id, 'full_name' => 'Rina Kusuma (Admin)', 'password' => $password, 'phone' => '6281200000001']
        );
        $rndUser = User::firstOrCreate(
            ['email' => 'rnd@gkr.co.id'],
            ['role_id' => $roleDivision->id, 'division_id' => $divRnd->id, 'full_name' => 'Dr. Budi Santoso (R&D)', 'password' => $password, 'phone' => '6281200000002']
        );
        $produksiUser = User::firstOrCreate(
            ['email' => 'produksi@gkr.co.id'],
            ['role_id' => $roleDivision->id, 'division_id' => $divProduksi->id, 'full_name' => 'Hendra Wijaya (Produksi)', 'password' => $password, 'phone' => '6281200000003']
        );
        $sabunUser = User::firstOrCreate(
            ['email' => 'sabun@gkr.co.id'],
            ['role_id' => $roleDivision->id, 'division_id' => $divSabun->id, 'full_name' => 'Sari Wulandari (Sabun)', 'password' => $password, 'phone' => '6281200000004']
        );
        $maklonUser = User::firstOrCreate(
            ['email' => 'maklon@gkr.co.id'],
            ['role_id' => $roleDivision->id, 'division_id' => $divMaklon->id, 'full_name' => 'Dian Pratama (Maklon)', 'password' => $password, 'phone' => '6281200000005']
        );
        User::firstOrCreate(
            ['email' => 'manajemen@gkr.co.id'],
            ['role_id' => $roleManagement->id, 'full_name' => 'Dewi Anggraini (Manajemen)', 'password' => $password, 'phone' => '6281200000006']
        );

        // 4. Categories
        $catMaklon = Category::firstOrCreate(['code' => 'maklon'], ['name' => 'Maklon', 'default_division_id' => $divMaklon->id]);
        $catKolaborasi = Category::firstOrCreate(['code' => 'kolaborasi'], ['name' => 'Kolaborasi', 'default_division_id' => $divMaklon->id]);
        $catSabun = Category::firstOrCreate(['code' => 'sabun'], ['name' => 'Sabun', 'default_division_id' => $divSabun->id]);
        $catRnd = Category::firstOrCreate(['code' => 'rnd'], ['name' => 'R&D', 'default_division_id' => $divRnd->id]);

        // 5. Item Statuses
        $stMenunggu = ItemStatus::firstOrCreate(['code' => 'menunggu_pengerjaan'], ['name' => 'Menunggu Pengerjaan', 'sort_order' => 1]);
        $stDikerjakan = ItemStatus::firstOrCreate(['code' => 'sedang_dikerjakan'], ['name' => 'Sedang Dikerjakan', 'sort_order' => 2]);
        $stBahanBaku = ItemStatus::firstOrCreate(['code' => 'menunggu_bahan_baku'], ['name' => 'Menunggu Bahan Baku', 'sort_order' => 3]);
        ItemStatus::firstOrCreate(['code' => 'menunggu_approval'], ['name' => 'Menunggu Approval', 'sort_order' => 4]);
        $stProduksi = ItemStatus::firstOrCreate(['code' => 'sedang_produksi'], ['name' => 'Sedang Produksi', 'sort_order' => 5]);
        $stSelesai = ItemStatus::firstOrCreate(['code' => 'selesai'], ['name' => 'Selesai', 'sort_order' => 6, 'is_terminal_done' => true]);
        ItemStatus::firstOrCreate(['code' => 'dibatalkan'], ['name' => 'Dibatalkan', 'sort_order' => 7, 'is_terminal_cancelled' => true]);

        // 6. System Settings
        $settings = [
            'company_name' => 'PT Gopala Kana Rasa',
            'company_tagline' => 'Natural Skincare, Botanical Soap & Maklon Partner',
            'company_address' => 'Jl. Raya Industri Herbal No. 88, Gianyar, Bali 80511',
            'company_phone' => '+62 361 8890 123',
            'company_email' => 'admin@gopalakanarasa.co.id',
            'bank_name' => 'Bank Central Asia (BCA)',
            'bank_account_no' => '7720-8891-2345',
            'bank_account_name' => 'PT Gopala Kana Rasa',
            'order_prefix' => 'ORD',
            'invoice_prefix' => 'INV',
            'default_tax_percent' => '11',
            'reminder_days_before' => '3',
            'sla_reminder_enabled' => '1',
            'sla_reminder_days' => '2',
        ];
        foreach ($settings as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => $adminUser->id]);
        }

        // 7. Message Templates
        $templates = [
            [
                'code' => 'order_completed',
                'name' => 'Notifikasi Order Selesai',
                'body' => 'Halo [Nama Pelanggan], kami dari PT Gopala Kana Rasa menginformasikan bahwa pesanan Anda dengan nomor [Nomor Order] ([Nama Order]) telah berstatus *[Status]*. Terima kasih atas kepercayaannya!',
            ],
            [
                'code' => 'item_completed',
                'name' => 'Notifikasi Item / Sample Selesai Bertahap',
                'body' => 'Halo [Nama Pelanggan], item/sample *[Nama Item]* pada pesanan [Nomor Order] ([Nama Order]) saat ini sudah berstatus *[Status]*. Kami akan segera mengabarkan progres item lainnya.',
            ],
            [
                'code' => 'invoice_send',
                'name' => 'Pengiriman Invoice Tagihan',
                'body' => 'Halo [Nama Pelanggan], berikut kami lampirkan dokumen Invoice [Nomor Invoice] untuk pesanan [Nomor Order] ([Nama Order]) dengan total tagihan sebesar [Total Tagihan]. Pembayaran dapat dilakukan melalui rekening yang tertera pada invoice. Terima kasih.',
            ],
            [
                'code' => 'order_progress',
                'name' => 'Update Progres Pesanan',
                'body' => 'Halo [Nama Pelanggan], berikut update terbaru untuk pesanan [Nomor Order] ([Nama Order]): saat ini status keseluruhan adalah *[Status]*. Silakan hubungi kami apabila ada pertanyaan.',
            ],
        ];
        foreach ($templates as $tpl) {
            MessageTemplate::firstOrCreate(['code' => $tpl['code']], array_merge($tpl, ['updated_by' => $adminUser->id]));
        }

        // 8. Sample Operational Data
        if (Order::count() === 0) {
            $cust1 = Customer::create([
                'name' => 'Nadia Permata',
                'company_brand' => 'Nusa Botanical Skincare',
                'whatsapp_number' => '6281234567890',
                'email' => 'nadia@nusabotanical.id',
                'address' => 'Jl. Sunset Road No. 45, Kuta, Badung, Bali',
                'notes' => 'Klien prioritas maklon skincare organik, selalu minta kemasan kaca frosted.',
                'segment' => 'VIP / Prioritas',
                'preferences' => 'Bebas paraben & sulfat, aroma essential oil alami (lavender, serai, cendana).',
                'created_by' => $adminUser->id,
            ]);

            $cust2 = Customer::create([
                'name' => 'Raka Mahendra',
                'company_brand' => 'Svara Resort & Spa',
                'whatsapp_number' => '6281987654321',
                'email' => 'procurement@svararesort.com',
                'address' => 'Jl. Raya Ubud No. 102, Ubud, Gianyar, Bali',
                'notes' => 'Repeat order amenities sabun hotel setiap kuartal.',
                'segment' => 'Maklon Reguler',
                'preferences' => 'Sabun batang cold-process 50gr dengan emboss logo Svara.',
                'created_by' => $adminUser->id,
            ]);

            $cust3 = Customer::create([
                'name' => 'Clarissa Wijaya',
                'company_brand' => 'Kala Wellness Studio',
                'whatsapp_number' => '6281355509988',
                'email' => 'clarissa@kalawellness.id',
                'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
                'notes' => 'Kolaborasi produk wellness edisi terbatas.',
                'segment' => 'OEM / Brand Besar',
                'preferences' => 'Sertifikasi halal & BPOM siap daftar.',
                'created_by' => $adminUser->id,
            ]);

            $now = now();
            $targetSoon = $now->copy()->addDays(2);
            $targetNextWeek = $now->copy()->addDays(7);
            $pastTarget = $now->copy()->subDays(2);

            // Order 1
            $order1 = Order::create([
                'order_number' => 'ORD-' . $now->format('Ym') . '-0001',
                'order_date' => $now->copy()->subDays(5),
                'customer_id' => $cust1->id,
                'category_id' => $catMaklon->id,
                'title' => 'Pengembangan 4 Sample Seri Botanical Glow',
                'target_date' => $targetSoon,
                'notes' => 'Prioritaskan sample serum dan sabun batang untuk meeting launching akhir bulan.',
                'overall_status' => 'dalam_proses',
                'created_by' => $adminUser->id,
            ]);

            $o1Item1 = OrderItem::create([
                'order_id' => $order1->id,
                'item_name' => 'Sample Serum Niacinamide + Centella 30ml',
                'category_id' => $catRnd->id,
                'quantity' => 3,
                'unit' => 'sample',
                'division_id' => $divRnd->id,
                'status_id' => $stSelesai->id,
                'target_date' => $targetSoon,
                'notes' => 'Formulasi pH 5.5, tekstur ringan cepat meresap.',
            ]);
            OrderItem::create([
                'order_id' => $order1->id,
                'item_name' => 'Sample Facial Wash Calendula 100ml',
                'category_id' => $catRnd->id,
                'quantity' => 3,
                'unit' => 'sample',
                'division_id' => $divRnd->id,
                'status_id' => $stDikerjakan->id,
                'target_date' => $targetSoon,
                'notes' => 'Low-foam gentle cleanser.',
            ]);
            $o1Item3 = OrderItem::create([
                'order_id' => $order1->id,
                'item_name' => 'Sample Sabun Batang Kunyit & Madu 80gr',
                'category_id' => $catSabun->id,
                'quantity' => 5,
                'unit' => 'pcs',
                'division_id' => $divSabun->id,
                'status_id' => $stBahanBaku->id,
                'target_date' => $targetNextWeek,
                'notes' => 'Menunggu pengiriman ekstrak madu hutan organik.',
            ]);
            $o1Item4 = OrderItem::create([
                'order_id' => $order1->id,
                'item_name' => 'Trial Kemasan & Stiker Maklon Seri Glow',
                'category_id' => $catMaklon->id,
                'quantity' => 10,
                'unit' => 'set',
                'division_id' => $divMaklon->id,
                'status_id' => $stMenunggu->id,
                'target_date' => $targetNextWeek,
                'notes' => 'Koordinasi desain label dengan brand klien.',
            ]);

            // Order 2 (Selesai + Invoice)
            $order2 = Order::create([
                'order_number' => 'ORD-' . $now->format('Ym') . '-0002',
                'order_date' => $now->copy()->subDays(12),
                'customer_id' => $cust2->id,
                'category_id' => $catSabun->id,
                'title' => 'Produksi Amenities Sabun Cold-Process Q4',
                'target_date' => $now->copy()->subDay(),
                'notes' => 'Pengiriman batch Q4 ke gudang Ubud.',
                'overall_status' => 'selesai',
                'created_by' => $adminUser->id,
            ]);

            $o2Item1 = OrderItem::create([
                'order_id' => $order2->id,
                'item_name' => 'Sabun Batang Lemongrass 50gr Emboss Logo',
                'category_id' => $catSabun->id,
                'quantity' => 500,
                'unit' => 'pcs',
                'division_id' => $divSabun->id,
                'status_id' => $stSelesai->id,
            ]);
            $o2Item2 = OrderItem::create([
                'order_id' => $order2->id,
                'item_name' => 'Body Lotion Frangipani 250ml Refill',
                'category_id' => $catMaklon->id,
                'quantity' => 100,
                'unit' => 'botol',
                'division_id' => $divProduksi->id,
                'status_id' => $stSelesai->id,
            ]);

            // Order 3 (Overdue)
            $order3 = Order::create([
                'order_number' => 'ORD-' . $now->format('Ym') . '-0003',
                'order_date' => $now->copy()->subDays(10),
                'customer_id' => $cust3->id,
                'category_id' => $catKolaborasi->id,
                'title' => 'Kolaborasi Aromatherapy Balm & Reed Diffuser',
                'target_date' => $pastTarget,
                'notes' => 'Segera selesaikan untuk event pop-up Kemang.',
                'overall_status' => 'dalam_proses',
                'created_by' => $adminUser->id,
            ]);
            $o3Item1 = OrderItem::create([
                'order_id' => $order3->id,
                'item_name' => 'Aromatherapy Sleep Balm 30gr',
                'category_id' => $catKolaborasi->id,
                'quantity' => 150,
                'unit' => 'jar',
                'division_id' => $divProduksi->id,
                'status_id' => $stProduksi->id,
                'target_date' => $pastTarget,
            ]);

            SequenceCounter::updateOrCreate(['key' => 'ORD-' . $now->format('Ym')], ['last_value' => 3]);

            // Status Logs
            ItemStatusLog::insert([
                [
                    'order_id' => $order1->id,
                    'order_item_id' => $o1Item1->id,
                    'changed_by_user_id' => $rndUser->id,
                    'division_id' => $divRnd->id,
                    'from_status_id' => $stDikerjakan->id,
                    'to_status_id' => $stSelesai->id,
                    'note' => 'Formula stabil dan uji tekstur selesai, siap kirim sample.',
                    'created_at' => $now->copy()->subHours(18),
                ],
                [
                    'order_id' => $order1->id,
                    'order_item_id' => $o1Item3->id,
                    'changed_by_user_id' => $sabunUser->id,
                    'division_id' => $divSabun->id,
                    'from_status_id' => $stMenunggu->id,
                    'to_status_id' => $stBahanBaku->id,
                    'note' => 'Menunggu pasokan madu hutan organik dari supplier.',
                    'created_at' => $now->copy()->subHours(12),
                ],
                [
                    'order_id' => $order2->id,
                    'order_item_id' => $o2Item1->id,
                    'changed_by_user_id' => $sabunUser->id,
                    'division_id' => $divSabun->id,
                    'from_status_id' => $stProduksi->id,
                    'to_status_id' => $stSelesai->id,
                    'note' => 'Curing 4 minggu selesai, QC lolos 100%.',
                    'created_at' => $now->copy()->subDay(),
                ],
                [
                    'order_id' => $order2->id,
                    'order_item_id' => $o2Item2->id,
                    'changed_by_user_id' => $produksiUser->id,
                    'division_id' => $divProduksi->id,
                    'from_status_id' => $stProduksi->id,
                    'to_status_id' => $stSelesai->id,
                    'note' => 'Pengisian & pelabelan selesai.',
                    'created_at' => $now->copy()->subDay(),
                ],
                [
                    'order_id' => $order3->id,
                    'order_item_id' => $o3Item1->id,
                    'changed_by_user_id' => $produksiUser->id,
                    'division_id' => $divProduksi->id,
                    'from_status_id' => $stMenunggu->id,
                    'to_status_id' => $stProduksi->id,
                    'note' => 'Batch produksi dimulai hari ini.',
                    'created_at' => $now->copy()->subDays(3),
                ],
            ]);

            // Invoice for Order 2
            $subtotal = 15500000;
            $taxAmount = 1705000;
            $totalAmount = 17205000;

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . $now->format('Ym') . '-0001',
                'order_id' => $order2->id,
                'version' => 1,
                'invoice_date' => $now->copy()->subDay(),
                'due_date' => $now->copy()->addDays(13),
                'subtotal' => $subtotal,
                'discount_type' => 'none',
                'discount_value' => 0,
                'tax_percent' => 11,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_status' => 'partially_paid',
                'paid_amount' => 8000000,
                'customer_snapshot' => [
                    'name' => $cust2->name,
                    'company_brand' => $cust2->company_brand,
                    'whatsapp_number' => $cust2->whatsapp_number,
                    'email' => $cust2->email,
                    'address' => $cust2->address,
                ],
                'bank_info_snapshot' => [
                    'bank_name' => $settings['bank_name'],
                    'account_no' => $settings['bank_account_no'],
                    'account_name' => $settings['bank_account_name'],
                ],
                'notes' => 'Pembayaran DP 50% diterima, pelunasan maksimal 14 hari sejak tanggal invoice.',
                'created_by' => $adminUser->id,
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'order_item_id' => $o2Item1->id,
                'description' => 'Sabun Batang Lemongrass 50gr Emboss Logo',
                'quantity' => 500,
                'unit' => 'pcs',
                'unit_price' => 18000,
                'line_total' => 9000000,
                'sort_order' => 1,
            ]);
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'order_item_id' => $o2Item2->id,
                'description' => 'Body Lotion Frangipani 250ml Refill',
                'quantity' => 100,
                'unit' => 'botol',
                'unit_price' => 65000,
                'line_total' => 6500000,
                'sort_order' => 2,
            ]);

            InvoicePayment::create([
                'invoice_id' => $invoice->id,
                'amount' => 8000000,
                'payment_date' => $now->copy()->subDay(),
                'payment_method' => 'Transfer Bank BCA',
                'reference_no' => 'TRF-BCA-20261126-01',
                'note' => 'DP tahap 1',
                'recorded_by' => $adminUser->id,
                'created_at' => $now->copy()->subDay(),
            ]);

            InvoiceRevision::create([
                'invoice_id' => $invoice->id,
                'version' => 1,
                'snapshot_json' => [
                    'invoice_number' => $invoice->invoice_number,
                    'subtotal' => $subtotal,
                    'tax_percent' => 11,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                ],
                'change_reason' => 'Penerbitan awal invoice versi 1',
                'revised_by' => $adminUser->id,
                'created_at' => $now->copy()->subDay(),
            ]);

            SequenceCounter::updateOrCreate(['key' => 'INV-' . $now->format('Ym')], ['last_value' => 1]);

            // Notifications
            AppNotification::insert([
                [
                    'recipient_user_id' => $adminUser->id,
                    'event_type' => 'item_completed',
                    'title' => 'Item Selesai — ' . $order1->order_number,
                    'message' => 'Divisi R&D telah menyelesaikan item "Sample Serum Niacinamide + Centella 30ml".',
                    'order_id' => $order1->id,
                    'order_item_id' => $o1Item1->id,
                    'is_read' => false,
                    'created_at' => $now->copy()->subHours(5),
                ],
                [
                    'recipient_user_id' => $adminUser->id,
                    'event_type' => 'order_completed',
                    'title' => 'Order Selesai — ' . $order2->order_number,
                    'message' => 'Seluruh item pada order ' . $order2->order_number . ' (Svara Resort & Spa) telah selesai dikerjakan.',
                    'order_id' => $order2->id,
                    'order_item_id' => null,
                    'is_read' => false,
                    'created_at' => $now->copy()->subHours(3),
                ],
                [
                    'recipient_user_id' => $maklonUser->id,
                    'event_type' => 'order_assigned',
                    'title' => 'Penugasan Item Baru — ' . $order1->order_number,
                    'message' => 'Anda ditugaskan mengerjakan "Trial Kemasan & Stiker Maklon Seri Glow" (10 set).',
                    'order_id' => $order1->id,
                    'order_item_id' => $o1Item4->id,
                    'is_read' => false,
                    'created_at' => $now->copy()->subHours(2),
                ],
            ]);

            // CRM Interactions
            CrmInteraction::insert([
                [
                    'customer_id' => $cust1->id,
                    'order_id' => $order1->id,
                    'interaction_type' => 'follow_up',
                    'channel' => 'whatsapp',
                    'summary' => 'Konfirmasi aroma essential oil lavender untuk sample serum & facial wash.',
                    'complaint_status' => null,
                    'created_by' => $adminUser->id,
                    'created_at' => $now->copy()->subDays(2),
                    'updated_at' => $now->copy()->subDays(2),
                ],
                [
                    'customer_id' => $cust2->id,
                    'order_id' => $order2->id,
                    'interaction_type' => 'follow_up',
                    'channel' => 'whatsapp',
                    'summary' => 'Mengirimkan Invoice ' . $invoice->invoice_number . ' dan jadwal pengiriman ke Ubud.',
                    'complaint_status' => null,
                    'created_by' => $adminUser->id,
                    'created_at' => $now->copy()->subDay(),
                    'updated_at' => $now->copy()->subDay(),
                ],
                [
                    'customer_id' => $cust3->id,
                    'order_id' => $order3->id,
                    'interaction_type' => 'complaint',
                    'channel' => 'phone',
                    'summary' => 'Klien menanyakan percepatan jadwal selesai karena event pop-up maju 2 hari.',
                    'complaint_status' => 'in_progress',
                    'created_by' => $adminUser->id,
                    'created_at' => $now->copy()->subHours(8),
                    'updated_at' => $now->copy()->subHours(8),
                ],
            ]);
        }
    }
}
