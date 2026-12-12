<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('applications', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete(); $t->text('cover_letter')->nullable(); $t->string('status')->default('applied'); $t->timestamp('applied_at')->nullable(); $t->unique(['user_id','job_vacancy_id']); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('applications'); }
};
