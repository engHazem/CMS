<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Content Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="mx-auto max-w-5xl px-4 py-12">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Content Management System</h1>
                <p class="mt-1 text-sm text-slate-500">Select a language to browse its content.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('languages.create') }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-2xs transition hover:bg-slate-50">
                    + Add Language
                </a>
                <a href="{{ route('contents.create') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none">
                    + Create Content
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-500">Languages</h2>

            @if ($languages->isEmpty())
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-xs">
                    No languages added yet.
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($languages as $language)
                        <div
                            onclick="window.location='{{ route('languages.contents', $language->id) }}'"
                            class="group flex cursor-pointer flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-indigo-300 hover:shadow-sm"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <a href="{{ route('languages.contents', $language->id) }}"
                                       class="text-lg font-semibold text-slate-900 transition group-hover:text-indigo-600">
                                        {{ $language->name }} - {{ $language->name_ar }}
                                    </a>
                                    <span class="inline-flex shrink-0 items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                                        {{ $language->contents_count }}
                                    </span>
                                </div>
                                @if ($language->name_ar)
                                    <p class="mt-1 text-sm text-slate-500" dir="rtl">{{ $language->name_ar }}</p>
                                @endif
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <span class="text-xs font-medium text-indigo-600 transition group-hover:translate-x-0.5">
                                    Browse content &rarr;
                                </span>

                                <form
                                    action="{{ route('languages.destroy', $language->id) }}"
                                    method="POST"
                                    onclick="event.stopPropagation()"
                                >
                                    @csrf
                                    <button
                                        type="submit"
                                        class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 transition hover:bg-red-100 focus:ring-2 focus:ring-red-500/30 focus:outline-none"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</body>
</html>
