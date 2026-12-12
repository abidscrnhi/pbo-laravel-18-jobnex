<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('interviews', function(Blueprint $t){ $t->id(); $t->foreignId('application_id')->unique()->constrained()->cascadeOnDelete(); $t->dateTime('schedule')->nullable(); $t->string('location')->nullable(); $t->string('interviewer')->nullable(); $t->decimal('technical_score',5,2)->nullable(); $t->decimal('competency_score',5,2)->nullable(); $t->decimal('interview_score',5,2)->nullable(); $t->decimal('score',5,2)->default(0); $t->string('status')->default('scheduled'); $t->text('notes')->nullable(); $t->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('interviews'); }
};
