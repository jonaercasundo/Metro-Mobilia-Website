<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->exists ? 'Edit '.$product->name : 'Add product' }} | MMC Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f3ee] text-[#171916]">
    <header class="flex items-center justify-between border-b border-[#dedbd3] bg-white px-6 py-5 sm:px-10">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3"><img src="{{ asset('images/logo_icon.png') }}" alt="" class="h-10 w-10"><span class="text-xs font-medium uppercase tracking-[0.18em]">MMC Admin</span></a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4">Sign out</button></form>
    </header>
    <main class="mx-auto max-w-5xl px-6 py-10 sm:px-10 sm:py-14">
        <a href="{{ route('admin.products.index', ['type' => $product->type]) }}" class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4">← Back to {{ ucfirst($product->type) }} products</a>
        <div class="mt-6">
            <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">{{ $product->exists ? 'Edit catalog entry' : 'New catalog entry' }}</p>
            <h1 class="mt-2 font-serif text-5xl">{{ $product->exists ? $product->name : 'Add a product' }}</h1>
            <p class="mt-3 text-sm text-[#74756e]">These details appear in the division catalog and on the product detail page.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-6 border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <p class="font-medium">Please fix these fields:</p>
                <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @if (session('success'))<p role="status" class="mt-6 border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif

        <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <section class="border border-[#dedbd3] bg-white p-6 sm:p-8">
                <h2 class="font-serif text-3xl">Product details</h2>
                <p class="mt-1 text-sm text-[#74756e]">Organize each entry under the correct Import or Export catalog.</p>
                <div class="mt-7 grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2"><label for="name" class="text-sm font-medium">Product name *</label><input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20"></div>
                    <div class="space-y-2"><label for="code" class="text-sm font-medium">Product code *</label><input id="code" name="code" value="{{ old('code', $product->code) }}" required maxlength="80" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20"><p class="text-xs text-[#74756e]">Used in the product page address. Keep it unique.</p></div>
                    <div class="space-y-2"><label for="type" class="text-sm font-medium">Division *</label><select id="type" name="type" required class="w-full border border-[#d8d5cd] bg-white px-4 py-3 text-sm"><option value="import" @selected(old('type', $product->type) === 'import')>Import</option><option value="export" @selected(old('type', $product->type) === 'export')>Export</option></select></div>
                    <div class="space-y-2"><label for="category" class="text-sm font-medium">Category</label><input id="category" name="category" value="{{ old('category', $product->category) }}" maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20"></div>
                    <div class="space-y-2"><label for="number" class="text-sm font-medium">Display number</label><input id="number" name="number" value="{{ old('number', $product->number) }}" maxlength="20" placeholder="01" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20"></div>
                    <div class="space-y-2"><label for="icon" class="text-sm font-medium">Fallback icon</label><input id="icon" name="icon" value="{{ old('icon', $product->icon) }}" maxlength="30" placeholder="Optional symbol or emoji" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20"></div>
                    <div class="space-y-2"><label for="sort_order" class="text-sm font-medium">Display order *</label><input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" required class="w-full border border-[#d8d5cd] px-4 py-3 text-sm"></div>
                    <div class="space-y-2 sm:col-span-2"><label for="description" class="text-sm font-medium">Short description</label><textarea id="description" name="description" rows="3" maxlength="1000" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20">{{ old('description', $product->description) }}</textarea><p class="text-xs text-[#74756e]">Shown on the catalog card and used as the search description.</p></div>
                    <div class="space-y-2 sm:col-span-2"><label for="long_description" class="text-sm font-medium">Full product details</label><textarea id="long_description" name="long_description" rows="7" maxlength="10000" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm leading-6 outline-none focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20">{{ old('long_description', $product->long_description) }}</textarea><p class="text-xs text-[#74756e]">Shown on the product detail page.</p></div>
                </div>
                <label class="mt-6 flex items-center gap-3 text-sm"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published) == 1) class="h-4 w-4 accent-[#252923]">Show this product on the public website</label>
            </section>

            <section class="border border-[#dedbd3] bg-white p-6 sm:p-8">
                <h2 class="font-serif text-3xl">Main product photo</h2>
                <p class="mt-1 text-sm text-[#74756e]">Used as the catalog card photo and the first detail page gallery image. JPG, PNG, or WebP up to 5 MB.</p>
                @if ($product->image)
                    <img src="{{ str_starts_with($product->image, 'storage/') ? asset($product->image) : asset('images/'.$product->image) }}" alt="Current product photo" class="mt-5 h-40 w-56 border border-[#dedbd3] object-cover">
                @endif
                <label for="image_upload" class="mt-5 block text-sm font-medium">{{ $product->image ? 'Replace product photo' : 'Upload product photo' }}</label>
                <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm file:mr-4 file:border-0 file:bg-[#252923] file:px-4 file:py-2.5 file:text-white">
            </section>

            <section class="border border-[#dedbd3] bg-white p-6 sm:p-8">
                <h2 class="font-serif text-3xl">Product gallery</h2>
                <p class="mt-1 text-sm text-[#74756e]">Add the product variants or supporting photos shown in the detail page gallery. Upload up to 30 items at 5 MB each.</p>
                @php($gallerySlots = min(max($gallery->count() + 3, 3), 30))
                <div class="mt-6 space-y-4">
                    @for ($index = 0; $index < $gallerySlots; $index++)
                        @php($item = $gallery->get($index))
                        <div class="grid gap-4 border-t border-[#ece9e2] py-5 sm:grid-cols-[1fr_1.2fr]">
                            <div class="space-y-2">
                                <label for="gallery-{{ $index }}-name" class="text-sm font-medium">Gallery item {{ $index + 1 }} name</label>
                                <input id="gallery-{{ $index }}-name" name="gallery[{{ $index }}][name]" value="{{ old("gallery.$index.name", $item?->name) }}" maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm">
                                @if ($item)<input type="hidden" name="gallery[{{ $index }}][id]" value="{{ $item->id }}">@endif
                                @if ($item && $item->image_path)
                                    <img src="{{ str_starts_with($item->image_path, 'storage/') ? asset($item->image_path) : asset('images/'.$item->image_path) }}" alt="{{ $item->name }}" class="mt-3 h-24 w-32 border border-[#dedbd3] object-cover">
                                @endif
                            </div>
                            <div class="space-y-3">
                                <label for="gallery-{{ $index }}-image" class="block text-sm font-medium">{{ $item?->image_path ? 'Replace photo' : 'Upload photo' }}</label>
                                <input id="gallery-{{ $index }}-image" name="gallery[{{ $index }}][image]" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-3 file:border-0 file:bg-[#f1efe9] file:px-3 file:py-2 file:text-[#252923]">
                                @if ($item)
                                    <label class="flex items-center gap-2 text-sm text-red-700"><input type="checkbox" name="gallery[{{ $index }}][delete]" value="1" class="accent-red-700">Remove this gallery item</label>
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </section>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" class="bg-[#252923] px-7 py-3.5 text-sm font-medium text-white transition hover:bg-[#3b4138]">{{ $product->exists ? 'Save product' : 'Create product' }}</button>
                <a href="{{ route('admin.products.index', ['type' => $product->type]) }}" class="text-sm text-[#74756e] underline underline-offset-4">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
