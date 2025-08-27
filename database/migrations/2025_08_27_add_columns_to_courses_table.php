<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('course_code')->unique()->after('id');
            $table->renameColumn('name', 'course_name');
            $table->integer('credit_hours')->default(3)->after('description');
        });
    }

    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['course_code', 'credit_hours']);
            $table->renameColumn('course_name', 'name');
        });
    }
};
