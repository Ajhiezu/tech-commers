<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Stores\StoreResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Withdrawal;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getHeading(): string
    {
        return '';
    }

    protected function getViewData(): array
    {
        return [
            'stats' => [
                ['label' => 'Total pengguna', 'value' => User::count(), 'description' => 'Pengguna terdaftar', 'icon' => 'heroicon-o-users', 'color' => 'yellow', 'url' => UserResource::getUrl()],
                ['label' => 'Toko aktif', 'value' => Store::active()->count(), 'description' => 'Toko siap berjualan', 'icon' => 'heroicon-o-building-storefront', 'color' => 'green', 'url' => StoreResource::getUrl()],
                ['label' => 'Produk aktif', 'value' => Product::active()->count(), 'description' => 'Produk dalam katalog', 'icon' => 'heroicon-o-shopping-bag', 'color' => 'pink', 'url' => ProductResource::getUrl()],
                ['label' => 'Total pesanan', 'value' => Order::count(), 'description' => 'Pesanan di marketplace', 'icon' => 'heroicon-o-cube', 'color' => 'blue', 'url' => OrderResource::getUrl()],
            ],
            'recentOrders' => Order::with('buyer')->latest()->limit(5)->get(),
            'pendingStores' => Store::pending()->count(),
            'pendingWithdrawals' => Withdrawal::pending()->count(),
        ];
    }
}
