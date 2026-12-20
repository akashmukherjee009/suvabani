<?php

namespace Tests\Feature;

use App\Models\Campaign;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampaignPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('campaign_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->bigInteger('goal_amount');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->string('status')->default('published');
            $table->string('cover_media_path')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->string('beneficiary_name')->nullable();
            $table->string('location')->nullable();
            $table->text('story')->nullable();
            $table->text('why_funding')->nullable();
            $table->text('fund_utilization')->nullable();
            $table->text('milestones')->nullable();
            $table->string('video_url')->nullable();
            $table->bigInteger('minimum_donation_amount')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('visibility')->default('public');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('campaign_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->string('media_type');
            $table->string('file_path');
            $table->string('thumbnail_path')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('caption')->nullable();
            $table->integer('display_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('campaign_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->string('title');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->string('payment_status');
            $table->decimal('amount', 10, 2);
            $table->string('donor_name')->nullable();
            $table->boolean('anonymous')->default(false);
            $table->dateTime('donation_date')->nullable();
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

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
    }

    public function test_campaign_response_has_dynamic_social_metadata_and_canonical_url(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put(
            'campaigns/trisha.jpg',
            file_get_contents(public_path('assests/images/formlogo.png'))
        );

        $campaign = Campaign::create([
            'title' => 'Help Trisha',
            'slug' => 'help-trisha',
            'short_description' => 'Urgent <strong>treatment</strong> support.',
            'goal_amount' => 60000000,
            'status' => 'published',
            'visibility' => 'public',
            'cover_media_path' => 'campaigns/trisha.jpg',
            'beneficiary_name' => 'Trisha Hotkar',
            'location' => 'Kolhapur',
        ]);

        $response = $this->get(route('campaigns.show', $campaign->slug));

        $response->assertOk()
            ->assertSee('<meta property="og:title" content="Help Trisha">', false)
            ->assertSee('<meta property="og:description" content="Urgent treatment support.">', false)
            ->assertSee('<meta property="og:image" content="https://localhost/storage/campaigns/trisha.jpg">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<link rel="canonical" href="https://localhost/campaigns/help-trisha">', false)
            ->assertDontSee('<strong>treatment</strong>', false);
    }

    public function test_malformed_campaign_paths_return_a_not_found_response(): void
    {
        $this->get('/campaigns//Donate/view')->assertNotFound();
        $this->get('/campaigns/Donate/view')->assertNotFound();
    }

    public function test_existing_campaign_slugs_are_normalized_without_creating_duplicates(): void
    {
        $invalidSlugCampaign = Campaign::create([
            'title' => 'Legacy campaign',
            'slug' => '/Donate/view',
            'goal_amount' => 10000,
            'status' => 'published',
            'visibility' => 'public',
        ]);
        Campaign::create([
            'title' => 'Campaign already using normalized slug',
            'slug' => 'donate-view',
            'goal_amount' => 10000,
            'status' => 'published',
            'visibility' => 'public',
        ]);

        $normalizeSlugs = require database_path('migrations/2026_12_19_000002_normalize_campaign_slugs_for_routes.php');
        $normalizeSlugs->up();

        $normalizedSlug = Campaign::findOrFail($invalidSlugCampaign->id)->slug;
        $this->assertSame('donate-view-' . $invalidSlugCampaign->id, $normalizedSlug);
        $this->assertSame('/campaigns/' . $normalizedSlug, route('campaigns.show', $normalizedSlug, false));
        $this->assertStringNotContainsString('//', route('campaigns.show', $normalizedSlug, false));
    }

    public function test_campaign_card_and_donation_page_preserve_and_encode_legacy_campaign_value_once(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put(
            'campaigns/trisha.jpg',
            file_get_contents(public_path('assests/images/formlogo.png'))
        );
        $campaign = Campaign::create([
            'title' => 'Help Trisha',
            'slug' => '/Donate/view',
            'short_description' => 'Support urgent care.',
            'goal_amount' => 60000000,
            'status' => 'published',
            'visibility' => 'public',
            'is_featured' => true,
            'cover_media_path' => 'storage/campaigns/trisha.jpg',
        ]);

        $expectedDonateUrl = route('donate', ['campaign' => $campaign->slug]);
        $this->assertSame('/donate?campaign=%2FDonate%2Fview', route('donate', ['campaign' => $campaign->slug], false));
        Campaign::create([
            'title' => 'Another cause',
            'slug' => 'another-cause',
            'goal_amount' => 10000,
            'status' => 'published',
            'visibility' => 'public',
            'is_featured' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-campaign-url="' . $expectedDonateUrl . '"', false)
            ->assertSee('src="' . asset('storage/campaigns/trisha.jpg') . '"', false)
            ->assertSee('src="' . asset('assests/images/slide1.jpg') . '"', false)
            ->assertSee('data-campaign-url="' . route('donate', ['campaign' => 'another-cause']) . '"', false);

        $this->get($expectedDonateUrl)
            ->assertOk()
            ->assertSee('name="campaign_id" value="' . $campaign->id . '"', false)
            ->assertSee('Help Trisha');
    }
}
