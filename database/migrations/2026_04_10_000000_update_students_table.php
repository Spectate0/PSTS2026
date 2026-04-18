@@ -0,0 +1,63 @@
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'nis')) {
                $table->string('nis')->unique();
            }
            if (!Schema::hasColumn('students', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('students', 'gender')) {
                $table->enum('gender', ['L', 'P']);
            }
            if (!Schema::hasColumn('students', 'birth_date')) {
                $table->date('birth_date');
            }
            if (!Schema::hasColumn('students', 'address')) {
                $table->text('address')->nullable();
            }
            if (!Schema::hasColumn('students', 'grade_id')) {
                $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            }
            if (!Schema::hasColumn('students', 'photo')) {
                $table->string('photo')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'nis')) {
                $table->dropColumn('nis');
            }
            if (Schema::hasColumn('students', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('students', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('students', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            if (Schema::hasColumn('students', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('students', 'grade_id')) {
                $table->dropForeign(['grade_id']);
                $table->dropColumn('grade_id');
            }
            if (Schema::hasColumn('students', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};