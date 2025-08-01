<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position'); // المنصب (رئيسة الفريق، عضو، إلخ)
            $table->text('bio'); // السيرة الذاتية أو الوصف
            $table->string('image_path'); // صورة العضو
            $table->integer('order')->default(0); // ترتيب الظهور
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_members');
    }
};