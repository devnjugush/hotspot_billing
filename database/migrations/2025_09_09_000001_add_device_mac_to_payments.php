<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('package_id')->constrained()->onDelete('cascade');
                $table->string('status')->default('pending');
                $table->decimal('amount', 10, 2);
                $table->string('transaction_id')->nullable();
                $table->string('device_mac')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'device_mac')) {
                    $table->string('device_mac')->nullable()->after('transaction_id');
                    $table->index('device_mac');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('payments', 'device_mac')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('device_mac');
            });
        }
    }
};
