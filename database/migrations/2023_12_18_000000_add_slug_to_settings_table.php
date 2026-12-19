<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The original settings migrations never created the `slug` column that the
// Settings resources and AppServiceProvider query by.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'slug')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('slug', 100)->nullable()->index()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('settings', 'slug')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }
};
