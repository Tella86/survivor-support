<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->string('reference_number')->unique();

            // Survivor Information (optional, anonymous by default)
            $table->string('survivor_name')->nullable();
            $table->string('survivor_phone')->nullable();
            $table->string('survivor_email')->nullable();
            $table->integer('survivor_age')->nullable();
            $table->enum('survivor_gender', ['male', 'female', 'non_binary', 'prefer_not_to_say'])->nullable();

            // Incident Details
            $table->enum('abuse_type', ['physical', 'sexual', 'emotional', 'financial', 'digital', 'other']);
            $table->text('incident_description');
            $table->date('incident_date')->nullable();
            $table->text('incident_location')->nullable();
            $table->boolean('ongoing')->default(false);

            // Perpetrator Information (optional)
            $table->string('perpetrator_name')->nullable();
            $table->text('perpetrator_details')->nullable();
            $table->enum('relationship_to_survivor', [
                'intimate_partner', 'ex_partner', 'family_member',
                'friend', 'acquaintance', 'stranger', 'other'
            ])->nullable();

            // Evidence & Documentation
            $table->json('attachments')->nullable(); // Store file paths
            $table->boolean('police_report_filed')->default(false);
            $table->string('police_report_number')->nullable();

            // Support Needs
            $table->json('support_needed')->nullable(); // ['legal', 'medical', 'counseling', 'shelter', etc.]
            $table->boolean('immediate_danger')->default(false);
            $table->text('additional_notes')->nullable();

            // Case Management
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'closed'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('assigned_at')->nullable();

            // Privacy & Security
            $table->boolean('anonymous')->default(true);
            $table->string('ip_address')->nullable();
            $table->text('consent_statement')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
