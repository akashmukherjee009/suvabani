@extends('frontend.layouts.app')

@section('title', $campaign->title . ' | SUVABANI FOUNDATION')
@php
    $campaignMetaDescription = \Illuminate\Support\Str::limit(
        trim(strip_tags($campaign->short_description ?: ($campaign->description ?: ($campaign->story ?: 'Support this campaign with SUVABANI FOUNDATION.')))),
        200
    );
    $campaignFeaturedImage = $campaign->publicMediaPath($campaign->cover_media_path)
        ?: $campaign->media
            ->where('media_type', 'image')
            ->map(fn ($media) => $campaign->publicMediaPath($media->file_path))
            ->filter()
            ->first();
    $campaignCanonicalUrl = secure_url(route('campaigns.show', $campaign->slug, false));
    $campaignSocialImage = $campaignFeaturedImage
        ? secure_asset('storage/' . $campaignFeaturedImage)
        : secure_asset('assests/images/formlogo.png');
    $campaignSocialImagePath = $campaignFeaturedImage
        ? \Illuminate\Support\Facades\Storage::disk('public')->path($campaignFeaturedImage)
        : public_path('assests/images/formlogo.png');
    $campaignSocialImageDetails = @getimagesize($campaignSocialImagePath);
    if (!$campaignSocialImageDetails && $campaignFeaturedImage) {
        $campaignSocialImage = secure_asset('assests/images/formlogo.png');
        $campaignSocialImageDetails = @getimagesize(public_path('assests/images/formlogo.png'));
    }
    $campaignSocialImageType = $campaignSocialImageDetails['mime'] ?? 'image/png';
    $campaignVideoEmbedUrl = \App\Models\Campaign::videoEmbedUrlFor($campaign->video_url);
@endphp
@section('meta_description', $campaignMetaDescription)
@section('canonical_url', $campaignCanonicalUrl)
@push('meta')
    <meta property="og:title" content="{{ $campaign->title }}">
    <meta property="og:description" content="{{ $campaignMetaDescription }}">
    <meta property="og:image" content="{{ $campaignSocialImage }}">
    <meta property="og:image:secure_url" content="{{ $campaignSocialImage }}">
    <meta property="og:image:type" content="{{ $campaignSocialImageType }}">
    @if($campaignSocialImageDetails)
        <meta property="og:image:width" content="{{ $campaignSocialImageDetails[0] }}">
        <meta property="og:image:height" content="{{ $campaignSocialImageDetails[1] }}">
    @endif
    <meta property="og:image:alt" content="{{ $campaign->title }}">
    <meta property="og:url" content="{{ $campaignCanonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SUVABANI FOUNDATION">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $campaign->title }}">
    <meta name="twitter:description" content="{{ $campaignMetaDescription }}">
    <meta name="twitter:image" content="{{ $campaignSocialImage }}">
@endpush

@push('styles')
<style>
    .fundraiser-page { background:linear-gradient(180deg,#edf5ff 0,#f7faff 360px); padding:32px 0 64px; }
    .fundraiser-card { background:#fff; border:0; border-radius:20px; box-shadow:0 10px 32px rgba(0,43,92,.09); }
    .fundraiser-cover { width:100%; height:380px; object-fit:cover; border-radius:18px; }
    .fundraiser-sidebar { position:sticky; top:20px; }
    .fundraiser-progress { height:10px; }
    .campaign-media-carousel,
    .campaign-media-carousel img { height:clamp(240px, 42vw, 460px); }
    .campaign-media-carousel { border-radius:16px; overflow:hidden; background:#eaf2fb; }
    .campaign-media-carousel img { width:100%; object-fit:cover; }
    .campaign-media-carousel video { width:100%; height:100%; object-fit:contain; background:#102b46; }
    .campaign-media-thumbnails { display:flex; gap:8px; overflow-x:auto; padding:2px 0 4px; }
    .campaign-media-thumbnail { flex:0 0 78px; height:56px; padding:0; border:2px solid transparent; border-radius:8px; overflow:hidden; background:#eaf2fb; }
    .campaign-media-thumbnail.active { border-color:#003f88; }
    .campaign-media-thumbnail img { width:100%; height:100%; object-fit:cover; }
    .campaign-media-thumbnail video { width:100%; height:100%; object-fit:cover; pointer-events:none; }
    .campaign-media-thumbnail .video-icon { position:absolute; inset:0; display:grid; place-items:center; color:#fff; background:rgba(0,43,92,.35); }
    .campaign-video-frame { position:relative; width:100%; aspect-ratio:16 / 9; overflow:hidden; border-radius:16px; background:#102b46; }
    .campaign-video-frame iframe { position:absolute; inset:0; width:100%; height:100%; border:0; }
    .campaign-action { background:#003f88; border-color:#003f88; color:#fff; border-radius:12px; font-weight:700; }
    .campaign-action:hover, .campaign-action:focus { background:#002b5c; border-color:#002b5c; color:#fff; }
    .fundraiser-tabs .nav-link { color:#31577d; border:0; border-bottom:3px solid transparent; }
    .fundraiser-tabs .nav-link.active { color:#003f88; border-bottom-color:#003f88; background:transparent; }
    .fundraiser-sidebar .campaign-share-action { border-radius:12px; font-weight:700; color:#003f88; }
    .fundraiser-sidebar .campaign-share-action:hover,
    .fundraiser-sidebar .campaign-share-action:focus { color:#fff; }
    .fundraiser-page h1 { font-weight:800; letter-spacing:-.02em; }
    @media (max-width:767px) { .fundraiser-cover { height:240px; } .fundraiser-sidebar { position:static; } }
</style>
@endpush

@section('content')
<main class="fundraiser-page">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('campaigns.index') }}" class="text-decoration-none">&larr; All campaigns</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <article class="fundraiser-card p-3 p-md-4">
                    @php
                        $campaignSlides = $campaign->media
                            ->filter(fn ($media) => $campaign->publicMediaPath($media->file_path))
                            ->map(fn ($media) => [
                                'path' => $campaign->publicMediaPath($media->file_path),
                                'type' => $media->media_type,
                                'alt' => $media->caption ?: $campaign->title,
                            ]);
                        $coverPath = $campaign->publicMediaPath($campaign->cover_media_path);
                        if ($coverPath) {
                            $campaignSlides->prepend(['path' => $coverPath, 'type' => 'image', 'alt' => $campaign->title]);
                        }
                        if ($campaignSlides->isEmpty()) {
                            $campaignSlides->push([
                                'path' => 'assests/images/slide1.jpg',
                                'type' => 'image',
                                'alt' => $campaign->title,
                                'fallback' => true,
                            ]);
                        }
                    @endphp
                    @if($campaignSlides->isNotEmpty())
                        <div id="campaignDetailCarousel" class="carousel slide campaign-media-carousel mb-4" data-bs-ride="carousel">
                            @if($campaignSlides->count() > 1)
                                <div class="carousel-indicators">
                                    @foreach($campaignSlides as $slide)
                                        <button type="button" data-bs-target="#campaignDetailCarousel"
                                                data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                                                aria-label="Slide {{ $loop->iteration }}"></button>
                                    @endforeach
                                </div>
                            @endif
                            <div class="carousel-inner h-100">
                                @foreach($campaignSlides as $slide)
                                    <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }}">
                                        @if($slide['type'] === 'video')
                                            <video src="{{ asset('storage/'.$slide['path']) }}" controls preload="metadata"></video>
                                        @else
                                            <img src="{{ isset($slide['fallback']) ? asset($slide['path']) : asset('storage/'.$slide['path']) }}"
                                                 onerror="this.onerror=null;this.src='{{ asset('assests/images/slide1.jpg') }}';"
                                                 alt="{{ $slide['alt'] }}">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            @if($campaignSlides->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#campaignDetailCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#campaignDetailCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                        @if($campaignSlides->count() > 1)
                            <div class="campaign-media-thumbnails" aria-label="Campaign media thumbnails">
                                @foreach($campaignSlides as $slide)
                                    <button type="button" class="campaign-media-thumbnail position-relative {{ $loop->first ? 'active' : '' }}"
                                            data-bs-target="#campaignDetailCarousel" data-bs-slide-to="{{ $loop->index }}"
                                            aria-label="Show media {{ $loop->iteration }}">
                                        @if($slide['type'] === 'video')
                                            <video src="{{ asset('storage/'.$slide['path']) }}" muted preload="metadata"></video>
                                            <span class="video-icon"><i class="fas fa-play"></i></span>
                                        @else
                                            <img src="{{ isset($slide['fallback']) ? asset($slide['path']) : asset('storage/'.$slide['path']) }}"
                                                 onerror="this.onerror=null;this.src='{{ asset('assests/images/slide1.jpg') }}';" alt="">
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @endif
                    @if($campaignVideoEmbedUrl)
                        <section class="mb-4" aria-labelledby="campaign-video-heading">
                            <h2 class="h5 text-primary" id="campaign-video-heading">Campaign video</h2>
                            <div class="campaign-video-frame">
                                <iframe src="{{ $campaignVideoEmbedUrl }}"
                                        title="{{ $campaign->title }} campaign video"
                                        loading="lazy"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        sandbox="allow-scripts allow-same-origin allow-presentation"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                            </div>
                        </section>
                    @endif
                    <div class="small text-uppercase text-secondary mb-2">
                        {{ $campaign->category?->name ?? 'Community project' }}
                        @if($campaign->location) · {{ $campaign->location }} @endif
                    </div>
                    <h1 class="h2 text-primary">{{ $campaign->title }}</h1>
                    @if($campaign->beneficiary_name)
                        <p class="text-muted mb-3">Supporting {{ $campaign->beneficiary_name }}</p>
                    @endif
                    @if($campaign->short_description)
                        <p class="lead">{{ $campaign->short_description }}</p>
                    @endif

                    <ul class="nav nav-tabs fundraiser-tabs mb-4" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#story" type="button">About</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#updates" type="button">Updates</button></li>
                    </ul>

                    <div class="tab-content">
                        <section class="tab-pane fade show active" id="story">
                            @foreach([
                                'story' => 'The story',
                                'why_funding' => 'Why support this project?',
                                'fund_utilization' => 'How funds will be used',
                                'milestones' => 'Milestones',
                            ] as $field => $heading)
                                @if($campaign->{$field})
                                    <h2 class="h5 text-primary mt-4">{{ $heading }}</h2>
                                    <div style="white-space:pre-line;">{{ $campaign->{$field} }}</div>
                                @endif
                            @endforeach
                            @if(!$campaign->story && !$campaign->description)
                                <p class="text-muted">Project details will be updated soon.</p>
                            @endif
                            @if($campaign->description)
                                <div class="mt-4" style="white-space:pre-line;">{{ $campaign->description }}</div>
                            @endif
                        </section>
                        <section class="tab-pane fade" id="updates">
                            @forelse($campaign->updates as $update)
                                <article class="border-bottom pb-3 mb-3">
                                    <h3 class="h6">{{ $update->title }}</h3>
                                    <small class="text-muted">{{ $update->published_at?->format('d M Y') }}</small>
                                    <p class="mb-0 mt-2" style="white-space:pre-line;">{{ $update->description }}</p>
                                    @if($update->image_path)
                                        <img src="{{ asset('storage/'.$update->image_path) }}" alt="{{ $update->title }}" class="img-fluid rounded mt-2">
                                    @endif
                                </article>
                            @empty
                                <p class="text-muted">No updates published yet.</p>
                            @endforelse
                        </section>
                    </div>
                    <section class="mt-4" aria-labelledby="campaign-supporters-heading">
                        <h2 class="h5 text-primary" id="campaign-supporters-heading">Recent supporters</h2>
                        @forelse($donors as $supporter)
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>{{ $supporter->anonymous || !$supporter->donor_name ? 'Anonymous supporter' : $supporter->donor_name }}</span>
                                <strong>₹{{ number_format($supporter->amount, 0) }}</strong>
                            </div>
                        @empty
                            <p class="text-muted">Be the first to support this project.</p>
                        @endforelse
                    </section>
                </article>
            </div>

            <div class="col-lg-4">
                @php($raised = $campaign->totalDonations())
                @php($progress = $campaign->progressPercentage())
                <aside class="fundraiser-card fundraiser-sidebar p-4">
                    <div class="d-flex justify-content-between align-items-end">
                        <div><div class="h3 mb-0 text-primary">₹{{ number_format($raised / 100, 0) }}</div><small class="text-muted">raised</small></div>
                        <div class="text-end"><strong>₹{{ number_format($campaign->goal_amount / 100, 0) }}</strong><br><small class="text-muted">goal</small></div>
                    </div>
                    <div class="progress fundraiser-progress my-3">
                        <div class="progress-bar bg-success" style="width:{{ $progress }}%"></div>
                    </div>
                    <div class="small text-muted mb-4">{{ number_format($progress, 1) }}% funded · {{ $campaign->donorCount() }} supporters</div>
                    <button type="button" class="btn btn-outline-primary btn-lg w-100 mb-2 campaign-share-action"
                            data-campaign-share
                            data-share-title="{{ $campaign->title }}"
                            data-share-beneficiary="{{ $campaign->beneficiary_name }}"
                            data-share-location="{{ $campaign->location }}"
                            data-share-description="{{ \Illuminate\Support\Str::limit(trim(strip_tags($campaign->short_description ?: ($campaign->description ?: ($campaign->story ?? '')))), 280) }}"
                            data-share-goal="{{ number_format($campaign->goal_amount / 100, 0) }}"
                            data-share-url="{{ $campaignCanonicalUrl }}">
                        <i class="fas fa-share-alt me-1"></i> Share campaign
                    </button>
                    <a href="{{ route('donate', ['campaign' => $campaign->slug]) }}" class="btn campaign-action btn-lg w-100">Donate now</a>
                    @if($campaign->end_date)
                        <p class="small text-center text-muted mt-3 mb-0">Fundraising ends {{ $campaign->end_date->format('d M Y') }}</p>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</main>
@include('frontend.partials.campaign-share')
@endsection

@push('scripts')
<script>
document.getElementById('campaignDetailCarousel')?.addEventListener('slid.bs.carousel', event => {
    document.querySelectorAll('.campaign-media-thumbnail').forEach((thumbnail, index) => {
        thumbnail.classList.toggle('active', index === event.to);
    });
});
</script>
@endpush
