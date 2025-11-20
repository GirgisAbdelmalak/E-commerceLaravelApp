<?php

namespace App\Providers;

use App\Models\Product;
use App\Policies\ProductPolicy;
use App\Models\Category;
use App\Policies\CategoryPolicy;
use App\Models\Size;
use App\Policies\SizePolicy;
use App\Models\Color;
use App\Policies\ColorPolicy;
use App\Models\Review;
use App\Policies\ReviewPolicy;
use App\Models\Cart;
use App\Policies\CartPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Product::class => ProductPolicy::class,
        Category::class => CategoryPolicy::class,
        Color::class => ColorPolicy::class,
        Size::class =>SizePolicy::class,
        Review::class =>ReviewPolicy::class,
        Cart::class =>CartPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
