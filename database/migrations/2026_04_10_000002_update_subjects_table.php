@@ -0,0 +1,44 @@
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            if (!Schema::hasColumn('subjects', 'code')) {
                $table->string('code')->unique();
            }
            if (!Schema::hasColumn('subjects', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('subjects', 'credits')) {
                $table->integer('credits')->default(1);
            }
            if (!Schema::hasColumn('subjects', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            if (Schema::hasColumn('subjects', 'code')) {
                $table->dropColumn('code');
            }
            if (Schema::hasColumn('subjects', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('subjects', 'credits')) {
                $table->dropColumn('credits');
            }
            if (Schema::hasColumn('subjects', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};