<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('wisatas', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('excerpt')->nullable();
        $table->longText('content');
        $table->string('category');
        $table->string('author');
        $table->string('image_url')->nullable();
        $table->date('published_date')->nullable();
        $table->integer('read_time')->nullable();
        $table->timestamps();
    });
}
};