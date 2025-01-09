<?php

namespace App\Http\Controllers;

use App\Models\Qas;
use App\Models\QasCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function showFaq()
    {
        $categories = QasCategory::all();
        return view('faq', compact('categories'));
    }

    public function showFaqDetail(Request $request)
    {
        $data = Qas::where('category_id', $request->category_id)->get();
        return response()->json($data);
    }
}