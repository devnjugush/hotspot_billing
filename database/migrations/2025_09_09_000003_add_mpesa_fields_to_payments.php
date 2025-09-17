<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('device_mac');
            $table->string('mpesa_receipt')->nullable()->after('phone_number');
            $table->string('checkout_request_id')->nullable()->after('mpesa_receipt');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['phone_number', 'mpesa_receipt', 'checkout_request_id']);
        });
    }
};
