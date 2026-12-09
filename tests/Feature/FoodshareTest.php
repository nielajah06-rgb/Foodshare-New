<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use App\Services\MapsUrlParser;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoodshareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-09 12:00:00', 'Asia/Jakarta'));
        $this->seed(DatabaseSeeder::class);
    }

    public function test_catalog_and_restaurant_detail_render_with_maps_and_reviews(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ORU Indonesia')
            ->assertSee('Peta Lokasi Restoran Mitra');

        $resto = Restaurant::first();
        $this->get(route('resto.show', $resto->slug))
            ->assertOk()
            ->assertSee($resto->nama)
            ->assertSee('Buka Rute di Google Maps')
            ->assertSee('Rating &amp; Ulasan', false);
    }

    public function test_two_restaurants_in_one_cart_split_into_one_qr_code_per_restaurant(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $restos = Restaurant::with('menuItems')->take(2)->get();
        $menu1 = $restos[0]->menuItems->first();
        $menu2 = $restos[1]->menuItems->first();

        $this->actingAs($buyer)
            ->postJson(route('cart.add'), ['menu_item_id' => $menu1->id, 'quantity' => 1])
            ->assertOk()
            ->assertJson(['ok' => true, 'cart_count' => 1]);

        $this->actingAs($buyer)
            ->postJson(route('cart.add'), ['menu_item_id' => $menu2->id, 'quantity' => 2])
            ->assertOk()
            ->assertJson(['ok' => true, 'cart_count' => 3]);

        $this->actingAs($buyer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Otomatis Dipisah 1 per 1 QR Code');

        $response = $this->actingAs($buyer)->post(route('checkout.store'), [
            'mode' => 'cart',
            'payment_methods' => [
                $restos[0]->id => 'QRIS',
                $restos[1]->id => 'Cash',
            ],
        ]);

        $response->assertRedirect();
        $redirectUrl = $response->headers->get('Location');
        $groupId = basename($redirectUrl);

        $createdOrders = Order::where('checkout_group_id', $groupId)->get();
        $this->assertCount(2, $createdOrders);
        $this->assertNotEquals($createdOrders[0]->voucher_code, $createdOrders[1]->voucher_code);
        $this->assertNotEquals($createdOrders[0]->restaurant_id, $createdOrders[1]->restaurant_id);

        foreach ($createdOrders as $order) {
            $this->assertSame('pending', $order->payment->status);
            $this->assertNull($order->payment->paid_at);
        }

        // Each order displays its own inline SVG QR code on the success page
        $successPage = $this->actingAs($buyer)->get($redirectUrl)->assertOk();
        $successPage->assertSee($createdOrders[0]->voucher_code)
            ->assertSee($createdOrders[1]->voucher_code)
            ->assertSee('<svg', false);

        // QR SVG endpoint works per order
        $this->actingAs($buyer)
            ->get(route('orders.qr', $createdOrders[0]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');
    }

    public function test_restaurant_can_only_verify_its_own_voucher_and_consumer_can_review_afterwards(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $owner1 = User::where('username', 'resto1')->firstOrFail();
        $owner2 = User::where('username', 'resto2')->firstOrFail();

        $resto1 = $owner1->restaurant;
        $resto2 = $owner2->restaurant;

        $order1 = Order::where('restaurant_id', $resto1->id)->where('status', 'Aktif (Siap Diambil)')->firstOrFail();
        $order2 = Order::where('restaurant_id', $resto2->id)->where('status', 'Aktif (Siap Diambil)')->firstOrFail();

        // Consumer cannot review before voucher is verified
        $this->actingAs($buyer)
            ->post(route('orders.review', $order1), ['rating' => 5, 'teks' => 'Mantap sekali'])
            ->assertSessionHas('error');

        // Resto 1 cannot verify Resto 2's voucher
        $this->actingAs($owner1)
            ->post(route('mitra.verify'), ['voucher_code' => $order2->voucher_code])
            ->assertSessionHas('voucher_error');
        $this->assertEquals('Aktif (Siap Diambil)', $order2->fresh()->status);

        // Resto 1 verifies Resto 1's voucher
        $this->actingAs($owner1)
            ->post(route('mitra.verify'), ['voucher_code' => $order1->voucher_code])
            ->assertSessionHas('voucher_verified_id', $order1->id);
        $this->assertEquals('Selesai', $order1->fresh()->status);

        // Consumer now submits 5-star review
        $this->actingAs($buyer)
            ->post(route('orders.review', $order1), ['rating' => 5, 'teks' => 'Roti hangat dan hemat banget!'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order1->id,
            'restaurant_id' => $resto1->id,
            'rating' => 5,
            'teks' => 'Roti hangat dan hemat banget!',
        ]);

        // Duplicate review for the same order is blocked
        $this->actingAs($buyer)
            ->post(route('orders.review', $order1), ['rating' => 1, 'teks' => 'Spam'])
            ->assertSessionHas('error');
    }

    public function test_maps_url_parser_and_mitra_profile_coordinates_update(): void
    {
        $coords1 = MapsUrlParser::extractCoordinates('https://www.google.com/maps/place/Test/@-6.257560,106.616374,17z');
        $this->assertEquals([-6.25756, 106.616374], $coords1);

        $coords2 = MapsUrlParser::extractCoordinates('<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966!2d106.6285!3d-6.2408!2m3!1f0!2f0!3f0"></iframe>');
        $this->assertEquals([-6.2408, 106.6285], $coords2);

        $owner1 = User::where('username', 'resto1')->firstOrFail();
        $this->actingAs($owner1)->put(route('mitra.profile.update'), [
            'nama' => 'ORU Indonesia Updated',
            'lokasi' => 'Gading Serpong Baru',
            'kategori' => 'Roti & Kue',
            'jam_tutup' => '22:00',
            'latitude' => -6.251234,
            'longitude' => 106.621234,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('restaurants', [
            'id' => $owner1->restaurant->id,
            'nama' => 'ORU Indonesia Updated',
            'latitude' => -6.251234,
            'longitude' => 106.621234,
        ]);
    }

    public function test_admin_can_login_blacklist_restaurant_and_delete_review(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $resto = Restaurant::firstOrFail();
        $review = Review::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel Pengawas Admin');

        $this->actingAs($admin)
            ->post(route('admin.restaurants.blacklist', $resto))
            ->assertRedirect();
        $this->assertTrue($resto->fresh()->is_blacklisted);

        $this->actingAs($admin)
            ->delete(route('admin.reviews.delete', $review))
            ->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_order_history_mitra_dashboard_admin_tabs_and_register_resto_render_cleanly(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $owner1 = User::where('username', 'resto1')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($buyer)->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Riwayat')
            ->assertSee('FS-441092')
            ->assertSee('FS-772315');

        $this->actingAs($owner1)->get(route('mitra.dashboard'))
            ->assertOk()
            ->assertSee('Verifikasi Voucher Pembeli')
            ->assertSee('Daftar Makanan Sisa');

        foreach (['ringkasan', 'pengguna', 'restoran', 'transaksi', 'cs'] as $tab) {
            $this->actingAs($admin)->get(route('admin.dashboard', ['tab' => $tab]))->assertOk();
        }

        $this->post(route('cs.store'), ['pesan' => 'Test laporan CS dari pengguna.'])
            ->assertRedirect();
        $this->assertDatabaseHas('cs_reports', ['pesan' => 'Test laporan CS dari pengguna.']);
    }

    public function test_guest_checkout_redirects_to_login_and_authenticated_buy_now_works(): void
    {
        $menu = MenuItem::where('stok', '>', 0)->firstOrFail();

        // Guest attempting direct checkout should redirect cleanly (never 500 RouteNotFound)
        $this->post(route('checkout.store'), [
            'mode' => 'buy_now',
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('open_modal', 'login');

        // Guest visiting /admin redirects to /admin/login
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        // Authenticated consumer direct buy_now creates 1 order + QR
        $buyer = User::where('username', 'niel')->firstOrFail();
        $res = $this->actingAs($buyer)->post(route('checkout.store'), [
            'mode' => 'buy_now',
            'menu_item_id' => $menu->id,
            'quantity' => 1,
            'payment_method' => 'QRIS',
        ]);
        $res->assertRedirect();
        $this->actingAs($buyer)->get($res->headers->get('Location'))->assertOk()->assertSee('<svg', false);
    }

    public function test_restaurant_closes_exactly_at_closing_time_in_wib(): void
    {
        $restaurant = Restaurant::firstOrFail();
        $restaurant->update(['jam_tutup' => '21:30']);
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-09 14:29:59', 'UTC'));
        $this->assertFalse($restaurant->is_closed);

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-09 14:30:00', 'UTC'));
        $this->assertTrue($restaurant->is_closed);
        $this->get(route('resto.show', $restaurant->slug))
            ->assertOk()
            ->assertSee('Restoran Tutup')
            ->assertSee('21:30 WIB');
    }

    public function test_closed_restaurant_rejects_cart_add_and_direct_purchase_without_changing_stock(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $menu = MenuItem::firstOrFail();
        $menu->restaurant->update(['jam_tutup' => '21:30']);
        $initialStock = $menu->stok;
        $initialOrderCount = Order::count();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-09 21:30:00', 'Asia/Jakarta'));

        $this->actingAs($buyer)->postJson(route('cart.add'), [
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ])->assertUnprocessable()->assertJson(['ok' => false, 'cart_count' => 0]);

        foreach (['QRIS', 'Cash'] as $method) {
            $this->post(route('checkout.store'), [
                'mode' => 'buy_now',
                'menu_item_id' => $menu->id,
                'quantity' => 1,
                'payment_method' => $method,
            ])->assertRedirect()->assertSessionHas('error', fn (string $message): bool => str_contains($message, 'sudah tutup'));
        }

        $this->assertSame($initialStock, $menu->fresh()->stok);
        $this->assertSame($initialOrderCount, Order::count());
    }

    public function test_existing_cart_cannot_checkout_after_restaurant_closes(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $menus = Restaurant::with('menuItems')->take(2)->get()->map(fn (Restaurant $restaurant) => $restaurant->menuItems->first());
        $menus[0]->restaurant->update(['jam_tutup' => '22:00']);
        $menus[1]->restaurant->update(['jam_tutup' => '21:30']);
        $stockBefore = $menus->mapWithKeys(fn (MenuItem $menu): array => [$menu->id => $menu->stok]);
        $initialOrderCount = Order::count();

        foreach ($menus as $menu) {
            $this->actingAs($buyer)->postJson(route('cart.add'), [
                'menu_item_id' => $menu->id,
                'quantity' => 1,
            ])->assertOk();
        }

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-09 21:30:00', 'Asia/Jakarta'));
        $this->get(route('cart.index'))->assertOk()->assertSee('Restoran sudah tutup');

        foreach (['cart', 'single_resto'] as $mode) {
            $this->post(route('checkout.store'), [
                'mode' => $mode,
                'restaurant_id' => $menus[1]->restaurant_id,
            ])->assertRedirect()->assertSessionHas('error', fn (string $message): bool => str_contains($message, 'sudah tutup'));
        }

        foreach ($menus as $menu) {
            $this->assertSame($stockBefore[$menu->id], $menu->fresh()->stok);
        }
        $this->assertSame($initialOrderCount, Order::count());
    }

    public function test_local_testing_restaurant_stays_open_across_midnight_until_three_am(): void
    {
        $this->seed(\Database\Seeders\LocalTestingRestaurantSeeder::class);
        $restaurant = Restaurant::where('slug', 'kedai-testing-malam')->firstOrFail();

        foreach (['2026-12-09 23:00:00', '2026-12-10 00:00:00', '2026-12-10 02:59:59'] as $time) {
            $this->travelTo(\Illuminate\Support\Carbon::parse($time, 'Asia/Jakarta'));
            $this->assertFalse($restaurant->is_closed);
        }

        $buyer = User::where('username', 'niel')->firstOrFail();
        $menu = $restaurant->menuItems()->firstOrFail();
        $this->actingAs($buyer)->post(route('checkout.store'), [
            'mode' => 'buy_now',
            'menu_item_id' => $menu->id,
            'quantity' => 1,
            'payment_method' => 'Cash',
        ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('error');

        foreach (['2026-12-10 03:00:00', '2026-12-10 06:59:59'] as $time) {
            $this->travelTo(\Illuminate\Support\Carbon::parse($time, 'Asia/Jakarta'));
            $this->assertTrue($restaurant->is_closed);
        }

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-10 07:00:00', 'Asia/Jakarta'));
        $this->assertFalse($restaurant->is_closed);
        $this->seed(\Database\Seeders\LocalTestingRestaurantSeeder::class);
        $this->assertSame(49, $menu->fresh()->stok);
        $this->assertSame(2, $restaurant->menuItems()->count());
    }

    public function test_restaurant_stays_closed_after_midnight_until_seven_am(): void
    {
        $restaurant = Restaurant::firstOrFail();
        $restaurant->update(['jam_buka' => null, 'jam_tutup' => '21:30']);
        $buyer = User::where('username', 'niel')->firstOrFail();
        $menu = $restaurant->menuItems()->firstOrFail();
        $initialStock = $menu->stok;
        $orderCount = Order::count();

        foreach (['00:30:00', '06:59:59'] as $time) {
            $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-10 '.$time, 'Asia/Jakarta'));
            $this->assertTrue($restaurant->is_closed);
            $this->actingAs($buyer)->post(route('checkout.store'), [
                'mode' => 'buy_now',
                'menu_item_id' => $menu->id,
                'quantity' => 1,
                'payment_method' => 'Cash',
            ])->assertSessionHas('error');
        }

        $this->assertSame($initialStock, $menu->fresh()->stok);
        $this->assertSame($orderCount, Order::count());
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-10 07:00:00', 'Asia/Jakarta'));
        $this->assertFalse($restaurant->is_closed);
        $this->assertSame('07:00', (new Restaurant)->jam_buka);
    }

    public function test_mitra_menu_crud_and_registration_flow(): void
    {
        $owner = User::where('username', 'resto1')->firstOrFail();

        $this->actingAs($owner)->post(route('mitra.menu.store'), [
            'nama' => 'Paket Kue Malam',
            'harga_asli' => 50000,
            'harga_diskon' => 25000,
            'stok' => 4,
            'kelayakan' => 'Masih fresh',
        ])->assertRedirect();

        $created = MenuItem::where('nama', 'Paket Kue Malam')->firstOrFail();

        $this->actingAs($owner)->put(route('mitra.menu.update', $created), [
            'nama' => 'Paket Kue Malam Spesial',
            'harga_asli' => 50000,
            'harga_diskon' => 20000,
            'stok' => 3,
            'kelayakan' => 'Masih fresh',
        ])->assertRedirect();
        $this->assertEquals(20000, $created->fresh()->harga_diskon);

        $this->actingAs($owner)->delete(route('mitra.menu.destroy', $created))->assertRedirect();
        $this->assertDatabaseMissing('menu_items', ['id' => $created->id]);

        $this->post(route('register.post'), [
            'name' => 'Pemilik Baru',
            'username' => 'restobaru99',
            'password' => 'rahasia123',
            'role' => 'Restoran',
            'resto_nama' => 'Kedai Baru',
            'resto_lokasi' => 'BSD City',
            'resto_kategori' => 'Makanan Berat',
            'resto_jam_tutup' => '21:00',
            'resto_latitude' => -6.295,
            'resto_longitude' => 106.641,
        ])->assertRedirect(route('mitra.dashboard'));

        $this->assertDatabaseHas('restaurants', [
            'nama' => 'Kedai Baru',
            'latitude' => -6.295,
            'longitude' => 106.641,
        ]);
    }

    public function test_buy_now_supports_both_payment_methods_and_only_marks_paid_after_restaurant_verification(): void
    {
        $buyer = User::where('username', 'niel')->firstOrFail();
        $owner = User::where('username', 'resto1')->firstOrFail();
        $menu = $owner->restaurant->menuItems()->where('stok', '>=', 2)->firstOrFail();
        $initialStock = $menu->stok;

        $this->get(route('resto.show', $owner->restaurant->slug))
            ->assertOk()
            ->assertSee('name="payment_method"', false)
            ->assertSee('value="QRIS"', false)
            ->assertSee('value="Cash"', false);

        foreach (['QRIS', 'Cash'] as $index => $method) {
            $response = $this->actingAs($buyer)->post(route('checkout.store'), [
                'mode' => 'buy_now',
                'menu_item_id' => $menu->id,
                'quantity' => 2,
                'payment_method' => $method,
            ])->assertRedirect()->assertSessionHasNoErrors();

            $order = Order::where('checkout_group_id', basename($response->headers->get('Location')))->firstOrFail();
            $this->assertSame($method, $order->payment_method);
            $this->assertSame($initialStock - (($index + 1) * 2), $menu->fresh()->stok);
            $this->assertSame(($menu->harga_diskon * 2) + Order::calculateBiayaTambahan($menu->harga_diskon * 2), $order->total_amount);
            $this->assertDatabaseHas('payments', [
                'order_id' => $order->id,
                'method' => $method,
                'status' => 'pending',
                'paid_at' => null,
                'amount' => $order->total_amount,
            ]);

            $page = $this->get($response->headers->get('Location'))->assertOk()->assertDontSee('Lunas');
            $otherOwner = User::where('username', 'resto2')->firstOrFail();

            if ($method === 'Cash') {
                $page->assertSee('Menunggu Konfirmasi Cash')->assertSee($order->voucher_code)->assertSee('<svg', false)->assertSee('Bayar Cash terlebih dahulu');
                $this->get(route('orders.qr', $order))->assertOk();
                $this->get(route('orders.index'))->assertOk()->assertSee($order->voucher_code)->assertSee('Bayar Cash saat pengambilan');

                $this->actingAs($otherOwner)->post(route('mitra.orders.confirm-cash', $order))->assertForbidden();
                $this->actingAs($owner)->post(route('mitra.verify'), [
                    'voucher_code' => $order->voucher_code,
                ])->assertSessionHas('voucher_error');
                $this->assertSame('pending', $order->payment->fresh()->status);
                $this->assertFalse($order->fresh()->isCompleted());

                $this->post(route('mitra.orders.confirm-cash', $order))->assertRedirect()->assertSessionHas('success');
                $this->assertSame('paid', $order->payment->fresh()->status);
                $this->assertFalse($order->fresh()->isCompleted());
                $this->actingAs($buyer)->get($response->headers->get('Location'))->assertOk()->assertSee($order->voucher_code)->assertSee('<svg', false);
                $this->get(route('orders.qr', $order))->assertOk();
            } else {
                $page->assertSee('Menunggu Verifikasi')->assertSee('Simulasi QRIS')->assertSee($order->voucher_code)->assertSee('<svg', false);
                $this->get(route('orders.qr', $order))->assertOk();
                $this->actingAs($owner)->post(route('mitra.orders.confirm-cash', $order))->assertUnprocessable();
            }

            $this->actingAs($owner)->post(route('mitra.verify'), [
                'voucher_code' => $order->voucher_code,
            ])->assertSessionHas('voucher_verified_id', $order->id);

            $this->assertSame('paid', $order->payment->fresh()->status);
            $this->assertNotNull($order->payment->fresh()->paid_at);
            $this->assertSame('Selesai', $order->fresh()->status);
        }
    }
}
