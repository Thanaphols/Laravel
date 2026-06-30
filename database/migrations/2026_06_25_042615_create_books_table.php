<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBooksTable extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); 
            $table->string('book_name');
            $table->string('year')->nullable();
            $table->unsignedBigInteger('category_id'); 
            $table->text('image_path')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('category_id')->references('id')->on('categorys'); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
}