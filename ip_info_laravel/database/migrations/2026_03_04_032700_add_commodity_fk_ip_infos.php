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
        Schema::table('ip_infos', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable()->after('user_id');
            $table->foreign('vendor_id', 'ip_infos_vendor_id_foreign')
                ->references('id')
                ->on('vendors')
                ->onDelete('restrict')
                ->onUpdate('restrict');

            $table->unsignedBigInteger('commodity_type_id')->nullable()->after('vendor_id');
            $table->foreign('commodity_type_id', 'ip_infos_commodity_type_id_foreign')
                ->references('id')
                ->on('commodity_types')
                ->onDelete('restrict')
                ->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ip_infos', function (Blueprint $table) {
            $table->dropForeign('ip_infos_vendor_id_foreign');
            $table->dropColumn('vendor_id');

            $table->dropForeign('ip_infos_commodity_type_id_foreign');
            $table->dropColumn('commodity_type_id');
        });
    }
};
