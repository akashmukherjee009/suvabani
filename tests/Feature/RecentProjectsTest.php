<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Project;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecentProjectsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('image')->nullable();
            $table->string('type')->default('image');
            $table->string('video_url')->nullable();
            $table->timestamps();
        });

        Schema::create('home_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('youtube_url');
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function test_homepage_shows_every_active_project_in_latest_first_order(): void
    {
        foreach (['First', 'Second', 'Third', 'Fourth'] as $title) {
            Project::create([
                'title' => $title,
                'slug' => strtolower($title),
                'category' => 'Food Distribution',
                'description' => $title . ' details',
                'image_path' => 'projects/' . strtolower($title) . '.jpg',
                'url' => 'https://example.test/' . strtolower($title),
                'is_active' => true,
            ]);
        }
        Project::create([
            'title' => 'Hidden project',
            'slug' => 'hidden',
            'category' => 'Education for All',
            'image_path' => 'projects/hidden.jpg',
            'is_active' => false,
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $content = $response->getContent();
        $projectsStart = strpos($content, '<section class="projects');
        $galleryStart = strpos($content, '<!-- GALLERY -->', $projectsStart);
        $projectsSection = substr($content, $projectsStart, $galleryStart - $projectsStart);

        $this->assertStringContainsString('Fourth', $projectsSection);
        $this->assertStringContainsString('First details', $projectsSection);
        $this->assertStringNotContainsString('Food Distribution', $projectsSection);
        $this->assertStringNotContainsString('Hidden project', $projectsSection);
        $this->assertSame(4, substr_count($projectsSection, 'class="card h-100 shadow-sm rounded overflow-hidden text-decoration-none"'));
        $this->assertLessThan(strpos($projectsSection, 'First'), strpos($projectsSection, 'Fourth'));
        $this->assertStringContainsString('https://example.test/fourth', $projectsSection);
    }

    public function test_project_title_is_not_repeated_as_category_or_description(): void
    {
        Project::create([
            'title' => 'Road work',
            'slug' => 'road-work',
            'category' => 'Road work',
            'description' => 'Road work',
            'image_path' => 'projects/road-work.jpg',
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $content = $response->getContent();
        $projectsStart = strpos($content, '<section class="projects');
        $galleryStart = strpos($content, '<!-- GALLERY -->', $projectsStart);
        $projectsSection = substr($content, $projectsStart, $galleryStart - $projectsStart);

        $this->assertSame(1, substr_count($projectsSection, '>Road work</h3>'));
        $this->assertStringNotContainsString('Road work</p>', $projectsSection);
    }

    public function test_gallery_photo_upload_saves_its_path_and_metadata_to_the_database(): void
    {
        Storage::fake('public');
        $this->withoutMiddleware();

        $response = $this->post(route('dashboard.gallery.store'), [
            'title' => 'Community meal',
            'category' => 'Food Distribution',
            'type' => 'image',
            'image' => UploadedFile::fake()->image('community-meal.jpg'),
        ]);

        $response->assertRedirect(route('dashboard.gallery'));

        $galleryItem = Gallery::where('title', 'Community meal')->firstOrFail();
        $this->assertSame('Food Distribution', $galleryItem->category);
        $this->assertSame('image', $galleryItem->type);
        $this->assertNotEmpty($galleryItem->image);
        Storage::disk('public')->assertExists($galleryItem->image);
    }
}
