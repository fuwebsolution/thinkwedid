<?php

use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeveloperController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppCatalogController;
use App\Http\Controllers\MediaAndPricingController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\ApiDocumentController;
use App\Http\Controllers\DevProductController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Auth\DeveloperRegisterController;
use App\Http\Controllers\SocialLoginController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SuccessStoryController;




Route::get('/test-welcome', function () {
    $user = Auth::user() ?? (object) ['name' => 'Test User', 'email' => 'fawadalikhan1896@gmail.com'];

    Mail::to($user->email)->send(new WelcomeMail($user));

    return "✅ Welcome email sent to " . $user->email;
});

Route::get('/get-started', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if ($user->role_id == 2) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role_id == 1) {
        return redirect()->route('user.dashboard');
    } elseif ($user->role_id == 3) {
        return redirect()->route('developer.dashboard');
    }

    return redirect()->route('home');
})->name('get.started');



/*
|--------------------------------------------------------------------------
| Auth Routes (with email verification enabled)
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => true]);

Route::get('auth/{provider}', [SocialLoginController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categories', [HomeController::class, 'categories'])->name('category');
Route::get('/category/{id}/products', [HomeController::class, 'categoryProducts'])->name('category.products');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/product/{id}', [HomeController::class, 'product'])->name('product');
Route::get('/features', [HomeController::class, 'features'])->name('feature');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/testimonial', [HomeController::class, 'testimonial'])->name('testimonial');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/terms-0f-service', [HomeController::class, 'termsOfService'])->name('termsOfService');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::get('/cookie-policy', [HomeController::class, 'cookiePolicy'])->name('cookiePolicy');
Route::get('/GDPR-compliance', [HomeController::class, 'gdprCompliance'])->name('gdprCompliance');
Route::get('/security', [HomeController::class, 'security'])->name('security');
Route::get('/stripe', [StripeController::class, 'index'])->name('stripe.index');
Route::post('/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');

/*
|--------------------------------------------------------------------------
| User Routes (role_id = 1) — must be verified
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:1'])->prefix('user')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('user.web');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/dashboard/integration', [UserController::class, 'integration'])->name('user.integration');
    Route::get('/dashboard/pricing-table', [UserController::class, 'pricingTable'])->name('user.pricingTable');
    Route::get('/dashboard/product-discovery', [UserController::class, 'productDiscovery'])->name('user.productDiscovery');
    Route::get('/dashboard/subscriptions', [UserController::class, 'subscriptions'])->name('user.subscriptions');
    Route::get('/dashboard/user-profile', [UserController::class, 'userProfile'])->name('user.userProfile');
    Route::post('/dashboard/user-profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/dashboard/user-profile-image/update', [UserController::class, 'updateAvatar'])->name('user.avatar.update');
    Route::post('/stripe/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');
    Route::post('/subscriptions/store', [SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
    Route::get('/user/reviews', [ReviewController::class, 'index'])->name('user.reviews.index');
    Route::post('/user/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    Route::post('/submit-story', [SuccessStoryController::class, 'store'])->name('success-stories.store');


});

/*
|--------------------------------------------------------------------------
| Admin Routes (role_id = 2) — must be verified
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:2'])->prefix('admin')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dashboard/user-profile', [AdminController::class, 'userProfile'])->name('userProfile');
    Route::post('/dashboard/user-profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/dashboard/user-profile-image/update', [AdminController::class, 'updateAvatar'])->name('admin.avatar.update');
    Route::get('/dashboard/add-user', [AdminController::class, 'addUser'])->name('addUser');
    Route::post('/dashboard/store-user', [AdminController::class, 'storeUser'])->name('storeUser');
    Route::get('/dashboard/manage-user', [AdminController::class, 'manageUser'])->name('manageUser');
    Route::put('/dashboard/update-user/{id}', [AdminController::class, 'updateUser'])->name('updateUser');
    Route::delete('/dashboard/delete-user/{id}', [AdminController::class, 'deleteUser'])->name('deleteUser');
    Route::get('/dashboard/add-developer', [AdminController::class, 'addDeveloper'])->name('addDeveloper');
    Route::post('/dashboard/store-developer', [AdminController::class, 'storeDeveloper'])->name('storeDeveloper');
    Route::get('/dashboard/manage-developer', [AdminController::class, 'manageDeveloper'])->name('manageDeveloper');
    Route::put('/dashboard/update-developer/{id}', [AdminController::class, 'updateDeveloper'])->name('updateDeveloper');
    Route::delete('/dashboard/delete-developer/{id}', [AdminController::class, 'deleteDeveloper'])->name('deleteDeveloper');
    Route::get('/dashboard/add-product', [AdminController::class, 'addProduct'])->name('addProduct');
    Route::get('/dashboard/manage-product', [AdminController::class, 'manageProduct'])->name('manageProduct');
    Route::post('/dashboard/store-product', [AdminController::class, 'storeProduct'])->name('storeProduct');
    Route::post('/dashboard/product/update/{id}', [AdminController::class, 'updateProduct'])->name('updateProduct');
    Route::delete('/dashboard/product/delete/{id}', [AdminController::class, 'deleteProduct'])->name('deleteProduct');
    Route::get('/dashboard/add-category', [AdminController::class, 'addCategory'])->name('addCategory');
    Route::post('/dashboard/add-category', [AdminController::class, 'storeCategory'])->name('storeCategory');
    Route::get('/dashboard/manage-category', [AdminController::class, 'manageCategory'])->name('manageCategory');
    Route::post('/dashboard/category/update/{id}', [AdminController::class, 'updateCategory'])->name('updateCategory');
    Route::delete('/dashboard/category/delete/{id}', [AdminController::class, 'deleteCategory'])->name('deleteCategory');
    Route::get('/dashboard/add-subscription', [AdminController::class, 'addSubscription'])->name('addSubscription');
    Route::post('/dashboard/store-subscription', [AdminController::class, 'storeSubscription'])->name('storeSubscription');
    Route::get('/dashboard/manage-subscription', [AdminController::class, 'manageSubscription'])->name('manageSubscription');
    Route::get('/dashboard/add-feature', [AdminController::class, 'addFeature'])->name('addFeature');
    Route::get('/dashboard/manage-feature', [AdminController::class, 'manageFeature'])->name('manageFeature');
    Route::get('/dashboard/add-pricing', [AdminController::class, 'addPricing'])->name('addPricing');
    Route::get('/dashboard/manage-pricing', [AdminController::class, 'managePricing'])->name('managePricing');
    Route::get('/dashboard/add-testimonial', [AdminController::class, 'addTestimonial'])->name('addTestimonial');
    Route::get('/dashboard/managetestimonial', [AdminController::class, 'manageTestimonial'])->name('manageTestimonial');
    Route::get('/dashboard/add-faq', [AdminController::class, 'addFaq'])->name('addFaq');
    Route::get('/dashboard/manage-faq', [AdminController::class, 'manageFaq'])->name('manageFaq');
    Route::get('/dashboard/general-setting', [AdminController::class, 'generalSetting'])->name('generalSetting');
    Route::get('/dashboard/payment-methods', [AdminController::class, 'paymentMethod'])->name('paymentMethod');
    Route::get('/dashboard/contact-details', [AdminController::class, 'contactDetail'])->name('contactDetail');
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions');
});

/*
|--------------------------------------------------------------------------
| Developer Routes (role_id = 3) — must be verified
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:3'])->prefix('developer')->group(function () {
    //app catalog
    Route::get('/', [HomeController::class, 'index'])->name('developer.dashboard');
    Route::get('/dashboard', [DeveloperController::class, 'dashboard'])->name('developer.dashboard');
    Route::get('/dashboard/dashboard-profile', [DeveloperController::class, 'userProfile'])->name('developerProfile');
    Route::post('/dashboard/dashboard-profile/update', [DeveloperController::class, 'updateProfile'])->name('developer.profile.update');
    Route::post('/dashboard/dashboard-profile-image/update', [DeveloperController::class, 'updateAvatar'])->name('developer.avatar.update');
    Route::get('/dashboard/apps', [AppCatalogController::class, 'index'])->name('apps.index');
    Route::get('/dashboard/apps/create', [AppCatalogController::class, 'create'])->name('apps.create');
    Route::post('/dashboard/apps', [AppCatalogController::class, 'store'])->name('apps.store');
    Route::get('/dashboard/apps/{app}/edit', [AppCatalogController::class, 'edit'])->name('apps.edit');
    Route::put('/dashboard/apps/{app}', [AppCatalogController::class, 'update'])->name('apps.update');
    Route::delete('/apps/{app}', [AppCatalogController::class, 'destroy'])->name('apps.destroy');

    //media and pricing
    Route::get('/dashboard/media-pricing/create', [MediaAndPricingController::class, 'create'])->name('media.create');
    Route::post('/dashboard/media-pricing/store', [MediaAndPricingController::class, 'store'])->name('media.store');
    Route::get('/dashboard/media-pricing', [MediaAndPricingController::class, 'index'])->name('media.index');
    Route::get('/dashboard/media-pricing/edit/{id}', [MediaAndPricingController::class, 'edit'])->name('media.edit');
    Route::post('/dashboard/media-pricing/update/{id}', [MediaAndPricingController::class, 'update'])->name('media.update');
    Route::get('/media-pricing/delete/{id}', [MediaAndPricingController::class, 'destroy'])->name('media.delete');

    //api key
    Route::get('/dashboard/api-keys', [ApiKeyController::class, 'index'])->name('api-keys.index');
    Route::get('/dashboard/api-keys/create', [ApiKeyController::class, 'create'])->name('api-keys.create');
    Route::post('/dashboard/api-keys/create', [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::delete('/dashboard/api-keys/{id}', [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');

    //upload api docs
    Route::get('/dashboard/api-docs', [ApiDocumentController::class, 'index'])->name('api-docs.index');
    Route::get('/dashboard/api-docs/create', [ApiDocumentController::class, 'create'])->name('api-docs.create');
    Route::post('/dashboard/api-docs/upload', [ApiDocumentController::class, 'store'])->name('api-docs.store');
    Route::get('/dashboard/api-docs/edit/{id}', [ApiDocumentController::class, 'edit'])->name('api-docs.edit');
    Route::post('/dashboard/api-docs/update/{id}', [ApiDocumentController::class, 'update'])->name('api-docs.update');
    Route::delete('/dashboard/api-docs/{id}', [ApiDocumentController::class, 'destroy'])->name('api-docs.destroy');

    Route::get('/dashboard/user-inquiries', function() {
        return view('developer.user_inquiries');
    })->name('dashboard.user-inquiries');

    //add product
    Route::get('/dashboard/products', [DevProductController::class, 'index'])->name('dev.products');
    Route::get('/dashboard/products/create', [DevProductController::class, 'create'])->name('dev.products.create');
    Route::post('/dashboard/products/store', [DevProductController::class, 'store'])->name('dev.products.store');
    Route::get('/dashboard/products/{id}/edit', [DevProductController::class, 'edit'])->name('dev.products.edit');
    Route::put('/dashboard/products/{id}/update', [DevProductController::class, 'update'])->name('dev.products.update');
    Route::delete('/dashboard/products/{id}/delete', [DevProductController::class, 'destroy'])->name('dev.products.delete');

    //customer-list
    Route::get('/dashboard/customer-list', [DeveloperController::class, 'showSubscriptions'])->name('customer.index');
});

/*
|--------------------------------------------------------------------------
| Developer Registration
|--------------------------------------------------------------------------
*/
Route::get('/developer/register', [DeveloperRegisterController::class, 'showRegisterForm'])->name('developer.register');
Route::post('/developer/register', [DeveloperRegisterController::class, 'register'])->name('developer.register.submit');

//developer product request 
Route::get('/admin/dev-products', [AdminController::class, 'manageRequests'])->name('admin.dev-products');
Route::post('/admin/dev-products/{id}/approve', [AdminController::class, 'approve'])->name('admin.products.approve');

Route::get('/categories/embed/{id}', [HomeController::class, 'embedGrid'])
    ->name('categories.embed');

