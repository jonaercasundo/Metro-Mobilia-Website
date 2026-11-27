<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');

        return view('admin.products.index', [
            'type' => in_array($type, ['import', 'export'], true) ? $type : null,
            'products' => Product::query()
                ->withCount('images')
                ->when(in_array($type, ['import', 'export'], true), fn ($query) => $query->where('type', $type))
                ->orderBy('type')->orderBy('sort_order')->orderBy('name')->paginate(20)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'type' => in_array($request->query('type'), ['import', 'export'], true) ? $request->query('type') : 'import',
                'is_published' => true,
                'sort_order' => 0,
            ]),
            'gallery' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        $product = Product::create($this->productAttributes($validated));

        if ($request->hasFile('image_upload')) {
            $product->update(['image' => $this->storeImage($request, 'image_upload')]);
        }

        $this->syncGallery($product, $validated['gallery'] ?? []);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load('images'),
            'gallery' => $product->images,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedProduct($request, $product);
        $product->update($this->productAttributes($validated));

        if ($request->hasFile('image_upload')) {
            $this->deleteStoredImage($product->image);
            $product->update(['image' => $this->storeImage($request, 'image_upload')]);
        }

        $this->syncGallery($product, $validated['gallery'] ?? []);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredImage($product->image);

        foreach ($product->images as $image) {
            $this->deleteStoredImage($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:80', Rule::unique('products', 'code')->ignore($product)],
            'number' => ['nullable', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['import', 'export'])],
            'category' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'long_description' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['required', 'boolean'],
            'image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*.id' => [
                'nullable',
                'bail',
                'integer',
                'distinct',
                $product === null
                    ? 'prohibited'
                    : Rule::exists(ProductImage::class, 'id')->where('product_id', $product->getKey()),
            ],
            'gallery.*.name' => ['nullable', 'string', 'max:255'],
            'gallery.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery.*.delete' => ['nullable', 'boolean'],
        ], [
            'gallery.*.id.exists' => 'A gallery item has changed or been removed. Reload the edit page before saving again.',
        ]);

        foreach ($validated['gallery'] ?? [] as $index => $entry) {
            if (isset($entry['image']) && blank($entry['name'] ?? null)) {
                throw ValidationException::withMessages([
                    "gallery.$index.name" => 'Enter a name for each uploaded gallery image.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function productAttributes(array $validated): array
    {
        return collect($validated)->except(['gallery', 'image_upload'])->all();
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $gallery
     */
    private function syncGallery(Product $product, array $gallery): void
    {
        $retainedIds = [];

        foreach ($gallery as $index => $entry) {
            $image = null;
            $imageId = $entry['id'] ?? null;

            if ($imageId !== null) {
                $image = $product->images()->findOrFail($imageId);
            }

            if (($entry['delete'] ?? false) || (blank($entry['name'] ?? null) && ! isset($entry['image']))) {
                if ($image instanceof ProductImage) {
                    $this->deleteStoredImage($image->image_path);
                    $image->delete();
                }

                continue;
            }

            $attributes = [
                'name' => $entry['name'],
                'sort_order' => (int) $index,
            ];

            if (isset($entry['image'])) {
                if ($image instanceof ProductImage) {
                    $this->deleteStoredImage($image->image_path);
                }

                $path = $entry['image']->store('products/gallery', 'public');
                $attributes['image_path'] = 'storage/'.$path;
                $attributes['logo_path'] = 'storage/'.$path;
            }

            $image ??= new ProductImage;
            $image->fill($attributes);
            $product->images()->save($image);
            $retainedIds[] = $image->id;
        }

        $product->images()->whereNotIn('id', $retainedIds ?: [0])->get()->each(function (ProductImage $image): void {
            $this->deleteStoredImage($image->image_path);
            $image->delete();
        });
    }

    private function storeImage(Request $request, string $key): string
    {
        return 'storage/'.$request->file($key)->store('products', 'public');
    }

    private function deleteStoredImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }
}
