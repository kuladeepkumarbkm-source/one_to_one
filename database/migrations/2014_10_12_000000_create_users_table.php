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
        // Create students table first
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->string('name');
            $table->integer('age');
            $table->string('gender');
          //  $table->timestamps(); // created_at & updated_at
        });

        // Create contacts table
        Schema::create('contacts', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('address');
            $table->string('city');

            // Foreign key to students table
            $table->foreignId('student_id')
            ->references('id')
            ->on('students')
            ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
