<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('General');
                $table->string('author')->default('Editorial Team');
                $table->string('read_time')->default('4 min read');
                $table->integer('read_minutes')->default(4);
                $table->string('image')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content');
                $table->unsignedInteger('views')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->enum('status', ['Published', 'Draft'])->default('Published');
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_comments')) {
            Schema::create('blog_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_post_id')->constrained('blog_posts')->onDelete('cascade');
                $table->string('author_name');
                $table->string('author_email')->nullable();
                $table->text('comment');
                $table->enum('status', ['Approved', 'Pending'])->default('Approved');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_services')) {
            Schema::create('cms_services', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('icon')->default('fas fa-layer-group');
                $table->string('badge')->nullable();
                $table->text('summary');
                $table->longText('description')->nullable();
                $table->string('price_label')->nullable();
                $table->enum('status', ['Active', 'Draft'])->default('Active');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_properties')) {
            Schema::create('cms_properties', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('location');
                $table->decimal('price', 14, 2)->default(0);
                $table->string('type')->default('Residential');
                $table->unsignedInteger('beds')->default(3);
                $table->unsignedInteger('baths')->default(2);
                $table->unsignedInteger('sqft')->default(2000);
                $table->string('specs')->nullable();
                $table->string('image')->nullable();
                $table->longText('description')->nullable();
                $table->enum('status', ['Available', 'Under Offer', 'Sold'])->default('Available');
                $table->unsignedInteger('views')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_inquiries')) {
            Schema::create('cms_inquiries', function (Blueprint $table) {
                $table->id();
                $table->string('archetype')->default('general'); // blog, business, custom, general
                $table->string('name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('subject');
                $table->string('reference_title')->nullable();
                $table->text('message')->nullable();
                $table->enum('status', ['New', 'In Progress', 'Contacted', 'Resolved'])->default('New');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('newsletter_subscribers')) {
            Schema::create('newsletter_subscribers', function (Blueprint $table) {
                $table->id();
                $table->string('email')->unique();
                $table->string('archetype')->default('general');
                $table->enum('status', ['Subscribed', 'Unsubscribed'])->default('Subscribed');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('cms_inquiries');
        Schema::dropIfExists('cms_properties');
        Schema::dropIfExists('cms_services');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('blog_posts');
    }
};
