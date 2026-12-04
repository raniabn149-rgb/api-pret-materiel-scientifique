<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('caracteristiques', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        DB::table('caracteristiques')->get()->each(function ($caracteristique) {
            DB::table('caracteristiques')
                ->where('id', $caracteristique->id)
                ->update([
                    'slug' => Str::slug($caracteristique->nom),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('caracteristiques', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};