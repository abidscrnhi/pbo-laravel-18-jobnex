<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('applicant_profiles', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); $t->string('phone')->nullable(); $t->text('address')->nullable(); $t->string('education')->nullable(); $t->text('skills')->nullable(); $t->unsignedSmallInteger('experience_years')->default(0); $t->text('summary')->nullable(); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('applicant_profiles'); }
};
