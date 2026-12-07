<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentRequest;
use App\Models\Content;
use App\Models\Language;

class ContentController extends Controller
{

    public function index()
    {
        $content = Content::paginate(10);
        $languages = Language::all();
        return view('contents.index', ['content'=> $content, 'languages'=> $languages]);

    }
    public function create()
    {
        $languages = Language::all();
        return view('contents.create',['languages'=> $languages]);
    }
    public function store(ContentRequest $request)
    {
        if ($request->language_id ==1)
        {
        $content = Content::create($request->all());
        }
        else
        {
        $translated_id =Content::where('name_ar','=',$request->name_ar)->first()->id;
        $content = Content::create($request->all());
        $content->translated_id =$translated_id;
        }
        return redirect()->route('contents.index')->with('success', 'Content created successfully');
    }


}
