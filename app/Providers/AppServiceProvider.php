<?php

namespace App\Providers;

use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\ServiceProvider;
use Webkul\Admin\Mail\Admin\LoginAlertNotification;
use Webkul\User\Repositories\AdminRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $allowedIPs = array_map('trim', explode(',', config('app.debug_allowed_ips', '')));

        $allowedIPs = array_filter($allowedIPs);

        if (empty($allowedIPs)) {
            return;
        }

        if (in_array(Request::ip(), $allowedIPs)) {
            Debugbar::enable();
        } else {
            Debugbar::disable();
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ParallelTesting::setUpTestDatabase(function (string $database, int $token) {
            Artisan::call('db:seed');
        });

        Event::listen(Login::class, function (Login $event) {
            Log::info('Login event fired for guard: '.$event->guard);

            if ($event->guard !== 'admin') {
                return;
            }

            $actor = $event->user;

            $admins = app(AdminRepository::class)->findWhere(['status' => 1]);

            Log::info('Admin login alert: sending to '.$admins->count().' admin(s)');

            $ipAddress = Request::ip();

            $loggedInAt = now()->format('Y-m-d H:i:s');

            foreach ($admins as $admin) {
                try {
                    Mail::to($admin->email)->send(
                        new LoginAlertNotification($admin, $actor, $ipAddress, $loggedInAt)
                    );
                } catch (\Throwable $e) {
                    /**
                     * A failed login alert email must never block the admin
                     * from actually logging in.
                     */
                    Log::error('Failed to send admin login alert email: '.$e->getMessage());
                }
            }
        });
    }
}
