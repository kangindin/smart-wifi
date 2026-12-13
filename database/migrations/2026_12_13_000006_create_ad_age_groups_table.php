<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_age_groups', function (Blueprint $table) {
            $table->foreignId('advertisement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('age_group_id')->constrained()->restrictOnDelete();
            $table->primary(['advertisement_id', 'age_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_age_groups');
    }
};
