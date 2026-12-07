<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentRequest;
use App\Models\Content;
use App\Models\Language;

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
        return view('contents.create', ['languages' => $languages]);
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

        return view('contents.edit', [
            'content' => $content,
            'languages' => $languages,
            'translations' => $translations,
        ]);
    }

    public function update(ContentRequest $request, $id)
    {
        $content = Content::findOrFail($id);
        $languageName = Language::whereKey($request->language_id)->value('name');

        if (strtolower((string) $languageName) === 'arabic') {
            $content->update([
                ...$request->validated(),
                'translated_id' => null,
            ]);
        } else {
            $translatedId = $this->findArabicParentId($request->name_ar, $content->id);

            if (! $translatedId) {
                return back()
                    ->withErrors(['name_ar' => 'No Arabic version exists with this Arabic name. Please create the Arabic version first.'])
                    ->withInput();
            }

            $content->update([
                ...$request->validated(),
                'translated_id' => $translatedId,
            ]);
        }

        return redirect()->route('contents.show', $content->id)->with('success', 'Content updated successfully');
    }

    public function store(ContentRequest $request)
    {
        $languageName = Language::whereKey($request->language_id)->value('name');

        if (strtolower((string) $languageName) === 'arabic') {
            Content::create([
                ...$request->validated(),
                'translated_id' => null,
            ]);
        } else {
            $translatedId = $this->findArabicParentId($request->name_ar);

            if (! $translatedId) {
                return back()
                    ->withErrors(['name_ar' => 'No Arabic version exists with this Arabic name. Please create the Arabic version first.'])
                    ->withInput();
            }

            Content::create([
                ...$request->validated(),
                'translated_id' => $translatedId,
            ]);
        }

        return redirect()->route('contents.index')->with('success', 'Content created successfully');
    }

    private function findArabicParentId(string $nameAr, ?int $excludeId = null): ?int
    {
        return Content::query()
            ->where('name_ar', $nameAr)
            ->whereNull('translated_id')
            ->whereHas('language', function ($query): void {
                $query->whereRaw('LOWER(name) = ?', ['arabic']);
            })
            ->when($excludeId !== null, function ($query) use ($excludeId): void {
                $query->where('id', '!=', $excludeId);
            })
            ->value('id');
    }
    public function destroy($id)
    {
        $content = Content::findOrFail($id);
        $content->delete();
        return redirect()->route('contents.index')->with('success', 'Content deleted successfully');
    }


}
