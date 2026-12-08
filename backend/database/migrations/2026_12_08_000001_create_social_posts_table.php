<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);                 // for the team; never posted
            $table->string('type', 20);                   // SocialPostType
            $table->text('caption')->nullable();
            $table->json('media');                        // paths on the public disk, in order
            $table->timestamp('scheduled_at')->nullable();
            $table->string('status', 20)->default('draft')->index(); // SocialPostStatus
            $table->string('ig_container_id')->nullable(); // Instagram is processing this
            $table->timestamp('container_created_at')->nullable();
            $table->string('ig_media_id')->nullable();
            $table->string('permalink')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_posts');
    }
};
