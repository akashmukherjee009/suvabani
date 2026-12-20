<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\VolunteerInquiryController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Frontend\CampaignController as FrontendCampaignController;
use App\Http\Controllers\HeroBannerController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::view('/join', 'frontend.join')->name('join');
Route::view('/terms', 'frontend.terms')->name('terms');
Route::view('/member-search', 'frontend.member_search')->name('member.search.page');

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| DONATION
|--------------------------------------------------------------------------
*/

Route::get('/donate', [DonationController::class, 'create'])->name('donate');
Route::post('/donate', [DonationController::class, 'store'])->name('donate.store');
Route::post('/create-order', [DonationController::class, 'createOrder']);
Route::post('/validate-donation', [DonationController::class, 'validateForm']); // ✅ ADD THIS
Route::get('/donation/invoice/{id}', [DonationController::class, 'downloadInvoice'])->name('donation.invoice');

/*
|--------------------------------------------------------------------------
| MEMBERSHIP (USER)
|--------------------------------------------------------------------------
*/

Route::post('/membership/submit', [MembershipController::class, 'submit'])->name('membership.submit');
Route::post('/validate-membership', [MembershipController::class, 'validateForm']);
Route::post('/create-membership-subscription', [MembershipController::class, 'createSubscription']);

Route::post('/membership/search', [MembershipController::class, 'searchMember'])->name('membership.search');

Route::get('/membership/download/{id}', [MembershipController::class, 'downloadCard'])->name('membership.download');

// View single member card (used when multiple members share same phone)
Route::get('/membership/view/{id}', [MembershipController::class, 'viewMemberCard'])->name('member.download.single');

/*
|--------------------------------------------------------------------------
| RAZORPAY WEBHOOK
|--------------------------------------------------------------------------
*/

Route::post('/razorpay/webhook', [MembershipController::class, 'handleWebhook']);

/*
|--------------------------------------------------------------------------
| 80G CERTIFICATE
|--------------------------------------------------------------------------
*/
// Show page
Route::get('/80g-certificate', [DonationController::class, 'show80GForm'])->name('80g.form');
Route::post('/80g-certificate/search', [DonationController::class, 'search80G'])->name('80g.search');
Route::get('/80g-certificate/download/{id}', [DonationController::class, 'download80G'])->name('80g.download');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/volunteers', [VolunteerController::class, 'index'])->name('volunteers');
Route::post('/volunteer-inquiries', [VolunteerInquiryController::class, 'store'])
    ->name('volunteer_inquiries.store');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard')->middleware('admin.auth')->group(function(){

    // List
    Route::get('/volunteers', [VolunteerController::class, 'adminIndex'])
        ->name('dashboard.volunteers');

    // Create form
    Route::get('/volunteers/create', [VolunteerController::class, 'create'])
        ->name('dashboard.volunteers.create');

    // Store
    Route::post('/volunteers', [VolunteerController::class, 'store'])
        ->name('dashboard.volunteers.store');

    // Edit form (REST-style)
    Route::get('/volunteers/{id}/edit', [VolunteerController::class, 'edit'])
        ->name('dashboard.volunteers.edit');

    // Update
    Route::put('/volunteers/{id}', [VolunteerController::class, 'update'])
        ->name('dashboard.volunteers.update');

    // Delete
    Route::delete('/volunteers/{id}', [VolunteerController::class, 'destroy'])
        ->name('dashboard.volunteers.delete');
});

Route::prefix('dashboard')->middleware('admin.auth')->group(function () {
    Route::get('/volunteer-inquiries', [VolunteerInquiryController::class, 'adminIndex'])
        ->name('dashboard.volunteer_inquiries');
    Route::get('/volunteer-inquiries/{id}/profile-photo', [VolunteerInquiryController::class, 'downloadProfilePhoto'])
        ->name('dashboard.volunteer_inquiries.profile_photo');
    Route::get('/volunteer-inquiries/{id}/{document}', [VolunteerInquiryController::class, 'downloadDocument'])
        ->whereIn('document', ['aadhar', 'aadhar-front', 'aadhar-back', 'pan', 'photo'])
        ->name('dashboard.volunteer_inquiries.document');
    Route::get('/volunteer-inquiries/{id}/download', [VolunteerInquiryController::class, 'downloadPdf'])
        ->name('dashboard.volunteer_inquiries.download');
    Route::delete('/volunteer-inquiries/{id}', [VolunteerInquiryController::class, 'destroy'])
        ->name('dashboard.volunteer_inquiries.delete');
});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL (PROTECT THIS WITH MIDDLEWARE)
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | MEMBERS
    |--------------------------------------------------------------------------
    */

    Route::get('/members', [MembershipController::class, 'adminIndex'])->name('dashboard.members');

    Route::get('/members/view/{id}', [MembershipController::class, 'view'])->name('dashboard.members.view');

    Route::get('/members/edit/{id}', [MembershipController::class, 'edit'])->name('dashboard.members.edit');

    Route::post('/members/update/{id}', [MembershipController::class, 'update'])->name('dashboard.members.update');

    Route::delete('/members/delete/{id}', [MembershipController::class, 'destroy'])->name('dashboard.members.delete');

    // APPROVE / REJECT / CANCEL AUTOPAY
    Route::post('/members/approve/{id}', [MembershipController::class, 'approve'])->name('dashboard.members.approve');

    Route::post('/members/reject/{id}', [MembershipController::class, 'reject'])->name('dashboard.members.reject');

    Route::post('/members/cancel-subscription/{id}', [MembershipController::class, 'cancelSubscription'])->name('dashboard.members.cancel');

    /*
    |--------------------------------------------------------------------------
    | CONTACT MESSAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/messages', [DashboardController::class, 'messages'])->name('dashboard.messages');

    Route::delete('/messages/{id}', [DashboardController::class, 'deleteMessage'])->name('dashboard.messages.delete');

    /*
    |--------------------------------------------------------------------------
    | DONORS
    |--------------------------------------------------------------------------
    */

    Route::get('/donors', [DonationController::class, 'adminIndex'])->name('dashboard.donors');

    Route::get('/donors/view/{id}', [DonationController::class, 'viewDonor'])->name('dashboard.donors.view');

    Route::get('/donors/edit/{id}', [DonationController::class, 'editDonor'])->name('dashboard.donors.edit');

    Route::post('/donors/update/{id}', [DonationController::class, 'updateDonor'])->name('dashboard.donors.update');

    Route::delete('/donors/delete/{id}', [DonationController::class, 'deleteDonor'])->name('dashboard.donors.delete');

    /*
    |--------------------------------------------------------------------------
    | HOME VIDEO
    |--------------------------------------------------------------------------
    */
    Route::get('/home-video', [DashboardController::class, 'editHomeVideo'])->name('dashboard.home_video');
    Route::post('/home-video', [DashboardController::class, 'updateHomeVideo'])->name('dashboard.home_video.update');


});

    // Campaign admin routes
    Route::prefix('dashboard')->name('dashboard.')->middleware('admin.auth')->group(function () {
            Route::resource('hero-banners', HeroBannerController::class)->except(['show'])->names('hero_banners');
            Route::resource('campaigns', AdminCampaignController::class)->except(['show']);
        Route::post('campaigns/{campaign}/publish', [AdminCampaignController::class, 'publish'])->name('campaigns.publish');
        Route::post('campaigns/{campaign}/unpublish', [AdminCampaignController::class, 'unpublish'])->name('campaigns.unpublish');
        Route::post('campaigns/{campaign}/feature', [AdminCampaignController::class, 'feature'])->name('campaigns.feature');
        Route::get('campaigns/{campaign}/updates', [AdminCampaignController::class, 'updates'])->name('campaigns.updates');
        Route::get('campaigns/{campaign}/donors', [AdminCampaignController::class, 'donors'])->name('campaigns.donors');
        Route::post('campaigns/{campaign}/updates', [AdminCampaignController::class, 'storeUpdate'])->name('campaigns.updates.store');
        Route::delete('campaign-updates/{update}', [AdminCampaignController::class, 'destroyUpdate'])->name('campaigns.updates.delete');
    });

    // Public campaign routes
    Route::get('/campaigns', [FrontendCampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{slug}', [FrontendCampaignController::class, 'show'])
        ->where('slug', '[A-Za-z0-9_-]+')
        ->name('campaigns.show');

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GoverningBodyController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC GALLERY
|--------------------------------------------------------------------------
*/
Route::get('/gallery', [GalleryController::class, 'index'])
    ->name('gallery');


/*
|--------------------------------------------------------------------------
| ADMIN GALLERY
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->middleware('admin.auth')->group(function(){

    // List
    Route::get('/gallery', [GalleryController::class, 'adminIndex'])
        ->name('dashboard.gallery');

    // Create form
    Route::get('/gallery/create', [GalleryController::class, 'create'])
        ->name('dashboard.gallery.create');

    // Store
    Route::post('/gallery', [GalleryController::class, 'store'])
        ->name('dashboard.gallery.store');

    // Edit form
    Route::get('/gallery/{id}/edit', [GalleryController::class, 'edit'])
        ->name('dashboard.gallery.edit');

    // Update
    Route::put('/gallery/{id}', [GalleryController::class, 'update'])
        ->name('dashboard.gallery.update');

    // Delete
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])
        ->name('dashboard.gallery.delete');
});


/*
|--------------------------------------------------------------------------
| ADMIN GOVERNING BODY
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->middleware('admin.auth')->group(function(){

    Route::resource('projects', ProjectController::class)->except(['show'])
        ->names('dashboard.projects');

    Route::get('/governing-body', [GoverningBodyController::class, 'index'])
        ->name('dashboard.governing_body.index');

    Route::get('/governing-body/create', [GoverningBodyController::class, 'create'])
        ->name('dashboard.governing_body.create');

    Route::post('/governing-body', [GoverningBodyController::class, 'store'])
        ->name('dashboard.governing_body.store');

    Route::get('/governing-body/{id}/edit', [GoverningBodyController::class, 'edit'])
        ->name('dashboard.governing_body.edit');

    Route::put('/governing-body/{id}', [GoverningBodyController::class, 'update'])
        ->name('dashboard.governing_body.update');

    Route::delete('/governing-body/{id}', [GoverningBodyController::class, 'destroy'])
        ->name('dashboard.governing_body.delete');
});


/*
|--------------------------------------------------------------------------
| PUBLIC NOTICE ROUTES (accessible by all guests)
|--------------------------------------------------------------------------
*/

Route::get('/notices/{id}/view', [NoticeController::class, 'view'])->name('notices.view');
Route::get('/notices/{id}/download', [NoticeController::class, 'download'])->name('notices.download');


/*
|--------------------------------------------------------------------------
| ADMIN NOTICE ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard')->middleware('admin.auth')->group(function () {

    Route::get('/notices', [NoticeController::class, 'adminIndex'])
        ->name('dashboard.notices');

    Route::get('/notices/create', [NoticeController::class, 'create'])
        ->name('dashboard.notices.create');

    Route::post('/notices', [NoticeController::class, 'store'])
        ->name('dashboard.notices.store');

    Route::get('/notices/{id}/edit', [NoticeController::class, 'edit'])
        ->name('dashboard.notices.edit');

    Route::put('/notices/{id}', [NoticeController::class, 'update'])
        ->name('dashboard.notices.update');

    Route::delete('/notices/{id}', [NoticeController::class, 'destroy'])
        ->name('dashboard.notices.delete');
});


Route::get('/test-invoice', function () {

    $donation = (object)[
        'name' => 'Test User',
        'amount' => 500,
        'phone'=> 1234567890,
        'email'=> 'a@g.c',
        'donation_purpose'=>'sgfshd',
        'receipt_number' => 'TEST-1234',
        'created_at' => now(),
        'razorpay_payment_id' => 'TESTPAY123'
    ];

    $pdf = Pdf::loadView('frontend.invoice_pdf', compact('donation'));

    return $pdf->download('test_invoice.pdf');
});
