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
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commodity_type_id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('model');
            $table->float('value');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->unique(['commodity_type_id', 'vendor_id', 'model']);
            $table->foreign('commodity_type_id', 'commodity_type_id_commodities_foreign')
                ->references('id')
                ->on('commodity_types')
                ->onDelete('restrict')
                ->onUpdate('restrict');
            $table->foreign('vendor_id', 'vendor_id_commodities_foreign')
                ->references('id')
                ->on('vendors')
                ->onDelete('restrict')
                ->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commodities');
    }
};
