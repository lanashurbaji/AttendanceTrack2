<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   # public function up(): void علقناه لنستبدلوا بالظيفة التانية
  #  {
       # Schema::create('departments', function (Blueprint $table) {
        #    $table->id();
         #   $table->timestamps();
        #});
    #}
 public function up(): void   #ضفنا هاد لجدول الاقسام
{
    Schema::create('departments', function (Blueprint $table) {
        $table->id();
        $table->string('department_name', 100);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
