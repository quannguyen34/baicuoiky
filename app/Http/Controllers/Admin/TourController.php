<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Category;
use Illuminate\Http\Request;

class TourController extends Controller
{
    // Hiển thị danh sách (Read)
    public function index() {
        $tours = Tour::with('category')->get();
        return view('admin.tours.index', compact('tours'));
    }

    // Hiển thị form thêm (Create)
    public function create() {
        $categories = Category::all();
        return view('admin.tours.create', compact('categories'));
    }

    // Xử lý thêm mới (Validation & Upload ảnh)
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tours'), $filename);
            $data['image'] = 'uploads/tours/' . $filename;
        }

        Tour::create($data);
        return redirect()->route('admin.tours.index')->with('success', 'Thêm tour thành công!');
    }
}
