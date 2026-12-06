<?php

namespace App\Http\Controllers;

use App\Http\Requests\Catalog\StoreProductRequest;
use App\Http\Requests\Catalog\UpdateProductRequest;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Unit;
use App\Services\ImageUploadService;
use App\Services\PlanLimitService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Product::class);

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $activeBranchId = $this->resolveActiveBranchId($request);

        $products = Product::query()
            ->with([
                'category:id,name',
                'brand:id,name',
                'unit:id,name,short_name',
                'variants' => fn ($q) => $q->with([
                    'branchStocks' => fn ($sq) => $sq->where('branch_id', $activeBranchId),
                ]),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhereHas('variants', fn ($vq) => $vq
                            ->where('sku', 'like', "%{$search}%")
                            ->orWhere('barcode', 'like', "%{$search}%"));
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('products/Index', [
            'products' => $products,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'units' => Unit::query()->orderBy('name')->get(['id', 'name', 'short_name']),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId ? (string) $categoryId : '',
            ],
            'canManage' => $request->user()?->can('create', Product::class) ?? false,
        ]);
    }

    public function store(StoreProductRequest $request, StockService $stockService, ImageUploadService $images, PlanLimitService $planLimits): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null && $user->tenant !== null, 403);
        $planLimits->ensureCanAddProduct($user->tenant);

        $validated = $request->validated();
        $activeBranchId = $this->resolveActiveBranchId($request);
        $imagePath = $images->replace($request->file('image'), $user->tenant_id, 'products');

        DB::transaction(function () use ($validated, $user, $activeBranchId, $stockService, $imagePath): void {
            $product = Product::query()->create([
                'category_id' => $validated['category_id'] ?? null,
                'brand_id' => $validated['brand_id'] ?? null,
                'unit_id' => $validated['unit_id'] ?? null,
                'name' => $validated['name'],
                'sku' => $validated['sku'] ?? null,
                'barcode' => $validated['barcode'] ?? null,
                'has_variants' => count($validated['variants']) > 1,
                'tax_rate' => $validated['tax_rate'],
                'alert_quantity' => $validated['alert_quantity'],
                'image_path' => $imagePath,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            foreach ($validated['variants'] as $index => $variantData) {
                $barcode = ! empty($variantData['barcode'])
                    ? $variantData['barcode']
                    : $this->generateBarcode($product->id, $index + 1);

                $variant = ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'name' => $variantData['name'],
                    'sku' => $variantData['sku'] ?? null,
                    'barcode' => $barcode,
                    'cost_price' => $variantData['cost_price'],
                    'selling_price' => $variantData['selling_price'],
                    'wholesale_price' => $variantData['wholesale_price'] ?? null,
                    'is_active' => true,
                ]);

                $opening = (float) ($variantData['opening_stock'] ?? 0);
                if ($opening > 0 && $activeBranchId) {
                    $stockService->adjust(
                        tenantId: $user->tenant_id,
                        branchId: $activeBranchId,
                        variantId: $variant->id,
                        mode: 'set',
                        quantity: $opening,
                        movementType: 'opening',
                        note: 'Opening stock',
                    );
                }
            }
        });

        return back()->with('success', 'Product created.');
    }

    public function update(UpdateProductRequest $request, Product $product, ImageUploadService $images): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $images->replace(
            file: $request->file('image'),
            tenantId: $product->tenant_id,
            folder: 'products',
            oldPath: $product->image_path,
        );

        DB::transaction(function () use ($validated, $product, $imagePath): void {
            $product->update([
                'category_id' => $validated['category_id'] ?? null,
                'brand_id' => $validated['brand_id'] ?? null,
                'unit_id' => $validated['unit_id'] ?? null,
                'name' => $validated['name'],
                'sku' => $validated['sku'] ?? null,
                'barcode' => $validated['barcode'] ?? null,
                'has_variants' => count($validated['variants']) > 1,
                'tax_rate' => $validated['tax_rate'],
                'alert_quantity' => $validated['alert_quantity'],
                'image_path' => $imagePath,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            $keptIds = [];

            foreach ($validated['variants'] as $index => $variantData) {
                $variantId = $variantData['id'] ?? null;
                $barcode = ! empty($variantData['barcode'])
                    ? $variantData['barcode']
                    : $this->generateBarcode($product->id, $index + 1);

                if ($variantId) {
                    $variant = ProductVariant::query()
                        ->where('product_id', $product->id)
                        ->findOrFail((int) $variantId);
                    $variant->update([
                        'name' => $variantData['name'],
                        'sku' => $variantData['sku'] ?? null,
                        'barcode' => $barcode,
                        'cost_price' => $variantData['cost_price'],
                        'selling_price' => $variantData['selling_price'],
                        'wholesale_price' => $variantData['wholesale_price'] ?? null,
                    ]);
                    $keptIds[] = $variant->id;
                } else {
                    $variant = ProductVariant::query()->create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'sku' => $variantData['sku'] ?? null,
                        'barcode' => $barcode,
                        'cost_price' => $variantData['cost_price'],
                        'selling_price' => $variantData['selling_price'],
                        'wholesale_price' => $variantData['wholesale_price'] ?? null,
                        'is_active' => true,
                    ]);
                    $keptIds[] = $variant->id;
                }
            }

            ProductVariant::query()
                ->where('product_id', $product->id)
                ->whereNotIn('id', $keptIds)
                ->delete();
        });

        return back()->with('success', 'Product updated.');
    }

    public function destroy(Product $product, ImageUploadService $images): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $images->delete($product->image_path);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function resolveActiveBranchId(Request $request): ?int
    {
        $sessionBranchId = $request->session()->get('active_branch_id');
        if ($sessionBranchId) {
            return (int) $sessionBranchId;
        }

        $user = $request->user();

        return ($user ? $user->default_branch_id : null)
            ?? Branch::query()->where('is_active', true)->value('id');
    }

    private function generateBarcode(int $productId, int $seq): string
    {
        return '200'.str_pad((string) $productId, 6, '0', STR_PAD_LEFT).str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
