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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        $ingredients = [
            1 => ["name" => "Oeufs"],
            2 => ["name" => 'Spaghetti'], 
            3 => ["name" => 'Viande hachée'], 
            4 => ["name" => 'Sauce tomate'], 
            5 => ["name" => 'Laitue'],
            6 => ["name" => 'Poulet grillé'],
            7 => ["name" => 'Croûtons']
        ];

        foreach($ingredients as $i) {
            DB::table('ingredients')->insert([
                "name" => $i['name']
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
