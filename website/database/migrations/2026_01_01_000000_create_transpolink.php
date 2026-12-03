<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->string('contact_number', 20)->nullable();
            $t->string('role', 20)->default('passenger');
            $t->string('status', 20)->default('active');
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('vehicles', function (Blueprint $t) {
            $t->id();
            $t->string('unit_number', 30)->unique();
            $t->string('plate_number', 20)->unique();
            $t->unsignedSmallInteger('capacity');
            $t->string('status', 20)->default('active');
            $t->timestamps();
        });
        Schema::create('bus_routes', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('origin');
            $t->string('destination');
            $t->boolean('is_active')->default(true);
            $t->unique(['origin','destination']);
            $t->timestamps();
        });
        Schema::create('trips', function (Blueprint $t) {
            $t->id();
            $t->foreignId('bus_route_id')->constrained('bus_routes')->restrictOnDelete();
            $t->foreignId('vehicle_id')->nullable()->constrained('vehicles')->restrictOnDelete();
            $t->foreignId('driver_id')->nullable()->constrained('users')->restrictOnDelete();
            $t->dateTime('scheduled_departure');
            $t->dateTime('scheduled_arrival');
            $t->dateTime('actual_start')->nullable();
            $t->dateTime('actual_end')->nullable();
            $t->decimal('fare', 10, 2);
            $t->unsignedSmallInteger('booking_capacity');
            $t->string('status', 20)->default('scheduled');
            $t->boolean('is_published')->default(false);
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->float('accuracy')->nullable();
            $t->dateTime('location_updated_at')->nullable();
            $t->timestamps();
            $t->index(['is_published','scheduled_departure']);
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 40)->unique();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('trip_id')->constrained()->restrictOnDelete();
            $t->unsignedSmallInteger('passengers');
            $t->decimal('amount', 10, 2);
            $t->string('status', 30)->default('pending');
            $t->dateTime('expires_at');
            $t->string('payment_status', 30)->default('unpaid');
            $t->string('payment_method', 50)->nullable();
            $t->string('payment_reference', 100)->nullable()->unique();
            $t->dateTime('submitted_at')->nullable();
            $t->dateTime('paid_at')->nullable();
            $t->string('refund_status', 30)->default('none');
            $t->string('refund_reference', 100)->nullable();
            $t->text('review_note')->nullable();
            $t->timestamps();
            $t->index(['trip_id','status']);
        });
        Schema::create('advisories', function (Blueprint $t) {
            $t->id();
            $t->string('title', 150);
            $t->text('body');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('action', 100);
            $t->string('subject', 100);
            $t->text('details')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['audit_logs','advisories','bookings','trips','bus_routes','vehicles','users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
