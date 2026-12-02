<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sefer_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->string('author_name');
            $table->string('subject_name');
            $table->date('borrowed_on')->nullable();
            $table->string('borrower');
            $table->boolean('returned')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sefer_books');
    }
};
