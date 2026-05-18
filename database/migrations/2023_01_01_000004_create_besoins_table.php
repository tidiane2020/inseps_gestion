<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBesoinsTable extends Migration
{
    public function up()
    {
        Schema::create('besoins', function (Blueprint $table) {
            $table->id();
            $table->string('ref_matiere')->nullable();
            $table->string('designation');
            $table->string('nature')->nullable();
            $table->integer('quantite')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('besoins');
    }
}
