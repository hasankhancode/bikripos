<?php

namespace Tests\Feature\Pos;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosSaleAndDueTest extends TestCase
{
    use RefreshDatabase;

    private function seedTenantContext(): array
    {
        $tenant = Tenant::query()->create([
            'name' => 'Bikri Test Mart',
            'slug' => 'bikri-test-mart',
            'is_active' => true,
            'trial_ends_at' => now()->addDays(7),
        ]);

        $branch = Branch::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main Branch',
            'code' => 'MAIN',
            'is_main' => true,
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'default_branch_id' => $branch->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $category = Category::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Staples',
            'slug' => 'staples',
            'is_active' => true,
        ]);

        $unit = Unit::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Pack',
            'short_name' => 'pkt',
        ]);

        $product = Product::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'name' => 'Miniket Rice 5kg',
            'sku' => 'RICE-001',
            'barcode' => '8941100100100',
            'has_variants' => false,
            'tax_rate' => 0,
            'alert_quantity' => 5,
            'is_active' => true,
        ]);

        $variant = ProductVariant::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'product_id' => $product->id,
            'name' => 'Standard',
            'sku' => 'RICE-001',
            'barcode' => '8941100100100',
            'cost_price' => 340,
            'selling_price' => 400,
            'is_active' => true,
        ]);

        BranchStock::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'branch_id' => $branch->id,
            'product_variant_id' => $variant->id,
            'quantity' => 20,
        ]);

        $customer = Customer::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Karim Store',
            'phone' => '+8801711112222',
            'due_balance' => 0,
            'is_active' => true,
        ]);

        return compact('tenant', 'branch', 'user', 'variant', 'customer');
    }

    public function test_pos_sale_deducts_stock_records_payment_and_updates_customer_due(): void
    {
        $ctx = $this->seedTenantContext();

        $response = $this->actingAs($ctx['user'])->post('/pos', [
            'branch_id' => $ctx['branch']->id,
            'customer_id' => $ctx['customer']->id,
            'discount_type' => 'fixed',
            'discount_value' => 50,
            'paid_amount' => 500,
            'payment_method' => 'bkash',
            'payment_reference' => 'TRX998877',
            'items' => [
                [
                    'product_variant_id' => $ctx['variant']->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $stock = BranchStock::withoutGlobalScopes()
            ->where('branch_id', $ctx['branch']->id)
            ->where('product_variant_id', $ctx['variant']->id)
            ->firstOrFail();
        $this->assertEquals(18, (float) $stock->quantity);

        $sale = Sale::withoutGlobalScopes()->where('tenant_id', $ctx['tenant']->id)->firstOrFail();
        $this->assertEquals(800, (float) $sale->subtotal);
        $this->assertEquals(750, (float) $sale->total_amount);
        $this->assertEquals(500, (float) $sale->paid_amount);
        $this->assertEquals(250, (float) $sale->due_amount);
        $this->assertSame('partial', $sale->payment_status);

        $ctx['customer']->refresh();
        $this->assertEquals(250, (float) $ctx['customer']->due_balance);

        $payment = Payment::withoutGlobalScopes()
            ->where('payable_type', 'sale')
            ->where('payable_id', $sale->id)
            ->firstOrFail();
        $this->assertSame('bkash', $payment->method);
        $this->assertEquals(500, (float) $payment->amount);
    }

    public function test_collecting_customer_due_reduces_balance_and_records_payment(): void
    {
        $ctx = $this->seedTenantContext();
        $ctx['customer']->update(['due_balance' => 600]);

        $response = $this->actingAs($ctx['user'])->post("/customers/{$ctx['customer']->id}/collect-due", [
            'branch_id' => $ctx['branch']->id,
            'amount' => 400,
            'method' => 'nagad',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $ctx['customer']->refresh();
        $this->assertEquals(200, (float) $ctx['customer']->due_balance);

        $this->assertDatabaseHas('payments', [
            'tenant_id' => $ctx['tenant']->id,
            'payable_type' => 'customer_due',
            'payable_id' => $ctx['customer']->id,
            'method' => 'nagad',
            'amount' => 400.00,
        ]);
    }

    public function test_voiding_completed_sale_restores_branch_stock(): void
    {
        $ctx = $this->seedTenantContext();

        $this->actingAs($ctx['user'])->post('/pos', [
            'branch_id' => $ctx['branch']->id,
            'discount_type' => 'fixed',
            'discount_value' => 0,
            'paid_amount' => 1200,
            'payment_method' => 'cash',
            'items' => [
                [
                    'product_variant_id' => $ctx['variant']->id,
                    'quantity' => 3,
                ],
            ],
        ]);

        $sale = Sale::withoutGlobalScopes()->where('tenant_id', $ctx['tenant']->id)->firstOrFail();

        $voidResponse = $this->actingAs($ctx['user'])->post("/sales/{$sale->id}/void");
        $voidResponse->assertRedirect();

        $sale->refresh();
        $this->assertSame('voided', $sale->status);

        $stock = BranchStock::withoutGlobalScopes()
            ->where('branch_id', $ctx['branch']->id)
            ->where('product_variant_id', $ctx['variant']->id)
            ->firstOrFail();
        $this->assertEquals(20, (float) $stock->quantity);
    }
}
