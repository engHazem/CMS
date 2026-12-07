<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function create()
    {
        return view('languages');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
        ]);

        Language::create($validated);
        return redirect('/');
    }
    public function destroy($id)
    {
        $language = Language::findOrFail($id);
        $language->delete();
        return redirect('/');
    }

}
