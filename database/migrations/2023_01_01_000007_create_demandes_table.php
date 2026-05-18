<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDemandesTable extends Migration
{
    public function up()
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('ref_agent')->nullable();
            $table->string('designation');
            $table->string('nature')->nullable();
            $table->integer('quantite')->default(0);
            $table->string('statut')->default('en_attente'); // en_attente, approuve, refuse
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('demandes');
    }
}
