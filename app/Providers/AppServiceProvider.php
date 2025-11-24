<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\Frontend;
use App\Models\GeneralSetting;
use App\Models\Language;
use App\Models\Page;
use App\Models\PersonalNotification;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\BookedTicket;
use App\Models\Compagnie;
use App\Models\CompagnieNotification;
use App\Models\Deposit;
use App\Models\Passenger;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // $this->app['request']->server->set('HTTPS', true);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        $activeTemplate = activeTemplate();
        $general = GeneralSetting::first();
        $viewShare['general'] = $general;
        $viewShare['activeTemplate'] = $activeTemplate;
        $viewShare['activeTemplateTrue'] = activeTemplate(true);
        $viewShare['language'] = Language::all();
        $viewShare['pages'] = Page::where('tempname',$activeTemplate)->where('is_default',0)->get();
        view()->share($viewShare);

        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'banned_users_count'           => User::banned()->count(),
                'email_unverified_users_count' => User::emailUnverified()->count(),
                'sms_unverified_users_count'   => User::smsUnverified()->count(),
                'pending_ticket_count'         => SupportTicket::whereIN('status', [0,2])->count(),
                'pending_vehicle_ticket'       => Passenger::where('status',  2)->count(),
                'pending_payment_count'       => Deposit::where('status', 2)->count(),
                'banned_compagnies_count'           => Compagnie::banned()->count(),
            ]);
        });

        view()->composer('compagnie.partials.sidenav', function ($view) {
            $view->with([
                'pending_payment_count'       => Deposit::where('status', 2)->count(),
                'pending_vehicle_ticket'       => Passenger::where('status',  2)->count(),
            ]);
        });

        view()->composer('personal.partials.sidenav', function ($view) {
            $view->with([
                'compagnie'=>Compagnie::find(Auth::guard('personal')->user()->compagnie_id),
            ]);
        });

        view()->composer('admin.partials.topnav', function ($view) {
            $view->with([
                'adminNotifications'=>AdminNotification::where('read_status',0)->with('user')->orderBy('id','desc')->get(),
            ]);
        });

        view()->composer('compagnie.partials.topnav', function ($view) {
            $view->with([
                'compagnieNotifications'=>CompagnieNotification::where('read_status',0)->with('user')->orderBy('id','desc')->get(),
            ]);
        });

        view()->composer('templates.basic.partials.user_header', function ($view) {
            $view->with([
                'userNotifications' => UserNotification::where('read_status', 0)->where('user_id', auth()->id())->orderBy('id', 'desc')->get(),
            ]);
        });

        view()->composer('personal.partials.topnav', function ($view) {
            $view->with([
                'personalNotifications'=>PersonalNotification::where('read_status',0)->with('user')->orderBy('id','desc')->get(),
            ]);
        });

        view()->composer('partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        if($general->force_ssl){
            \URL::forceScheme('https');
        }


        Paginator::useBootstrap();

    }
}
