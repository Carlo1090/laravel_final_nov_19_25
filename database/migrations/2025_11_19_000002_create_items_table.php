<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('status',['lost','found']);
            $table->unsignedBigInteger('user_id')->nullable();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('location');
            $table->date('date_reported');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('items');
    }
};
