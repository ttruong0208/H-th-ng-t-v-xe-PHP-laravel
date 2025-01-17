<?php

namespace App\Http\Controllers;

use App\Models\Qas;
use App\Models\QasCategory;
use Illuminate\Http\Request;

class FqaController extends Controller
{
    public function showFaq()
    {
        $categories = QasCategory::where('status', config('apps.common.status_qas.published'))->get();
        return view('faq', compact('categories'));
    }

    public function showFaqDetail(Request $request)
    {
        // convert slug to string
        $slug = str_replace('-', ' ', $request->slug);
        $category = QasCategory::where(['name' => $slug, 'status' => config('apps.common.status_qas.published')])->first();
        // lấy qas từ category bằng một nhiều relationship
        $qas = $category->qas()->where('status', config('apps.common.status_qas.published'))->get();
        return response()->json($qas);
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
        $faqs = Qas::where('question', 'LIKE', "%{$query}%")->get();
        return response()->json($faqs);
    }
}