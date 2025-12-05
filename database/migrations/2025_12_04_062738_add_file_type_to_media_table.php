<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            // إضافة العمود file_type كنص (string) ويسمح بأن يكون فارغًا مؤقتًا (nullable) إذا لم يتم ملؤه في بعض الحالات
            $table->string('file_type')->after('mime_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            // لحذف العمود في حال التراجع عن الترحيل
            $table->dropColumn('file_type');
        });
    }
};