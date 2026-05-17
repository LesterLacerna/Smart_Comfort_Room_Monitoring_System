<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::dropIfExists('cr_logs');
        
        Schema::create('cr_logs', function (Blueprint $table) {
            $table->id();
            $table->string('cr_number');
            $table->string('status');
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cr_logs');
    }
};