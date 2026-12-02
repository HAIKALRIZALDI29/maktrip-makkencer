<?php

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cancellation;
use App\Models\Item;
use App\Models\StaffLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createPanelUser(string $role = 'staff', array $overrides = []): User
{
    return User::factory()->create(array_merge([
        'role' => $role,
        'phone' => '081234567890',
    ], $overrides));
}

function createSampleBooking(array $bookingOverrides = [], int $stokTotal = 5, int $jumlahUnit = 2): array
{
    $customer = User::factory()->create(['role' => 'user']);
    $item = Item::create([
        'nama' => 'Tenda Dome 4P ' . uniqid(),
        'slug' => 'tenda-dome-4p-' . uniqid(),
        'kategori' => 'Tenda',
        'jenis' => 'alat',
        'deskripsi' => 'Tenda ekspedisi',
        'stok_total' => $stokTotal,
        'tarif_harian' => 50000,
    ]);

    $booking = Booking::create(array_merge([
        'kode_booking' => 'MMK-' . strtoupper(uniqid()),
        'user_id' => $customer->id,
        'nama_pemesan' => $customer->name,
        'email_pemesan' => $customer->email,
        'telepon_pemesan' => '081234567890',
        'tanggal_mulai' => now()->addDays(5)->toDateString(),
        'tanggal_selesai' => now()->addDays(7)->toDateString(),
        'durasi_hari' => 2,
        'pakai_asuransi' => true,
        'biaya_asuransi' => 35000,
        'total_harga' => 235000,
        'metode_pembayaran' => 'qris',
        'status' => 'confirmed',
    ], $bookingOverrides));

    $bookingItem = BookingItem::create([
        'booking_id' => $booking->id,
        'item_id' => $item->id,
        'jumlah_unit' => $jumlahUnit,
        'harga_satuan' => 50000,
        'subtotal' => 200000,
        'kondisi_kembali' => 'belum_dicek',
        'biaya_penggantian' => 0,
    ]);

    return [$customer, $item, $booking, $bookingItem];
}

test('role authorization is strictly enforced across tahap 2 panel routes', function () {
    $normalUser = createPanelUser('user');
    $staffUser = createPanelUser('staff');
    $adminUser = createPanelUser('admin');

    $this->get('/panel/cancellations')->assertRedirect('/login');
    $this->get('/panel/bookings')->assertRedirect('/login');
    $this->get('/panel/users')->assertRedirect('/login');
    $this->get('/panel/logs')->assertRedirect('/login');

    $this->actingAs($normalUser)->get('/panel/cancellations')->assertStatus(403);
    $this->actingAs($normalUser)->get('/panel/bookings')->assertStatus(403);
    $this->actingAs($normalUser)->get('/panel/users')->assertStatus(403);
    $this->actingAs($normalUser)->get('/panel/logs')->assertStatus(403);

    $this->actingAs($staffUser)->get('/panel/cancellations')->assertStatus(200);
    $this->actingAs($staffUser)->get('/panel/bookings')->assertStatus(200);
    $this->actingAs($staffUser)->get('/panel/users')->assertStatus(403);
    $this->actingAs($staffUser)->post('/panel/users', [])->assertStatus(403);
    $this->actingAs($staffUser)->get('/panel/logs')->assertStatus(403);

    $this->actingAs($adminUser)->get('/panel/cancellations')->assertStatus(200);
    $this->actingAs($adminUser)->get('/panel/bookings')->assertStatus(200);
    $this->actingAs($adminUser)->get('/panel/users')->assertStatus(200);
    $this->actingAs($adminUser)->get('/panel/logs')->assertStatus(200);
});

test('cancellations index computes glamping insurance refund suggestions accurately', function () {
    $staff = createPanelUser('staff');

    // > 3 days with insurance => 100% of (235000 - 35000) = 200000
    [, , $bookingMoreThan3] = createSampleBooking([
        'kode_booking' => 'MMK-GT3',
        'tanggal_mulai' => now()->addDays(5)->toDateString(),
        'tanggal_selesai' => now()->addDays(7)->toDateString(),
        'pakai_asuransi' => true,
        'biaya_asuransi' => 35000,
        'total_harga' => 235000,
    ]);
    $cancelGt3 = Cancellation::create([
        'booking_id' => $bookingMoreThan3->id,
        'alasan' => 'Perubahan jadwal kerja',
        'status' => 'pending',
    ]);

    // <= 3 days with insurance => 50% of (235000 - 35000) = 100000
    [, , $bookingLessEqual3] = createSampleBooking([
        'kode_booking' => 'MMK-LE3',
        'tanggal_mulai' => now()->addDays(2)->toDateString(),
        'tanggal_selesai' => now()->addDays(4)->toDateString(),
        'pakai_asuransi' => true,
        'biaya_asuransi' => 35000,
        'total_harga' => 235000,
    ]);
    $cancelLe3 = Cancellation::create([
        'booking_id' => $bookingLessEqual3->id,
        'alasan' => 'Cuaca buruk',
        'status' => 'pending',
    ]);

    // Without insurance => 0
    [, , $bookingNoIns] = createSampleBooking([
        'kode_booking' => 'MMK-NOINS',
        'tanggal_mulai' => now()->addDays(6)->toDateString(),
        'tanggal_selesai' => now()->addDays(8)->toDateString(),
        'pakai_asuransi' => false,
        'biaya_asuransi' => 0,
        'total_harga' => 200000,
    ]);
    $cancelNoIns = Cancellation::create([
        'booking_id' => $bookingNoIns->id,
        'alasan' => 'Berhalangan hadir',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($staff)->get(route('panel.cancellations.index'));
    $response->assertStatus(200);

    $suggestions = $response->viewData('refundSuggestions');
    expect($suggestions[$cancelGt3->id]['nominal'])->toBe(200000)
        ->and($suggestions[$cancelGt3->id]['persentase'])->toBe(100)
        ->and($suggestions[$cancelLe3->id]['nominal'])->toBe(100000)
        ->and($suggestions[$cancelLe3->id]['persentase'])->toBe(50)
        ->and($suggestions[$cancelNoIns->id]['nominal'])->toBe(0)
        ->and($suggestions[$cancelNoIns->id]['persentase'])->toBe(0);
});

test('staff can approve and reject pending cancellations with stock release and audit log', function () {
    $staff = createPanelUser('staff');
    [, $item, $bookingToApprove] = createSampleBooking([
        'kode_booking' => 'MMK-APPROVE',
    ], stokTotal: 5, jumlahUnit: 2);

    $mulai = $bookingToApprove->tanggal_mulai->toDateString();
    $selesai = $bookingToApprove->tanggal_selesai->toDateString();
    expect($item->stokTersedia($mulai, $selesai))->toBe(3);

    $cancelApprove = Cancellation::create([
        'booking_id' => $bookingToApprove->id,
        'alasan' => 'Batal karena sakit',
        'status' => 'pending',
    ]);

    $this->actingAs($staff)
        ->patch(route('panel.cancellations.approve', $cancelApprove), [
            'nominal_refund' => 200000,
            'catatan_admin' => 'Refund 100% ditransfer ke BCA',
        ])
        ->assertRedirect(route('panel.cancellations.index'));

    $cancelApprove->refresh();
    $bookingToApprove->refresh();

    expect($cancelApprove->status)->toBe('approved')
        ->and((int) $cancelApprove->nominal_refund)->toBe(200000)
        ->and($cancelApprove->catatan_admin)->toBe('Refund 100% ditransfer ke BCA')
        ->and($cancelApprove->diproses_oleh)->toBe($staff->id)
        ->and($bookingToApprove->status)->toBe('cancelled')
        ->and($item->stokTersedia($mulai, $selesai))->toBe(5);

    expect(StaffLog::where('aksi', 'approve_pembatalan')->where('user_id', $staff->id)->exists())->toBeTrue();

    // Reject flow
    [, , $bookingToReject] = createSampleBooking(['kode_booking' => 'MMK-REJECT']);
    $cancelReject = Cancellation::create([
        'booking_id' => $bookingToReject->id,
        'alasan' => 'Salah tanggal',
        'status' => 'pending',
    ]);

    $this->actingAs($staff)
        ->patch(route('panel.cancellations.reject', $cancelReject), [
            'catatan_admin' => 'Melewati batas pengajuan dan alat sudah diambil',
        ])
        ->assertRedirect(route('panel.cancellations.index'));

    $cancelReject->refresh();
    $bookingToReject->refresh();

    expect($cancelReject->status)->toBe('rejected')
        ->and($cancelReject->diproses_oleh)->toBe($staff->id)
        ->and($cancelReject->catatan_admin)->toBe('Melewati batas pengajuan dan alat sudah diambil')
        ->and($bookingToReject->status)->toBe('confirmed');

    expect(StaffLog::where('aksi', 'reject_pembatalan')->where('user_id', $staff->id)->exists())->toBeTrue();
});

test('staff can filter bookings, inspect return conditions, enforce fine on damaged or lost items, and complete booking', function () {
    $staff = createPanelUser('staff');
    [, , $bookingConfirmed, $bookingItem] = createSampleBooking(['kode_booking' => 'MMK-CHK-01', 'status' => 'confirmed']);
    [, , $bookingCompleted] = createSampleBooking(['kode_booking' => 'MMK-DONE-02', 'status' => 'completed']);

    $this->actingAs($staff)
        ->get(route('panel.bookings.index', ['status' => 'confirmed', 'search' => 'MMK-CHK']))
        ->assertStatus(200)
        ->assertSee('MMK-CHK-01')
        ->assertDontSee('MMK-DONE-02');

    // Cannot complete while item is still belum_dicek
    $this->actingAs($staff)
        ->patch(route('panel.bookings.complete', $bookingConfirmed))
        ->assertSessionHas('error');

    expect($bookingConfirmed->fresh()->status)->toBe('confirmed');

    // Damaged item requires biaya_penggantian > 0
    $this->actingAs($staff)
        ->patch(route('panel.bookings.items.update', [$bookingConfirmed, $bookingItem]), [
            'kondisi_kembali' => 'rusak',
            'biaya_penggantian' => 0,
            'catatan_kondisi' => 'Frame patah',
        ])
        ->assertSessionHasErrors('biaya_penggantian');

    // Valid damaged item update
    $this->actingAs($staff)
        ->patch(route('panel.bookings.items.update', [$bookingConfirmed, $bookingItem]), [
            'kondisi_kembali' => 'rusak',
            'biaya_penggantian' => 75000,
            'catatan_kondisi' => 'Frame patah 1 ruas',
        ])
        ->assertRedirect(route('panel.bookings.show', $bookingConfirmed));

    $bookingItem->refresh();
    expect($bookingItem->kondisi_kembali)->toBe('rusak')
        ->and((int) $bookingItem->biaya_penggantian)->toBe(75000)
        ->and($bookingItem->catatan_kondisi)->toBe('Frame patah 1 ruas');

    expect(StaffLog::where('aksi', 'update_kondisi_alat')->where('user_id', $staff->id)->exists())->toBeTrue();

    // Now all items are checked -> complete booking
    $this->actingAs($staff)
        ->patch(route('panel.bookings.complete', $bookingConfirmed))
        ->assertRedirect(route('panel.bookings.show', $bookingConfirmed))
        ->assertSessionHas('success');

    expect($bookingConfirmed->fresh()->status)->toBe('completed');
    expect(StaffLog::where('aksi', 'selesaikan_booking')->where('user_id', $staff->id)->exists())->toBeTrue();
});

test('admin can manage users, reset password optionally, prevent self-deletion, and view staff logs', function () {
    $admin = createPanelUser('admin', ['name' => 'Super Admin']);

    // Create user
    $this->actingAs($admin)
        ->post(route('panel.users.store'), [
            'name' => 'Staff Baru',
            'email' => 'staffbaru@demo.test',
            'phone' => '089999999',
            'role' => 'staff',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])
        ->assertRedirect(route('panel.users.index'));

    $createdUser = User::where('email', 'staffbaru@demo.test')->firstOrFail();
    expect($createdUser->role)->toBe('staff')
        ->and(Hash::check('Password123', $createdUser->password))->toBeTrue();

    // Update user without resetting password
    $this->actingAs($admin)
        ->put(route('panel.users.update', $createdUser), [
            'name' => 'Staff Senior',
            'email' => 'staffbaru@demo.test',
            'phone' => '081111111',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertRedirect(route('panel.users.index'));

    $createdUser->refresh();
    expect($createdUser->name)->toBe('Staff Senior')
        ->and($createdUser->role)->toBe('admin')
        ->and(Hash::check('Password123', $createdUser->password))->toBeTrue();

    // Update user with password reset
    $this->actingAs($admin)
        ->put(route('panel.users.update', $createdUser), [
            'name' => 'Staff Senior',
            'email' => 'staffbaru@demo.test',
            'phone' => '081111111',
            'role' => 'staff',
            'password' => 'NewSecret99',
            'password_confirmation' => 'NewSecret99',
        ])
        ->assertRedirect(route('panel.users.index'));

    expect(Hash::check('NewSecret99', $createdUser->fresh()->password))->toBeTrue();

    // Admin cannot delete self
    $this->actingAs($admin)
        ->delete(route('panel.users.destroy', $admin))
        ->assertRedirect(route('panel.users.index'))
        ->assertSessionHas('error');

    expect(User::find($admin->id))->not->toBeNull();

    // Admin can delete other user
    $this->actingAs($admin)
        ->delete(route('panel.users.destroy', $createdUser))
        ->assertRedirect(route('panel.users.index'))
        ->assertSessionHas('success');

    expect(User::find($createdUser->id))->toBeNull();

    // Staff logs page displays recorded actions
    $this->actingAs($admin)
        ->get(route('panel.logs.index'))
        ->assertStatus(200)
        ->assertSee('TAMBAH USER')
        ->assertSee('EDIT USER')
        ->assertSee('HAPUS USER');
});
