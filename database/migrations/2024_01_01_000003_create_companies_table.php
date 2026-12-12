<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('companies', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('name'); $t->text('description')->nullable(); $t->string('industry')->nullable(); $t->string('location')->nullable(); $t->string('email')->nullable(); $t->string('phone')->nullable(); $t->string('website')->nullable(); $t->string('logo')->nullable(); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('companies'); }
};
