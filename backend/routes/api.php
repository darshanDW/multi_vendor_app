<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomizationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\VendorController;
// ---------------- Admin Panel ----------------
Route::prefix('admin')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::get('vendors', [VendorController::class, 'index']);
    Route::post('vendor/{id}/approve', [VendorController::class, 'approve']);
    Route::post('vendor/{id}/reject', [VendorController::class, 'reject']);

    Route::get('products', [ProductController::class, 'index']);
    Route::post('product', [ProductController::class, 'store']);
    Route::put('product/{id}', [ProductController::class, 'update']);
    Route::delete('product/{id}', [ProductController::class, 'destroy']);

    Route::get('orders', [OrderController::class, 'index']);
    Route::post('order/{id}/assign', [OrderController::class, 'assignVendor']);
    Route::get('order-tracking/{id}', [OrderController::class, 'track']);
    Route::post('send-as-gift', [OrderController::class, 'sendAsGift']);

    Route::get('customizations', [CustomizationController::class, 'index']);
    Route::post('customization/{id}/override', [CustomizationController::class, 'override']);

    Route::get('payouts', [PayoutController::class, 'index']);
    Route::post('payout/{id}/approve', [PayoutController::class, 'approve']);
    Route::post('payout/{id}/decline', [PayoutController::class, 'decline']);

    Route::get('announcements', [AnnouncementController::class, 'index']);
    Route::post('announcement', [AnnouncementController::class, 'store']);

    Route::get('newsletter', [NewsletterController::class, 'index']);
    Route::post('newsletter/send', [NewsletterController::class, 'send']);

    Route::get('coupons', [CouponController::class, 'index']);
    Route::post('coupon', [CouponController::class, 'store']);
    Route::put('coupon/{id}', [CouponController::class, 'update']);
    Route::delete('coupon/{id}', [CouponController::class, 'destroy']);

    Route::get('cms', [CmsController::class, 'index']);
    Route::post('cms', [CmsController::class, 'update']);

    Route::get('reviews', [ReviewController::class, 'index']);
    Route::post('review/{id}/moderate', [ReviewController::class, 'moderate']);

    Route::get('reports', [ReportController::class, 'index']);
    Route::get('logs', [LogController::class, 'index']);

    // ---------------- Frontend Public Routes ----------------
    Route::get('home', [HomeController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('product/{id}', [ProductController::class, 'show']);
    Route::get('search', [SearchController::class, 'search']);
    Route::get('blog', [BlogController::class, 'index']);
    Route::get('cms/{slug}', [FrontendCmsController::class, 'show']);
    Route::get('announcement', [FrontendAnnouncementController::class, 'index']);

    // ---------------- Integrated APIs ----------------
    Route::post('logistics/pincode-check', [LogisticsController::class, 'checkPincode']);
    Route::post('logistics/track', [LogisticsController::class, 'trackOrder']);
    Route::post('payment/phonepe', [PaymentController::class, 'phonepe']);
    Route::post('payment/razorpay', [PaymentController::class, 'razorpay']);
    Route::post('order/customize', [IntegratedOrderController::class, 'customize']);
    Route::post('notification/email', [NotificationController::class, 'email']);
    Route::post('notification/sms', [NotificationController::class, 'sms']);
});
