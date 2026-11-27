<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    private const SECTIONS = [
        'hero' => 'Hero',
        'about' => 'About',
        'products' => 'Products introduction',
        'warehouse' => 'Warehouse / showroom',
        'credentials' => 'Credentials',
        'clients' => 'Clients',
        'contact' => 'Contact',
    ];

    public function index(string $division): View
    {
        $this->validateDivision($division);

        $savedSections = PageSection::query()->where('division', $division)->get()->keyBy('section');

        return view('admin.content.index', [
            'division' => $division,
            'sections' => collect(self::SECTIONS)->map(fn (string $label, string $key): array => [
                'key' => $key,
                'label' => $label,
                'content' => $savedSections->get($key),
            ]),
        ]);
    }

    public function edit(string $division, string $section): View
    {
        $this->validateSection($division, $section);

        return view('admin.content.form', [
            'division' => $division,
            'section' => $section,
            'sectionLabel' => self::SECTIONS[$section],
            'content' => PageSection::firstOrNew(['division' => $division, 'section' => $section]),
            'defaultItems' => $this->defaultItems($section),
        ]);
    }

    public function update(Request $request, string $division, string $section): RedirectResponse
    {
        $this->validateSection($division, $section);
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'heading' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'supporting_text' => ['nullable', 'string', 'max:5000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'items' => ['nullable', 'array', 'max:20'],
            'items.*.label' => ['nullable', 'string', 'max:100'],
            'items.*.name' => ['nullable', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        if (in_array($section, ['clients', 'credentials'], true)) {
            foreach ($validated['items'] ?? [] as $index => $item) {
                $hasAnyValue = filled($item['label'] ?? null) || filled($item['name'] ?? null) || filled($item['description'] ?? null);

                if ($hasAnyValue && (blank($item['label'] ?? null) || blank($item['name'] ?? null))) {
                    throw ValidationException::withMessages([
                        "items.$index.name" => 'Each card needs both a short label and a name.',
                    ]);
                }
            }
        }

        $content = PageSection::firstOrNew(['division' => $division, 'section' => $section]);
        $attributes = collect($validated)->except(['image_upload', 'remove_image'])->all();

        if (in_array($section, ['clients', 'credentials'], true)) {
            $attributes['items'] = collect($validated['items'] ?? [])
                ->filter(fn (array $item): bool => filled($item['label'] ?? null) || filled($item['name'] ?? null) || filled($item['description'] ?? null))
                ->values()
                ->all();

            if ($attributes['items'] === []) {
                $attributes['items'] = null;
            }
        }

        $content->fill($attributes);

        if ($request->boolean('remove_image')) {
            $this->deleteStoredImage($content->image_path);
            $content->image_path = null;
        }

        if ($request->hasFile('image_upload')) {
            $this->deleteStoredImage($content->image_path);
            $content->image_path = 'storage/'.$request->file('image_upload')->store('page-content', 'public');
        }

        $content->save();

        return redirect()->route('admin.content.index', $division)->with('success', 'Page section saved.');
    }

    private function validateDivision(string $division): void
    {
        abort_unless(in_array($division, ['import', 'export'], true), 404);
    }

    private function validateSection(string $division, string $section): void
    {
        $this->validateDivision($division);
        abort_unless(array_key_exists($section, self::SECTIONS), 404);
    }

    /**
     * @return array<int, array{label: string, name: string, description: string}>
     */
    private function defaultItems(string $section): array
    {
        if ($section === 'credentials') {
            return [
                ['label' => 'SEC', 'name' => 'Securities & Exchange Commission', 'description' => 'Registered Corporation'],
                ['label' => 'BIR', 'name' => 'Bureau of Internal Revenue', 'description' => 'Tax Compliant · Tax Clearance Certified'],
                ['label' => 'FDA', 'name' => 'Food & Drug Administration', 'description' => 'LTO – Medical Devices & Cosmetics'],
                ['label' => 'NTC', 'name' => 'National Telecommunications Commission', 'description' => 'GEC License – Laptops & Tablets'],
                ['label' => 'PhilGEPS', 'name' => "Philippine Gov't Electronic Procurement", 'description' => 'Platinum Member'],
                ['label' => 'BOC', 'name' => 'Bureau of Customs', 'description' => 'Authority to Import'],
                ['label' => 'IPO', 'name' => 'Intellectual Property Office', 'description' => 'Trademark Registered'],
                ['label' => 'Mayor', 'name' => 'City of Muntinlupa', 'description' => "Business Permit & Mayor's Permit 2026"],
            ];
        }

        if ($section === 'clients') {
            return [
                ['label' => 'Government', 'name' => 'Government Agencies', 'description' => 'Supporting national and local government procurement requirements through reliable sourcing, documentation, and coordinated delivery.'],
                ['label' => 'Education', 'name' => 'Public Schools', 'description' => 'Furniture, IT equipment, and educational materials supporting schools and large-scale government education programs nationwide.'],
                ['label' => 'Institution', 'name' => 'Private Institutions', 'description' => 'Procurement and sourcing solutions for private organizations, educational institutions, and operational requirements.'],
                ['label' => 'Education', 'name' => 'School Systems', 'description' => 'Large-scale educational supply programs covering classroom furniture, equipment, technology, and related requirements.'],
                ['label' => 'Government', 'name' => 'LGUs', 'description' => 'Procurement support for local government units, community programs, and public-sector requirements.'],
                ['label' => 'Corporate', 'name' => 'Corporate Clients', 'description' => 'Specialized sourcing, supply, and fulfillment solutions tailored to corporate procurement requirements.'],
            ];
        }

        return [];
    }

    private function deleteStoredImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }
}
