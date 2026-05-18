<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBonsEntreesTable extends Migration
{
    public function up()
    {
        Schema::create('bons_entrees', function (Blueprint $table) {
            $table->id();
            $table->string('num_bon_entree')->unique();
            $table->string('libelle');
            $table->text('observation')->nullable();
            $table->date('date_entree')->nullable();
            $table->date('date_sortie')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bons_entrees');
    }
}
