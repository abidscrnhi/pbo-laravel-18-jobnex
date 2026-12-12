<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('job_vacancies', function(Blueprint $t){ $t->id(); $t->foreignId('company_id')->constrained()->cascadeOnDelete(); $t->string('title'); $t->text('description'); $t->text('requirements'); $t->string('location'); $t->string('job_type')->default('Full-time'); $t->unsignedBigInteger('salary_min')->nullable(); $t->unsignedBigInteger('salary_max')->nullable(); $t->date('deadline'); $t->string('status')->default('open'); $t->unsignedInteger('quota')->default(1); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('job_vacancies'); }
};
