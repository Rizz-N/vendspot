<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('tbl_blog', function (Blueprint $table){
            $table->id();
            $table->string('title');
            $table->text('thumb')->nullable();
            $table->text('public_id')->nullable();
            $table->enum('category',['technology','sport','entertainment','comedy']);
            $table->text('desc');
            $table->longText('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_blog');
    }
};
