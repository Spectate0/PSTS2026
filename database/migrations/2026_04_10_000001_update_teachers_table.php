@@ -0,0 +1,56 @@
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            if (!Schema::hasColumn('teachers', 'nip')) {
                $table->string('nip')->unique();
            }
            if (!Schema::hasColumn('teachers', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('teachers', 'gender')) {
                $table->enum('gender', ['L', 'P']);
            }
            if (!Schema::hasColumn('teachers', 'birth_date')) {
                $table->date('birth_date');
            }
            if (!Schema::hasColumn('teachers', 'address')) {
                $table->text('address')->nullable();
            }
            if (!Schema::hasColumn('teachers', 'photo')) {
                $table->string('photo')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            if (Schema::hasColumn('teachers', 'nip')) {
                $table->dropColumn('nip');
            }
            if (Schema::hasColumn('teachers', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('teachers', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('teachers', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            if (Schema::hasColumn('teachers', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('teachers', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};