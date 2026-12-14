<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The 2026_11_10_145817 migration intended to set this, but the term's
     * slug is still empty on production — something (a re-import, a manual
     * edit) must have reset it afterward. Re-apply directly rather than
     * relying on that earlier migration running again.
     */
    public function up(): void
    {
        DB::table('terms')
            ->where('taxonomy', 'category')
            ->where('name', 'খেলাধুলা')
            ->where('slug', '')
            ->update(['slug' => 'kheladhula']);
    }

    public function down(): void
    {
        DB::table('terms')
            ->where('taxonomy', 'category')
            ->where('name', 'খেলাধুলা')
            ->where('slug', 'kheladhula')
            ->update(['slug' => '']);
    }
};
