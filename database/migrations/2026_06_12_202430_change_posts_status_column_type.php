<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE posts ADD COLUMN status_new VARCHAR(20) DEFAULT 'draft'");
        DB::statement("UPDATE posts SET status_new = status");
        DB::statement("ALTER TABLE posts DROP COLUMN status");
        DB::statement("ALTER TABLE posts RENAME COLUMN status_new TO status");
    }

    public function down(): void {}
};