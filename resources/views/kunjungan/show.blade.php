@extends('layouts.app')

@section('title', 'Detail Kunjungan')

@section('content')
    @php
        $isPetugas = auth()->user()->hasRole(\App\Models\Role::PETUGAS) || auth()->user()->hasRole(\App\Models\Role::ADMIN);
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('kunjungan.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Daftar Kunjungan</a>
            <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $visit->visit_number }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $visit->visit_date->translatedFormat('d F Y') }} · <x-status-badge :status="$visit->visit_status" /></p>
        </div>
        @if ($isPetugas && $visit->isEditable())
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kunjungan.edit', $visit) }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Ubah Kunjungan</a>
                <form method="POST" action="{{ route('kunjungan.batal', $visit) }}" onsubmit="return confirm('Batalkan kunjungan ini?')">
                    @csrf
                    <button type="submit" class="rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">Batalkan</button>
                </form>
            </div>
        @endif
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Informasi Kunjungan</h3>
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase text-slate-500">Pasien</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ $visit->patient?->name }}</dd>
                        <dd class="text-xs text-slate-500">NIK {{ $visit->patient?->nik }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-500">Dokter</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ $visit->doctor?->doctor_name }}</dd>
                        <dd class="text-xs text-slate-500">{{ $visit->doctor?->specialization }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-500">Layanan</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ $visit->service?->service_name }}</dd>
                        <dd class="text-xs text-slate-500"><x-rp :amount="$visit->service?->price ?? 0" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-500">Petugas Pendaftaran</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-900">{{ $visit->registrar?->name ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Hasil Pemeriksaan</h3>
                @if ($visit->examination)
                    <dl class="space-y-3 text-sm">
                        <div><dt class="text-xs uppercase text-slate-500">Keluhan</dt><dd class="mt-1 text-slate-800">{{ $visit->examination->complaint }}</dd></div>
                        <div><dt class="text-xs uppercase text-slate-500">Diagnosis</dt><dd class="mt-1 font-medium text-slate-900">{{ $visit->examination->diagnosis }}</dd></div>
                        @if ($visit->examination->examination_result)
                            <div><dt class="text-xs uppercase text-slate-500">Hasil Pemeriksaan</dt><dd class="mt-1 text-slate-800">{{ $visit->examination->examination_result }}</dd></div>
                        @endif
                        @if ($visit->examination->treatment)
                            <div><dt class="text-xs uppercase text-slate-500">Tindakan</dt><dd class="mt-1 text-slate-800">{{ $visit->examination->treatment }}</dd></div>
                        @endif
                    </dl>
                @else
                    <p class="text-sm text-slate-500">Belum ada pemeriksaan untuk kunjungan ini.</p>
                @endif
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Resep Obat</h3>
                @if ($visit->prescription?->details?->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr><th class="px-3 py-2">Obat</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2">Aturan Pakai</th><th class="px-3 py-2 text-right">Subtotal</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($visit->prescription->details as $detail)
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-900">{{ $detail->medicine?->medicine_name ?: 'Obat' }}</td>
                                        <td class="px-3 py-2 text-slate-600">{{ $detail->quantity }} {{ $detail->medicine?->unit }}</td>
                                        <td class="px-3 py-2 text-slate-600">{{ $detail->dosage }}</td>
                                        <td class="px-3 py-2 text-right text-slate-800"><x-rp :amount="($detail->medicine?->price ?? 0) * $detail->quantity" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Tidak ada resep obat.</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Ringkasan Tagihan</h3>
                @php($items = $visit->billItems())
                <div class="space-y-2 text-sm">
                    @foreach ($items as $item)
                        <div class="flex justify-between gap-3">
                            <span class="text-slate-600">{{ $item['item_name'] }} <span class="text-xs text-slate-400">× {{ $item['quantity'] }}</span></span>
                            <span class="font-medium text-slate-900"><x-rp :amount="$item['subtotal']" /></span>
                        </div>
                    @endforeach
                    <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-900">
                        <span>Total</span>
                        <span><x-rp :amount="$visit->totalBill()" /></span>
                    </div>
                </div>

                @if ($isPetugas && $visit->visit_status === \App\Models\Visit::MENUNGGU_PEMBAYARAN && $visit->transaction === null)
                    <a href="{{ route('transaksi.bayar', $visit) }}" class="mt-5 block rounded-lg bg-teal-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-teal-700">Proses Pembayaran</a>
                @elseif ($visit->transaction)
                    <a href="{{ route('transaksi.struk', $visit->transaction) }}" class="mt-5 block rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Lihat Bukti Pembayaran</a>
                @endif
            </div>
        </div>
    </div>
@endsection
