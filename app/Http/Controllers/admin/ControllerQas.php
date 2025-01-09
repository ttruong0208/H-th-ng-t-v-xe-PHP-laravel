<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Qas;
use App\Models\QasCategory;
use Illuminate\Http\Request;

class ControllerQas extends Controller
{
    public function index () {
        return view('admin.qas.index');
    }

    public function fetchDataCategory () {
        $categories = QasCategory::all();
        return response()->json(['data' => $categories]);
    }

    public function storeCategory (Request $request) {
        try {
            $request->validate([
                'icon_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            $file = $request->file('icon_url');
            $code = random_int(1000000, 9999999);
            $new_image = 'icon_' . $code . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/images/icon_qas/', $new_image);
            QasCategory::create([
                'name' => $request->name,
                'icon_url' => $new_image,
                'status' => config('apps.common.status_qas.published'),
            ]);

            return redirect()->back()->with('success', 'Thêm danh mục thành công.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Thêm danh mục thất bại.');
        }
    }

    public function editCategory ($id) {
        $category = QasCategory::find($id);
        return response()->json(['data' => $category]);
    }

    public function updateCategory (Request $request) {
        try {
            $request->validate([
                'name' => 'required',
                'icon_url' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            $category = QasCategory::find($request->id);
            $file = $request->file('icon_url');
            if ($file) {
                $code = random_int(1000000, 9999999);
                $new_image = 'icon_' . $code . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/images/icon_qas/', $new_image);
                $category->icon_url = $new_image;
            }
            $category->name = $request->name;
            $category->status = $request->status;
            $category->save();
            return redirect()->back()->with('success', 'Cập nhật danh mục thành công.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Cập nhật danh mục thất bại.');
        }
    }

    public function deleteCategory ($id) {
       try {
            $category = QasCategory::find($id);
            $category->delete();
            return response()->json(['success' => 200, 'message' => 'Xóa danh mục thành công.']);
       } catch (\Throwable $th) {
            return response()->json(['error' => 500, 'message' => 'Xóa danh mục thất bại.']);
       }
    }

    public function indexQuestion () {
        $categories = Qas::all();
        $arr_data = [];
        foreach ($categories as $category)
        {
            $data = [
                'id' => $category->id,
                'question' => $category->question,
                'answer' => $category->answer,
                'category_id' => $category->category_id,
                'status' => $category->status,
                'category_name' => $category->category->name,
            ];
            array_push($arr_data, $data);
        }
        return response()->json(['data' => $arr_data]);
    }

    public function storeQuestion (Request $request) {
        try {
            $request->validate([
                'category_id' => 'required',
                'question' => 'required',
                'answer' => 'required',
            ]);
            Qas::create([
                'category_id' => $request->category_id,
                'question' => $request->question,
                'answer' => $request->answer,
                'status' => config('apps.common.status_qas.published'),
            ]);
            return redirect()->back()->with('success', 'Thêm câu hỏi thành công.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Thêm câu hỏi thất bại.');
        }
    }

    public function editQuestion ($id) {
        $question = Qas::find($id);
        return response()->json(['data' => $question]);
    }

    public function updateQuestion (Request $request) {
        try {
            $request->validate([
                'id' => 'required',
                'category_id' => 'required',
                'question' => 'required',
                'answer' => 'required',
            ]);
            $question = Qas::find($request->id);
            $question->category_id = $request->category_id;
            $question->question = $request->question;
            $question->answer = $request->answer;
            $question->status = $request->status;
            $question->save();
            return redirect()->back()->with('success', 'Cập nhật câu hỏi thành công.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Cập nhật câu hỏi thất bại.');
        }
    }

    public function deleteQuestion ($id) {
        try {
            $question = Qas::find($id);
            $question->delete();
            return response()->json(['success' => 200, 'message' => 'Xóa câu hỏi thành công.']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 500, 'message' => 'Xóa câu hỏi thất bại.']);
        }
    }
}
