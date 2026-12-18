<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biodataparent', function (Blueprint $table) {
            $table->string('office_address')->nullable();
            $table->string('office_phone_number')->nullable();
            foreach (['first_name', 'last_name', 'brith_place', 'gender'] as $column) {
                $table->string($column)->nullable()->change();
            }
            $table->date('birth_date')->nullable()->change();
        });
        Schema::table('biodatachild', function (Blueprint $table) {
            $table->string('child_siblings')->nullable();
            $table->string('child_siblings_of')->nullable();
            foreach (['first_name', 'last_name', 'address', 'other'] as $column) {
                $table->string($column)->nullable()->change();
            }
            $table->integer('phone_number')->nullable()->change();
        });
        Schema::table('transaction', fn (Blueprint $table) => $table->string('packet')->nullable());
        Schema::create('dailyhabits', function (Blueprint $table) {
            $table->id('id_dailyHabits');
            $table->foreignId('id_biodataChild')->constrained('biodatachild', 'id_biodataChild');
            foreach (['bak', 'bab', 'toothBrush', 'eat', 'drinkingMilk', 'crying', 'play', 'sleep', 'etc'] as $column) {
                $table->text($column)->nullable();
            }
        });
        Schema::create('childimprovement', function (Blueprint $table) {
            $table->id('id_childImprovement');
            $table->foreignId('id_biodataChild')->constrained('biodatachild', 'id_biodataChild');
            foreach (['prenatal', 'partus', 'post_natal', 'motoric_skill', 'language_skill', 'health_history'] as $column) {
                $table->text($column)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('childimprovement');
        Schema::dropIfExists('dailyhabits');
        Schema::table('transaction', fn (Blueprint $table) => $table->dropColumn('packet'));
        Schema::table('biodatachild', function (Blueprint $table) {
            $table->dropColumn(['child_siblings', 'child_siblings_of']);
            foreach (['first_name', 'last_name', 'address', 'other'] as $column) {
                $table->string($column)->change();
            }
            $table->integer('phone_number')->change();
        });
        Schema::table('biodataparent', function (Blueprint $table) {
            $table->dropColumn(['office_address', 'office_phone_number']);
            foreach (['first_name', 'last_name', 'brith_place', 'gender'] as $column) {
                $table->string($column)->change();
            }
            $table->date('birth_date')->change();
        });
    }
};
