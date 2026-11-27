<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($division) }} page content | MMC Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
        <div class="mt-6">
            <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">Website content</p>
            <h1 class="mt-2 font-serif text-5xl">{{ ucfirst($division) }} page</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-[#74756e]">Edit the text and supporting image for each section. Leave a field blank to keep the current website copy.</p>
        </div>
        @if (session('success'))<p role="status" class="mt-6 border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>@endif
        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            @foreach ($sections as $section)
                <a href="{{ route('admin.content.edit', [$division, $section['key']]) }}" class="border border-[#dedbd3] bg-white p-6 transition hover:border-[#c8b89a]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-[#8a795e]">{{ ucfirst($division) }} division</p>
                            <h2 class="mt-2 font-serif text-3xl">{{ $section['label'] }}</h2>
                            <p class="mt-2 text-sm text-[#74756e]">{{ $section['content']?->heading ?: 'Using current website content' }}</p>
                        </div>
                        <span class="mt-2 text-sm text-[#8a795e]">Edit →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
</body>
</html>
