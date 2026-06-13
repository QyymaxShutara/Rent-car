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
        Schema::create(table: 'DriveGo', callback: function (Blueprint $table): void{
            $table->id();
            $table->string(column: 'pelanggan');
            $table->string(column: 'seri Iphone');
            $table->string(column: 'jadwal penyewaan');
            $table->string(column: 'pembayaran sewa');

        });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
