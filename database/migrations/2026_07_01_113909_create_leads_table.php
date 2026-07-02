<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();//id
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();//users_id (assigned_to rep)

         $table->string('name');//name of lead
         $table->string('email');//email
         $table->string('phone');//phone
          $table->string('company')->nullable();//company
          $table->enum('source',['web','referral','cold_call','event','other']); // array source with values

          $table->enum('status',['new','contacted','qualified','won','lost'])->default('new');//array status with fixed values
           $table->decimal('expected_value',12,2);
           $table->index('status');
         $table->index('source');
         $table->index('assigned_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
