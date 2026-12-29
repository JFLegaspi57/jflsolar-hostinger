<?php

use App\Http\Controllers\Account;
use App\Http\Controllers\Admin;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactController;
use App\Http\Middleware\EnsureStaff;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public site
Route::get('/', [PageController::class, 'home']);
Route::get('/services', [PageController::class, 'services']);
Route::get('/services/installation', [PageController::class, 'serviceInstallation']);
Route::get('/services/supply', [PageController::class, 'serviceSupply']);
Route::get('/services/consultation', [PageController::class, 'serviceConsultation']);
Route::get('/services/training-seminars', [PageController::class, 'serviceTraining']);
Route::get('/services/training-seminars/{slug}', [PageController::class, 'seminar']);
Route::get('/services/sld-block-diagram', [PageController::class, 'serviceSld']);
Route::post('/services/sld-block-diagram/request', [\App\Http\Controllers\SldRequestController::class, 'store'])->middleware('throttle:account');
Route::get('/about', [PageController::class, 'about']);
Route::get('/about/our-logo', fn () => view('pages.our-logo'));
Route::get('/job-opening', fn () => view('pages.careers'));
Route::redirect('/careers', '/job-opening', 301);
Route::redirect('/ninja', '/blog/silent-ninja-killer-on-your-solar-pv-system', 301);   // short link for Facebook/YouTube posts
Route::redirect('/sniper', '/blog/the-sniper-from-the-sky', 301);   // short link for Facebook/YouTube posts
Route::get('/packages', [PageController::class, 'packages']);
Route::get('/packages/compare', [PageController::class, 'compare']);
Route::get('/packages/build-your-own', [PageController::class, 'buildYourOwn']);
Route::get('/packages/pricing', [PageController::class, 'packagePricing']);
Route::get('/packages/{slug}', [PageController::class, 'package'])->where('slug', '[a-z0-9-]+');
Route::get('/packages/{slug}/quotation', [PageController::class, 'packageQuotation'])->where('slug', '[a-z0-9-]+');
Route::get('/packages/{slug}/solar-analysis', [PageController::class, 'solarAnalysis'])->where('slug', '[a-z0-9-]+');
Route::get('/installation-fees', [PageController::class, 'installationFees']);
Route::get('/products', [PageController::class, 'products']);
Route::get('/products/{slug}', [PageController::class, 'product'])->where('slug', '[a-z0-9-]+');
Route::get('/projects', [PageController::class, 'projects']);
Route::get('/projects/{slug}', [PageController::class, 'project'])->where('slug', '[a-z0-9-]+');
Route::get('/projects/{slug}/tagalog', [PageController::class, 'projectTagalog'])->where('slug', '[a-z0-9-]+');
Route::get('/blog', [PageController::class, 'blog']);
Route::get('/blog/{slug}', [PageController::class, 'blogPost'])->where('slug', '[a-z0-9-]+');
Route::get('/blog/{slug}/tagalog', [PageController::class, 'blogPostTagalog'])->where('slug', '[a-z0-9-]+');
Route::post('/blog/{slug}/react', [\App\Http\Controllers\BlogCommentController::class, 'react'])->where('slug', '[a-z0-9-]+')->middleware('throttle:forum');
Route::post('/blog/{slug}/comments', [\App\Http\Controllers\BlogCommentController::class, 'comment'])->where('slug', '[a-z0-9-]+')->middleware('throttle:forum');
Route::get('/pv-calculator', [PageController::class, 'calculator']);
Route::get('/lang/{lang}', function (\Illuminate\Http\Request $request, string $lang) {
    return redirect(\App\Support\Lang::target($lang, (string) $request->query('back', '/')))
        ->withCookie(cookie(\App\Support\Lang::COOKIE, $lang, 60 * 24 * 365, httpOnly: false));
})->whereIn('lang', ['en', 'fil']);
Route::get('/faq', [PageController::class, 'faq']);
Route::get('/faq/tagalog', [PageController::class, 'faqTagalog']);
Route::post('/faq/ask', \App\Http\Controllers\FaqAskController::class);
Route::get('/delivery-rates', [PageController::class, 'deliveryRates']);
Route::get('/payment-methods', [PageController::class, 'paymentMethods']);
Route::get('/technical-support', [PageController::class, 'technicalSupport']);
Route::get('/net-metering', [PageController::class, 'netMetering']);
Route::get('/net-metering/tagalog', [PageController::class, 'netMeteringTagalog']);
Route::get('/hybrid-pv-system-guide', [PageController::class, 'hybridGuide']);
Route::get('/hybrid-pv-system-guide/tagalog', [PageController::class, 'hybridGuideTagalog']);
Route::get('/grid-tied-pv-system-guide', [PageController::class, 'gridTiedGuide']);
Route::get('/off-grid-pv-system-guide', [PageController::class, 'offGridGuide']);
Route::get('/off-grid-pv-system-guide/tagalog', [PageController::class, 'offGridGuideTagalog']);
Route::get('/grid-tied-pv-system-guide/tagalog', [PageController::class, 'gridTiedGuideTagalog']);
Route::get('/brands', [PageController::class, 'brands']);
Route::get('/brands/{slug}', [PageController::class, 'brand'])->where('slug', \App\Support\BrandArticles::slugPattern());
// Old address: keep shared links working (query string carried over).
Route::get('/solar-calculator', fn (Request $r) => redirect()->to('/pv-calculator'.(($q = (string) $r->server('QUERY_STRING')) !== '' ? '?'.$q : ''), 301));
// Time-on-page reports from the page's own timing script (admin → Visitors). Sent with
// navigator.sendBeacon, so no CSRF token (see bootstrap/app.php); it can only fill in a
// duration for a page view the server itself recorded in the last few hours.
Route::post('/pv', function (Request $r) {
    $id = (string) $r->input('id', '');
    $s = (int) $r->input('s', 0);
    if (preg_match('/^[a-f0-9]{24}$/', $id)) {
        try {
            if ($r->input('start') === '1') {
                \App\Support\Visitors::start($id, $r->ip());   // page shown in a real browser: count it
            } elseif ($s > 0) {
                \App\Support\Visitors::recordDuration($id, $s);
            }
        } catch (\Throwable) {
        }
    }

    return response()->noContent();
})->middleware('throttle:beacon');
Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'submit']);
// Online shop (off unless SHOP_ENABLED=true and PayMongo keys are set — see config/shop.php).
// Member (customer) accounts
Route::get('/signup', [Account\AuthController::class, 'showSignup']);
Route::post('/signup', [Account\AuthController::class, 'signup'])->middleware('throttle:account');
Route::get('/login', [Account\AuthController::class, 'showLogin']);
Route::post('/login', [Account\AuthController::class, 'login'])->middleware('throttle:account');
Route::post('/logout', [Account\AuthController::class, 'logout']);
Route::get('/auth/start', [Account\SocialController::class, 'start'])->middleware('throttle:account');
Route::get('/auth/{provider}/callback', [Account\SocialController::class, 'callback'])->where('provider', 'google|facebook')->middleware('throttle:account');
Route::get('/forgot-password', [Account\AuthController::class, 'showForgot']);
Route::post('/forgot-password', [Account\AuthController::class, 'forgot'])->middleware('throttle:account');
Route::get('/reset-password/{token}', [Account\AuthController::class, 'showReset'])->where('token', '[A-Za-z0-9]{20,100}');
Route::post('/reset-password', [Account\AuthController::class, 'reset'])->middleware('throttle:account');
Route::get('/account', [Account\AccountController::class, 'show']);
Route::get('/account/orders', [Account\AccountController::class, 'orders']);
Route::get('/account/downloads', [Account\AccountController::class, 'downloads']);
Route::get('/account/course', [Account\AccountController::class, 'course']);
Route::get('/account/diy-tutorial', [Account\AccountController::class, 'tutorial']);
Route::post('/account', [Account\AccountController::class, 'update']);
Route::post('/account/password', [Account\AccountController::class, 'password'])->middleware('throttle:account');
Route::post('/account/delete', [Account\AccountController::class, 'destroy'])->middleware('throttle:account');
Route::post('/account/profile', [Account\AccountController::class, 'profile'])->middleware('throttle:account');
Route::post('/account/messages/{id}/close', [Account\AccountController::class, 'closeMessage'])->whereNumber('id');
Route::post('/account/email', [Account\AccountController::class, 'changeEmail'])->middleware('throttle:account');
Route::get('/account/email/confirm/{token}', [Account\AccountController::class, 'confirmEmail'])->where('token', '[A-Za-z0-9]{48}');
Route::get('/account/certificate/thumb.jpg', [Account\AccountController::class, 'certificateThumb']);
Route::get('/account/certificate/gcash-qr.jpg', [Account\AccountController::class, 'certificateQr']);
Route::get('/account/certificate/download', [Account\AccountController::class, 'certificateDownload']);
Route::post('/account/certificate/reference', [Account\AccountController::class, 'certificateReference'])->middleware('throttle:account');
Route::post('/account/certificate/warning-seen', [Account\AccountController::class, 'certificateWarningSeen']);
Route::post('/account/photo', [Account\AccountController::class, 'photoUpdate'])->middleware('throttle:account');
Route::post('/account/banner', [Account\AccountController::class, 'banner'])->middleware('throttle:account');
Route::get('/account/banner/{member}/{file}', [Account\AccountController::class, 'bannerFile'])->whereNumber('member')->where('file', 'banner-[A-Za-z0-9]{20}\.webp');
Route::get('/account/photo/{member}/{file}', [Account\AccountController::class, 'photo'])->whereNumber('member')->where('file', '[A-Za-z0-9]{24}(-full)?\.webp');

// Make a Quotation: members build quote requests from the catalogue and their own items.
Route::get('/account/price-list', [Account\QuotationController::class, 'priceList']);
Route::get('/account/price-list/sheet', [Account\QuotationController::class, 'priceListSheet']);
Route::get('/account/quotation', [Account\QuotationController::class, 'index']);
Route::post('/account/quotation', [Account\QuotationController::class, 'store'])->middleware('throttle:account');
Route::post('/packages/build-your-own/quotation', [Account\QuotationController::class, 'fromBuild'])->middleware('throttle:account');
Route::post('/account/cart/quotation', [Account\QuotationController::class, 'fromCart'])->middleware('throttle:account');
Route::get('/account/quotation/from-build', [Account\QuotationController::class, 'finishFromBuild']);
Route::get('/account/quotation/{id}', [Account\QuotationController::class, 'edit'])->whereNumber('id');
Route::post('/account/quotation/{id}', [Account\QuotationController::class, 'update'])->whereNumber('id')->middleware('throttle:quotation');
Route::get('/account/quotation/{id}/print', [Account\QuotationController::class, 'print'])->whereNumber('id');
Route::post('/account/quotation/{id}/rename', [Account\QuotationController::class, 'rename'])->whereNumber('id')->middleware('throttle:quotation');
Route::post('/account/quotation/{id}/duplicate', [Account\QuotationController::class, 'duplicate'])->whereNumber('id')->middleware('throttle:account');
Route::post('/account/quotation/{id}/delete', [Account\QuotationController::class, 'destroy'])->whereNumber('id');
// Old addresses (before Make a Quotation moved under Your account): pages redirect, forms still work.
Route::get('/quotation/{rest?}', fn (\Illuminate\Http\Request $r, ?string $rest = null) => redirect('/account/quotation'.($rest ? '/'.$rest : '').($r->getQueryString() ? '?'.$r->getQueryString() : ''), 301))->where('rest', '.*');
Route::post('/quotation', [Account\QuotationController::class, 'store'])->middleware('throttle:account');
Route::post('/quotation/{id}', [Account\QuotationController::class, 'update'])->whereNumber('id')->middleware('throttle:quotation');

// Forum: everyone can read; registered users post (first post reviewed by staff)
Route::get('/forum', [\App\Http\Controllers\ForumController::class, 'index']);
Route::get('/forum/new', [\App\Http\Controllers\ForumController::class, 'create']);
Route::post('/forum', [\App\Http\Controllers\ForumController::class, 'store'])->middleware('throttle:forum');
Route::get('/forum/{slug}', [\App\Http\Controllers\ForumController::class, 'show'])->where('slug', '[a-z0-9-]{1,120}');
Route::post('/forum/{slug}/reply', [\App\Http\Controllers\ForumController::class, 'reply'])->where('slug', '[a-z0-9-]{1,120}')->middleware('throttle:forum');

// Newsletter (promos and news)
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'showUnsubscribe'])->where('token', '[A-Za-z0-9]{40}');
Route::post('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->where('token', '[A-Za-z0-9]{40}')->middleware('throttle:account');

Route::get('/account/cart', [Shop\CartController::class, 'show']);
Route::get('/cart', fn (\Illuminate\Http\Request $r) => redirect('/account/cart'.($r->getQueryString() ? '?'.$r->getQueryString() : ''), 301));   // old address
Route::post('/account/cart', [Shop\CartController::class, 'update']);
Route::post('/cart', [Shop\CartController::class, 'update']);   // old address
Route::post('/chat', [\App\Http\Controllers\ChatController::class, 'send'])->middleware('throttle:chat');
Route::post('/chat/live', [\App\Http\Controllers\ChatController::class, 'live'])->middleware('throttle:chat-live');
Route::post('/chat/react', [\App\Http\Controllers\ChatController::class, 'react'])->middleware('throttle:chat-live');
Route::get('/chat/poll', [\App\Http\Controllers\ChatController::class, 'poll'])->middleware('throttle:chat-poll');
Route::get('/courses/solar-pv-system-design', [\App\Http\Controllers\CourseController::class, 'show']);
Route::get('/courses/solar-pv-system-design/{slug}', [\App\Http\Controllers\CourseController::class, 'lesson'])->where('slug', '[a-z0-9-]{1,80}');
Route::get('/courses/solar-pv-system-design/{slug}/tagalog', [\App\Http\Controllers\CourseController::class, 'lessonTagalog'])->where('slug', '[a-z0-9-]{1,80}');
Route::post('/courses/check-answer', [\App\Http\Controllers\CourseController::class, 'checkAnswer'])->middleware('throttle:course-check');
Route::post('/courses/donated', [\App\Http\Controllers\CourseController::class, 'donated'])->middleware('throttle:10,1');
Route::get('/courses/gcash-qr.jpg', [\App\Http\Controllers\CourseController::class, 'gcashQr']);
Route::get('/courses/banners/{file}', [\App\Http\Controllers\CourseController::class, 'banner'])->where('file', '[a-z0-9-]+\.jpg');
Route::get('/courses/slide/{id}', [\App\Http\Controllers\CourseController::class, 'slide'])->whereNumber('id');
Route::post('/courses/join', [\App\Http\Controllers\CourseController::class, 'join'])->middleware('throttle:checkout');
Route::redirect('/courses', '/courses/solar-pv-system-design');
Route::redirect('/course', '/courses/solar-pv-system-design');
Route::post('/account/cart/add', [Shop\CartController::class, 'add'])->middleware('throttle:cart');
Route::post('/cart/add', [Shop\CartController::class, 'add'])->middleware('throttle:cart');   // old address
Route::post('/packages/{slug}/basket', [Shop\PackageBasketController::class, 'add'])->where('slug', '[a-z0-9-]+')->middleware('throttle:cart');
Route::get('/checkout', [Shop\CheckoutController::class, 'show']);
Route::post('/checkout', [Shop\CheckoutController::class, 'submit'])->middleware('throttle:checkout');
Route::get('/checkout/done', [Shop\CheckoutController::class, 'done']);
Route::get('/checkout/preview', [Shop\CheckoutController::class, 'preview']);
Route::get('/checkout/preview/print', [Shop\CheckoutController::class, 'previewPrint']);
Route::get('/orders/{reference}/print', [Shop\CheckoutController::class, 'print'])->where('reference', 'JFL-[0-9]{6}-[A-Z0-9]{4}')->middleware('throttle:orders');
Route::get('/orders/{reference}', [Shop\CheckoutController::class, 'status'])->where('reference', 'JFL-[0-9]{6}-[A-Z0-9]{4}')->middleware('throttle:orders');
// PayMongo → site, verified by signature instead of a CSRF token (bootstrap/app.php).
Route::post('/webhooks/hostinger-mail', \App\Http\Controllers\HostingerMailWebhookController::class)->middleware('throttle:webhook');
Route::post('/webhooks/inventory', \App\Http\Controllers\InventoryWebhookController::class)->middleware('throttle:webhook');
Route::post('/webhooks/paymongo', Shop\PayMongoWebhookController::class)->middleware('throttle:webhook');
Route::get('/privacy', [PageController::class, 'privacy']);
Route::get('/terms', [PageController::class, 'terms']);
Route::get('/robots.txt', [PageController::class, 'robots']);
Route::get('/stats/visitors', fn () => response()->json(\App\Support\Visitors::publicStats() ?? (object) [])->header('Cache-Control', 'no-store'))->middleware('throttle:stats');
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
// Public photos and datasheets: no session or cookies, so Hostinger's CDN can cache them
// (a response that sets cookies is never cached by the CDN).
Route::get('/share/{key}.jpg', [MediaController::class, 'share'])->where('key', '(packages|products|projects|blog)/[0-9a-f-]{36}/[0-9a-f-]{36}');
Route::get('/media/{path}', [MediaController::class, 'public'])->where('path', '.*')
    ->withoutMiddleware([
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        \App\Http\Middleware\CountVisitors::class,
    ]);

// Admin
Route::prefix('admin')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login']);
    Route::get('recover', [Admin\AuthController::class, 'showRecover']);
    Route::post('recover', [Admin\AuthController::class, 'recover']);

    Route::middleware(['auth', EnsureStaff::class])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout']);
        Route::get('password', [Admin\AuthController::class, 'showPassword']);
        Route::post('password', [Admin\AuthController::class, 'updatePassword']);

        Route::get('/', [Admin\DashboardController::class, 'index']);
        Route::get('visitors', [Admin\VisitorsController::class, 'index']);
        Route::get('media/{path}', [MediaController::class, 'admin'])->where('path', '(packages|products|projects|blog|blocks)/.*');

        $uuid = '[0-9a-f-]{36}';
        foreach (['packages' => Admin\PackageController::class, 'products' => Admin\ProductController::class, 'projects' => Admin\ProjectController::class, 'categories' => Admin\CategoryController::class, 'blog' => Admin\BlogController::class] as $entity => $controller) {
            Route::get($entity, [$controller, 'index']);
            Route::get("{$entity}/new", [$controller, 'create']);
            Route::post($entity, [$controller, 'store']);
            Route::get("{$entity}/{id}", [$controller, 'edit'])->where('id', $uuid);
            Route::post("{$entity}/{id}", [$controller, 'update'])->where('id', $uuid);
        }
        $records = ['entity' => 'packages|products|projects|categories|blog', 'id' => $uuid];
        Route::post('{entity}/{id}/status', [Admin\RecordController::class, 'status'])->where($records);
        Route::post('{entity}/{id}/featured', [Admin\RecordController::class, 'featured'])->where($records);
        Route::post('{entity}/{id}/move', [Admin\RecordController::class, 'move'])->where($records);
        Route::post('{entity}/{id}/delete', [Admin\RecordController::class, 'destroy'])->where($records);
        Route::get('preview/{entity}/{id}', [Admin\PreviewController::class, 'show'])->where(['entity' => 'packages|products|projects', 'id' => $uuid]);

        Route::post('media/upload/{type}/{owner}', [Admin\MediaAdminController::class, 'upload'])->where('type', 'package|product|project|post|block');
        Route::post('projects/{id}/import-photos', [Admin\MediaAdminController::class, 'importBundled'])->where('id', $uuid);
        Route::post('products/{id}/import-files', [Admin\MediaAdminController::class, 'importBundledProduct'])->where('id', $uuid);
        Route::post('packages/{id}/import-photos', [Admin\MediaAdminController::class, 'importBundledPackage'])->where('id', $uuid);
        Route::post('packages/{id}/copy-photos', [Admin\MediaAdminController::class, 'copyPackagePhotos'])->where('id', $uuid);
        Route::post('media/{asset}/text', [Admin\MediaAdminController::class, 'text'])->where('asset', $uuid);
        Route::post('media/{asset}/op', [Admin\MediaAdminController::class, 'op'])->where('asset', $uuid);
        Route::post('media/{asset}/replace', [Admin\MediaAdminController::class, 'replace'])->where('asset', $uuid);
        Route::post('products/{id}/datasheet', [Admin\MediaAdminController::class, 'datasheet'])->where('id', $uuid);
        Route::post('products/{id}/datasheet/delete', [Admin\MediaAdminController::class, 'deleteDatasheet'])->where('id', $uuid);
        Route::post('products/{id}/manual', [Admin\MediaAdminController::class, 'manual'])->where('id', $uuid);
        Route::post('products/{id}/manual/delete', [Admin\MediaAdminController::class, 'deleteManual'])->where('id', $uuid);
        Route::post('products/{id}/manual/link', [Admin\MediaAdminController::class, 'manualLink'])->where('id', $uuid);

        Route::get('content', [Admin\ContentController::class, 'index']);
        Route::get('content/new', [Admin\ContentController::class, 'create']);
        Route::post('content', [Admin\ContentController::class, 'store']);
        Route::get('content/{key}', [Admin\ContentController::class, 'edit'])->where('key', '[a-z0-9._-]+');
        Route::post('content/{key}', [Admin\ContentController::class, 'update'])->where('key', '[a-z0-9._-]+');
        Route::post('content/{key}/delete', [Admin\ContentController::class, 'destroy'])->where('key', '[a-z0-9._-]+');

        Route::get('text', fn () => redirect('/admin/text/home'));
        Route::get('text/{page}', [Admin\PageTextController::class, 'edit'])->where('page', 'home|services|about|faq|diy-tutorial');
        Route::post('text/{page}', [Admin\PageTextController::class, 'update'])->where('page', 'home|services|about|faq|diy-tutorial');

        Route::get('settings', [Admin\SettingsController::class, 'edit']);
        Route::post('settings', [Admin\SettingsController::class, 'update']);
        Route::post('settings/quotation-payment', [Admin\SettingsController::class, 'quotationPayment']);
        Route::post('reload-settings', function () {
            abort_unless(auth('web')->user()?->isOwner(), 403);
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');

            return redirect('/admin')->with('status', 'Server settings reloaded from .env.');
        });

        Route::get('blog/comments', [Admin\BlogCommentController::class, 'index']);
        Route::get('blog/views', [Admin\BlogController::class, 'views']);
        Route::post('blog/comments/{comment}', [Admin\BlogCommentController::class, 'update'])->whereNumber('comment');
        Route::get('forum', [Admin\ForumController::class, 'index']);
        Route::post('forum/posts/{post}', [Admin\ForumController::class, 'post'])->whereNumber('post');
        Route::post('forum/topics/{topic}', [Admin\ForumController::class, 'topic'])->whereNumber('topic');
        Route::get('members', [Admin\MemberController::class, 'index']);
        Route::get('social-login', [Admin\MemberController::class, 'socialLogin']);
        Route::post('social-login', [Admin\MemberController::class, 'saveSocialLogin']);
        Route::get('members/export', [Admin\MemberController::class, 'exportMembers']);
        Route::get('members/{member}', [Admin\MemberController::class, 'show'])->whereNumber('member');
        Route::post('members/{member}', [Admin\MemberController::class, 'update'])->whereNumber('member');
        Route::post('members/{member}/messages', [Admin\MemberController::class, 'addMessage'])->whereNumber('member');
        Route::post('members/{member}/certificate', [Admin\MemberController::class, 'certificate'])->whereNumber('member');
        Route::get('members/{member}/certificate/thumb.jpg', [Admin\MemberController::class, 'certificateThumb'])->whereNumber('member');
        Route::post('members/{member}/messages/{id}/delete', [Admin\MemberController::class, 'deleteMessage'])->whereNumber('member')->whereNumber('id');
        Route::get('subscribers', [Admin\MemberController::class, 'subscribers']);
        Route::get('subscribers/export', [Admin\MemberController::class, 'export']);
        Route::post('subscribers/welcome', [Admin\MemberController::class, 'sendWelcome']);
        Route::get('subscribers/newsletter-status', [Admin\MemberController::class, 'campaignStatus']);
        Route::post('subscribers/newsletter/{slug}', [Admin\MemberController::class, 'sendCampaign'])->where('slug', '[a-z0-9-]+');
        Route::post('subscribers/newsletter/{slug}/auto', [Admin\MemberController::class, 'campaignAuto'])->where('slug', '[a-z0-9-]+');
        Route::post('subscribers/welcome/switch', [Admin\MemberController::class, 'welcomeSwitch']);
        Route::post('subscribers/welcome/mark', [Admin\MemberController::class, 'markWelcome']);
        Route::post('subscribers/mail-test', [Admin\MemberController::class, 'testMail']);
        Route::post('subscribers/mail-password', [Admin\MemberController::class, 'mailPassword']);
        Route::post('subscribers/gmail', [Admin\MemberController::class, 'gmailSender']);
        Route::post('subscribers/newsletter-sender', [Admin\MemberController::class, 'newsletterSender']);
        Route::get('orders', [Admin\OrderController::class, 'index']);
        Route::post('orders/delete', [Admin\OrderController::class, 'destroyMany']);
        Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->whereNumber('order');
        Route::post('orders/{order}/delete', [Admin\OrderController::class, 'destroy'])->whereNumber('order');
        Route::post('orders/{order}', [Admin\OrderController::class, 'update'])->whereNumber('order');

        Route::get('inventory', [Admin\InventoryController::class, 'index']);
        Route::get('inventory/stock', [Admin\InventoryController::class, 'stock']);
        Route::post('inventory/link', [Admin\InventoryController::class, 'link']);
        Route::post('inventory/manual-cost', [Admin\InventoryController::class, 'manualCost']);
        Route::post('inventory/sync-now', [Admin\InventoryController::class, 'syncNow']);
        Route::get('course', [Admin\CourseController::class, 'index']);
        Route::post('course/price', [Admin\CourseController::class, 'price']);
        Route::post('course/banner', [Admin\CourseController::class, 'banner']);
        Route::post('course/gcash', [Admin\CourseController::class, 'gcash']);
        Route::post('course/certificate-qr', [Admin\CourseController::class, 'certificateQr']);
        Route::post('course/donations/{id}', [Admin\CourseController::class, 'donation']);
        Route::post('course/member', [Admin\CourseController::class, 'member']);
        Route::post('course/hide/{member}', [Admin\CourseController::class, 'hide'])->whereNumber('member');
        Route::post('course/lessons', [Admin\CourseController::class, 'createLesson']);
        Route::get('course/lessons/{id}', [Admin\CourseController::class, 'editLesson'])->whereNumber('id');
        Route::post('course/lessons/{id}', [Admin\CourseController::class, 'updateLesson'])->whereNumber('id');
        Route::post('course/lessons/{id}/delete', [Admin\CourseController::class, 'deleteLesson'])->whereNumber('id');
        Route::post('course/message-students', [Admin\CourseController::class, 'messageStudents']);
        Route::post('course/lessons/{id}/slides', [Admin\CourseController::class, 'uploadSlides'])->whereNumber('id');
        Route::post('course/slides/{id}', [Admin\CourseController::class, 'slideOp'])->whereNumber('id');
        Route::get('chats', [Admin\ChatLogController::class, 'index']);
        Route::get('chats/new-count', [Admin\ChatLogController::class, 'newCount']);
        Route::post('chats/seen', [Admin\ChatLogController::class, 'seenAll']);
        Route::get('chats/{id}', [Admin\ChatLogController::class, 'show'])->whereNumber('id');
        Route::post('chats/{id}/delete', [Admin\ChatLogController::class, 'destroy'])->whereNumber('id');
        Route::get('chats/{id}/poll', [Admin\ChatLogController::class, 'poll'])->whereNumber('id');
        Route::post('chats/{id}/takeover', [Admin\ChatLogController::class, 'takeOver'])->whereNumber('id');
        Route::post('chats/{id}/reply', [Admin\ChatLogController::class, 'reply'])->whereNumber('id');
        Route::post('chats/{id}/release', [Admin\ChatLogController::class, 'release'])->whereNumber('id');
        Route::get('price-list', [Admin\StaffQuoteController::class, 'priceList']);
        Route::get('packages/{slug}/office-copy', [Admin\StaffQuoteController::class, 'packageOffice'])->where('slug', '[a-z0-9-]+');
        Route::get('packages/{slug}/materials-quotation', [Admin\StaffQuoteController::class, 'packageMaterials'])->where('slug', '[a-z0-9-]+');
        Route::get('installation-fees', [Admin\InstallationFeeController::class, 'index']);
        Route::get('quotations', [Admin\StaffQuoteController::class, 'index']);
        Route::get('quotations/new', [Admin\StaffQuoteController::class, 'create']);
        Route::post('quotations', [Admin\StaffQuoteController::class, 'store']);
        Route::get('quotations/{id}', [Admin\StaffQuoteController::class, 'edit'])->whereNumber('id');
        Route::post('quotations/{id}', [Admin\StaffQuoteController::class, 'update'])->whereNumber('id');
        Route::post('quotations/from-order/{order}', [Admin\StaffQuoteController::class, 'fromOrder'])->whereNumber('order');
        Route::get('quotations/{id}/print', [Admin\StaffQuoteController::class, 'print'])->whereNumber('id');
        Route::get('quotations/{id}/delivery-receipt', [Admin\StaffQuoteController::class, 'deliveryReceipt'])->whereNumber('id');
        Route::post('quotations/{id}/duplicate', [Admin\StaffQuoteController::class, 'duplicate'])->whereNumber('id');
        Route::post('quotations/{id}/delete', [Admin\StaffQuoteController::class, 'destroy'])->whereNumber('id');
        Route::get('plan-requests', [Admin\SldRequestController::class, 'index']);
        Route::get('plan-requests/{id}', [Admin\SldRequestController::class, 'show'])->whereNumber('id');
        Route::post('plan-requests/{id}', [Admin\SldRequestController::class, 'update'])->whereNumber('id');
        Route::get('plan-requests/{id}/file/{name}', [Admin\SldRequestController::class, 'file'])->whereNumber('id')->where('name', '[0-9]{2}-[A-Za-z0-9-]+\\.[a-z]{3,4}');
        Route::get('inquiries', [Admin\InquiryController::class, 'index']);
        Route::post('inquiries/delete', [Admin\InquiryController::class, 'destroyMany']);
        Route::post('inquiries/email-link', [Admin\InquiryController::class, 'emailLink']);
        Route::get('inquiries/{inquiry}', [Admin\InquiryController::class, 'show'])->whereNumber('inquiry');
        Route::post('inquiries/{inquiry}', [Admin\InquiryController::class, 'update'])->whereNumber('inquiry');
        Route::post('inquiries/{inquiry}/delete', [Admin\InquiryController::class, 'destroy'])->whereNumber('inquiry');
        Route::post('inquiries/{inquiry}/add-faq', [Admin\InquiryController::class, 'addFaq'])->whereNumber('inquiry');
        Route::post('faq-extra/{index}/delete', [Admin\InquiryController::class, 'removeFaq'])->whereNumber('index');

        Route::get('templates', [Admin\TemplateController::class, 'index']);
        Route::post('templates', [Admin\TemplateController::class, 'store']);
        Route::get('templates/{id}/{n}', [Admin\TemplateController::class, 'download'])->where('id', '[0-9a-f-]{36}')->whereNumber('n');

        Route::middleware(EnsureStaff::class.':owner')->group(function () {
            Route::post('inventory/connect', [Admin\InventoryController::class, 'connect']);
            Route::post('inventory/disconnect', [Admin\InventoryController::class, 'disconnect']);
            Route::post('templates/{id}/delete', [Admin\TemplateController::class, 'destroy'])->where('id', '[0-9a-f-]{36}');
            Route::get('staff', [Admin\StaffController::class, 'index']);
            Route::post('staff', [Admin\StaffController::class, 'store']);
            Route::post('staff/{user}/role', [Admin\StaffController::class, 'role'])->whereNumber('user');
            Route::post('staff/{user}/active', [Admin\StaffController::class, 'active'])->whereNumber('user');
            Route::post('staff/{user}/reset', [Admin\StaffController::class, 'reset'])->whereNumber('user');
            Route::post('staff/{user}/delete', [Admin\StaffController::class, 'destroy'])->whereNumber('user');

            Route::get('facebook-reviews', [Admin\FacebookReviewsController::class, 'show']);
            Route::post('facebook-reviews/connect', [Admin\FacebookReviewsController::class, 'connect']);
            Route::post('facebook-reviews/sync', [Admin\FacebookReviewsController::class, 'sync']);
            Route::post('facebook-reviews/disconnect', [Admin\FacebookReviewsController::class, 'disconnect']);
        });
    });
});
