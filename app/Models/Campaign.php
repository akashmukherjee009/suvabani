<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Campaign extends Model
{
    use SoftDeletes;

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'short_description',
        'description',
        'goal_amount', // stored in paise
        'start_date',
        'end_date',
        'status',
        'cover_media_path',
        'display_order',
        'published_at',
        'beneficiary_name',
        'location',
        'story',
        'why_funding',
        'fund_utilization',
        'milestones',
        'video_url',
        'minimum_donation_amount',
        'is_featured',
        'visibility',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(CampaignCategory::class);
    }

    public function media()
    {
        return $this->hasMany(CampaignMedia::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function updates()
    {
        return $this->hasMany(CampaignUpdate::class);
    }

    public function publicMediaPath(?string $path): ?string
    {
        $path = str_replace('\\', '/', trim((string) $path));
        $path = ltrim($path, '/');
        $path = preg_replace('#^(?:(?:storage/app/public|public/storage|storage|public)/)+#i', '', $path);

        if ($path === '' || in_array('..', explode('/', $path), true)) {
            return null;
        }

        return Storage::disk('public')->exists($path) ? $path : null;
    }

    public static function videoEmbedUrlFor(mixed $url): ?string
    {
        if (!is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));
        if (
            !is_array($parts)
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['port'])
        ) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $videoId = null;

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            if ($path === 'watch') {
                parse_str($parts['query'] ?? '', $query);
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('#^(?:shorts|embed|live)/([A-Za-z0-9_-]{11})$#', $path, $matches)) {
                $videoId = $matches[1];
            }

            if (is_string($videoId) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $videoId)) {
                return 'https://www.youtube-nocookie.com/embed/' . $videoId;
            }

            return null;
        }

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            if (preg_match('/\A([A-Za-z0-9_-]{11})\z/', $path, $matches)) {
                return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
            }

            return null;
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com'], true)) {
            $videoId = $path;
        } elseif ($host === 'player.vimeo.com' && preg_match('#^video/([0-9]+)$#', $path, $matches)) {
            $videoId = $matches[1];
        }

        return is_string($videoId) && preg_match('/\A[0-9]{1,20}\z/', $videoId)
            ? 'https://player.vimeo.com/video/' . $videoId
            : null;
    }

    /**
     * Calculate total amount raised (in paise) from successful donations.
     */
    public function totalDonations(): int
    {
        return $this->donations()
            ->whereIn('payment_status', ['Paid', 'paid'])
            ->sum('amount') * 100;
    }

    public function donorCount(): int
    {
        return $this->donations()
            ->whereIn('payment_status', ['Paid', 'paid'])
            ->count();
    }

    /**
     * Percentage of goal achieved.
     */
    public function progressPercentage(): float
    {
        if ($this->goal_amount == 0) return 0;
        return min(100, ($this->totalDonations() / $this->goal_amount) * 100);
    }
}
?>
