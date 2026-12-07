<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $language->name }} — Content</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @php
        $isArabic = strtolower((string) $language->name) === 'arabic';
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-12">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('contents.index') }}"
                   class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                    &larr; Back to Languages
                </a>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">
                    {{ $language->name }}@if ($language->name_ar) <span class="text-slate-400">·</span> <span dir="rtl">{{ $language->name_ar }}</span>@endif
                </h1>
            </div>

            <a href="{{ route('contents.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none">
                + Create Content
            </a>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">Content</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($content as $item)
                            <tr
                                onclick="window.location='{{ route('contents.show', $item->id) }}'"
                                class="group cursor-pointer transition hover:bg-indigo-50/40"
                            >
                                <td class="px-6 py-4 font-medium text-slate-800" @if ($isArabic) dir="rtl" @endif>
                                    <a href="{{ route('contents.show', $item->id) }}" class="transition group-hover:text-indigo-600 hover:underline">
                                        {{ $item->name }}
                                    </a>
                                </td>
                                <td class="max-w-md truncate px-6 py-4 text-slate-600" @if ($isArabic) dir="rtl" @endif>
                                    {{ $item->description }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right" onclick="event.stopPropagation()">
                                    <form action="{{ route('contents.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100 focus:ring-2 focus:ring-red-500/30 focus:outline-none"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm text-slate-500">
                                    No content items found for {{ $language->name }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($content->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $content->links() }}
                </div>
            @endif
        </section>
    </div>
</body>
</html>
