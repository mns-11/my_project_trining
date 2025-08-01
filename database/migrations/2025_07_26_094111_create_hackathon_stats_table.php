<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hackathon_stats', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الإحصائية (عدد الهاكاثونات، عدد المشاركين، إلخ)
            $table->integer('value'); // القيمة الرقمية
            $table->string('icon')->nullable(); // أيقونة اختيارية
            $table->string('color')->default('#3490dc'); // لون العرض
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hackathon_stats');
    }
};