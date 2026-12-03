<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The category_id foreign key already exists.
        // No database changes are needed here.
    }

    public function down(): void
    {
        // Nothing to reverse.
    }
};