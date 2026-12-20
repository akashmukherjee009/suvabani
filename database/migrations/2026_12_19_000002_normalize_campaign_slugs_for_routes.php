<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $campaigns = DB::table('campaigns')->select('id', 'slug')->get();

        foreach ($campaigns as $campaign) {
            if (preg_match('/\A[A-Za-z0-9_-]+\z/', $campaign->slug)) {
                continue;
            }

            $slug = Str::slug(str_replace(['/', '\\'], '-', $campaign->slug))
                ?: 'campaign-' . $campaign->id;
            $candidate = $slug;
            while (DB::table('campaigns')
                ->where('slug', $candidate)
                ->where('id', '!=', $campaign->id)
                ->exists()) {
                $candidate = $slug . '-' . $campaign->id;
                $slug = $candidate;
            }

            DB::table('campaigns')->where('id', $campaign->id)->update(['slug' => $candidate]);
        }
    }

    public function down(): void
    {
        // Normalized campaign slugs cannot be safely reversed.
    }
};
