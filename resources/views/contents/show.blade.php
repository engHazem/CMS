<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $content->name }} — Content Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @php
        $isArabic = strtolower((string) $content->language?->name) === 'arabic';
        $hasArabicContent = !$isArabic && ($content->name_ar || $content->description_ar);
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-12">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('contents.index') }}"
                class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                &larr; Back to list
            </a>

            <div class="flex items-center gap-2">
                @if ($hasArabicContent)
                    <button type="button" id="toggle-arabic-btn" dir="rtl"
                        class="cursor-pointer inline-flex items-center rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-xs transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none">
                        عرض المحتوى باللغة العربية
                    </button>
                @endif

                <a
                    href="{{ route('contents.edit', $content->id) }}"
                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 shadow-2xs transition hover:bg-slate-50"
                >
                    Edit
                </a>

                <form action="{{ route('contents.destroy', $content->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100 focus:ring-2 focus:ring-red-500/30 focus:outline-none">
                        Delete Content
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div id="content-header" class="border-b border-slate-200 px-6 py-6 sm:px-8" @if ($isArabic) dir="rtl"
            @endif>
                <div class="flex flex-wrap items-center gap-2" dir="ltr">
                    <span
                        class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                        #{{ $content->id }}
                    </span>
                    @if ($content->language)
                        <span id="language-badge"
                            class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                            {{ $content->language->name }}
                        </span>
                    @endif
                </div>

                <h1 id="content-name" class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">
                    {{ $content->name }}@if ($content->language) ({{ $isArabic ? ($content->language->name_ar ?: $content->language->name) : $content->language->name }})@endif
                </h1>
            </div>

            <div id="content-body" class="space-y-6 px-6 py-6 sm:px-8" @if ($isArabic) dir="rtl" @endif>
                <div>
                    <h2 id="description-label" class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        {{ $isArabic ? 'الوصف' : 'Description' }}
                    </h2>
                    <p id="content-description" class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                        {{ $content->description }}
                    </p>
                </div>
            </div>

            <dl
                class="grid grid-cols-1 gap-4 border-t border-slate-200 bg-slate-50/60 px-6 py-5 text-sm sm:grid-cols-3 sm:px-8">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Language</dt>
                    <dd id="language-meta" class="mt-1 font-medium text-slate-800">{{ $content->language?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Created</dt>
                    <dd class="mt-1 text-slate-700">{{ $content->created_at?->format('M j, Y · g:i A') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Last Updated</dt>
                    <dd class="mt-1 text-slate-700">{{ $content->updated_at?->format('M j, Y · g:i A') ?? '—' }}</dd>
                </div>
            </dl>
        </article>

        <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-200 px-6 py-4 sm:px-8">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Translations</h2>
            </div>

            <div class="divide-y divide-slate-200">
                @forelse ($translations as $translation)
                    <a
                        href="{{ route('contents.show', $translation->id) }}"
                        class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-indigo-50/40 sm:px-8"
                    >
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="truncate text-sm font-medium text-slate-900">
                                    {{ $translation->name }}
                                </span>
                                @if ($translation->language)
                                    <span class="inline-flex shrink-0 items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                                        {{ $translation->language->name }}
                                    </span>
                                @endif
                            </div>
                            @if ($translation->description)
                                <p class="mt-1 truncate text-xs text-slate-500">
                                    {{ $translation->description }}
                                </p>
                            @endif
                        </div>
                        <span class="shrink-0 text-xs font-medium text-indigo-600">View &rarr;</span>
                    </a>
                @empty
                    <p class="px-6 py-6 text-sm text-slate-500 sm:px-8">
                        No other translations available.
                    </p>
                @endforelse
            </div>
        </section>
    </div>

    @if ($hasArabicContent)
        <script>
            (() => {
                const btn = document.getElementById('toggle-arabic-btn');
                const header = document.getElementById('content-header');
                const body = document.getElementById('content-body');
                const nameEl = document.getElementById('content-name');
                const descLabelEl = document.getElementById('description-label');
                const descEl = document.getElementById('content-description');
                const langBadgeEl = document.getElementById('language-badge');
                const langMetaEl = document.getElementById('language-meta');

                const original = {
                    name: @js($content->name),
                    description: @js($content->description),
                    language: @js($content->language?->name),
                };

                const arabic = {
                    name: @js($content->name_ar ?: $content->name),
                    description: @js($content->description_ar ?: $content->description),
                    language: @js($content->language?->name_ar ?: $content->language?->name),
                };

                let showingArabic = false;

                btn.addEventListener('click', () => {
                    showingArabic = !showingArabic;

                    if (showingArabic) {
                        header.setAttribute('dir', 'rtl');
                        body.setAttribute('dir', 'rtl');
                        nameEl.textContent = arabic.language ? `${arabic.name} (${arabic.language})` : arabic.name;
                        descLabelEl.textContent = 'الوصف';
                        descEl.textContent = arabic.description;
                        if (langBadgeEl) langBadgeEl.textContent = arabic.language ?? '—';
                        if (langMetaEl) langMetaEl.textContent = arabic.language ?? '—';
                        btn.setAttribute('dir', 'rtl');
                        btn.textContent = original.language
                            ? `عرض المحتوى باللغة الأصلية (${original.language})`
                            : 'عرض المحتوى باللغة الأصلية';
                    } else {
                        header.removeAttribute('dir');
                        body.removeAttribute('dir');
                        nameEl.textContent = original.language ? `${original.name} (${original.language})` : original.name;
                        descLabelEl.textContent = 'Description';
                        descEl.textContent = original.description;
                        if (langBadgeEl) langBadgeEl.textContent = original.language ?? '—';
                        if (langMetaEl) langMetaEl.textContent = original.language ?? '—';
                        btn.setAttribute('dir', 'rtl');
                        btn.textContent = 'عرض المحتوى باللغة العربية';
                    }
                });
            })();
        </script>
    @endif
</body>

</html>