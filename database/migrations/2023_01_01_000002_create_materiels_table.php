<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterielsTable extends Migration
{
    public function up()
    {
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('imm')->nullable();
            $table->string('designation');
            $table->integer('quantite')->default(0);
            $table->decimal('prix', 15, 2)->default(0);
            $table->decimal('montant', 15, 2)->default(0);
            $table->date('datef')->nullable();
            $table->date('dater')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('materiels');
    }
}
