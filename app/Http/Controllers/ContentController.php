<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentRequest;
use App\Models\Content;
use App\Models\Language;
use Illuminate\Database\Eloquent\Collection;

class ContentController extends Controller
{
    public function index()
    {
        $languages = Language::withCount('contents')->get();

        return view('contents.index', ['languages' => $languages]);
    }

    public function byLanguage($language_id)
    {
        $language = Language::findOrFail($language_id);
        $content = Content::where('language_id', $language_id)->paginate(10);

        return view('contents.by_language', [
            'language' => $language,
            'content' => $content,
        ]);
    }

    public function create()
    {
        $languages = Language::all();
        $arabicBooks = $this->arabicBooks();

        return view('contents.create', [
            'languages' => $languages,
            'arabicBooks' => $arabicBooks,
        ]);
    }

    public function show($id)
    {
        $content = Content::with('language')->findOrFail($id);
        $translations = $this->show_translations($content->id);

        return view('contents.show', [
            'content' => $content,
            'translations' => $translations,
        ]);
    }

    public function show_translations($content_id)
    {
        $content = Content::findOrFail($content_id);
        $parentId = $content->translated_id ?? $content->id;

        return Content::with('language')
            ->where(function ($query) use ($parentId): void {
                $query->where('id', $parentId)
                    ->orWhere('translated_id', $parentId);
            })
            ->where('id', '!=', $content->id)
            ->get();
    }

    public function edit($id)
    {
        $content = Content::with('language')->findOrFail($id);
        $languages = Language::all();
        $translations = $this->show_translations($content->id);
        $arabicBooks = $this->arabicBooks($content->id);

        return view('contents.edit', [
            'content' => $content,
            'languages' => $languages,
            'translations' => $translations,
            'arabicBooks' => $arabicBooks,
        ]);
    }

    public function update(ContentRequest $request, $id)
    {
        $content = Content::findOrFail($id);
        $isArabic = $request->isArabicLanguage();

        $content->update([
            ...$request->validated(),
            'name_ar' => $isArabic ? null : $request->validated('name_ar'),
            'description_ar' => $isArabic ? null : $request->validated('description_ar'),
            'translated_id' => $isArabic ? null : $request->validated('translated_id'),
        ]);

        return redirect()->route('contents.show', $content->id)->with('success', 'Content updated successfully');
    }

    public function store(ContentRequest $request)
    {
        $isArabic = $request->isArabicLanguage();

        Content::create([
            ...$request->validated(),
            'name_ar' => $isArabic ? null : $request->validated('name_ar'),
            'description_ar' => $isArabic ? null : $request->validated('description_ar'),
            'translated_id' => $isArabic ? null : $request->validated('translated_id'),
        ]);

        return redirect()->route('contents.index')->with('success', 'Content created successfully');
    }

    /**
     * Get the list of Arabic books available as translation parents.
     *
     * @return Collection<int, Content>
     */
    private function arabicBooks(?int $excludeId = null): Collection
    {
        return Content::query()
            ->whereNull('translated_id')
            ->whereHas('language', function ($query): void {
                $query->whereRaw('LOWER(name) = ?', ['arabic']);
            })
            ->when($excludeId !== null, function ($query) use ($excludeId): void {
                $query->where('id', '!=', $excludeId);
            })
            ->orderBy('name')
            ->get();
    }

    public function destroy($id)
    {
        $content = Content::findOrFail($id);
        $content->delete();

        return redirect()->route('contents.index')->with('success', 'Content deleted successfully');
    }
}
