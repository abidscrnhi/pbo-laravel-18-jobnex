<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('cvs', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->string('file_name'); $t->string('file_path'); $t->unsignedBigInteger('file_size')->nullable(); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('cvs'); }
};
