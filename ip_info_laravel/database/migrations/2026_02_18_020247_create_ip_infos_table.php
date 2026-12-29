<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ip_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip')->nullable();
            $table->string('asn')->nullable();
            $table->string('as_name')->nullable();
            $table->string('as_domain')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country')->nullable();
            $table->string('continent_code')->nullable();
            $table->string('continent')->nullable();
            $table->string('platform')->nullable();
            $table->string('browser')->nullable();
            $table->string('device')->nullable();
            $table->unsignedTinyInteger('is_mobile');
            $table->unsignedTinyInteger('is_tablet');
            $table->unsignedTinyInteger('is_desktop');
            $table->unsignedTinyInteger('is_robot');
            $table->string('robot_name')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id', 'ip_infos_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onDelete('restrict')
                ->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_infos');
    }
};
