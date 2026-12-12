<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { if (!Schema::hasColumn('applicant_profiles','photo')) Schema::table('applicant_profiles', fn(Blueprint $table) => $table->string('photo')->nullable()->after('user_id')); }
    public function down(): void { if (Schema::hasColumn('applicant_profiles','photo')) Schema::table('applicant_profiles', fn(Blueprint $table) => $table->dropColumn('photo')); }
};
