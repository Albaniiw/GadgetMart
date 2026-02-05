<?php
namespace App\Providers;

use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use App\Models\CustomerAddress;
use App\Models\Complaint;

use App\Policies\StorePolicy;
use App\Policies\ProductPolicy;
use App\Policies\OrderPolicy;
use App\Policies\CustomerAddressPolicy;
use App\Policies\ComplaintPolicy;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{

    protected $policies = [
        Store::class => StorePolicy::class,
        Product::class => ProductPolicy::class,
        Order::class => OrderPolicy::class,
        CustomerAddress::class => CustomerAddressPolicy::class,
        Complaint::class => ComplaintPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
