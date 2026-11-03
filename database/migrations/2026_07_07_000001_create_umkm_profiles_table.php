<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_profiles', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('business_name');
            $table->string('slug')->unique();
            $table->string('business_type', 100);
            $table->text('description')->nullable();
            $table->text('address');
            $table->string('city', 100)->default('Depok');
            $table->string('province', 100)->default('Jawa Barat');
            $table->string('postal_code', 10)->nullable();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('nib_number', 50)->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('approval_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_profiles');
    }
};
