<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFournituresTable extends Migration
{
    public function up()
    {
        Schema::create('fournitures', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // N° Compte nomenclature
            $table->string('imm')->nullable();  // N° Immatriculation
            $table->string('designation');
            $table->integer('quantite')->default(0);
            $table->decimal('prix', 15, 2)->default(0);
            $table->decimal('montant', 15, 2)->default(0);
            $table->date('datef')->nullable(); // Date fin de vie
            $table->date('dater')->nullable(); // Date de retrait
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fournitures');
    }
}
