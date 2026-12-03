<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Contact;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (Schema::hasTable('brands')) {
            $all_brands = Brand::all();
            view()->share([
                'all_brands' => $all_brands,
            ]);
        }
        if (Schema::hasTable('contacts')) {

            view()->composer('layouts.layout-admin-dashboard.messages', function ($view) {

                $messages = Contact::where('is_read', false)
                    ->latest()
                    ->take(5)
                    ->get();

                $view->with('messages', $messages);
            });
        }
       
        view()->composer('layouts.layout-admin-dashboard.navbar',function($view){
              $admin = auth('admin')->user();
            $notifications=$admin ? $admin->unreadNotifications()
            ->where('type','!=',\App\Notifications\NewContactMessageNotification::class)
            ->latest()
            ->take(5)
            ->get() 
            
            : collect();

            $unreadNotificationsCount=$admin->unreadNotifications()
        ->where('type','!=',\App\Notifications\NewContactMessageNotification::class)
        ->count();

            $view->with(['notifications'=>$notifications,
            'unreadNotificationsCount'=>$unreadNotificationsCount,
            
            
            ]);
        });
    }
}
