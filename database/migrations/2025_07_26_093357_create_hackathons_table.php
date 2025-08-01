<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hackathons', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الهاكاثون
            $table->string('category'); // تصنيف الهاكاثون (صحية، تقنية، أخرى)
            $table->text('description'); // وصف الهاكاثون
            $table->string('image_path'); // مسار صورة الهاكاثون
            $table->date('date'); // تاريخ الهاكاثون
            $table->string('location'); // مكان الانعقاد
            $table->text('highlights')->nullable(); // أبرز النقاط
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hackathons');
    }
};