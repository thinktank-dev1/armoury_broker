<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureHasVendor;

use App\Http\Controllers\ProcessPayment;
use App\Http\Controllers\ProxyController;

use App\Http\Controllers\AppSettings;

use App\Livewire\Auth\Login;
use App\Http\Controllers\SocialAuthController;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\PasswordReset;

use App\Livewire\Landing\UnsubscribeUser;

use App\Livewire\Landing\HomePage;
use App\Livewire\Landing\Shop;
use App\Livewire\Landing\PrivacyPolicy;
use App\Livewire\Landing\TermsConaditions;

use App\Livewire\Landing\CartList;
use App\Livewire\Landing\Checkout;
use App\Livewire\Landing\PaymentNotice;

use App\Livewire\Landing\ProductDetail;
use App\Livewire\Landing\VendorDetail;
use App\Livewire\Landing\Support;
use App\Livewire\Landing\About;
use App\Livewire\Landing\HowItWorks;
use App\Livewire\Account\Dashboard;

use App\Livewire\Account\Admin\Settings;
use App\Livewire\Account\Admin\Dealers\ListDealers;
use App\Livewire\Account\Admin\Dealers\DealerForm;
use App\Livewire\Account\Admin\Dealers\ViewDealer;
use App\Livewire\Account\Admin\Categories\ListCategories;
use App\Livewire\Account\Admin\Brands;
use App\Livewire\Account\Admin\Products\AdminPoductsList;
use App\Livewire\Account\Admin\Products\AdminPoductsView;
use App\Livewire\Account\Admin\Vendors\ListVendors;
use App\Livewire\Account\Admin\Vendors\ViewVendor;
use App\Livewire\Account\Admin\ListUsers;
use App\Livewire\Account\Admin\Withdrawals;
use App\Livewire\Account\Admin\Disputes;
use App\Livewire\Account\Admin\LegalDocs;
use App\Livewire\Account\Admin\Faqs;

use App\Livewire\Account\Products\ProductForm;
use App\Livewire\Account\MyArmoury\MyArmoury;
use App\Livewire\Account\MyArmoury\EditMyArmoury;
use App\Livewire\Account\Orders;
use App\Livewire\Account\Purchases;
use App\Livewire\Account\Vault;
use App\Livewire\Account\Messages;
use App\Livewire\Account\MessageDetail;
use App\Livewire\Account\Profile;
use App\Livewire\Account\MyPromoCodes;

use App\Livewire\Landing\WishList;

use App\Models\OrderItem;
use App\Models\Order;
use App\Models\User;

use App\Http\Controllers\FbController;
use App\Livewire\Auth\FbConfirmation;

Route::get('/', HomePage::class);
Route::get('support', Support::class);
Route::get('about-us', About::class);
Route::get('how-it-works', HowItWorks::class);
Route::get('privacy-policy', PrivacyPolicy::class);
Route::get('terms-and-conditions', TermsConaditions::class);
Route::get('unsubscribe/{token}', UnsubscribeUser::class);

Route::get('shop', Shop::class)->name('shop');
Route::get('shop/product/{id}', ProductDetail::class);
Route::get('cart', CartList::class);

Route::get('auth/login', Login::class)->name('login');
Route::get('auth/social-login/{social}', [SocialAuthController::class, 'socialLogin'])->where('social','facebook|google');
Route::get('auth/social-login/{social}/callback', [SocialAuthController::class, 'handleProviderCallback'])->where('social','facebook|google');
Route::get('auth/logout', [SocialAuthController::class, 'logout'])->name('logout');
Route::get('auth/register', Register::class)->name('register');
Route::get('auth/forgot-password', ForgotPassword::class);
Route::get('password-reset', PasswordReset::class)->name('password.reset');

Route::post('/keep-alive', function () {
    return response()->json(['status' => 'alive']);
})->name('keep-alive')->middleware('auth');

Route::get('/email/verify', VerifyEmail::class)->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('pf-notify-payment/{id}', [ProcessPayment::class, 'pfPayment']);
Route::post('pf-notify-payment-promo/{id}', [ProcessPayment::class, 'pfPromoPayment']);
Route::get('approve-withdrawal/{id}', [ProcessPayment::class, 'approveWithDrawal']);
Route::post('wallet-doc-hook', [ProcessPayment::class, 'walletDocWebHookListen']);

Route::post('fb/delete', [FbController::class, 'delete']);
Route::get('fb/delete', [FbController::class, 'delete']);
Route::get('fb-status/{token}', FbConfirmation::class);

Route::post('payment-complete', PaymentNotice::class);
Route::get('payment-complete', PaymentNotice::class);

Route::middleware(['auth', 'verified'])->group(function (){
	Route::get('my-armoury/edit', EditMyArmoury::class);
    Route::middleware([EnsureHasVendor::class])->group(function (){
        Route::get('dashboard', Dashboard::class)->name('dashboard');
        Route::get('list-item', ProductForm::class);
        Route::get('list-item/{id}', ProductForm::class);
        Route::get('wishlist', WishList::class);
        
        Route::get('my-armoury', MyArmoury::class);

        Route::get('my-orders', Orders::class);
        Route::get('my-purchases', Purchases::class);
        Route::get('my-vault', Vault::class);
        Route::get('messages', Messages::class);
        Route::get('messages/{id}', Messages::class);
        Route::get('messages/item', MessageDetail::class);
        Route::get('profile', Profile::class);
        Route::get('my-promo-codes', MyPromoCodes::class);
        Route::get('pf-payment-promo/{id}/{status}', MyPromoCodes::class);

        Route::get('cart/{id}', Checkout::class);
        Route::get('cart/{id}/{order_id}', Checkout::class);
        Route::get('pf-payment/{id}/{status}', PaymentNotice::class);

        Route::get('/pudo/download/{type}/{parcelId}', [ProxyController::class, 'download'])->name('pudo.download');
    });

    Route::middleware([AdminMiddleware::class])->group(function (){
        Route::get('settings', Settings::class);
        Route::get('admin/dealers', ListDealers::class);
        Route::get('admin/dealers/create', DealerForm::class);
        Route::get('admin/dealers/view/{id}', ViewDealer::class);

        Route::get('admin/categories', ListCategories::class);
        Route::get('admin/brands', Brands::class);

        Route::get('admin/products', AdminPoductsList::class);
        Route::get('admin/products/{id}', AdminPoductsView::class);

        Route::get('admin/vendors', ListVendors::class);
        Route::get('admin/vendors/{id}', ViewVendor::class);

        Route::get('admin/users', ListUsers::class);

        Route::get('admin/withdrawals', Withdrawals::class);

        Route::get('admin/disputes', Disputes::class);

        Route::get('admin/legal-docs', LegalDocs::class);

        Route::get('admin/faqs', Faqs::class);

        Route::get('maintenance-mode', [AppSettings::class, 'maintenance_mode']);
    });
});
Route::get('/{url_name}', VendorDetail::class);