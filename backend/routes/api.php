<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Customer Panel Routes
Route::prefix('customer')->group(function () {
    Route::post('register', 'Customer\AuthController@register');
    Route::post('login', 'Customer\AuthController@login');
    Route::get('dashboard', 'Customer\DashboardController@index');
    Route::get('orders', 'Customer\OrderController@index');
    Route::get('wishlist', 'Customer\WishlistController@index');
    Route::get('profile', 'Customer\ProfileController@show');
    Route::post('profile', 'Customer\ProfileController@update');
    Route::get('cart', 'Customer\CartController@index');
    Route::post('cart', 'Customer\CartController@update');
    Route::post('checkout', 'Customer\CheckoutController@checkout');
    Route::get('order-tracking/{id}', 'Customer\OrderController@track');
    Route::post('send-as-gift', 'Customer\OrderController@sendAsGift');
    Route::get('reviews', 'Customer\ReviewController@index');
    Route::post('review', 'Customer\ReviewController@store');
    Route::post('newsletter', 'Customer\NewsletterController@subscribe');
    Route::post('referral', 'Customer\ReferralController@refer');
    Route::post('support', 'Customer\SupportController@create');
    Route::get('loyalty', 'Customer\LoyaltyController@index');
});

// Vendor Panel Routes
Route::prefix('vendor')->group(function () {
    Route::post('register', 'Vendor\AuthController@register');
    Route::post('login', 'Vendor\AuthController@login');
    Route::get('dashboard', 'Vendor\DashboardController@index');
    Route::get('orders', 'Vendor\OrderController@index');
    Route::post('order/{id}/status', 'Vendor\OrderController@updateStatus');
    Route::get('products', 'Vendor\ProductController@index');
    Route::post('product', 'Vendor\ProductController@store');
    Route::put('product/{id}', 'Vendor\ProductController@update');
    Route::delete('product/{id}', 'Vendor\ProductController@destroy');
    Route::get('customizations', 'Vendor\CustomizationController@index');
    Route::post('customization/{id}/accept', 'Vendor\CustomizationController@accept');
    Route::post('customization/{id}/decline', 'Vendor\CustomizationController@decline');
    Route::get('earnings', 'Vendor\EarningsController@index');
    Route::post('payout', 'Vendor\EarningsController@requestPayout');
    Route::get('reviews', 'Vendor\ReviewController@index');
    Route::post('review/{id}/reply', 'Vendor\ReviewController@reply');
    Route::get('profile', 'Vendor\ProfileController@show');
    Route::post('profile', 'Vendor\ProfileController@update');
    Route::post('bulk-upload', 'Vendor\ProductController@bulkUpload');
    Route::post('notification', 'Vendor\NotificationController@send');
    Route::post('chat', 'Vendor\ChatController@send');
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    Route::post('login', 'Admin\AuthController@login');
    Route::get('dashboard', 'Admin\DashboardController@index');
    Route::get('vendors', 'Admin\VendorController@index');
    Route::post('vendor/{id}/approve', 'Admin\VendorController@approve');
    Route::post('vendor/{id}/reject', 'Admin\VendorController@reject');
    Route::get('customers', 'Admin\CustomerController@index');
    Route::post('customer/{id}/suspend', 'Admin\CustomerController@suspend');
    Route::get('products', 'Admin\ProductController@index');
    Route::post('product/{id}/approve', 'Admin\ProductController@approve');
    Route::post('product/{id}/reject', 'Admin\ProductController@reject');
    Route::get('orders', 'Admin\OrderController@index');
    Route::post('order/{id}/assign', 'Admin\OrderController@assignVendor');
    Route::get('customizations', 'Admin\CustomizationController@index');
    Route::post('customization/{id}/override', 'Admin\CustomizationController@override');
    Route::get('payouts', 'Admin\PayoutController@index');
    Route::post('payout/{id}/approve', 'Admin\PayoutController@approve');
    Route::post('payout/{id}/decline', 'Admin\PayoutController@decline');
    Route::get('announcements', 'Admin\AnnouncementController@index');
    Route::post('announcement', 'Admin\AnnouncementController@store');
    Route::get('newsletter', 'Admin\NewsletterController@index');
    Route::post('newsletter/send', 'Admin\NewsletterController@send');
    Route::get('coupons', 'Admin\CouponController@index');
    Route::post('coupon', 'Admin\CouponController@store');
    Route::put('coupon/{id}', 'Admin\CouponController@update');
    Route::delete('coupon/{id}', 'Admin\CouponController@destroy');
    Route::get('cms', 'Admin\CmsController@index');
    Route::post('cms', 'Admin\CmsController@update');
    Route::get('reviews', 'Admin\ReviewController@index');
    Route::post('review/{id}/moderate', 'Admin\ReviewController@moderate');
    Route::get('reports', 'Admin\ReportController@index');
    Route::get('logs', 'Admin\LogController@index');
});

// Frontend & Integrated APIs
Route::get('home', 'Frontend\HomeController@index');
Route::get('categories', 'Frontend\CategoryController@index');
Route::get('products', 'Frontend\ProductController@index');
Route::get('product/{id}', 'Frontend\ProductController@show');
Route::get('search', 'Frontend\SearchController@search');
Route::get('blog', 'Frontend\BlogController@index');
Route::get('cms/{slug}', 'Frontend\CmsController@show');
Route::get('announcement', 'Frontend\AnnouncementController@index');

// Integrated APIs
Route::post('logistics/pincode-check', 'Integrated\LogisticsController@checkPincode');
Route::post('logistics/track', 'Integrated\LogisticsController@trackOrder');
Route::post('payment/phonepe', 'Integrated\PaymentController@phonepe');
Route::post('payment/razorpay', 'Integrated\PaymentController@razorpay');
Route::post('order/customize', 'Integrated\OrderController@customize');
Route::post('notification/email', 'Integrated\NotificationController@email');
Route::post('notification/sms', 'Integrated\NotificationController@sms');
