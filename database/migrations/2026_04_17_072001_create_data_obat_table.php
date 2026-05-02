<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataObatTable extends Migration
{
    public function up()
    {
        Schema::create('data_obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat');
            $table->foreignId('id_jenis')->constrained('jenis_obat');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_obat');
    }
}