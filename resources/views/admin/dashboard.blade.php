<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Metro Mobilia Corporation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f3ee] text-[#171916]">
    <header class="flex items-center justify-between border-b border-[#dedbd3] bg-white px-6 py-5 sm:px-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo_icon.png') }}" alt="" class="h-10 w-10 object-contain">
            <span class="text-xs font-medium uppercase tracking-[0.18em]">MMC Admin</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4 hover:text-[#252923]">Sign out</button>
        </form>
    </header>
    <main class="mx-auto max-w-5xl px-6 py-16 sm:px-10 sm:py-24">
        <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">Administration</p>
        <h1 class="mt-3 font-serif text-5xl font-normal">Welcome, {{ auth()->user()->name }}</h1>
        <p class="mt-4 max-w-xl text-sm leading-7 text-[#74756e]">Manage the product information shown in the import and export catalogs, including descriptions and product gallery images.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2">
            <a href="{{ route('admin.products.index', ['type' => 'import']) }}" class="group border border-[#dedbd3] bg-white p-7 transition hover:border-[#c8b89a]">
                <p class="text-xs uppercase tracking-[0.18em] text-[#8a795e]">Import division</p>
                <h2 class="mt-3 font-serif text-3xl">Import products</h2>
                <p class="mt-2 text-sm text-[#74756e]">Edit products and their details, or add a new one.</p>
                <span class="mt-6 inline-block text-sm underline decoration-[#c8b89a] underline-offset-4">Manage import products →</span>
            </a>
            <a href="{{ route('admin.products.index', ['type' => 'export']) }}" class="group border border-[#dedbd3] bg-white p-7 transition hover:border-[#c8b89a]">
                <p class="text-xs uppercase tracking-[0.18em] text-[#8a795e]">Export division</p>
                <h2 class="mt-3 font-serif text-3xl">Export products</h2>
                <p class="mt-2 text-sm text-[#74756e]">Edit products and their details, or add a new one.</p>
                <span class="mt-6 inline-block text-sm underline decoration-[#c8b89a] underline-offset-4">Manage export products →</span>
            </a>
        </div>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <a href="{{ route('admin.content.index', 'import') }}" class="border border-[#dedbd3] bg-white p-7 transition hover:border-[#c8b89a]">
                <p class="text-xs uppercase tracking-[0.18em] text-[#8a795e]">Import division</p>
                <h2 class="mt-3 font-serif text-3xl">Import page content</h2>
                <p class="mt-2 text-sm text-[#74756e]">Update section headings, descriptions, and supporting images.</p>
                <span class="mt-6 inline-block text-sm underline decoration-[#c8b89a] underline-offset-4">Edit Import page →</span>
            </a>
            <a href="{{ route('admin.content.index', 'export') }}" class="border border-[#dedbd3] bg-white p-7 transition hover:border-[#c8b89a]">
                <p class="text-xs uppercase tracking-[0.18em] text-[#8a795e]">Export division</p>
                <h2 class="mt-3 font-serif text-3xl">Export page content</h2>
                <p class="mt-2 text-sm text-[#74756e]">Update section headings, descriptions, and supporting images.</p>
                <span class="mt-6 inline-block text-sm underline decoration-[#c8b89a] underline-offset-4">Edit Export page →</span>
            </a>
        </div>
        <a href="{{ route('home') }}" class="mt-10 inline-flex border border-[#c8b89a] px-5 py-3 text-sm transition hover:bg-white">View the website</a>
    </main>
</body>
</html>
