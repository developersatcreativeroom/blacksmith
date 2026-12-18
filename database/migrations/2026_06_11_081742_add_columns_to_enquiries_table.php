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
        Schema::table('enquiries', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable()->change();
            $table->string('type')->nullable()->after('product_id');
            $table->unsignedBigInteger('address_id')->nullable()->after('type');
            $table->string('street_address')->nullable()->after('address_id');
            $table->string('city')->nullable()->after('street_address');
            $table->string('state')->nullable()->after('city');
            $table->string('country')->nullable()->after('state');
            $table->string('zip_code')->nullable()->after('country');
            $table->foreign('address_id')
                  ->references('id')
                  ->on('user_addresses')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {

            $table->dropForeign(['address_id']);

            $table->dropColumn([
                'type',
                'address_id',
                'street_address',
                'city',
                'state',
                'country',
                'zip_code',
            ]);

            $table->unsignedBigInteger('product_id')->nullable(false)->change();
        });
    }
};