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

        Schema::create('pelanggan', function (Blueprint $table): void{
            $table->id();
            $table->string(column: 'nama')->unique();
            $table->string(column: 'email')->unique();
            $table->string(column: 'password')->unique();
            $table->string(column: 'KTP')->unique();
            $table->string(column: 'alamat');
            $table->string(column: 'nomor telepon');
            $table->timestamp(column: 'time');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema:dropIfExist('pelanggan');
    }
};
