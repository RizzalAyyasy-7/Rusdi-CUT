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
        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });

        if (DB::table('products')->whereNull('categorie_id')->exists()) {
            $now = now();
            foreach (['Pomade', 'Hair Tonic', 'Hair Color', 'Beard Care', 'Shampoo'] as $catName) {
                $exists = DB::table('categories')->where('name', $catName)->exists();
                if (! $exists) {
                    DB::table('categories')->insert([
                        'name' => $catName,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $categories = DB::table('categories')->pluck('id', 'name');
            $fallbackId = $categories->first();

            $map = [
                'Matte Clay' => $categories['Pomade'] ?? $fallbackId,
                'Sea Salt Spray' => $categories['Hair Tonic'] ?? $fallbackId,
                'Cedar Beard Oil' => $categories['Beard Care'] ?? $fallbackId,
                'Daily Shampoo' => $categories['Shampoo'] ?? $fallbackId,
            ];

            foreach ($map as $prodName => $catId) {
                DB::table('products')
                    ->where('name', $prodName)
                    ->whereNull('categorie_id')
                    ->update(['categorie_id' => $catId]);
            }

            if ($fallbackId) {
                DB::table('products')
                    ->whereNull('categorie_id')
                    ->update(['categorie_id' => $fallbackId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
