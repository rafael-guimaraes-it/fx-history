<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversions', function (Blueprint $table) {
            $table->id();
            $table->char('from_currency', 3)->index();
            $table->char('to_currency', 3)->index();
            $table->decimal('amount', 18, 4);
            $table->decimal('rate', 18, 8);
            $table->decimal('converted_amount', 18, 4);
            $table->date('rate_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversions');
    }
};
