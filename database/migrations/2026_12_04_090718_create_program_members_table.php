<?php

declare(strict_types=1);

use App\Enums\MemberRole;
use App\Enums\MemberType;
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
        Schema::create('program_members', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('program_id')
                ->constrained('programs', 'id')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->enum('member_type', MemberType::cases())->default(MemberType::Lecturer);
            $table->string('name');
            $table->string('identity_number');
            $table->foreignUuid('study_program_id')
                ->constrained('study_programs', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('member_role', MemberRole::cases())->default(MemberRole::Member);
            $table->unsignedInteger('activeness_score')->nullable();
            $table->unsignedInteger('discipline_score')->nullable();
            $table->unsignedInteger('ethics_score')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->userstampsUuid();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_members');
    }
};
