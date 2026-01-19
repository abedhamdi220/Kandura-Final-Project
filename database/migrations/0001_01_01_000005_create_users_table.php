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
        // تم تغيير الاسم من users إلى profiles ليعكس المحتوى
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            
            // الأعمدة الخاصة بالبيانات الشخصية
            $table->json('name'); // Translatable
            $table->string('profile_image')->nullable();
            $table->text('bio')->nullable();
            $table->string('job_title')->nullable(); 
            $table->string('address')->nullable();
            
            // العلاقات الخارجية
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            
            // العلاقة العكسية (Polymorphic) التي تربط البروفايل بـ Admin أو Customer
            // هذا سينشئ: profileable_id و profileable_type
            $table->morphs('profileable'); 

            // روابط التواصل الاجتماعي
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('twitter_url')->nullable();
            
            // حالة الملف الشخصي (يمكن نقلها للـ Admin/Customer حسب الحاجة، لكن لا بأس بها هنا للعرض)
            $table->boolean("is_active")->default(true)->index();

            // تم إزالة email_verified_at و remember_token و softDeletes 
            // لأنها يجب أن تكون مرتبطة بجدول تسجيل الدخول (admins/customers) وليس البروفايل
            
            $table->timestamps();
            $table->softDeletes(); // اختياري للبروفايل
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};