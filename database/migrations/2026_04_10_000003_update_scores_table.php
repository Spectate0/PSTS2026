@@ -0,0 +1,59 @@
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            if (!Schema::hasColumn('scores', 'student_id')) {
                $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            }
            if (!Schema::hasColumn('scores', 'subject_id')) {
                $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            }
            if (!Schema::hasColumn('scores', 'teacher_id')) {
                $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            }
            if (!Schema::hasColumn('scores', 'score')) {
                $table->integer('score');
            }
            if (!Schema::hasColumn('scores', 'grade')) {
                $table->char('grade', 1)->nullable();
            }
            if (!Schema::hasColumn('scores', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            if (Schema::hasColumn('scores', 'student_id')) {
                $table->dropForeign(['student_id']);
                $table->dropColumn('student_id');
            }
            if (Schema::hasColumn('scores', 'subject_id')) {
                $table->dropForeign(['subject_id']);
                $table->dropColumn('subject_id');
            }
            if (Schema::hasColumn('scores', 'teacher_id')) {
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            }
            if (Schema::hasColumn('scores', 'score')) {
                $table->dropColumn('score');
            }
            if (Schema::hasColumn('scores', 'grade')) {
                $table->dropColumn('grade');
            }
            if (Schema::hasColumn('scores', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};