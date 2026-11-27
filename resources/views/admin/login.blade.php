<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin sign in | Metro Mobilia Corporation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f3ee] text-[#171916]">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-[#20231f] lg:block">
            <img src="{{ asset('images/warehouse_02.jpg') }}" alt="Metro Mobilia warehouse" class="absolute inset-0 h-full w-full object-cover opacity-45">
            <div class="absolute inset-0 bg-gradient-to-t from-[#151714]/95 via-[#151714]/35 to-[#151714]/15"></div>
            <div class="relative flex h-full min-h-screen flex-col justify-between p-14 text-white xl:p-20">
                <a href="{{ route('home') }}" class="flex items-center gap-4" aria-label="Metro Mobilia home">
                    <img src="{{ asset('images/logo_icon.png') }}" alt="" class="h-12 w-12 object-contain">
                    <span class="text-xs font-medium uppercase tracking-[0.24em] text-white/85">Metro Mobilia Corporation</span>
                </a>
                <div class="max-w-lg pb-8">
                    <p class="mb-5 text-xs uppercase tracking-[0.28em] text-[#d2c2a5]">Administration</p>
                    <h1 class="font-serif text-6xl font-light leading-[0.98] xl:text-7xl">A trusted partner<br>in every detail.</h1>
                    <p class="mt-6 max-w-sm text-sm leading-7 text-white/70">Manage your Metro Mobilia website from one secure place.</p>
                </div>
                <p class="text-xs tracking-wide text-white/50">Quality supply. Trusted nationwide.</p>
            </div>
        </section>
        <section class="flex min-h-screen items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-14 inline-flex items-center gap-3 lg:hidden">
                    <img src="{{ asset('images/logo_icon.png') }}" alt="" class="h-10 w-10 object-contain">
                    <span class="text-xs font-medium uppercase tracking-[0.18em]">Metro Mobilia Corporation</span>
                </a>
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">Admin portal</p>
                <h2 class="mt-3 font-serif text-5xl font-normal tracking-tight">Welcome back</h2>
                <p class="mt-3 text-sm leading-6 text-[#74756e]">Sign in with your administrator account to continue.</p>
                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-10 space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label for="username" class="block text-sm font-medium">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus class="w-full rounded-sm border border-[#d8d5cd] bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20">
                    </div>
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-sm border border-[#d8d5cd] bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#8a795e] focus:ring-2 focus:ring-[#8a795e]/20">
                    </div>
                    @if ($errors->any())
                        <p role="alert" class="text-sm text-red-700">{{ $errors->first() }}</p>
                    @endif
                    <button type="submit" class="flex w-full items-center justify-center bg-[#252923] px-5 py-4 text-sm font-medium text-white transition hover:bg-[#3b4138] focus:outline-none focus:ring-2 focus:ring-[#8a795e] focus:ring-offset-2">Sign in to admin</button>
                </form>
                <a href="{{ route('home') }}" class="mt-8 inline-block text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4 hover:text-[#252923]">Return to website</a>
            </div>
        </section>
    </main>
</body>
</html>
