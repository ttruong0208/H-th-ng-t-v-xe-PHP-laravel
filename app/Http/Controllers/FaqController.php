<?php

namespace App\Http\Controllers;

use App\Models\Qas;
use App\Models\QasCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function showFaq()
    {
        $categories = QasCategory::where('status', config('apps.common.status_qas.published'))->get();
        return view('faq', compact('categories'));
    }

    public function showFaqDetail(Request $request)
    {
        $data = Qas::where(['category_id' => $request->category_id, 'status' => config('apps.common.status_qas.published')])->get();
        return response()->json($data);
    }
}