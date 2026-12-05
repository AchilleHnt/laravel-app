<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });

        $recipes = [
            1 => [
                'title' => 'Spaghetti Bolognaise'
            ],
            2 => [
                'title' => 'Salade César'
                
            ],
            3 => [
                'title' => 'Omelette au fromage'
            ]
        ];

         foreach($recipes as $recipe) {

            DB::table('recipes')->insert([

                'title' => $recipe['title']
                
            ]);
        };
       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
