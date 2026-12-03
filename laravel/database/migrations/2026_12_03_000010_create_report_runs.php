<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('report_runs',function(Blueprint $t){
            $t->id(); $t->string('kind'); $t->date('start'); $t->date('end'); $t->integer('scope');
            $t->string('status'); $t->text('message')->nullable(); $t->integer('report_id')->nullable(); $t->timestamps();
            $t->index(['kind','end','scope','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('report_runs'); }
};
