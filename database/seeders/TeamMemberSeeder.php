<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run()
    {
        TeamMember::create([
            'name' => 'رئيسة الفريق',
            'position' => 'رئيسة الفريق',
            'bio' => 'المنصب:رئيسة الفريق
تتهادى أوراق الأشجار في رقص خفيف، كأنها تحيي اليوم الجديد.
في الأفق، تلوح ملامح المدينة وهي تستيقظ من سباتها العميق.
أصوات العصافير تملأ الفضاء، كأنها تردد لحن الأمل.',
            'image_path' => 'src/images/_a0c1f752-6125-4cfe-9036-b58bd86cc949.jpeg',
            'order' => 1
        ]);
    }
}