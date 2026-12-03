<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * "Okulu": sporcunun gittiği okul — öğrenci kartında bilgi amaçlı tutulur.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('school', 150)->nullable()->after('birth_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('school');
        });
    }
};
