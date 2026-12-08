<?php

use App\Models\Article;
use App\Models\Booking;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('database seeder provisions demo accounts and image paths accurately', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@demo.test')->firstOrFail();
    $staff = User::where('email', 'staff@demo.test')->firstOrFail();
    $user = User::where('email', 'user@demo.test')->firstOrFail();

    expect($admin->role)->toBe('admin')
        ->and(Hash::check('Admin#2026', $admin->password))->toBeTrue()
        ->and($staff->role)->toBe('staff')
        ->and(Hash::check('Staff#2026', $staff->password))->toBeTrue()
        ->and($user->role)->toBe('user')
        ->and(Hash::check('User#2026', $user->password))->toBeTrue();

    $tenda = Item::where('nama', 'Tenda Dome Gunung 4P Double Layer')->firstOrFail();
    $carrier = Item::where('nama', 'Carrier Gunung 60L + Raincover')->firstOrFail();
    $paket = Item::where('nama', 'Paket Camping Hemat (Tenda + Matras + Sleeping Bag)')->firstOrFail();
    $glamping = Item::where('nama', 'Glamping Cabin Pine View')->firstOrFail();
    $artikelChecklist = Article::where('judul', 'Checklist Alat Camping Wajib Sebelum Mendaki')->firstOrFail();

    expect($tenda->gambar)->toBe('images/tenda-camping-4p.jpg')
        ->and($carrier->gambar)->toBe('images/carrier-60l.jpg')
        ->and($paket->gambar)->toBe('images/paket-camping-hemat.jpg')
        ->and($artikelChecklist->gambar)->toBe('images/checklist-mendaki.jpg')
        ->and($tenda->gambar_url)->toEndWith('/images/tenda-camping-4p.jpg')
        ->and($glamping->gambar_url)->toEndWith('/images/maktrip-logo.png')
        ->and($artikelChecklist->gambar_url)->toEndWith('/images/checklist-mendaki.jpg');

    $storageItem = new Item(['gambar' => 'items/sample.jpg']);
    expect($storageItem->gambar_url)->toEndWith('/storage/items/sample.jpg');
});

test('home page renders hero image, free openstreetmap iframe, and booking entry points', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('images/puncak-prau.jpg', false)
        ->assertSee('openstreetmap.org/export/embed.html', false)
        ->assertSee('/booking/cart/add', false)
        ->assertDontSee('Google Maps Embed')
        ->assertDontSee('Mulai Reservasi (Segera Hadir)');

    $this->get('/catalog')
        ->assertStatus(200)
        ->assertSee('/booking/cart/add', false)
        ->assertDontSee('Pesan (Segera Hadir)');
});

test('full booking flow validates stock availability, persists booking, clears cart, and renders qr pass', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::where('email', 'user@demo.test')->firstOrFail();
    $tenda = Item::where('nama', 'Tenda Dome Gunung 4P Double Layer')->firstOrFail();
    $glamping = Item::where('nama', 'Glamping Cabin Pine View')->firstOrFail();

    $this->actingAs($user)
        ->get(route('booking.pesan', $tenda))
        ->assertRedirect(route('booking.index'));

    $this->actingAs($user)
        ->post(route('booking.cart.add'), ['item_id' => $glamping->id, 'jumlah_unit' => 1])
        ->assertRedirect(route('booking.index'));

    $this->actingAs($user)
        ->patch(route('booking.cart.update', $tenda->id), ['jumlah_unit' => 3])
        ->assertRedirect(route('booking.index'));

    $mulai = now()->addDays(4)->toDateString();
    $selesai = now()->addDays(5)->toDateString(); // 2 hari

    $this->actingAs($user)
        ->post(route('booking.checkout'), [
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'items' => [
                $tenda->id => 99,
                $glamping->id => 1,
            ],
            'nama_pemesan' => $user->name,
            'email_pemesan' => $user->email,
            'telepon_pemesan' => '081234567892',
            'metode_pembayaran' => 'sandbox_va',
            'pakai_asuransi' => '1',
        ])
        ->assertSessionHasErrors("items.{$tenda->id}");

    $this->actingAs($user)
        ->post(route('booking.checkout'), [
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'items' => [
                $tenda->id => 3,
                $glamping->id => 1,
            ],
            'nama_pemesan' => $user->name,
            'email_pemesan' => $user->email,
            'telepon_pemesan' => '081234567892',
            'metode_pembayaran' => 'sandbox_va',
            'pakai_asuransi' => '1',
        ])
        ->assertRedirect(route('booking.success'));

    $booking = Booking::with('items')->latest('id')->firstOrFail();

    expect($booking->kode_booking)->toMatch('/^MMK-\d{8}-[A-Z0-9]{4}$/')
        ->and($booking->status)->toBe('confirmed')
        ->and($booking->durasi_hari)->toBe(2)
        ->and($booking->total_harga)->toBe(1065000)
        ->and($tenda->fresh()->stokTersedia($mulai, $selesai))->toBe(7)
        ->and(session('booking_cart'))->toBeNull();

    $this->actingAs($user)
        ->get(route('booking.success'))
        ->assertStatus(200)
        ->assertSee($booking->kode_booking);

    $this->post(route('checkin.cek.search'), [
        'kode_booking' => $booking->kode_booking,
        'kontak' => $user->email,
    ])
        ->assertStatus(200)
        ->assertSee('Digital Pickup Pass')
        ->assertSee($booking->kode_booking);
});
