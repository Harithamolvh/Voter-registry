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
        Schema::create('voters', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('register_id')->unique(); // Unique registration ID
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('mobile', 15);
            $table->string('email');
            $table->text('address');
            $table->string('taluk');
            $table->string('district');
            $table->string('state');
            $table->string('slug')->unique();
            $table->integer('age');
            $table->boolean('is_attended')->default(false);
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['district', 'state']);
            $table->index('created_at');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};
