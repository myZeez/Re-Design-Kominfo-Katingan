<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->enum('type', ['pengajuan', 'keluhan'])->index();
            $table->string('category')->index();
            $table->string('applicant_name');
            $table->string('agency_unit');
            $table->string('email');
            $table->string('phone');
            $table->string('subject');
            $table->text('description');
            $table->date('target_date')->nullable();
            $table->string('attachment_path')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu')->index();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact');
            $table->string('subject');
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('poll_options', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('description');
            $table->unsignedInteger('votes')->default(0);
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->index();
            $table->string('file_type')->default('PDF');
            $table->string('file_size')->default('1.2 MB');
            $table->date('published_at');
            $table->unsignedInteger('download_count')->default(0);
            $table->text('summary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('tickets');
    }
};
