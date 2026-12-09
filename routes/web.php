<?php

use App\Exports\PropertyBulkTemplateExport;
use App\Livewire\Admin\AdminAdvertisements;
use App\Livewire\Admin\AdminBlog;
use App\Livewire\Admin\AdminBlogPostCreate;
use App\Livewire\Admin\AdminBlogPostEdit;
use App\Livewire\Admin\AdminBlogPostShow;
use App\Livewire\Admin\AdminCouponCreate;
use App\Livewire\Admin\AdminCouponEdit;
use App\Livewire\Admin\AdminCoupons;
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\AdminFaqs;
use App\Livewire\Admin\AdminModerations;
use App\Livewire\Admin\AdminPayments;
use App\Livewire\Admin\AdminPromotions;
use App\Livewire\Admin\AdminProperties;
use App\Livewire\Admin\AdminPropertyDetails;
use App\Livewire\Admin\AdminUserDetails;
use App\Livewire\Admin\AdminUsers;
use App\Livewire\Admin\Settings\AdminCategories;
use App\Livewire\Admin\Settings\AdminCountries;
use App\Livewire\Admin\Settings\AdminGeneral;
use App\Livewire\Admin\Settings\AdminAdvertisementSettings;
use App\Livewire\Admin\Settings\AdminCurrencies;
use App\Livewire\Admin\Settings\AdminPromotionPlans;
use App\Livewire\Admin\Settings\AdminRolesPermissions;
use App\Livewire\Admin\Settings\AdminStaff;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Buyer\Profile;
use App\Livewire\Guest\About;
use App\Livewire\Guest\Advertise;
use App\Livewire\Guest\BlogPost;
use App\Livewire\Guest\BlogRoll;
use App\Livewire\Guest\CompletedProperty;
use App\Livewire\Guest\Contact;
use App\Livewire\Guest\Facilities;
use App\Livewire\Guest\LandedProperty;
use App\Livewire\Guest\Pricing;
use App\Livewire\Guest\PrivacyPolicy;
use App\Livewire\Guest\PropertyShow;
use App\Livewire\Guest\RentLease;
use App\Livewire\Guest\ShortLet;
use App\Livewire\Guest\TermsOfService;
use App\Livewire\Guest\UncompletedProperty;
use App\Livewire\Guest\Welcome;
use App\Livewire\Member\Bookmarks;
use App\Livewire\Member\Dashboard as MemberDashboard;
use App\Livewire\Member\Notifications as MemberNotifications;
use App\Livewire\Member\Promotions as MemberPromotions;
use App\Livewire\Seller\Checkout as SellerCheckout;
use App\Livewire\Seller\DeleteProperty as SellerDeleteProperty;
use App\Livewire\Seller\Documents;
use App\Livewire\Seller\ListedProperties;
use App\Livewire\Seller\ListProperty;
use App\Livewire\Seller\PaymentCallback;
use App\Livewire\Seller\PropertyDetails as SellerPropertyDetails;
use App\Models\Role;
use Illuminate\Support\Facades\Route;
use Ixudra\Curl\Facades\Curl;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', Welcome::class)->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('register', Register::class)->name('register');
});

require __DIR__.'/auth.php';

/* Guest Routes */
Route::get('about', About::class)->name('about');
Route::get('contact', Contact::class)->name('contact');
Route::get('advertise', Advertise::class)->name('advertise');
Route::get('pricing', Pricing::class)->name('pricing');
Route::get('privacy-policy', PrivacyPolicy::class)->name('privacy-policy');
Route::get('terms-of-service', TermsOfService::class)->name('terms-of-service');

/* Blog Routes */
Route::get('blog', BlogRoll::class)->name('blog');
Route::get('blog/post/{post}', BlogPost::class)->name('post');

/* Properties */
Route::get('landed-properties', LandedProperty::class)->name('landed-properties');
Route::get('uncompleted-properties', UncompletedProperty::class)->name('uncompleted-properties');
Route::get('completed-properties', CompletedProperty::class)->name('completed-properties');
Route::get('facilities', Facilities::class)->name('facilities');
Route::get('rent-lease', RentLease::class)->name('rent-lease');
Route::get('short-lets', ShortLet::class)->name('short-lets');

Route::redirect('admin-dashboard', '/admin/dashboard', 301);

Route::middleware(['auth', 'verification'])->group(function () {
    Route::get('list-property', ListProperty::class)->name('list-property');

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('dashboard', MemberDashboard::class)->name('dashboard');
        Route::get('profile', Profile::class)->name('profile');
        Route::get('bookmarks', Bookmarks::class)->name('bookmarks');
        Route::get('notifications', MemberNotifications::class)->name('notifications');
        Route::get('promotions', MemberPromotions::class)->name('promotions');
    });

    Route::prefix('seller')->name('seller.')->group(function () {
        Route::get('listed-properties', ListedProperties::class)->name('listed-properties');
        Route::get('properties/{property}', SellerPropertyDetails::class)->whereNumber('property')->name('properties.show');
        Route::get('properties/{property}/delete', SellerDeleteProperty::class)->whereNumber('property')->name('properties.delete');
        Route::get('checkout/{payment}', SellerCheckout::class)->whereNumber('payment')->name('checkout');
        Route::get('payment/callback', PaymentCallback::class)->name('payment.callback');
        Route::get('bulk-template', fn () => Excel::download(new PropertyBulkTemplateExport, 'property-listings-template.xlsx'))->name('bulk-template.download');
        Route::get('documents', Documents::class)->name('documents');
    });

    Route::permanentRedirect('seller/dashboard', '/account/dashboard')->name('seller.dashboard');
    Route::permanentRedirect('seller/profile', '/account/profile')->name('seller.profile');
    Route::permanentRedirect('seller/subscriptions', '/account/promotions')->name('seller.subscriptions');
    Route::permanentRedirect('seller/transactions', '/account/promotions')->name('seller.transactions');

    Route::permanentRedirect('buyer/dashboard', '/account/dashboard')->name('buyer.dashboard');
    Route::permanentRedirect('buyer/profile', '/account/profile')->name('buyer.profile');
    Route::permanentRedirect('buyer/favourites', '/account/bookmarks')->name('buyer.favourites');
    Route::permanentRedirect('buyer/security', '/account/profile?tab=security')->name('buyer.security');
    Route::permanentRedirect('buyer/property-alerts', '/account/profile?tab=notifications')->name('buyer.property-alerts');
    Route::permanentRedirect('buyer/blog-subscriptions', '/account/profile?tab=notifications')->name('buyer.blog-subscriptions');
    Route::permanentRedirect('buyer/saved-blog-posts', '/account/dashboard')->name('buyer.saved-blog-posts');

    Route::post('properties/{property}/bookmark', \App\Http\Controllers\TogglePropertyBookmark::class)
        ->name('properties.bookmark.toggle');
});

$adminRoles = implode(',', [
    Role::SLUG_SUPER_ADMIN,
    Role::SLUG_PROPERTY_MANAGER,
    Role::SLUG_PROMOTION_MANAGER,
    Role::SLUG_CONTENT_MANAGER,
    Role::SLUG_SUPPORT,
]);

Route::middleware(['auth', 'verification', 'admin:'.$adminRoles])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('profile', Profile::class)->name('profile');

    Route::middleware('admin:'.Role::SLUG_SUPER_ADMIN.','.Role::SLUG_PROPERTY_MANAGER)->group(function () {
        Route::get('moderations', AdminModerations::class)->name('moderations');
        Route::get('properties', AdminProperties::class)->name('properties');
        Route::get('properties/{property:slug}', AdminPropertyDetails::class)->name('properties.show');
    });

    Route::middleware('admin:'.Role::SLUG_SUPER_ADMIN.','.Role::SLUG_SUPPORT)->group(function () {
        Route::get('users', AdminUsers::class)->name('users');
        Route::get('users/{user}', AdminUserDetails::class)->whereNumber('user')->name('users.show');
        Route::get('payments', AdminPayments::class)->name('payments');
    });

    Route::middleware('admin:'.Role::SLUG_SUPER_ADMIN.','.Role::SLUG_PROMOTION_MANAGER)->group(function () {
        Route::get('promotions', AdminPromotions::class)->name('promotions');
        Route::get('coupons', AdminCoupons::class)->name('coupons');
        Route::get('coupons/create', AdminCouponCreate::class)->name('coupons.create');
        Route::get('coupons/{coupon}/edit', AdminCouponEdit::class)->whereNumber('coupon')->name('coupons.edit');
    });

    Route::middleware('admin:'.Role::SLUG_SUPER_ADMIN.','.Role::SLUG_CONTENT_MANAGER)->group(function () {
        Route::get('blog', AdminBlog::class)->name('blog');
        Route::get('blog/create', AdminBlogPostCreate::class)->name('blog.create');
        Route::get('blog/{post}', AdminBlogPostShow::class)->whereNumber('post')->name('blog.show');
        Route::get('blog/{post}/edit', AdminBlogPostEdit::class)->whereNumber('post')->name('blog.edit');
        Route::get('faqs', AdminFaqs::class)->name('faqs');
        Route::get('advertisements', AdminAdvertisements::class)->name('advertisements');
    });

    Route::middleware('admin:'.Role::SLUG_SUPER_ADMIN)->prefix('settings')->name('settings.')->group(function () {
        Route::get('general', AdminGeneral::class)->name('general');
        Route::get('categories', AdminCategories::class)->name('categories');
        Route::get('currencies', AdminCurrencies::class)->name('currencies');
        Route::get('advertising', AdminAdvertisementSettings::class)->name('advertising');
        Route::get('promotion-plans', AdminPromotionPlans::class)->name('promotion-plans');
        Route::get('roles', AdminRolesPermissions::class)->name('roles');
        Route::get('staff', AdminStaff::class)->name('staff');
        Route::get('countries', AdminCountries::class)->name('countries');
    });
});

require __DIR__.'/settings.php';

Route::get('/property/{property:slug}', PropertyShow::class)->name('property.show');
Route::get('/property-hero-preview', function () {
    return view('preview.property-hero-preview-copy');
})->name('property.hero.preview');

Route::get('/advertise/rate-card', function () {
    return view('guest.advertise-rate-card-pdf', [
        'advertisementPlans' => \App\Models\AdvertisementPlan::query()
            ->with(['spaces', 'prices.currency'])
            ->where('is_active', true)
            ->whereHas('prices')
            ->orderBy('name')
            ->get(),
    ]);
})->name('advertise.rate-card');