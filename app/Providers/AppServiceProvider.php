<?php

namespace App\Providers;

use App\Models\Semester;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider {
    public function register(): void {}

    public function boot(): void {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $activeSemester = null;
            try {
                if (Schema::hasTable('semesters')) {
                    $activeSemester = Semester::active();
                }
            } catch (\Throwable $e) {
                $activeSemester = null;
            }
            $view->with('activeSemester', $activeSemester);
        });
    }
}
