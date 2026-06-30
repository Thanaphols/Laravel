<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // 🪄 สั่งเปลี่ยนประเภทเป็น integer และยอมให้เป็นค่าว่างได้ (nullable)
            // ตบท้ายด้วยคีย์เวิร์ด ->change() เพื่อบอกลาราวเวลว่านี่คือการอัปเดตของเก่าที่มีอยู่แล้วนะ
            $table->integer('year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // เผื่อสั่ง Rollback ในอนาคต ให้ดีดกลับไปเป็น string (varchar) เหมือนเดิม
            $table->string('year')->nullable()->change();
        });
    }
};