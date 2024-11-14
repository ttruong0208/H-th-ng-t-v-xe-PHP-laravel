<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->tinyText('type')->nullable();
            $table->json('passengers')->nullable();
            $table->string('code')->nullable()->change();
            $table->tinyText('drop_off_point_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('passengers');
        });
    }
};
