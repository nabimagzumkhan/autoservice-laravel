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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');  // ФИО владельца
            $table->string('car_model');      // Марка/модель авто
            $table->string('license_plate');  // Гос. номер
            $table->text('service_type');     // Вид ремонта
            $table->string('status')->default('В очереди'); // Статус по умолчанию
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
