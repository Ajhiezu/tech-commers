<x-filament-panels::page>
    <div class="admin-dashboard">
        <section class="admin-hero" aria-labelledby="dashboard-title">
            <div class="admin-hero-copy">
                <span class="admin-kicker">PUSAT KENDALI MARKETPLACE</span>
                <h1 id="dashboard-title">TOKO RAMAI.<br>SEMUA <span>TERKENDALI.</span></h1>
                <p>Halo, {{ auth()->user()->name }}! Pantau aktivitas dan kelola TechCommers dari satu tempat.</p>
                <div class="admin-hero-actions">
                    <a class="admin-button admin-button-dark" href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl() }}">Kelola pesanan <x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
                    <a class="admin-button admin-button-white" href="{{ route('home') }}">Lihat beranda <x-filament::icon icon="heroicon-o-arrow-right" /></a>
                </div>
            </div>
            <div class="admin-hero-art" aria-hidden="true">
                <span class="admin-art-caption">YOUR MARKETPLACE. YOUR CONTROL.</span>
                <div class="admin-art-card admin-art-card-back"><x-filament::icon icon="heroicon-o-shopping-bag" /></div>
                <div class="admin-art-card admin-art-card-front"><x-filament::icon icon="heroicon-o-bolt" /><strong>MAKE<br>IT HAPPEN.</strong></div>
                <span class="admin-art-sticker">LET'S GROW ↗</span>
            </div>
        </section>

        <section aria-labelledby="overview-title">
            <div class="admin-section-heading">
                <div><span class="admin-eyebrow">THE BIG PICTURE</span><h2 id="overview-title">Marketplace dalam angka</h2></div>
                <span class="admin-date">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
            <div class="admin-stats-grid">
                @foreach ($stats as $stat)
                    <a class="admin-stat admin-stat-{{ $stat['color'] }}" href="{{ $stat['url'] }}">
                        <div class="admin-stat-top"><span class="admin-stat-icon"><x-filament::icon :icon="$stat['icon']" /></span><x-filament::icon class="admin-stat-arrow" icon="heroicon-o-arrow-up-right" /></div>
                        <span class="admin-stat-label">{{ $stat['label'] }}</span>
                        <strong class="admin-stat-value">{{ number_format($stat['value'], 0, ',', '.') }}</strong>
                        <span class="admin-stat-description">{{ $stat['description'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="admin-shortcuts" aria-label="Akses cepat">
            <span class="admin-shortcuts-label"><x-filament::icon icon="heroicon-o-bolt" /> AKSES CEPAT</span>
            <a href="{{ \App\Filament\Resources\Products\ProductResource::getUrl() }}">Kelola produk <x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
            <a href="{{ \App\Filament\Resources\Categories\CategoryResource::getUrl() }}">Kategori <x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
            <a href="{{ \App\Filament\Resources\Vouchers\VoucherResource::getUrl() }}">Voucher promo <x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
        </section>

        <div class="admin-bottom-grid">
            <section class="admin-orders" aria-labelledby="recent-orders-title">
                <div class="admin-panel-heading"><h2 id="recent-orders-title">Pesanan terbaru</h2><a href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl() }}">Lihat semua <x-filament::icon icon="heroicon-o-arrow-right" /></a></div>
                <div class="admin-table-scroll">
                    <table class="admin-order-table">
                        <thead><tr><th>Pesanan / pembeli</th><th>Total</th><th>Status</th><th><span class="admin-sr-only">Detail</span></th></tr></thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong><span>{{ $order->buyer?->name ?? 'Pembeli tidak tersedia' }} · {{ $order->created_at->format('d M, H:i') }}</span></td>
                                    <td class="admin-order-total">{{ $order->formatted_total }}</td>
                                    <td><span class="admin-order-status admin-status-{{ $order->status->value }}">{{ $order->status_label }}</span></td>
                                    <td><a class="admin-order-link" href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('edit', ['record' => $order]) }}" aria-label="Lihat pesanan {{ $order->order_number }}"><x-filament::icon icon="heroicon-o-arrow-up-right" /></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><div class="admin-empty"><x-filament::icon icon="heroicon-o-shopping-bag" /><strong>Pesanan pertama segera hadir.</strong><p>Pesanan baru akan muncul di sini saat pembeli mulai berbelanja.</p><a href="{{ route('products.index') }}">Lihat katalog produk →</a></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-attention" aria-labelledby="attention-title">
                <span class="admin-kicker">NEXT ON YOUR LIST</span>
                <h2 id="attention-title">Siap untuk<br>ditindaklanjuti.</h2>
                <p>Jaga operasional marketplace tetap lancar.</p>
                <a href="{{ \App\Filament\Resources\Stores\StoreResource::getUrl() }}"><span><strong>{{ $pendingStores }}</strong> Toko menunggu persetujuan</span><x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
                <a href="{{ \App\Filament\Resources\Withdrawals\WithdrawalResource::getUrl() }}"><span><strong>{{ $pendingWithdrawals }}</strong> Pengajuan penarikan dana</span><x-filament::icon icon="heroicon-o-arrow-up-right" /></a>
                <span class="admin-attention-footer">SMALL ACTIONS. BIG IMPACT.</span>
            </section>
        </div>
        <footer class="admin-dashboard-footer"><span>TECHCOMMERS / ADMIN SPACE</span><span>Kelola lebih mudah. Tumbuh lebih jauh.</span></footer>
    </div>
</x-filament-panels::page>
