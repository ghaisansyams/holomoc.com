<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Keyed documents (homepage, navigation, brand settings) with a draft and a published copy.
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('draft')->nullable();
            $table->json('published')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('type', 16)->default('image'); // image | video | embed | file
            $table->string('path')->nullable();           // public disk path (uploads)
            $table->string('url')->nullable();            // external URL (embeds)
            $table->string('thumb')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt')->nullable();
            $table->string('folder', 80)->nullable();
            $table->string('hash', 64)->nullable()->index();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('publish_status', 16)->default('published')->after('status'); // draft | published
            $table->timestamp('published_at')->nullable()->after('publish_status');
            $table->string('accent', 16)->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('featured')->default(false);
            $table->json('microsite_draft')->nullable();
        });

        Schema::table('articles', function (Blueprint $table) {
            // The admin and public code already use article_status (1 = published), which no earlier migration created.
            if (!Schema::hasColumn('articles', 'article_status')) {
                $table->integer('article_status')->default(0);
            }
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->string('og_image')->nullable();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sections', fn (Blueprint $t) => $t->dropColumn('description'));
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn(['parent_id', 'description', 'image']));
        Schema::table('articles', fn (Blueprint $t) => $t->dropColumn(['published_at', 'seo_title', 'seo_description', 'og_image']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['publish_status', 'published_at', 'accent', 'seo_title', 'seo_description', 'og_image', 'featured', 'microsite_draft']));
        Schema::dropIfExists('media');
        Schema::dropIfExists('site_contents');
    }
};
