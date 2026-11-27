<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage products | MMC Admin</title>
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
    <main class="mx-auto max-w-6xl px-6 py-12 sm:px-10 sm:py-16">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4">← Admin home</a>
        <div class="mt-6 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">{{ $type ? ucfirst($type).' division' : 'Import & export' }}</p>
                <h1 class="mt-2 font-serif text-5xl">Products</h1>
                <p class="mt-2 text-sm text-[#74756e]">Update catalog cards, detail pages, and product gallery images.</p>
            </div>
            <a href="{{ route('admin.products.create', $type ? ['type' => $type] : []) }}" class="inline-flex items-center justify-center bg-[#252923] px-5 py-3 text-sm text-white transition hover:bg-[#3b4138]">Add product</a>
        </div>

        @if (session('success'))
            <p role="status" class="mt-6 border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>
        @endif

        <nav class="mt-8 flex gap-3 text-sm">
            <a href="{{ route('admin.products.index') }}" class="border px-4 py-2 {{ $type === null ? 'border-[#252923] bg-[#252923] text-white' : 'border-[#d8d5cd] bg-white' }}">All</a>
            <a href="{{ route('admin.products.index', ['type' => 'import']) }}" class="border px-4 py-2 {{ $type === 'import' ? 'border-[#252923] bg-[#252923] text-white' : 'border-[#d8d5cd] bg-white' }}">Import</a>
            <a href="{{ route('admin.products.index', ['type' => 'export']) }}" class="border px-4 py-2 {{ $type === 'export' ? 'border-[#252923] bg-[#252923] text-white' : 'border-[#d8d5cd] bg-white' }}">Export</a>
        </nav>

        <div class="mt-5 overflow-hidden border border-[#dedbd3] bg-white">
            @forelse ($products as $product)
                <article class="flex flex-col gap-4 border-b border-[#ece9e2] p-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-20 shrink-0 items-center justify-center overflow-hidden bg-[#f1efe9] text-2xl text-[#8a795e]">
                            @if ($product->image)
                                <img src="{{ str_starts_with($product->image, 'storage/') ? asset($product->image) : asset('images/'.$product->image) }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ $product->icon }}
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.16em] text-[#8a795e]">{{ ucfirst($product->type) }} · {{ $product->code }}</p>
                            <h2 class="mt-1 font-serif text-2xl">{{ $product->name }}</h2>
                            <p class="mt-1 text-xs text-[#74756e]">{{ $product->category ?: 'Uncategorized' }} · {{ $product->images_count }} gallery items · {{ $product->is_published ? 'Published' : 'Hidden' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 sm:justify-end">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-sm underline decoration-[#c8b89a] underline-offset-4">Edit details</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm text-red-700 underline underline-offset-4">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="p-10 text-center text-sm text-[#74756e]">No products yet. Add a product to start the catalog.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </main>
</body>
</html>
