<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('selection_results', function(Blueprint $t){ $t->id(); $t->foreignId('application_id')->unique()->constrained()->cascadeOnDelete(); $t->decimal('admin_score',5,2)->default(0); $t->decimal('technical_score',5,2)->default(0); $t->decimal('interview_score',5,2)->default(0); $t->decimal('final_score',5,2)->default(0); $t->string('grade')->nullable(); $t->string('result')->default('pending'); $t->text('notes')->nullable(); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('selection_results'); }
};
