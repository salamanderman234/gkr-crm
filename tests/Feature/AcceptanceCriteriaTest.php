<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Division;
use App\Models\Invoice;
use App\Models\ItemStatus;
use App\Models\ItemStatusLog;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcceptanceCriteriaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_11_acceptance_criteria_and_phase3_features(): void
    {
        $admin = User::where('email', 'admin@gkr.co.id')->firstOrFail();
        $rndUser = User::where('email', 'rnd@gkr.co.id')->firstOrFail();
        $sabunUser = User::where('email', 'sabun@gkr.co.id')->firstOrFail();
        $produksiUser = User::where('email', 'produksi@gkr.co.id')->firstOrFail();
        $maklonUser = User::where('email', 'maklon@gkr.co.id')->firstOrFail();
        $managementUser = User::where('email', 'manajemen@gkr.co.id')->firstOrFail();

        $divRnd = Division::where('code', 'rnd')->firstOrFail();
        $divSabun = Division::where('code', 'sabun')->firstOrFail();
        $divProduksi = Division::where('code', 'produksi')->firstOrFail();
        $divMaklon = Division::where('code', 'maklon')->firstOrFail();
        $category = Category::where('code', 'maklon')->firstOrFail();

        $statusSelesai = ItemStatus::where('code', 'selesai')->firstOrFail();
        $statusDikerjakan = ItemStatus::where('code', 'sedang_dikerjakan')->firstOrFail();

        $initialCustomerCount = Customer::count();

        // Scenario 1: Admin creates a new customer and 1 order with 5 samples across multiple divisions
        $response = $this->actingAs($admin)->post(route('orders.store'), [
            'customer_mode' => 'new',
            'new_customer' => [
                'name' => 'Ayu Lestari',
                'company_brand' => 'Bali Botanica',
                'whatsapp_number' => '081299988877',
                'email' => 'ayu@balibotanica.id',
                'address' => 'Jl. Raya Canggu No. 12',
            ],
            'order_date' => now()->format('Y-m-d'),
            'category_id' => $category->id,
            'title' => 'Order 5 Sample Paket Launching',
            'target_date' => now()->addDays(10)->format('Y-m-d'),
            'items' => [
                ['item_name' => 'Sample 1 Serum', 'quantity' => 2, 'unit' => 'sample', 'division_id' => $divRnd->id],
                ['item_name' => 'Sample 2 Toner', 'quantity' => 2, 'unit' => 'sample', 'division_id' => $divRnd->id],
                ['item_name' => 'Sample 3 Sabun Herbal', 'quantity' => 5, 'unit' => 'pcs', 'division_id' => $divSabun->id],
                ['item_name' => 'Sample 4 Cream Malam', 'quantity' => 3, 'unit' => 'pot', 'division_id' => $divProduksi->id],
                ['item_name' => 'Sample 5 Packaging Box', 'quantity' => 10, 'unit' => 'pcs', 'division_id' => $divMaklon->id],
            ],
        ]);
        $response->assertRedirect();

        $this->assertSame($initialCustomerCount + 1, Customer::count());
        $newCustomer = Customer::where('whatsapp_number', '6281299988877')->firstOrFail();
        $order = Order::where('customer_id', $newCustomer->id)->with('items')->firstOrFail();
        $this->assertCount(5, $order->items);
        $this->assertSame('dalam_proses', $order->overall_status);

        // Scenario 2: Admin creates a new order for existing customer without duplication
        $this->actingAs($admin)->post(route('orders.store'), [
            'customer_mode' => 'existing',
            'customer_id' => $newCustomer->id,
            'order_date' => now()->format('Y-m-d'),
            'category_id' => $category->id,
            'title' => 'Repeat Order Serum',
            'items' => [
                ['item_name' => 'Serum Repeat Batch', 'quantity' => 50, 'unit' => 'botol', 'division_id' => $divProduksi->id],
            ],
        ])->assertRedirect();
        $this->assertSame($initialCustomerCount + 1, Customer::count());

        // Scenario 3: Assigned items appear on each division's dashboard/queue
        $rndPage = $this->actingAs($rndUser)->get(route('division-work.index'));
        $rndPage->assertOk();
        $rndPage->assertSee('Sample 1 Serum');
        $rndPage->assertSee('Sample 2 Toner');
        $rndPage->assertDontSee('Sample 3 Sabun Herbal');

        // Scenario 4 & 5: Division updates status of 1 item -> Audit log saved & Admin notified
        $item1 = $order->items->firstWhere('item_name', 'Sample 1 Serum');
        $adminNotifBefore = AppNotification::where('recipient_user_id', $admin->id)->count();

        $this->actingAs($rndUser)->patch(route('order-items.status', $item1), [
            'status_id' => $statusDikerjakan->id,
            'note' => 'Mulai formulasi lab.',
        ])->assertRedirect();

        $this->assertSame($statusDikerjakan->id, $item1->fresh()->status_id);
        $this->assertTrue(
            ItemStatusLog::where('order_item_id', $item1->id)
                ->where('to_status_id', $statusDikerjakan->id)
                ->where('note', 'Mulai formulasi lab.')
                ->exists()
        );
        $this->assertGreaterThan($adminNotifBefore, AppNotification::where('recipient_user_id', $admin->id)->count());

        // Scenario 6: Some items Selesai, some pending -> overall order stays dalam_proses
        $this->actingAs($rndUser)->patch(route('order-items.status', $item1), [
            'status_id' => $statusSelesai->id,
            'note' => 'Sample 1 selesai.',
        ])->assertRedirect();
        $this->assertSame('dalam_proses', $order->fresh()->overall_status);

        // Scenario 7: All items updated to Selesai -> overall order auto-updates to selesai + Admin notified
        $item2 = $order->items->firstWhere('item_name', 'Sample 2 Toner');
        $item3 = $order->items->firstWhere('item_name', 'Sample 3 Sabun Herbal');
        $item4 = $order->items->firstWhere('item_name', 'Sample 4 Cream Malam');
        $item5 = $order->items->firstWhere('item_name', 'Sample 5 Packaging Box');

        $this->actingAs($rndUser)->patch(route('order-items.status', $item2), ['status_id' => $statusSelesai->id])->assertRedirect();
        $this->actingAs($sabunUser)->patch(route('order-items.status', $item3), ['status_id' => $statusSelesai->id])->assertRedirect();
        $this->actingAs($produksiUser)->patch(route('order-items.status', $item4), ['status_id' => $statusSelesai->id])->assertRedirect();
        $this->actingAs($maklonUser)->patch(route('order-items.status', $item5), ['status_id' => $statusSelesai->id])->assertRedirect();

        $this->assertSame('selesai', $order->fresh()->overall_status);
        $this->assertTrue(
            AppNotification::where('recipient_user_id', $admin->id)
                ->where('event_type', 'order_completed')
                ->where('order_id', $order->id)
                ->exists()
        );

        // Scenario 8: Order detail renders WhatsApp modal & customer number
        $orderPage = $this->actingAs($admin)->get(route('orders.show', $order));
        $orderPage->assertOk();
        $orderPage->assertSee('6281299988877');
        $orderPage->assertSee('Hubungi WhatsApp');

        // Scenario 9: Admin creates 1 main invoice for the 5-sample order
        $invoiceItems = $order->items->map(fn ($it) => [
            'order_item_id' => $it->id,
            'description' => $it->item_name,
            'quantity' => $it->quantity,
            'unit' => $it->unit,
            'unit_price' => 100000,
        ])->toArray();

        $this->actingAs($admin)->post(route('invoices.store'), [
            'order_id' => $order->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(14)->format('Y-m-d'),
            'discount_type' => 'none',
            'discount_value' => 0,
            'tax_percent' => 11,
            'items' => $invoiceItems,
        ])->assertRedirect();

        $invoice = Invoice::where('order_id', $order->id)->with('items')->firstOrFail();
        $this->assertCount(5, $invoice->items);
        // Total qty = 2+2+5+3+10 = 22 * 100,000 = 2,200,000 + 11% = 2,442,000
        $this->assertEquals(2200000, $invoice->subtotal);
        $this->assertEquals(2442000, $invoice->total_amount);

        // Scenario 10: Admin downloads Invoice PDF
        $pdfResp = $this->actingAs($admin)->get(route('invoices.pdf', $invoice));
        $pdfResp->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('content-type'));

        // Scenario 11: Strict RBAC enforcement
        $this->actingAs($rndUser)->get(route('customers.index'))->assertForbidden();
        $this->actingAs($rndUser)->get(route('orders.index'))->assertForbidden();
        $this->actingAs($rndUser)->get(route('invoices.index'))->assertForbidden();
        $this->actingAs($rndUser)->get(route('settings.index'))->assertForbidden();
        $this->actingAs($rndUser)->get(route('reports.index'))->assertForbidden();
        // R&D user cannot update Sabun division's item
        $this->actingAs($rndUser)->patch(route('order-items.status', $item3), ['status_id' => $statusDikerjakan->id])->assertForbidden();
        // Management user is read-only (cannot create orders or update settings)
        $this->actingAs($managementUser)->get(route('reports.index'))->assertOk();
        $this->actingAs($managementUser)->get(route('orders.create'))->assertForbidden();

        // Phase 3: Excel & PDF Report exports work
        $excelResp = $this->actingAs($managementUser)->get(route('reports.export-excel'));
        $excelResp->assertOk();
        $reportPdfResp = $this->actingAs($managementUser)->get(route('reports.export-pdf'));
        $reportPdfResp->assertOk();
    }
}
