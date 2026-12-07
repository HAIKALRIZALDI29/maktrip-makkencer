@extends('layouts.app')

@section('title', 'Keranjang & Reservasi')

@section('content')

@php
    $fieldClass = 'w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors';
    $labelClass = 'block font-label text-label-md uppercase tracking-wider text-secondary font-semibold';
@endphp

{{-- ═══ INTRO HEADER ═══ --}}
<section class="w-full bg-surface-container-low pt-8 pb-10 px-6 sm:px-10 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="max-w-3xl space-y-3">
            <div class="flex items-center gap-2.5">
                <span class="inline-block w-2 h-2 bg-primary"></span>
                <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold">Manifest Reservasi</span>
            </div>
            <h1 class="font-headline text-headline-lg text-primary leading-tight tracking-tight">
                Keranjang &amp; Formulir Reservasi
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant max-w-2xl">
                Kumpulkan alat gunung dan paket glamping dalam satu reservasi, tentukan tanggal sewa, lalu selesaikan pembayaran sandbox.
            </p>
        </div>
        <div class="flex flex-col items-start md:items-end border-l-2 md:border-l-0 md:border-r-2 border-primary-container pl-4 md:pl-0 md:pr-4 py-1 self-start md:self-end">
            <div class="flex items-center gap-2 text-primary font-title text-title-md">
                <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                <span class="text-glow-sm">{{ $rows->count() }} Item di Keranjang</span>
            </div>
            <a href="{{ route('checkin.index') }}" class="font-label text-label-sm uppercase tracking-widest text-secondary mt-0.5 hover:text-primary transition-colors">
                Sudah punya kode booking? Cek di sini →
            </a>
        </div>
    </div>
</section>

<section class="w-full px-6 sm:px-10 py-10">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- Error global --}}
        @if($errors->any())
            <div class="p-4 border border-error bg-error-container">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="font-body text-body-md text-on-error-container flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">error</span>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ═══ TAMBAH ITEM KE KERANJANG ═══ --}}
        <div class="border border-outline-variant bg-surface-container-lowest">
            <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">add_shopping_cart</span>
                <h2 class="font-title text-title-lg text-primary font-bold">Tambah Item ke Keranjang</h2>
            </div>
            <form method="POST" action="{{ route('booking.cart.add') }}"
                  class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="md:col-span-7 space-y-1">
                    <label for="item_id" class="{{ $labelClass }}">Alat / Paket</label>
                    <select id="item_id" name="item_id" class="{{ $fieldClass }}" required>
                        <option value="">— Pilih item —</option>
                        @foreach($katalog->groupBy('jenis') as $jenis => $group)
                            <optgroup label="{{ $jenis === 'glamping' ? 'Glamping' : 'Alat Gunung' }}">
                                @foreach($group as $opt)
                                    <option value="{{ $opt->id }}">
                                        {{ $opt->nama }} — Rp {{ number_format($opt->tarif_harian, 0, ',', '.') }}/hari (stok {{ $opt->stok_total }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 space-y-1">
                    <label for="jumlah_unit_add" class="{{ $labelClass }}">Jumlah</label>
                    <input type="number" id="jumlah_unit_add" name="jumlah_unit" min="1" max="100" value="1" class="{{ $fieldClass }}" required>
                </div>
                <div class="md:col-span-3">
                    <button type="submit"
                            class="w-full py-2.5 bg-primary-container text-on-primary font-label text-label-md uppercase tracking-widest font-bold hover:bg-primary transition-colors">
                        Tambahkan
                    </button>
                </div>
            </form>
        </div>

        @if($rows->isEmpty())
            <div class="py-20 text-center border border-outline-variant bg-surface-container-lowest">
                <span class="material-symbols-outlined text-[48px] text-outline-variant block mb-4">shopping_bag</span>
                <h3 class="font-headline text-headline-sm text-primary mb-2">Keranjang Masih Kosong</h3>
                <p class="font-body text-body-md text-on-surface-variant">Pilih alat atau paket glamping pada formulir di atas untuk memulai reservasi.</p>
            </div>
        @else

        {{-- ═══ CHECKOUT FORM ═══ --}}
        <form method="POST" action="{{ route('booking.store') }}" id="checkout-form"
              class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf

            {{-- Kolom Kiri: Isi Keranjang --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="border border-outline-variant bg-surface-container-lowest">
                    <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">inventory_2</span>
                        <h2 class="font-title text-title-lg text-primary font-bold">Isi Keranjang</h2>
                    </div>

                    <ul class="divide-y divide-outline-variant">
                        @foreach($rows as $row)
                            @php $item = $row['item']; @endphp
                            <li class="p-6 flex flex-col sm:flex-row sm:items-center gap-4"
                                data-cart-row
                                data-tarif="{{ $item->tarif_harian }}"
                                data-jenis="{{ $item->jenis }}">
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="font-label text-label-sm uppercase tracking-wider text-secondary">
                                        {{ $item->jenis === 'glamping' ? 'Glamping' : 'Alat Gunung' }} · {{ $item->kategori }}
                                    </div>
                                    <h3 class="font-title text-title-md text-primary">{{ $item->nama }}</h3>
                                    <div class="font-body text-body-md text-on-surface-variant">
                                        Rp {{ number_format($item->tarif_harian, 0, ',', '.') }} / hari · stok total {{ $item->stok_total }} unit
                                    </div>
                                    @error('items.'.$item->id)
                                        <div class="font-label text-label-sm text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="flex items-end gap-3">
                                    <div class="space-y-1">
                                        <label for="items-{{ $item->id }}" class="{{ $labelClass }}">Unit</label>
                                        <input type="number" id="items-{{ $item->id }}" name="items[{{ $item->id }}]"
                                               min="1" max="100"
                                               value="{{ old('items.'.$item->id, $row['jumlah']) }}"
                                               data-qty
                                               class="w-24 bg-surface-container-lowest border border-outline-variant px-3 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('items.'.$item->id) border-error @enderror"
                                               required>
                                    </div>
                                    <button type="submit" form="remove-{{ $item->id }}"
                                            class="w-11 h-11 border border-outline-variant bg-surface-container-lowest flex items-center justify-center text-secondary hover:text-error hover:border-error transition-colors"
                                            title="Hapus dari keranjang">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Asuransi Glamping (hanya jika ada item glamping) --}}
                @if($punyaGlamping)
                    <div class="border border-outline-variant bg-surface-container-lowest">
                        <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                            <h2 class="font-title text-title-lg text-primary font-bold">Asuransi Proteksi Glamping</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="pakai_asuransi" value="1" id="pakai_asuransi"
                                       {{ old('pakai_asuransi') ? 'checked' : '' }}
                                       class="mt-1 w-4 h-4 accent-[#4B6043]">
                                <span class="font-body text-body-md text-on-surface">
                                    Tambahkan asuransi untuk unit glamping
                                    <span class="font-headline text-primary-container font-semibold text-glow-sm">
                                        (+Rp {{ number_format($biayaAsuransi, 0, ',', '.') }} per unit glamping)
                                    </span>
                                </span>
                            </label>
                            <div class="p-4 border-l-2 border-primary-container bg-surface-container-low space-y-1.5">
                                <span class="font-label text-label-sm uppercase tracking-widest text-primary font-bold block">Kebijakan Refund Pembatalan</span>
                                <ul class="font-body text-body-md text-on-surface-variant space-y-1">
                                    <li>• Dibatalkan <strong>lebih dari 3 hari</strong> sebelum tanggal mulai: refund <strong>100%</strong>.</li>
                                    <li>• Dibatalkan <strong>3 hari atau kurang</strong> sebelum tanggal mulai: refund <strong>50%</strong>.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Data Pemesan, Tanggal, Pembayaran --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="border border-outline-variant bg-surface-container-lowest">
                    <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">edit_calendar</span>
                        <h2 class="font-title text-title-lg text-primary font-bold">Tanggal &amp; Data Pemesan</h2>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label for="tanggal_mulai" class="{{ $labelClass }}">Tanggal Mulai</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_mulai') }}"
                                       class="{{ $fieldClass }} @error('tanggal_mulai') border-error @enderror" required>
                                @error('tanggal_mulai')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="space-y-1">
                                <label for="tanggal_selesai" class="{{ $labelClass }}">Tanggal Selesai</label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('tanggal_selesai') }}"
                                       class="{{ $fieldClass }} @error('tanggal_selesai') border-error @enderror" required>
                                @error('tanggal_selesai')
                                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label for="nama_pemesan" class="{{ $labelClass }}">Nama Pemesan</label>
                            <input type="text" id="nama_pemesan" name="nama_pemesan"
                                   value="{{ old('nama_pemesan', $user?->name) }}"
                                   class="{{ $fieldClass }} @error('nama_pemesan') border-error @enderror" required>
                            @error('nama_pemesan')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label for="email_pemesan" class="{{ $labelClass }}">Email Pemesan</label>
                            <input type="email" id="email_pemesan" name="email_pemesan"
                                   value="{{ old('email_pemesan', $user?->email) }}"
                                   class="{{ $fieldClass }} @error('email_pemesan') border-error @enderror" required>
                            @error('email_pemesan')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label for="telepon_pemesan" class="{{ $labelClass }}">Telepon Pemesan</label>
                            <input type="tel" id="telepon_pemesan" name="telepon_pemesan" maxlength="20"
                                   value="{{ old('telepon_pemesan', $user?->phone) }}"
                                   class="{{ $fieldClass }} @error('telepon_pemesan') border-error @enderror" required>
                            @error('telepon_pemesan')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border border-outline-variant bg-surface-container-lowest">
                    <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">payments</span>
                        <h2 class="font-title text-title-lg text-primary font-bold">Metode Pembayaran (Sandbox)</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        @foreach(['sandbox_va' => ['Virtual Account (Sandbox)', 'account_balance'], 'sandbox_ewallet' => ['E-Wallet (Sandbox)', 'account_balance_wallet']] as $value => [$label, $icon])
                            <label class="flex items-center gap-3 p-4 border border-outline-variant cursor-pointer hover:border-primary-container transition-colors">
                                <input type="radio" name="metode_pembayaran" value="{{ $value }}"
                                       {{ old('metode_pembayaran', 'sandbox_va') === $value ? 'checked' : '' }}
                                       class="w-4 h-4 accent-[#4B6043]" required>
                                <span class="material-symbols-outlined text-[20px] text-primary">{{ $icon }}</span>
                                <span class="font-body text-body-md text-on-surface">{{ $label }}</span>
                            </label>
                        @endforeach
                        @error('metode_pembayaran')
                            <span class="font-label text-label-sm text-error block">{{ $message }}</span>
                        @enderror
                        <p class="font-label text-label-sm text-on-surface-variant">Pembayaran bersifat simulasi; reservasi langsung berstatus terkonfirmasi.</p>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div class="border border-primary-container bg-surface-container-lowest p-6 space-y-3">
                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Estimasi Biaya</span>
                    <div class="flex items-baseline justify-between font-body text-body-md text-on-surface-variant">
                        <span>Durasi sewa</span>
                        <span><span id="sum-durasi">—</span> hari</span>
                    </div>
                    <div class="flex items-baseline justify-between font-body text-body-md text-on-surface-variant">
                        <span>Sewa item</span>
                        <span id="sum-sewa">Rp 0</span>
                    </div>
                    @if($punyaGlamping)
                        <div class="flex items-baseline justify-between font-body text-body-md text-on-surface-variant">
                            <span>Asuransi glamping</span>
                            <span id="sum-asuransi">Rp 0</span>
                        </div>
                    @endif
                    <div class="pt-3 border-t border-outline-variant flex items-baseline justify-between">
                        <span class="font-label text-label-md uppercase tracking-wider text-primary font-bold">Total</span>
                        <span id="sum-total" class="font-headline text-headline-md text-primary-container font-semibold text-glow">Rp 0</span>
                    </div>
                    <p class="font-label text-label-sm text-on-surface-variant">
                        Hari mulai dan hari selesai sama-sama dihitung. Stok divalidasi ulang saat checkout.
                    </p>
                    <button type="submit"
                            class="w-full py-3.5 bg-primary text-on-primary font-label text-label-md uppercase tracking-widest font-bold hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">task_alt</span>
                        Konfirmasi Reservasi
                    </button>
                </div>
            </div>
        </form>

        {{-- Form hapus item (di luar form checkout, dipicu lewat atribut form= pada tombol) --}}
        @foreach($rows as $row)
            <form id="remove-{{ $row['item']->id }}" method="POST" action="{{ route('booking.cart.remove', $row['item']->id) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        @endif
    </div>
</section>

@endsection

@if($rows->isNotEmpty())
@push('scripts')
<script>
    (function () {
        const BIAYA_ASURANSI = {{ (int) $biayaAsuransi }};
        const mulai = document.getElementById('tanggal_mulai');
        const selesai = document.getElementById('tanggal_selesai');
        const asuransi = document.getElementById('pakai_asuransi');
        const rows = document.querySelectorAll('[data-cart-row]');

        const rp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        function hitungDurasi() {
            if (!mulai.value || !selesai.value) return 0;
            const a = new Date(mulai.value + 'T00:00:00');
            const b = new Date(selesai.value + 'T00:00:00');
            const hari = Math.round((b - a) / 86400000) + 1;
            return hari > 0 ? hari : 0;
        }

        function hitung() {
            const durasi = hitungDurasi();
            let sewa = 0, unitGlamping = 0;

            rows.forEach((row) => {
                const qty = parseInt(row.querySelector('[data-qty]').value, 10) || 0;
                sewa += parseInt(row.dataset.tarif, 10) * qty * durasi;
                if (row.dataset.jenis === 'glamping') unitGlamping += qty;
            });

            const biayaAsuransi = (asuransi && asuransi.checked) ? unitGlamping * BIAYA_ASURANSI : 0;

            document.getElementById('sum-durasi').textContent = durasi || '—';
            document.getElementById('sum-sewa').textContent = rp(sewa);
            const elAsuransi = document.getElementById('sum-asuransi');
            if (elAsuransi) elAsuransi.textContent = rp(biayaAsuransi);
            document.getElementById('sum-total').textContent = rp(sewa + biayaAsuransi);
        }

        mulai.addEventListener('change', () => {
            if (selesai.value && selesai.value < mulai.value) selesai.value = mulai.value;
            selesai.min = mulai.value || selesai.min;
            hitung();
        });
        selesai.addEventListener('change', hitung);
        if (asuransi) asuransi.addEventListener('change', hitung);
        rows.forEach((row) => row.querySelector('[data-qty]').addEventListener('input', hitung));

        hitung();
    })();
</script>
@endpush
@endif
