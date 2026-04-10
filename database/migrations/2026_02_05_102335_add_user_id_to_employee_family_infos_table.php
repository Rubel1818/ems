<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
Schema::table('employee_family_infos', function (Blueprint $table) {

// Foreign Key Column
$table->foreignId('user_id')
->constrained()
->cascadeOnDelete();

});
}

public function down(): void
{
Schema::table('employee_family_infos', function (Blueprint $table) {

$table->dropForeign(['user_id']);
$table->dropColumn('user_id');

});
}
};