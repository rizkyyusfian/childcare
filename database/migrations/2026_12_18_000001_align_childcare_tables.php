<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'biodata_employee' => 'biodataemployee',
        'biodata_user' => 'biodataparent',
        'biodata_child' => 'biodatachild',
        'waiting_list' => 'waitinglist',
        'transction' => 'transaction',
        'child_activity' => 'childactivity',
        'detail_child' => 'detailchild',
        'schedule_child' => 'schedulechild',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $from => $to) {
            Schema::rename($from, $to);
        }
        foreach (['biodataparent', 'biodatachild'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->renameColumn('id_biodataUser', 'id_biodataParent'));
        }
        Schema::table('biodataparent', function (Blueprint $table) {
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
        });
        Schema::table('biodatachild', function (Blueprint $table) {
            $table->string('full_name')->nullable();
            $table->string('nickname')->nullable();
            $table->string('religion')->nullable();
            $table->string('child_outside_activity')->nullable();
        });
        Schema::table('waitinglist', fn (Blueprint $table) => $table->date('date')->nullable());
        Schema::create('nanny', function (Blueprint $table) {
            $table->id('id_nanny');
            $table->foreignId('id_biodataChild')->constrained('biodatachild', 'id_biodataChild');
            $table->foreignId('id_biodataEmployee')->constrained('biodataemployee', 'id_biodataEmployee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nanny');
        Schema::table('waitinglist', fn (Blueprint $table) => $table->dropColumn('date'));
        Schema::table('biodatachild', fn (Blueprint $table) => $table->dropColumn(['full_name', 'nickname', 'religion', 'child_outside_activity']));
        Schema::table('biodataparent', fn (Blueprint $table) => $table->dropColumn(['father_name', 'mother_name']));
        foreach (['biodatachild', 'biodataparent'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->renameColumn('id_biodataParent', 'id_biodataUser'));
        }
        foreach (array_reverse(self::TABLES) as $from => $to) {
            Schema::rename($to, $from);
        }
    }
};
