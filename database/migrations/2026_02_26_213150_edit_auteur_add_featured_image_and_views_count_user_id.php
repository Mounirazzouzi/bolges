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
        Schema::table('posts', function (Blueprint $table) {
           
            $table->string('featured_image')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'featured_image',
                'views_count',
                'user_id'
            ]);

            // $table->string('auteur')->nullable();
        });
    }
};

