<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use App\Models\Category;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Hiển thị toàn bộ dữ liệu ra trang Admin
    public function index() {
        $stats = [
            'tours' => Tour::count(),
            'bookings' => Booking::count(),
            'revenue' => Booking::where('status', 'confirmed')->sum('total_price'),
            'users' => User::where('role', 0)->count()
        ];

        $tours = Tour::with('category')->latest()->get();
        $categories = Category::withCount('tours')->latest()->get();
        $bookings = Booking::with(['user', 'tour'])->latest()->get();
        $users = User::where('role', 0)->latest()->get();

        return view('admin.dashboard', compact('stats', 'tours', 'categories', 'bookings', 'users'));
    }

    // --- QUẢN LÝ DANH MỤC ---
    public function storeCategory(Request $request) {
        Category::create($request->validate(['name' => 'required']));
        return back()->with('success', 'Đã thêm danh mục!');
    }
    public function destroyCategory($id) {
        Category::destroy($id); return back()->with('success', 'Đã xóa danh mục!');
    }

    // --- QUẢN LÝ TOUR ---
    public function storeTour(Request $request) {
        $data = $request->validate([
            'name' => 'required', 'category_id' => 'required', 'price' => 'required|numeric',
            'duration' => 'required|numeric', 'location' => 'required', 
            'start_date' => 'required|date', 'description' => 'required'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tours'), $filename);
            $data['image'] = 'uploads/tours/' . $filename;
        }

        Tour::create($data);
        return back()->with('success', 'Đã thêm Tour mới!');
    }
    public function destroyTour($id) {
        Tour::destroy($id); return back()->with('success', 'Đã xóa Tour!');
    }

    // --- QUẢN LÝ ĐƠN ĐẶT TOUR ---
    public function updateBooking(Request $request, $id) {
        Booking::where('id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Đã cập nhật trạng thái đơn!');
    }

    // --- QUẢN LÝ KHÁCH HÀNG ---
    public function destroyUser($id) {
        User::destroy($id); return back()->with('success', 'Đã xóa tài khoản khách hàng!');
    }
}
