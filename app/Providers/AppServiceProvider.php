<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Database\Eloquent\Model;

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
         Model::preventLazyLoading(!app()->isProduction());
        JsonResource::withoutWrapping();
        Schema::defaultStringLength(191);
        $this->registerMacros();
    }

    private function registerMacros(): void
    {
        // Success response macro
        response()->macro('success', function ($data = null, ?string $message = null, int $status = 200) {
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => $message,
            ], $status);
        });

        // Error response macro
        response()->macro('error', function (string $message, $errors = null, int $status = 400) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors,
            ], $status);
        });
    }
}
