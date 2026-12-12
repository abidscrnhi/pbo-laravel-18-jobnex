<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('activity_logs', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('application_id')->nullable()->constrained()->nullOnDelete(); $t->string('action'); $t->text('description'); $t->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('activity_logs'); }
};
