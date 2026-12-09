<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit {{ $content->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="mx-auto max-w-2xl px-4 py-12">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Edit Content</h1>
                <p class="mt-1 text-sm text-slate-500">Update this content item in English and Arabic.</p>
            </div>
            <a href="{{ route('contents.show', $content->id) }}"
               class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                &larr; Back to details
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <form action="{{ route('contents.update', $content->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div id="name-field">
                        <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $content->name) }}"
                            placeholder="Enter name"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="name-ar-field">
                        <label for="name_ar" class="block text-sm font-medium text-slate-700">Name (Arabic)</label>
                        <input
                            type="text"
                            id="name_ar"
                            name="name_ar"
                            dir="rtl"
                            value="{{ old('name_ar', $content->name_ar) }}"
                            placeholder="أدخل الاسم"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                        >
                        @error('name_ar')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Enter description"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                    >{{ old('description', $content->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="description-ar-field">
                    <label for="description_ar" class="block text-sm font-medium text-slate-700">Description (Arabic)</label>
                    <textarea
                        id="description_ar"
                        name="description_ar"
                        dir="rtl"
                        rows="3"
                        placeholder="أدخل الوصف"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                    >{{ old('description_ar', $content->description_ar) }}</textarea>
                    @error('description_ar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset>
                    <legend class="block text-sm font-medium text-slate-700">Language</legend>
                    <div class="mt-2 flex flex-wrap gap-3">
                        @forelse ($languages as $language)
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50/40 has-checked:border-indigo-600 has-checked:bg-indigo-50 has-checked:text-indigo-700">
                                <input
                                    type="radio"
                                    name="language_id"
                                    value="{{ $language->id }}"
                                    data-is-arabic="{{ strtolower((string) $language->name) === 'arabic' ? 'true' : 'false' }}"
                                    @checked(old('language_id', $content->language_id) == $language->id)
                                    class="size-4 border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                >
                                <span>{{ $language->name }}</span>
                            </label>
                        @empty
                            <p class="text-sm text-slate-500">No languages available yet.</p>
                        @endforelse
                    </div>
                    @error('language_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div id="arabic-book-field">
                    <label for="translated_id" class="block text-sm font-medium text-slate-700">Original Arabic Book</label>
                    <select
                        id="translated_id"
                        name="translated_id"
                        dir="rtl"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                    >
                        <option value="">-- Select an Arabic book --</option>
                        @foreach ($arabicBooks as $book)
                            <option value="{{ $book->id }}" @selected(old('translated_id', $content->translated_id) == $book->id)>
                                {{ $book->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($arabicBooks->isEmpty())
                        <p class="mt-1 text-xs text-slate-500">No Arabic books available yet. Create an Arabic book first.</p>
                    @endif
                    @error('translated_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('contents.show', $content->id) }}"
                       class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white shadow-xs transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                    >
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const radios = document.querySelectorAll('input[name="language_id"]');
            const nameField = document.getElementById('name-field');
            const nameArField = document.getElementById('name-ar-field');
            const nameArInput = document.getElementById('name_ar');
            const descriptionArField = document.getElementById('description-ar-field');
            const descriptionArInput = document.getElementById('description_ar');
            const arabicBookField = document.getElementById('arabic-book-field');
            const translatedSelect = document.getElementById('translated_id');

            const syncArabicFields = () => {
                const selected = document.querySelector('input[name="language_id"]:checked');
                const isArabic = Boolean(selected && selected.dataset.isArabic === 'true');

                nameField.classList.toggle('sm:col-span-2', isArabic);
                nameArField.classList.toggle('hidden', isArabic);
                nameArInput.disabled = isArabic;
                descriptionArField.classList.toggle('hidden', isArabic);
                descriptionArInput.disabled = isArabic;
                arabicBookField.classList.toggle('hidden', isArabic);
                translatedSelect.disabled = isArabic;
            };

            radios.forEach((radio) => radio.addEventListener('change', syncArabicFields));
            syncArabicFields();
        })();
    </script>
</body>
</html>
