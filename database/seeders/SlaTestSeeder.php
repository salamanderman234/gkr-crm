<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Division;
use App\Models\ItemStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\CrmService;
use Illuminate\Database\Seeder;

class SlaTestSeeder extends Seeder {
    public function run(): void {
        $admin = User::whereHas('role', fn ($q) => $q->where('code', 'admin'))->firstOrFail();
        $customer = Customer::firstOrFail();
        $category = Category::where('is_active', true)->firstOrFail();
        $division = Division::where('is_active', true)->firstOrFail();
        $status = ItemStatus::where('code', 'sedang_dikerjakan')->first()
            ?? ItemStatus::where('code', 'menunggu_pengerjaan')->first()
            ?? ItemStatus::where('is_active', true)->orderBy('sort_order')->firstOrFail();

        $prefix = SystemSetting::getValue('order_prefix', 'ORD');

        $cases = [
            [
                'title' => 'Order Uji SLA Terlambat (Overdue)',
                'target_date' => now()->subDays(2)->toDateString(),
                'item_name' => 'Sampel Uji SLA Terlambat',
                'notes' => 'Order uji dengan target selesai 2 hari lalu (overdue).',
            ],
            [
                'title' => 'Order Uji SLA Mendekati Target (H-1)',
                'target_date' => now()->addDay()->toDateString(),
                'item_name' => 'Sampel Uji SLA H-1',
                'notes' => 'Order uji dengan target selesai besok (approaching SLA).',
            ],
        ];

        foreach ($cases as $case) {
            $orderNumber = CrmService::generateSequenceNumber($prefix, now());

            $order = Order::create([
                'order_number' => $orderNumber,
                'order_date' => now()->subDays(5)->toDateString(),
                'customer_id' => $customer->id,
                'category_id' => $category->id,
                'title' => $case['title'],
                'target_date' => $case['target_date'],
                'notes' => $case['notes'],
                'overall_status' => 'dalam_proses',
                'created_by' => $admin->id,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'item_name' => $case['item_name'],
                'category_id' => $category->id,
                'quantity' => 10,
                'unit' => 'pcs',
                'division_id' => $division->id,
                'status_id' => $status->id,
                'target_date' => $case['target_date'],
                'notes' => $case['notes'],
            ]);

            $this->command?->info("Created {$order->order_number}: {$case['title']} (target: {$case['target_date']})");
        }
    }
}
