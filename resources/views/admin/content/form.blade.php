<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $sectionLabel }} | MMC Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f3ee] text-[#171916]">
    <header class="flex items-center justify-between border-b border-[#dedbd3] bg-white px-6 py-5 sm:px-10">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3"><img src="{{ asset('images/logo_icon.png') }}" alt="" class="h-10 w-10"><span class="text-xs font-medium uppercase tracking-[0.18em]">MMC Admin</span></a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4">Sign out</button></form>
    </header>
    <main class="mx-auto max-w-4xl px-6 py-10 sm:px-10 sm:py-14">
        <a href="{{ route('admin.content.index', $division) }}" class="text-sm text-[#74756e] underline decoration-[#c8b89a] underline-offset-4">← Back to {{ ucfirst($division) }} page</a>
        <div class="mt-6">
            <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#8a795e]">{{ ucfirst($division) }} page</p>
            <h1 class="mt-2 font-serif text-5xl">{{ $sectionLabel }}</h1>
            <p class="mt-3 text-sm leading-6 text-[#74756e]">A blank field leaves the existing website text in place. Your changes appear on the public {{ strtolower($sectionLabel) }} section.</p>
        </div>
        @if ($errors->any())
            <div role="alert" class="mt-6 border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('admin.content.update', [$division, $section]) }}" enctype="multipart/form-data" class="mt-8 space-y-6 border border-[#dedbd3] bg-white p-6 sm:p-8">
            @csrf @method('PUT')
            <div class="space-y-2"><label for="eyebrow" class="text-sm font-medium">Small section label</label><input id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $content->eyebrow) }}" maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm"><p class="text-xs text-[#74756e]">For example: “Who We Are” or “Our Operations”.</p></div>
            <div class="space-y-2"><label for="heading" class="text-sm font-medium">Section heading</label><textarea id="heading" name="heading" rows="2" maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm">{{ old('heading', $content->heading) }}</textarea><p class="text-xs text-[#74756e]">Use plain text; line breaks are preserved on the page.</p></div>
            <div class="space-y-2"><label for="description" class="text-sm font-medium">Main description</label><textarea id="description" name="description" rows="5" maxlength="2000" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm leading-6">{{ old('description', $content->description) }}</textarea></div>
            @if ($section === 'about')
                <div class="space-y-2"><label for="supporting_text" class="text-sm font-medium">Supporting paragraph</label><textarea id="supporting_text" name="supporting_text" rows="5" maxlength="5000" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm leading-6">{{ old('supporting_text', $content->supporting_text) }}</textarea><p class="text-xs text-[#74756e]">Appears as the second paragraph in the About section.</p></div>
            @endif
            @if (in_array($section, ['clients', 'credentials'], true))
                @php($itemRows = old('items', $content->items ?? $defaultItems))
                <div class="space-y-2 border-t border-[#ece9e2] pt-6">
                    <h2 class="font-serif text-3xl">{{ $section === 'clients' ? 'Client cards' : 'Credential cards' }}</h2>
                    <p class="text-xs leading-5 text-[#74756e]">Edit the cards shown below this section. Leave every field blank on a row to remove that card. Two blank rows are included for new items.</p>
                    <div class="mt-4 space-y-4">
                        @for ($index = 0; $index < min(max(count($itemRows) + 2, count($defaultItems) + 2), 20); $index++)
                            @php($item = $itemRows[$index] ?? [])
                            <div class="grid gap-3 border-t border-[#ece9e2] py-4 sm:grid-cols-3">
                                <div class="space-y-2"><label class="text-xs font-medium" for="item-{{ $index }}-label">{{ $section === 'clients' ? 'Client type' : 'Short name' }}</label><input id="item-{{ $index }}-label" name="items[{{ $index }}][label]" value="{{ old("items.$index.label", $item['label'] ?? '') }}" maxlength="100" class="w-full border border-[#d8d5cd] px-3 py-2.5 text-sm"></div>
                                <div class="space-y-2"><label class="text-xs font-medium" for="item-{{ $index }}-name">{{ $section === 'clients' ? 'Client name' : 'Credential name' }}</label><input id="item-{{ $index }}-name" name="items[{{ $index }}][name]" value="{{ old("items.$index.name", $item['name'] ?? '') }}" maxlength="255" class="w-full border border-[#d8d5cd] px-3 py-2.5 text-sm"></div>
                                <div class="space-y-2"><label class="text-xs font-medium" for="item-{{ $index }}-description">{{ $section === 'clients' ? 'Description' : 'Credential details' }}</label><textarea id="item-{{ $index }}-description" name="items[{{ $index }}][description]" rows="2" maxlength="1000" class="w-full border border-[#d8d5cd] px-3 py-2.5 text-sm">{{ old("items.$index.description", $item['description'] ?? '') }}</textarea></div>
                            </div>
                        @endfor
                    </div>
                </div>
            @endif
            @if (in_array($section, ['hero', 'about', 'warehouse'], true))
                @if (in_array($section, ['about', 'warehouse'], true))
                    <div class="space-y-2"><label for="image_alt" class="text-sm font-medium">Image description for accessibility</label><input id="image_alt" name="image_alt" value="{{ old('image_alt', $content->image_alt) }}" maxlength="255" class="w-full border border-[#d8d5cd] px-4 py-3 text-sm"></div>
                @endif
                <div class="space-y-2">
                    <label for="image_upload" class="text-sm font-medium">Supporting image</label>
                    <p class="text-xs text-[#74756e]">Optional. JPG, PNG, or WebP up to 5 MB. Replaces the main image for this section.</p>
                    @if ($content->image_path)<img src="{{ asset($content->image_path) }}" alt="Current supporting image" class="mt-3 h-40 w-64 border border-[#dedbd3] object-cover">@endif
                    <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm file:mr-4 file:border-0 file:bg-[#252923] file:px-4 file:py-2.5 file:text-white">
                    @if ($content->image_path)<label class="mt-3 flex items-center gap-2 text-sm text-red-700"><input type="hidden" name="remove_image" value="0"><input type="checkbox" name="remove_image" value="1" class="accent-red-700">Remove current image</label>@endif
                </div>
            @endif
            <div class="flex flex-wrap items-center gap-4 border-t border-[#ece9e2] pt-6">
                <button type="submit" class="bg-[#252923] px-7 py-3.5 text-sm font-medium text-white transition hover:bg-[#3b4138]">Save section</button>
                <a href="{{ route('admin.content.index', $division) }}" class="text-sm text-[#74756e] underline underline-offset-4">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
