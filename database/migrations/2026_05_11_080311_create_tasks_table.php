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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->text('notes');
            $table->enum('priority', ['unsorted', 'urgent', 'soon', 'someday'])->default('unsorted');
            $table->enum('status', ['pending', 'completed', 'deleted'])->default('pending');
            $table->boolean('is_sorted')->default(0);
            $table->timestamp('due_at');
            $table->timestamp('completed_at');
            $table->timestamps();

            // fk
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
