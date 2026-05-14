<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tour;
use Carbon\Carbon;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo các danh mục tour
        $catQuocTe = Category::create(['name' => 'Tour Quốc Tế', 'description' => 'Khám phá văn hóa thế giới']);
        $catTrongNuoc = Category::create(['name' => 'Tour Trong Nước', 'description' => 'Khám phá vẻ đẹp Việt Nam']);

        // 2. Tạo các tour du lịch với hình ảnh đẹp
        Tour::create([
            'category_id' => $catQuocTe->id,
            'name' => 'Khám phá Đền Borobudur',
            'description' => 'Tham quan quần thể kiến trúc Phật giáo lớn nhất thế giới tại Indonesia.',
            'image' => 'https://images.unsplash.com/photo-1584824486516-0555a07fc511?q=80&w=800&auto=format&fit=crop',
            'price' => 12500000,
            'duration' => 4, // 4 ngày
            'location' => 'Magelang, Indonesia',
            'start_date' => Carbon::now()->addDays(15),
        ]);

        Tour::create([
            'category_id' => $catTrongNuoc->id,
            'name' => 'City Tour Hà Nội',
            'description' => 'Trải nghiệm nét cổ kính của thủ đô ngàn năm văn hiến và thưởng thức ẩm thực đường phố.',
            'image' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?q=80&w=800&auto=format&fit=crop',
            'price' => 850000,
            'duration' => 1,
            'location' => 'Hà Nội, Việt Nam',
            'start_date' => Carbon::now()->addDays(5),
        ]);

        Tour::create([
            'category_id' => $catTrongNuoc->id,
            'name' => 'Nghỉ dưỡng Biển Đà Nẵng',
            'description' => 'Tận hưởng kỳ nghỉ tuyệt vời tại một trong những bãi biển đẹp nhất hành tinh.',
            'image' => 'https://images.unsplash.com/photo-1536323760109-ca8c07450053?q=80&w=800&auto=format&fit=crop',
            'price' => 4500000,
            'duration' => 3,
            'location' => 'Đà Nẵng, Việt Nam',
            'start_date' => Carbon::now()->addDays(10),
        ]);
        
        Tour::create([
            'category_id' => $catTrongNuoc->id,
            'name' => 'Khám phá Sapa Mù Sương',
            'description' => 'Chinh phục đỉnh Fansipan và tìm hiểu văn hóa các dân tộc thiểu số vùng Tây Bắc.',
            'image' => 'https://images.unsplash.com/photo-1542012898-05b18bc86751?q=80&w=800&auto=format&fit=crop',
            'price' => 3200000,
            'duration' => 3,
            'location' => 'Lào Cai, Việt Nam',
            'start_date' => Carbon::now()->addDays(20),
        ]);
    }
}
