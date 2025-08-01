<?php

namespace Database\Seeders;

use App\Models\HackathonStat;
use Illuminate\Database\Seeder;

class HackathonStatSeeder extends Seeder
{
    public function run()
    {
        HackathonStat::create([
            'title' => 'عدد الهاكاثونات',
            'value' => 15,
            'icon' => 'fas fa-code',
            'color' => '#3B82F6'
        ]);

        // يمكن إضافة المزيد من الإحصائيات هنا
    }
}