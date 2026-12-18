
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('origin');
            $table->text('description');

            $table->string('image')->nullable();

            $table->unsignedInteger('prep_time')->default(0);
            $table->unsignedInteger('cook_time')->default(0);
            $table->unsignedInteger('servings')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
