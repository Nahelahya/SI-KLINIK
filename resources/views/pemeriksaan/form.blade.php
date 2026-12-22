@extends('layouts.app')

@section('title', 'Form Pemeriksaan')

@section('content')
    @php
        $existingItems = old('items', $visit->prescription?->details?->map(fn ($detail) => [
            'medicine_id' => $detail->medicine_id,
            'quantity' => $detail->quantity,
            'dosage' => $detail->dosage,
        ])->all() ?? []);
    @endphp

    <div class="mx-auto max-w-4xl space-y-5">
        <a href="{{ route('pemeriksaan.index') }}" class="inline-flex text-sm font-medium text-teal-700 hover:underline">← Kembali ke Antrean</a>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $visit->patient?->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $visit->visit_number }} · {{ $visit->service?->service_name }} · {{ $visit->doctor?->doctor_name }}</p>
                </div>
                <x-status-badge :status="$visit->visit_status" />
            </div>
        </div>

        <form method="POST" action="{{ route('pemeriksaan.update', $visit) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-base font-semibold text-slate-900">Diagnosis &amp; Tindakan</h3>
                <div class="space-y-5">
                    <x-field label="Keluhan" name="complaint" :required="true">
                        <textarea name="complaint" rows="2" required placeholder="Keluhan yang disampaikan pasien"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('complaint', $visit->examination?->complaint) }}</textarea>
                    </x-field>

                    <x-field label="Diagnosis" name="diagnosis" :required="true">
                        <input type="text" name="diagnosis" value="{{ old('diagnosis', $visit->examination?->diagnosis) }}" required placeholder="Contoh: ISPA"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </x-field>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field label="Hasil Pemeriksaan" name="examination_result">
                            <textarea name="examination_result" rows="3" placeholder="Tanda tanda vital, hasil observasi"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('examination_result', $visit->examination?->examination_result) }}</textarea>
                        </x-field>

                        <x-field label="Tindakan / Saran" name="treatment">
                            <textarea name="treatment" rows="3" placeholder="Tindakan atau anjuran untuk pasien"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('treatment', $visit->examination?->treatment) }}</textarea>
                        </x-field>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Resep Obat</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Stok obat akan dikurangi otomatis saat pembayaran. Kosongkan resep jika tidak ada obat.</p>
                    </div>
                    <button type="button" id="add-item" class="rounded-lg border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-100">+ Tambah Obat</button>
                </div>

                @error('items')
                    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $message }}</div>
                @enderror

                <div id="prescription-items" data-next-index="{{ count($existingItems) }}" class="space-y-3">
                    @foreach ($existingItems as $index => $item)
                        <div class="prescription-item grid gap-3 rounded-lg border border-slate-200 bg-slate-50/60 p-3 sm:grid-cols-[2fr_1fr_1.5fr_auto]">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Obat</label>
                                <select name="items[{{ $index }}][medicine_id]" required class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                                    <option value="">Pilih obat</option>
                                    @foreach ($medicines as $medicine)
                                        <option value="{{ $medicine->medicine_id }}" @selected((int) ($item['medicine_id'] ?? 0) === $medicine->medicine_id)>{{ $medicine->medicine_name }} (Stok: {{ $medicine->stock }} {{ $medicine->unit }})</option>
                                    @endforeach
                                </select>
                                @error("items.$index.medicine_id")<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Jumlah</label>
                                <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required min="1" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                                @error("items.$index.quantity")<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Aturan Pakai</label>
                                <input type="text" name="items[{{ $index }}][dosage]" value="{{ $item['dosage'] ?? '' }}" required placeholder="3x1 sehari" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                                @error("items.$index.dosage")<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="flex items-end">
                                <button type="button" class="remove-item rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <template id="prescription-template">
                    <div class="prescription-item grid gap-3 rounded-lg border border-slate-200 bg-slate-50/60 p-3 sm:grid-cols-[2fr_1fr_1.5fr_auto]">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Obat</label>
                            <select name="items[__INDEX__][medicine_id]" required class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                                <option value="">Pilih obat</option>
                                @foreach ($medicines as $medicine)
                                    <option value="{{ $medicine->medicine_id }}">{{ $medicine->medicine_name }} (Stok: {{ $medicine->stock }} {{ $medicine->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Jumlah</label>
                            <input type="number" name="items[__INDEX__][quantity]" value="1" required min="1" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Aturan Pakai</label>
                            <input type="text" name="items[__INDEX__][dosage]" required placeholder="3x1 sehari" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="button" class="remove-item rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan Pemeriksaan &amp; Resep</button>
                <a href="{{ route('pemeriksaan.index') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            const container = document.getElementById('prescription-items');
            const template = document.getElementById('prescription-template');
            const addButton = document.getElementById('add-item');

            addButton?.addEventListener('click', () => {
                const index = Number(container.dataset.nextIndex ?? 0);
                container.dataset.nextIndex = String(index + 1);
                container.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index)));
            });

            container?.addEventListener('click', (event) => {
                if (event.target.closest('.remove-item')) {
                    event.target.closest('.prescription-item').remove();
                }
            });
        </script>
    @endpush
@endsection
