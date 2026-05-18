<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsommationsTable extends Migration
{
    public function up()
    {
        Schema::create('consommations', function (Blueprint $table) {
            $table->id();
            $table->string('imm')->nullable();
            $table->string('bon_entree')->nullable();     // N° Bon de Sortie
            $table->string('annee_budget')->nullable();
            $table->string('ref_agent')->nullable();
            $table->string('prenom');                    // Prénoms et Nom
            $table->string('code')->nullable();          // N° Compte nomenclature
            $table->string('designation')->nullable();
            $table->string('nature')->nullable();
            $table->integer('quantite')->default(0);
            $table->string('type_bon')->nullable();
            $table->date('date_remise')->nullable();
            $table->date('date_reprise')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('consommations');
    }
}
