<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
              $table->id();
            $table->unsignedBigInteger('admin_id'); // kis admin ka service hai
            $table->string('title');
            $table->decimal('price', 10, 2); // 99999999.99 tak store hoga
            $table->text('description');
            $table->string('image'); // image ka path store hoga
            $table->string('hero_banner'); // hero banner image ka path
            $table->string('point1');
            $table->string('point2');
            $table->string('point3');
            $table->string('point4');
            $table->timestamps();

            // foreign key constraint (agar admins table bana hua hai)
            $table->foreign('admin_id')
                  ->references('id')
                  ->on('admins')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('services');
    }
};
