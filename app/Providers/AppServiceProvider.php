<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadGeneralSettings();
    }

    /**
     * Copy the "general-setting" row into config('customConfig.site.*').
     */
    private function loadGeneralSettings(): void
    {
        if ($this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            return;
        }

        try {
            if (! Schema::hasTable('settings') || ! Schema::hasColumn('settings', 'slug')) {
                return;
            }

            $value = Setting::where('slug', 'general-setting')->value('value');
        } catch (Throwable) {
            return;
        }

        foreach (['name', 'logo', 'email', 'contact', 'address'] as $key) {
            if (isset($value['site-'.$key])) {
                config(['customConfig.site.'.$key => $value['site-'.$key]]);
            }
        }
    }
}
