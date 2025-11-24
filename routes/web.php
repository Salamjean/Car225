<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Admin\ManageCompagniesController;
use App\Http\Controllers\GatewayController;
use App\Http\Controllers\SiteController;

// Clear application cache:
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    return 'Application cache has been cleared';
});

//Clear route cache:
Route::get('/route-cache', function () {
    Artisan::call('route:cache');
    return 'Routes cache has been cleared';
});

//Clear config cache:
Route::get('/config-cache', function () {
    Artisan::call('config:cache');
    return 'Config cache has been cleared';
});

// Clear view cache:
Route::get('/view-clear', function () {
    Artisan::call('view:clear');
    return 'View cache has been cleared';
});


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/wave', [GatewayController::class, 'test']);
Route::get('/payments/success', [GatewayController::class, 'success']);


// User Support Ticket
Route::prefix('ticket')->group(function () {
    Route::get('/', 'TicketController@supportTicket')->name('support_ticket');
    Route::get('/new', 'TicketController@openSupportTicket')->name('ticket.open');
    Route::post('/create', 'TicketController@storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'TicketController@viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'TicketController@replyTicket')->name('ticket.reply');
    Route::get('/download/{ticket}', 'TicketController@ticketDownload')->name('ticket.download');
});

/*
|--------------------------------------------------------------------------
| Start Admin Area
|--------------------------------------------------------------------------
*/

Route::namespace('Admin')->prefix('admin')->name('admin.')->group(function () {
    Route::namespace('Auth')->group(function () {
        Route::get('/', 'LoginController@showLoginForm')->name('login');
        Route::post('/', 'LoginController@login')->name('login');
        Route::get('logout', 'LoginController@logout')->name('logout');
        // Admin Password Reset
        Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.reset');
        Route::post('password/reset', 'ForgotPasswordController@sendResetCodeEmail');
        Route::post('password/verify-code', 'ForgotPasswordController@verifyCode')->name('password.verify.code');
        Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'ResetPasswordController@reset')->name('password.change');
    });

    Route::middleware('admin')->group(function () {
        Route::get('dashboard', 'AdminController@dashboard')->name('dashboard');
        Route::get('profile', 'AdminController@profile')->name('profile');
        Route::post('profile', 'AdminController@profileUpdate')->name('profile.update');
        Route::get('password', 'AdminController@password')->name('password');
        Route::post('password', 'AdminController@passwordUpdate')->name('password.update');

        //Notification
        Route::get('notifications', 'AdminController@notifications')->name('notifications');
        Route::get('notification/read/{id}', 'AdminController@notificationRead')->name('notification.read');
        Route::get('notifications/read-all', 'AdminController@readAll')->name('notifications.readAll');

        //Report Bugs
        Route::get('request-report', 'AdminController@requestReport')->name('request.report');
        Route::post('request-report', 'AdminController@reportSubmit');

        Route::get('system-info', 'AdminController@systemInfo')->name('system.info');


        // Users Manager
        Route::get('users', 'ManageUsersController@allUsers')->name('users.all');
        Route::get('users/active', 'ManageUsersController@activeUsers')->name('users.active');
        Route::get('users/banned', 'ManageUsersController@bannedUsers')->name('users.banned');
        Route::get('users/email-verified', 'ManageUsersController@emailVerifiedUsers')->name('users.email.verified');
        Route::get('users/email-unverified', 'ManageUsersController@emailUnverifiedUsers')->name('users.email.unverified');
        Route::get('users/sms-unverified', 'ManageUsersController@smsUnverifiedUsers')->name('users.sms.unverified');
        Route::get('users/sms-verified', 'ManageUsersController@smsVerifiedUsers')->name('users.sms.verified');

        Route::get('users/{scope}/search', 'ManageUsersController@search')->name('users.search');
        Route::get('user/detail/{id}', 'ManageUsersController@detail')->name('users.detail');
        Route::post('user/update/{id}', 'ManageUsersController@update')->name('users.update');
        Route::post('user/add-sub-balance/{id}', 'ManageUsersController@addSubBalance')->name('users.add.sub.balance');
        Route::get('user/send-email/{id}', 'ManageUsersController@showEmailSingleForm')->name('users.email.single');
        Route::post('user/send-email/{id}', 'ManageUsersController@sendEmailSingle')->name('users.email.single');
        Route::get('user/login/{id}', 'ManageUsersController@login')->name('users.login');
        Route::get('user/transactions/{id}', 'ManageUsersController@transactions')->name('users.transactions');
        Route::get('user/deposits/{id}', 'ManageUsersController@deposits')->name('users.deposits');
        Route::get('user/deposits/via/{method}/{type?}/{userId}', 'ManageUsersController@depositViaMethod')->name('users.deposits.method');
        Route::get('user/withdrawals/{id}', 'ManageUsersController@withdrawals')->name('users.withdrawals');
        Route::get('user/withdrawals/via/{method}/{type?}/{userId}', 'ManageUsersController@withdrawalsViaMethod')->name('users.withdrawals.method');
        // Login History
        Route::get('users/login/history/{id}', 'ManageUsersController@userLoginHistory')->name('users.login.history.single');

        Route::get('users/send-email', 'ManageUsersController@showEmailAllForm')->name('users.email.all');
        Route::post('users/send-email', 'ManageUsersController@sendEmailAll')->name('users.email.send');
        Route::get('users/email-log/{id}', 'ManageUsersController@emailLog')->name('users.email.log');
        Route::get('users/email-details/{id}', 'ManageUsersController@emailDetails')->name('users.email.details');

        //manage companie
        Route::name('compagnie.')->prefix('compagnie')->group(function () {
            Route::get('rib/confirm/{bank_id}', 'ManageCompagniesController@ribConfirm')->name('rib.confirm');
            Route::get('rib/submit/{bank_id}', 'ManageCompagniesController@ribSubmit')->name('rib.submit');
            Route::get('payment/transaction/confirm/{id}', 'ManageCompagniesController@transactionConfirm')->name('payment.bank.retrait');
            Route::post('payment/transaction/submit/{id}', 'ManageCompagniesController@transactionSubmit')->name('payment.bank.submit');
        });

        //post
        Route::get('post', 'PostController@index')->name('post.index');
        Route::get('post/{id}', 'PostController@show')->name('post.show');
        Route::post('post', 'PostController@store')->name('post.store');
        Route::put('post/{id}', 'PostController@update')->name('post.update');
        Route::delete('post/{id}', 'PostController@destroy')->name('post.destroy');


        /*
        |--------------------------------------------------------------------------
        | Transport Manage portion
        |--------------------------------------------------------------------------
        */

        //manage counter
        Route::name('manage.')->prefix('manage')->group(function () {
            Route::get('counter', 'CounterController@counters')->name('counter');
            Route::post('counter', 'CounterController@counterStore')->name('counter.store');
            Route::post('counter/update/{id}', 'CounterController@counterUpdate')->name('counter.update');
            Route::post('counter/active-disable', 'CounterController@counterActiveDisabled')->name('counter.active.disable');
        });

        // Fleet & Trip manage
        Route::name('fleet.')->prefix('manage')->group(function () {
            //seat layouts
            Route::get('seat_layouts', 'ManageFleetController@seatLayouts')->name('seat.layouts');

            //fleet type
            Route::get('fleet-type', 'ManageFleetController@fleetLists')->name('type');

            //vechiles
            Route::get('vehicles', 'ManageFleetController@vehicles')->name('vehicles');

            Route::get('vehicles/search', 'ManageFleetController@vehicleSearch')->name('vehicles.search');
        });

        //manage trip
        Route::name('trip.')->prefix('manage')->group(function () {

            //route
            Route::get('route', 'ManageTripController@routeList')->name('route');

            //schedule
            Route::get('schedule', 'ManageTripController@schedules')->name('schedule');

            //ticket price
            Route::get('ticket-price', 'VehicleTicketController@ticketPriceList')->name('ticket.price');

            //trip
            Route::get('trip', 'ManageTripController@trips')->name('list');
        });

        //manage trip
        Route::name('payment.')->prefix('payment')->group(function () {

            //route
            Route::get('search', 'PaymentController@search')->name('search');
            Route::get('{type}', 'PaymentController@index')->name('index');
        });

        // Report
        Route::get('report/login/history', 'ReportController@loginHistory')->name('report.login.history');
        Route::get('report/login/ipHistory/{ip}', 'ReportController@loginIpHistory')->name('report.login.ipHistory');
        Route::get('report/email/history', 'ReportController@emailHistory')->name('report.email.history');

        // Admin Support
        Route::get('tickets', 'SupportTicketController@tickets')->name('ticket');
        Route::get('tickets/pending', 'SupportTicketController@pendingTicket')->name('ticket.pending');
        Route::get('tickets/closed', 'SupportTicketController@closedTicket')->name('ticket.closed');
        Route::get('tickets/answered', 'SupportTicketController@answeredTicket')->name('ticket.answered');
        Route::get('tickets/view/{id}', 'SupportTicketController@ticketReply')->name('ticket.view');
        Route::post('ticket/reply/{id}', 'SupportTicketController@ticketReplySend')->name('ticket.reply');
        Route::get('ticket/download/{ticket}', 'SupportTicketController@ticketDownload')->name('ticket.download');
        Route::post('ticket/delete', 'SupportTicketController@ticketDelete')->name('ticket.delete');


        // Language Manager
        Route::get('/language', 'LanguageController@langManage')->name('language.manage');
        Route::post('/language', 'LanguageController@langStore')->name('language.manage.store');
        Route::post('/language/delete/{id}', 'LanguageController@langDel')->name('language.manage.del');
        Route::post('/language/update/{id}', 'LanguageController@langUpdate')->name('language.manage.update');
        Route::get('/language/edit/{id}', 'LanguageController@langEdit')->name('language.key');
        Route::post('/language/import', 'LanguageController@langImport')->name('language.importLang');



        Route::post('language/store/key/{id}', 'LanguageController@storeLanguageJson')->name('language.store.key');
        Route::post('language/delete/key/{id}', 'LanguageController@deleteLanguageJson')->name('language.delete.key');
        Route::post('language/update/key/{id}', 'LanguageController@updateLanguageJson')->name('language.update.key');



        // General Setting
        Route::get('general-setting', 'GeneralSettingController@index')->name('setting.index');
        Route::post('general-setting', 'GeneralSettingController@update')->name('setting.update');
        Route::get('optimize', 'GeneralSettingController@optimize')->name('setting.optimize');

        // Logo-Icon
        Route::get('setting/logo-icon', 'GeneralSettingController@logoIcon')->name('setting.logo.icon');
        Route::post('setting/logo-icon', 'GeneralSettingController@logoIconUpdate')->name('setting.logo.icon');

        //Custom CSS
        Route::get('custom-css', 'GeneralSettingController@customCss')->name('setting.custom.css');
        Route::post('custom-css', 'GeneralSettingController@customCssSubmit');


        //Cookie
        Route::get('cookie', 'GeneralSettingController@cookie')->name('setting.cookie');
        Route::post('cookie', 'GeneralSettingController@cookieSubmit');


        // Plugin
        Route::get('extensions', 'ExtensionController@index')->name('extensions.index');
        Route::post('extensions/update/{id}', 'ExtensionController@update')->name('extensions.update');
        Route::post('extensions/activate', 'ExtensionController@activate')->name('extensions.activate');
        Route::post('extensions/deactivate', 'ExtensionController@deactivate')->name('extensions.deactivate');



        // Email Setting
        Route::get('email-template/global', 'EmailTemplateController@emailTemplate')->name('email.template.global');
        Route::post('email-template/global', 'EmailTemplateController@emailTemplateUpdate')->name('email.template.global');
        Route::get('email-template/setting', 'EmailTemplateController@emailSetting')->name('email.template.setting');
        Route::post('email-template/setting', 'EmailTemplateController@emailSettingUpdate')->name('email.template.setting');
        Route::get('email-template/index', 'EmailTemplateController@index')->name('email.template.index');
        Route::get('email-template/{id}/edit', 'EmailTemplateController@edit')->name('email.template.edit');
        Route::post('email-template/{id}/update', 'EmailTemplateController@update')->name('email.template.update');
        Route::post('email-template/send-test-mail', 'EmailTemplateController@sendTestMail')->name('email.template.test.mail');


        // SMS Setting
        Route::get('sms-template/global', 'SmsTemplateController@smsTemplate')->name('sms.template.global');
        Route::post('sms-template/global', 'SmsTemplateController@smsTemplateUpdate')->name('sms.template.global');
        Route::get('sms-template/setting', 'SmsTemplateController@smsSetting')->name('sms.templates.setting');
        Route::post('sms-template/setting', 'SmsTemplateController@smsSettingUpdate')->name('sms.template.setting');
        Route::get('sms-template/index', 'SmsTemplateController@index')->name('sms.template.index');
        Route::get('sms-template/edit/{id}', 'SmsTemplateController@edit')->name('sms.template.edit');
        Route::post('sms-template/update/{id}', 'SmsTemplateController@update')->name('sms.template.update');
        Route::post('email-template/send-test-sms', 'SmsTemplateController@sendTestSMS')->name('sms.template.test.sms');

        // SEO
        Route::get('seo', 'FrontendController@seoEdit')->name('seo');


        // Frontend
        Route::name('frontend.')->prefix('frontend')->group(function () {

            Route::get('templates', 'FrontendController@templates')->name('templates');
            Route::post('templates', 'FrontendController@templatesActive')->name('templates.active');

            Route::get('frontend-sections/{key}', 'FrontendController@frontendSections')->name('sections');
            Route::post('frontend-content/{key}', 'FrontendController@frontendContent')->name('sections.content');
            Route::get('frontend-element/{key}/{id?}', 'FrontendController@frontendElement')->name('sections.element');
            Route::post('remove', 'FrontendController@remove')->name('remove');

            // Page Builder
            Route::get('manage-pages', 'PageBuilderController@managePages')->name('manage.pages');
            Route::post('manage-pages', 'PageBuilderController@managePagesSave')->name('manage.pages.save');
            Route::post('manage-pages/update', 'PageBuilderController@managePagesUpdate')->name('manage.pages.update');
            Route::post('manage-pages/delete', 'PageBuilderController@managePagesDelete')->name('manage.pages.delete');
            Route::get('manage-section/{id}', 'PageBuilderController@manageSection')->name('manage.section');
            Route::post('manage-section/{id}', 'PageBuilderController@manageSectionUpdate')->name('manage.section.update');
        });

        // Companies Manager
        Route::get('companies', 'ManageCompagniesController@allCompanies')->name('companies.all');
        Route::get('company/add', 'ManageCompagniesController@create')->name('companies.register');
        Route::post('company/create', 'ManageCompagniesController@register')->name('companies.new');
        Route::get('companies/active', 'ManageCompagniesController@activeCompanies')->name('companies.active');
        Route::get('companies/banned', 'ManageCompagniesController@bannedCompanies')->name('companies.banned');
        Route::get('companies/email-verified', 'ManageCompagniesController@emailVerifiedCompanies')->name('companies.email.verified');
        Route::get('companies/email-unverified', 'ManageCompagniesController@emailUnverifiedCompanies')->name('companies.email.unverified');
        Route::get('companies/sms-unverified', 'ManageCompagniesController@smsUnverifiedCompanies')->name('companies.sms.unverified');
        Route::get('companies/sms-verified', 'ManageCompagniesController@smsVerifiedCompanies')->name('companies.sms.verified');

        Route::get('companies/{scope}/search', 'ManageCompagniesController@search')->name('companies.search');
        Route::get('company/detail/{id}', 'ManageCompagniesController@detail')->name('companies.detail');
        Route::get('company/edit/{id}', 'ManageCompagniesController@edit')->name('companies.edit');
        Route::post('company/update/{id}', 'ManageCompagniesController@update')->name('companies.update');
        Route::post('company/add-sub-balance/{id}', 'ManageCompagniesController@addSubBalance')->name('companies.add.sub.balance');
        Route::get('company/send-email/{id}', 'ManageCompagniesController@showEmailSingleForm')->name('companies.email.single');
        Route::post('company/send-email/{id}', 'ManageCompagniesController@sendEmailSingle')->name('companies.email.single');
        Route::get('company/login/{id}', 'ManageCompagniesController@login')->name('companies.login');
        Route::get('company/transactions/{id}', 'ManageCompagniesController@transactions')->name('companies.transactions');
        Route::get('company/deposits/{id}', 'ManageCompagniesController@deposits')->name('companies.deposits');
        Route::get('company/deposits/via/{method}/{type?}/{userId}', 'ManageCompagniesController@depositViaMethod')->name('companies.deposits.method');
        Route::get('company/withdrawals/{id}', 'ManageCompagniesController@withdrawals')->name('companies.withdrawals');
        Route::get('company/withdrawals/via/{method}/{type?}/{userId}', 'ManageCompagniesController@withdrawalsViaMethod')->name('companies.withdrawals.method');

        // Compagnie Login History
        Route::get('companies/login/history/{id}', 'ManageCompagniesController@CompagnieLoginHistory')->name('companies.login.history.single');
        Route::get('companies/send-email', 'ManageCompagniesController@showEmailAllForm')->name('companies.email.all');
        Route::post('companies/send-email', 'ManageCompagniesController@sendEmailAll')->name('companies.email.send');
        Route::get('companies/email-log/{id}', 'ManageCompagniesController@emailLog')->name('companies.email.log');
        Route::get('companies/email-details/{id}', 'ManageCompagniesController@emailDetails')->name('companies.email.details');

        Route::get('companies/sendemail', 'ManageCompagniesController@register')->name('companies.sendemail');
        Route::post('companies/resetdefaultpassword', 'ManageCompagniesController@resetdefaultpassword')->name('companies.resetdefaultpassword');
    });
    // Marketing administration
    Route::name('marketing.')->prefix('marketing')->group(function () {
        Route::get('promotions', 'ManageMarketingController@allPromotions')->name('promotions');
        Route::get('promotion/{id}', 'ManageMarketingController@show')->name('promotion.show');
        Route::get('promotion/payment/{id}/{compId}', 'ManageMarketingController@paymentPassenger')->name('promotion.payment.passenger');
        Route::post('promotion', 'ManageMarketingController@makePromotion')->name('promotion.store');
        Route::post('promotion/delete', 'ManageMarketingController@promotionDelete')->name('promotion.delete');
        Route::post('promotion/update/{id}', 'ManageMarketingController@promotionUpdate')->name('promotion.update');
        Route::post('promotion/active-disable', 'ManageMarketingController@promotionActiveDisabled')->name('promotion.active.disable');

        // coupons routes
        Route::get('coupons', 'ManageMarketingController@allCoupons')->name('coupons');
        Route::post('coupon', 'ManageMarketingController@generateCoupon')->name('coupon.store');
        Route::post('coupon/delete', 'ManageMarketingController@couponDelete')->name('coupon.delete');
        Route::post('coupon/update/{id}', 'ManageMarketingController@couponUpdate')->name('coupon.update');
        Route::post('coupon/active-disable', 'ManageMarketingController@couponActiveDisabled')->name('coupon.active.disable');

        // Parrainage routes
        Route::get('parrainage', 'ManageMarketingController@parrainage')->name('parrainage');

        // KKS routes
        Route::get('kks', 'ManageMarketingController@kks')->name('kks');
        Route::post('kks', 'ManageMarketingController@kksStore')->name('kks.store');
        Route::post('kks/update/{id}', 'ManageMarketingController@kksUpdate')->name('kks.update');
        Route::post('kks/active-disable', 'ManageMarketingController@kksActiveDisabled')->name('kks.active.disable');
    });

    Route::namespace('Compagnie')->prefix('compagnie')->name('compagnie.')->group(function () {

        //passenger manage
        Route::name('passenger.')->prefix('passenger')->group(function () {
            Route::get('trip/today/{id}', [ManageCompagniesController::class, 'Today'])->name('today');
            Route::get('trip/all/{id}', [ManageCompagniesController::class, 'allTrip'])->name('all');
            Route::get('trip/hystory/{id}', [ManageCompagniesController::class, 'historyTrip'])->name('history');
            Route::get('trip/{data}', [ManageCompagniesController::class, 'viewTrip'])->name('view.trip');
            Route::get('trip/pdf/{data}', [ManageCompagniesController::class, 'pdfLoad'])->name('view.pdf');
            Route::get('trip/passenger/{data}', [ManageCompagniesController::class, 'viewPassenger'])->name('info');
            Route::get('trip/passenger/pdf/{id}', [ManageCompagniesController::class, 'pdfLoadPassager'])->name('view.info.pdf');
            Route::get('add', [ManageCompagniesController::class, 'addPassenger'])->name('add');
            Route::post('add', [ManageCompagniesController::class, 'storePassenger'])->name('store');
        });

        //manage counter
        Route::name('payment.')->prefix('payment')->group(function () {
            Route::get('pay/{id}', [ManageCompagniesController::class, 'pay'])->name('pay');
            Route::get('list/{id}', [ManageCompagniesController::class, 'list'])->name('list');
            Route::get('today/{id}', [ManageCompagniesController::class, 'today'])->name('today');
            Route::post('transaction', [ManageCompagniesController::class, 'storePayment'])->name('transaction.store');
            Route::get('history_payment_user/{id}', [ManageCompagniesController::class, 'historyUser'])->name('user');
            Route::get('search', [ManageCompagniesController::class, 'search'])->name('search');
            Route::get('pdf', [ManageCompagniesController::class, 'pdfLoad'])->name('view.pdf');
        });
    });
});




/*
|--------------------------------------------------------------------------
| Start Compagnie Area
|--------------------------------------------------------------------------
*/
Route::namespace('Compagnie')->prefix('compagnie')->name('compagnie.')->group(function () {
    Route::namespace('Auth')->group(function () {
        Route::get('/', 'LoginController@showLoginForm')->name('login');
        Route::post('/', 'LoginController@login')->name('login');
        Route::get('logout', 'LoginController@logout')->name('logout');
        // Admin Password Reset
        Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.reset');
        Route::post('password/reset', 'ForgotPasswordController@sendResetCodeEmail');
        Route::post('password/verify-code', 'ForgotPasswordController@verifyCode')->name('password.verify.code');
        Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'ResetPasswordController@reset')->name('password.change');
    });

    //Notification
    Route::get('notifications', 'CompagnieController@notifications')->name('notifications');
    Route::get('notification/read/{id}', 'CompagnieController@notificationRead')->name('notification.read');
    Route::get('notifications/read-all', 'CompagnieController@readAll')->name('notifications.readAll');

    //user detail
    Route::get('user/detail/{id}', 'ManageUsersController@detail')->name('users.detail');

    Route::get('/ticket/verify-date', [SiteController::class, 'VerifyDate'])->name('ticket.verify-date-nb-place-dispo');


    Route::middleware('compagnie')->group(function () {
        Route::get('dashboard', 'CompagnieController@dashboard')->name('dashboard');
        Route::get('profile', 'CompagnieController@profile')->name('profile');
        Route::post('profile', 'CompagnieController@profileUpdate')->name('profile.update');
        Route::post('profile/rib', 'CompagnieController@storeRIB')->name('profile.rib.store');
        Route::put('profile/rib', 'CompagnieController@updateRIB')->name('profile.rib.update');
        Route::post('profile/payment_mobile', 'CompagnieController@storeMobilePayment')->name('profile.payment_mobile.store');
        Route::put('profile/change_payment_mobile', 'CompagnieController@updateMobilePayment')->name('profile.payment_mobile.update');
        Route::post('profile/payment_mobile/confirm', 'CompagnieController@mobilePaymentConfirm')->name('profile.payment_mobile.confirm');
        Route::get('password', 'CompagnieController@password')->name('password');
        Route::post('password', 'CompagnieController@passwordUpdate')->name('password.update');
    });


    //personal manage
    Route::name('personal.')->prefix('personal')->group(function () {
        Route::get('list', 'ManagePersonalController@list')->name('list');
        Route::get('connexion', 'ManagePersonalController@connexion')->name('connexion');
        Route::get('details/{id}', 'ManagePersonalController@show')->name('detail');
        Route::post('add', 'ManagePersonalController@store')->name('store');
        Route::get('edit/{id}', 'ManagePersonalController@edit')->name('edit');
        Route::put('edit/{id}', 'ManagePersonalController@update')->name('update');
        Route::get('password/{id}', 'ManagePersonalController@passwordEdit')->name('passwordd');
        Route::put('password/{id}', 'ManagePersonalController@password')->name('password');
        Route::post('status', 'ManagePersonalController@status')->name('status');

        Route::get('confirm/rib/{id}', 'ManagePersonalController@confirmRib')->name('confirmRib');
        Route::get('submit/rib/{id}', 'ManagePersonalController@submitRib')->name('submitRib');
        Route::get('confirm/mobile/{id}', 'ManagePersonalController@confirmMobile')->name('confirmMobile');
        Route::get('submit/mobile/{id}', 'ManagePersonalController@submitMobile')->name('submitMobile');
    });

    //passenger manage
    Route::name('passenger.')->prefix('passenger')->group(function () {
        Route::get('trip/today', 'PassengerController@Today')->name('today');
        Route::get('trip/search', 'PassengerController@searchTripByTitle')->name('search');
        Route::get('trip/all', 'PassengerController@allTrip')->name('all');
        Route::get('trip/hystory', 'PassengerController@historyTrip')->name('history');
        Route::get('trip/{data}', 'PassengerController@viewTrip')->name('view.trip');
        Route::get('trip/pdf/{data}', 'PassengerController@pdfLoad')->name('view.pdf');
        Route::get('trip/passenger/{data}', 'PassengerController@viewPassenger')->name('info');
        Route::get('trip/passenger/pdf/{id}', 'PassengerController@pdfLoadPassager')->name('view.info.pdf');
        Route::get('add', 'PassengerController@addPassenger')->name('add');
        Route::get('add-step-second', 'PassengerController@addSecondStepPassenger')->name('add.second');
        Route::post('add', 'PassengerController@storePassenger')->name('store');
    });

    //manage counter
    Route::name('payment.')->prefix('payment')->group(function () {
        Route::get('pay', 'PaymentController@pay')->name('pay');
        Route::post('transaction', 'PaymentController@storePayment')->name('transaction.store');
        Route::get('list', 'PaymentController@list')->name('list');
        Route::get('today', 'PaymentController@today')->name('today');
        Route::get('history_payment_user/{id}', 'PaymentController@historyUser')->name('user');
        Route::get('search', 'PaymentController@search')->name('search');
        Route::get('pdf', 'PaymentController@pdfLoad')->name('view.pdf');
    });

    //manage counter
    Route::name('manage.')->prefix('manage')->group(function () {
        Route::get('counter', 'CounterController@counters')->name('counter');
        Route::post('counter', 'CounterController@counterStore')->name('counter.store');
        Route::post('counter/delete', 'CounterController@counterDelete')->name('counter.delete');
        Route::post('counter/update/{id}', 'CounterController@counterUpdate')->name('counter.update');
        Route::post('counter/active-disable', 'CounterController@counterActiveDisabled')->name('counter.active.disable');

        Route::post('counter/station', 'CounterController@storeStation')->name('counter.station.store');
        Route::put('counter/station/{id}', 'CounterController@updateStation')->name('counter.station.update');
        Route::get('counter/station/{id}', 'CounterController@statusStation')->name('counter.station.enableDisable');

    });

    // Fleet & Trip manage
    Route::name('fleet.')->prefix('manage')->group(function () {
        //seat layouts
        Route::get('seat_layouts', 'ManageFleetController@seatLayouts')->name('seat.layouts');
        Route::post('seat_layouts', 'ManageFleetController@seatLayoutStore')->name('seat.layouts.store');
        Route::post('seat_layouts/remove', 'ManageFleetController@seatLayoutDelete')->name('seat.layouts.delete');
        Route::post('seat_layouts/{id}', 'ManageFleetController@seatLayoutUpdate')->name('seat.layouts.update');

        //vechiles
        Route::get('vehicles', 'ManageFleetController@vehicles')->name('vehicles');
        Route::post('vehicles', 'ManageFleetController@vehiclesStore')->name('vehicles.store');
        Route::post('vehicles/update/{id}', 'ManageFleetController@vehiclesUpdate')->name('vehicles.update');
        Route::post('vehicles/active-disable', 'ManageFleetController@vehiclesActiveDisabled')->name('vehicles.active.disable');
        Route::get('vehicles/search', 'ManageFleetController@vehicleSearch')->name('vehicles.search');
    });

    //manage trip
    Route::name('trip.')->prefix('manage')->group(function () {
        //route
        Route::get('route', 'ManageTripController@routeList')->name('route');
        Route::get('route/create', 'ManageTripController@routeCreate')->name('route.create');
        Route::get('route/edit/{id}', 'ManageTripController@routeEdit')->name('route.edit');
        Route::post('route', 'ManageTripController@routeStore')->name('route.store');
        Route::post('route/update/{id}', 'ManageTripController@routeUpdate')->name('route.update');
        Route::post('route/active-disable', 'ManageTripController@routeActiveDisabled')->name('route.active.disable');

        //schedule
        Route::get('schedule', 'ManageTripController@schedules')->name('schedule');
        Route::post('schedule', 'ManageTripController@schduleStore')->name('schedule.store');
        Route::post('schedule/update/{id}', 'ManageTripController@schduleUpdate')->name('schedule.update');
        Route::post('schedule/active-disable', 'ManageTripController@schduleActiveDisabled')->name('schedule.active.disable');

        //ticket price
        Route::get('ticket-price', 'VehicleTicketController@ticketPriceList')->name('ticket.price');
        Route::get('ticket-price/create', 'VehicleTicketController@ticketPriceCreate')->name('ticket.price.create');
        Route::post('ticket-price', 'VehicleTicketController@ticketPriceStore')->name('ticket.price.store');
        Route::get('route-data', 'VehicleTicketController@getRouteData')->name('ticket.get_route_data');
        Route::get('ticket-price/check_price', 'VehicleTicketController@checkTicketPrice')->name('ticket.check_price');
        Route::get('ticket-price/edit/{id}', 'VehicleTicketController@ticketPriceEdit')->name('ticket.price.edit');
        Route::put('ticket-price/update/{id}', 'VehicleTicketController@ticketPriceUpdate')->name('ticket.price.update');
        Route::post('ticket-price/delete', 'VehicleTicketController@ticketPriceDelete')->name('ticket.price.delete');

        //trip
        Route::get('trip', 'ManageTripController@trips')->name('list');
        Route::post('trip', 'ManageTripController@tripStore')->name('store');
        Route::post('trip/update/{id}', 'ManageTripController@tripUpdate')->name('update');
        Route::post('trip/active-disable', 'ManageTripController@tripActiveDisable')->name('active.disable');
    });
});

/*
|--------------------------------------------------------------------------
| Start Personal Area
|--------------------------------------------------------------------------
*/
Route::namespace('Personal')->prefix('personal')->name('personal.')->group(function () {

    Route::namespace('Auth')->group(function () {
        Route::get('/', 'LoginController@showLoginForm')->name('login');
        Route::post('/', 'LoginController@login')->name('login');
        Route::get('logout', 'LoginController@logout')->name('logout');
        // Admin Password Reset
        Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.reset');
        Route::post('password/reset', 'ForgotPasswordController@sendResetCodeEmail');
        Route::post('password/verify-code', 'ForgotPasswordController@verifyCode')->name('password.verify.code');
        Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'ResetPasswordController@reset')->name('password.change');
    });

    //Notification
    Route::get('notifications', 'PersonalController@notifications')->name('notifications');
    Route::get('notification/read/{id}', 'PersonalController@notificationRead')->name('notification.read');
    Route::get('notifications/read-all', 'PersonalController@readAll')->name('notifications.readAll');

    Route::get('/ticket/verify-date', [SiteController::class, 'VerifyDate'])->name('ticket.verify-date-nb-place-dispo');


    Route::middleware('personal')->group(function () {
        Route::get('dashboard', 'PersonalController@dashboard')->name('dashboard');
        Route::get('profile', 'PersonalController@profile')->name('profile');
        Route::post('profile', 'PersonalController@profileUpdate')->name('profile.update');
        Route::get('password', 'PersonalController@password')->name('password');
        Route::post('password', 'PersonalController@passwordUpdate')->name('password.update');
    });

    //manage passenger
    Route::name('passenger.')->prefix('passenger')->group(function () {
        Route::get('trip/today', 'PassengerController@Today')->name('today');
        Route::get('trip/search', 'PassengerController@searchTripByTitle')->name('search');
        Route::get('trip/all', 'PassengerController@allTrip')->name('all');
        Route::get('trip/hystory', 'PassengerController@historyTrip')->name('history');
        Route::get('trip/{data}', 'PassengerController@viewTrip')->name('view.trip');
        Route::get('trip/pdf/{data}', 'PassengerController@pdfLoad')->name('view.pdf');
        Route::get('trip/passenger/{data}', 'PassengerController@viewPassenger')->name('info');
        Route::get('trip/passenger/pdf/{id}', 'PassengerController@pdfLoadPassager')->name('view.info.pdf');
    });

    //manage counter
    Route::name('manage.')->prefix('manage')->group(function () {
        Route::get('counter', 'CounterController@counters')->name('counter');
    });

    // Fleet & Trip manage
    Route::name('fleet.')->prefix('manage')->group(function () {
        //seat layouts
        Route::get('seat_layouts', 'ManageFleetController@seatLayouts')->name('seat.layouts');

        //vechiles
        Route::get('vehicles', 'ManageFleetController@vehicles')->name('vehicles');
        Route::get('vehicles/search', 'ManageFleetController@vehicleSearch')->name('vehicles.search');
    });

    //manage trip
    Route::name('trip.')->prefix('manage')->group(function () {

        //route
        Route::get('route', 'ManageTripController@routeList')->name('route');

        //schedule
        Route::get('schedule', 'ManageTripController@schedules')->name('schedule');

        //ticket price
        Route::get('ticket-price', 'VehicleTicketController@ticketPriceList')->name('ticket.price');

        //trip
        Route::get('trip', 'ManageTripController@trips')->name('list');
    });

    //manage payment
    Route::name('payment.')->prefix('payment')->group(function () {
        Route::get('pay', 'PaymentController@pay')->name('pay');
        Route::get('list', 'PaymentController@list')->name('list');
        Route::get('today', 'PaymentController@today')->name('today');
        Route::get('history_payment_user/{id}', 'PaymentController@historyUser')->name('user');
        Route::get('search', 'PaymentController@search')->name('search');
        Route::get('pdf', 'PaymentController@pdfLoad')->name('view.pdf');
    });

    //manage personal isCashier
    Route::middleware(['personal', 'personal.isCashier'])->group(function () {

        //manage passenger
        Route::name('passenger.')->prefix('passenger')->group(function () {
            Route::get('add', 'PassengerController@addPassenger')->name('add');
            Route::get('add-step-second', 'PassengerController@addSecondStepPassenger')->name('add.second');
            Route::post('add', 'PassengerController@storePassenger')->name('store');
        });
    });

    //manage personal isAccounting
    Route::middleware(['personal', 'personal.isAccounting'])->group(function () {

        //manage payment
        Route::name('payment.')->prefix('payment')->group(function () {
            Route::post('transaction', 'PaymentController@storePayment')->name('transaction.store');
        });

        //method payment
        //manage payment
        Route::name('method_payment.')->prefix('method_payment')->group(function () {
            Route::post('profile/rib', 'PersonalController@storeRIB')->name('rib.store');
            Route::put('profile/rib', 'PersonalController@updateRIB')->name('rib.update');
            Route::post('profile/payment_mobile', 'PersonalController@storeMobilePayment')->name('payment_mobile.store');
            Route::put('profile/change_payment_mobile', 'PersonalController@updateMobilePayment')->name('payment_mobile.update');
            Route::post('profile/payment_mobile/confirm', 'PersonalController@mobilePaymentConfirm')->name('payment_mobile.confirm');
        });
    });



    //manage personal isTransport
    Route::middleware(['personal', 'personal.isTransport'])->group(function () {

        //manage counter
        Route::name('manage.')->prefix('manage')->group(function () {
            Route::post('counter', 'CounterController@counterStore')->name('counter.store');
            Route::post('counter/delete', 'CounterController@counterDelete')->name('counter.delete');
            Route::post('counter/update/{id}', 'CounterController@counterUpdate')->name('counter.update');
            Route::post('counter/active-disable', 'CounterController@counterActiveDisabled')->name('counter.active.disable');
        });

        // Fleet & Trip manage
        Route::name('fleet.')->prefix('manage')->group(function () {

            //seat layouts
            Route::post('seat_layouts', 'ManageFleetController@seatLayoutStore')->name('seat.layouts.store');
            Route::post('seat_layouts/remove', 'ManageFleetController@seatLayoutDelete')->name('seat.layouts.delete');
            Route::post('seat_layouts/{id}', 'ManageFleetController@seatLayoutUpdate')->name('seat.layouts.update');

            //vechiles
            Route::post('vehicles', 'ManageFleetController@vehiclesStore')->name('vehicles.store');
            Route::post('vehicles/update/{id}', 'ManageFleetController@vehiclesUpdate')->name('vehicles.update');
            Route::post('vehicles/active-disable', 'ManageFleetController@vehiclesActiveDisabled')->name('vehicles.active.disable');
        });

        //manage trip
        Route::name('trip.')->prefix('manage')->group(function () {

            //route
            Route::get('route/create', 'ManageTripController@routeCreate')->name('route.create');
            Route::get('route/edit/{id}', 'ManageTripController@routeEdit')->name('route.edit');
            Route::post('route', 'ManageTripController@routeStore')->name('route.store');
            Route::post('route/update/{id}', 'ManageTripController@routeUpdate')->name('route.update');
            Route::post('route/active-disable', 'ManageTripController@routeActiveDisabled')->name('route.active.disable');

            //schedule
            Route::post('schedule', 'ManageTripController@schduleStore')->name('schedule.store');
            Route::post('schedule/update/{id}', 'ManageTripController@schduleUpdate')->name('schedule.update');
            Route::post('schedule/active-disable', 'ManageTripController@schduleActiveDisabled')->name('schedule.active.disable');

            //ticket price
            Route::get('ticket-price/create', 'VehicleTicketController@ticketPriceCreate')->name('ticket.price.create');
            Route::post('ticket-price', 'VehicleTicketController@ticketPriceStore')->name('ticket.price.store');
            Route::get('route-data', 'VehicleTicketController@getRouteData')->name('ticket.get_route_data');
            Route::get('ticket-price/check_price', 'VehicleTicketController@checkTicketPrice')->name('ticket.check_price');
            Route::get('ticket-price/edit/{id}', 'VehicleTicketController@ticketPriceEdit')->name('ticket.price.edit');
            Route::post('ticket-price/update/{id}', 'VehicleTicketController@ticketPriceUpdate')->name('ticket.price.update');
            Route::post('ticket-price/delete', 'VehicleTicketController@ticketPriceDelete')->name('ticket.price.delete');

            //trip
            Route::post('trip', 'ManageTripController@tripStore')->name('store');
            Route::post('trip/update/{id}', 'ManageTripController@tripUpdate')->name('update');
            Route::post('trip/active-disable', 'ManageTripController@tripActiveDisable')->name('active.disable');
        });
    });
});


/*
|--------------------------------------------------------------------------
| Start User Area
|--------------------------------------------------------------------------
*/
Route::name('user.')->group(function () {
    Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');
    Route::post('/login', 'Auth\LoginController@login');
    Route::get('logout', 'Auth\LoginController@logout')->name('logout');

    Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
    Route::post('register', 'Auth\RegisterController@register')->middleware('regStatus');
    Route::post('check-mail', 'Auth\RegisterController@checkUser')->name('checkUser');

    Route::get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('password/email', 'Auth\ForgotPasswordController@sendResetCodeEmail')->name('password.email');
    Route::get('password/code-verify', 'Auth\ForgotPasswordController@codeVerify')->name('password.code.verify');
    Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');
    Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
    Route::post('password/verify-code', 'Auth\ForgotPasswordController@verifyCode')->name('password.verify.code');
});

Route::name('user.')->prefix('user')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('authorization', 'AuthorizationController@authorizeForm')->name('authorization');
        Route::get('resend-verify', 'AuthorizationController@sendVerifyCode')->name('send.verify.code');
        Route::post('verify-email', 'AuthorizationController@emailVerification')->name('verify.email');
        Route::post('verify-sms', 'AuthorizationController@smsVerification')->name('verify.sms');

        Route::middleware(['checkStatus'])->group(function () {
            Route::get('dashboard', 'UserController@home')->name('home');

            Route::get('pursuePayment/{ref}', 'UserController@pursuePayment')->name('pursuePayment');

            Route::resource('companion', 'CompanionController');
            Route::get('profile-setting', 'UserController@profile')->name('profile.setting');
            Route::post('profile-setting', 'UserController@submitProfile');
            Route::get('change-password', 'UserController@changePassword')->name('change.password');
            Route::post('change-password', 'UserController@submitPassword');

            //ticket
            Route::get('booked-ticket/history', 'UserController@ticketHistory')->name('ticket.history');
            Route::get('booked-ticket/print/{id}', 'UserController@printTicket')->name('ticket.print');

            // Deposit //payment ticket booking
            Route::any('/ticket-booking/payment-gateway', 'Gateway\PaymentController@deposit')->name('deposit');
            Route::post('ticket-booking/payment/insert', 'Gateway\PaymentController@depositInsert')->name('deposit.insert');
            Route::get('ticket-booking/payment/preview', 'Gateway\PaymentController@depositPreview')->name('deposit.preview');
            Route::get('ticket-booking/payment/confirm', 'Gateway\PaymentController@depositConfirm')->name('deposit.confirm');
            Route::get('ticket-booking/payment/manual', 'Gateway\PaymentController@manualDepositConfirm')->name('deposit.manual.confirm');
            Route::post('ticket-booking/payment/manual', 'Gateway\PaymentController@manualDepositUpdate')->name('deposit.manual.update');
        });
    });
});

Route::get('/contact', 'SiteController@contact')->name('contact');
Route::get('/tickets', 'SiteController@ticket')->name('ticket');
Route::middleware(['auth', 'verified'])->get('/ticket/{id}/{slug}', 'SiteController@showSeat')->name('ticket.seats');

Route::get('/change/{lang?}', 'SiteController@changeLanguage')->name('lang');

Route::middleware('auth')->group(
    function () {
        Route::get('/ticket/get-price', 'SiteController@getTicketPrice')->name('ticket.get-price');
        Route::get('/ticket/verify-date', 'SiteController@VerifyDate')->name('ticket.verify-date-nb-place-dispo');
        Route::get('/ticket/ajxVerify', 'SiteController@ajaxVerifyBooket')->name('ticket.verify');
        Route::post('/notify', 'SiteController@notifyBootTicket')->name('ticket.notify');
        Route::get('/ticket/book/controller/{id}/{type}', 'SiteController@controllerBook')->name('ticket.controller');
        Route::post('/ticket/book/{id}', 'SiteController@bookTicket')->name('ticket.book');
        Route::post('/contact', 'SiteController@contactSubmit');
    }
);

Route::get('/payment/success', function(){ return view('templates.basic.payment_status.success'); })->name('page.success');
Route::get('/payment/error', function(){ return view('templates.basic.payment_status.error'); })->name('page.error');

Route::get('/ticket/book/wave/{id}', [GatewayController::class, 'wavePayment'])->name('ticket.book.wave');
Route::get('/ticket/book/wave/verify/{code}', [GatewayController::class, 'verification'])->name('ticket.book.wave.verify');
Route::post('/paieNow', [GatewayController::class, 'validationPaiement'])->name('ticket.book.paie');

Route::get('/cookie/accept', 'SiteController@cookieAccept')->name('cookie.accept');
Route::get('/blog', 'SiteController@blog')->name('blog');
Route::get('blog/{id}/{slug}', 'SiteController@blogDetails')->name('blog.details');
Route::get('policy/{id}/{slug}', 'SiteController@policyDetails')->name('policy.details');
Route::get('cookie/details', 'SiteController@cookieDetails')->name('cookie.details');

Route::get('placeholder-image/{size}', 'SiteController@placeholderImage')->name('placeholder.image');

Route::get('ticket/search', 'SiteController@tripSearch')->name('search');


Route::get('/{slug}', 'SiteController@pages')->name('pages');
Route::get('/', 'SiteController@index')->name('home');
