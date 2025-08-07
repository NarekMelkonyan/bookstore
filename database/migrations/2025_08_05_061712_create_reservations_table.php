<?php

declare(strict_types=1);

use App\Enums\ReservationStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->enum('status', ReservationStatusEnum::values())->default(ReservationStatusEnum::PENDING->value);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'book_id', 'status']);
            $table->index(['status', 'expires_at']);
            $table->unique(['user_id', 'book_id', 'status'], 'unique_active_reservation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
