@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('heading', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('subheading', 'Lengkapi kartu layanan dan halaman detailnya')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($service->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700">Judul Layanan</label>
                <input type="text" name="judul" value="{{ old('judul', $service->judul) }}" required
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500/20" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Deskripsi Singkat (Tampil di Kartu Depan)</label>
                <textarea name="deskripsi" rows="2" required
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500/20">{{ old('deskripsi', $service->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Deskripsi Lengkap (Tampil di Halaman Detail)</label>
                <textarea name="deskripsi_lengkap" rows="4"
                    class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500/20">{{ old('deskripsi_lengkap', $service->deskripsi_lengkap) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Cakupan Teknis (1 poin per baris)</label>
                    <textarea name="cakupan_teknis_text" rows="5" placeholder="Konstruksi panggung utama&#10;Layar LED videotron&#10;Sistem tata suara"
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs focus:border-blue-500 focus:bg-white focus:ring-blue-500/20">{{ old('cakupan_teknis_text', is_array($service->cakupan_teknis) ? implode("\n", $service->cakupan_teknis) : '') }}</textarea>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Tim / Kru Terlibat (pisahkan dengan koma)</label>
                        <input type="text" name="tim_terlibat_text" value="{{ old('tim_terlibat_text', is_array($service->tim_terlibat) ? implode(', ', $service->tim_terlibat) : '') }}"
                            placeholder="Show Director, Stage Manager, Sound Engineer"
                            class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Ikon</label>
                            <select name="ikon" class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-3 py-2.5 text-xs focus:border-blue-500 focus:bg-white">
                                @foreach (['presentation' => 'Presentasi / Konferensi', 'rocket' => 'Roket / Launch', 'trophy' => 'Piala / Gala', 'music' => 'Musik / Konser', 'users' => 'Tim / Outing', 'video' => 'Video / Broadcast', 'building' => 'Gedung / Pameran', 'shield' => 'Perizinan / Keamanan'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('ikon', $service->ikon) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Urutan</label>
                            <input type="number" name="urutan" min="0" value="{{ old('urutan', $service->urutan) }}"
                                class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-3 py-2.5 font-mono text-sm focus:border-blue-500 focus:bg-white" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Label Tautan</label>
                        <input type="text" name="label_tautan" value="{{ old('label_tautan', $service->label_tautan ?: 'Lihat Detail') }}" required
                            class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                    </div>
                </div>
            </div>

            @if ($service->exists && $service->gambar_path)
                <div class="flex items-center gap-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                    <img src="{{ $service->gambar_url }}" alt="{{ $service->judul }}" class="h-16 w-24 shrink-0 rounded-lg object-cover bg-slate-200" />
                    <div class="min-w-0 text-xs">
                        <p class="font-semibold text-slate-700">Foto Banner Saat Ini</p>
                        @if (str_contains((string) $service->gambar_path, 'res.cloudinary.com'))
                            <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700">✓ Tersimpan Permanen di Cloudinary</span>
                        @else
                            <span class="mt-1 inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-semibold text-amber-700">URL / Gambar Bawaan</span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Upload Foto Banner Detail (Otomatis WebP, maks 4 MB)</label>
                    <input type="file" name="gambar" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Atau URL Foto Banner</label>
                    <input type="url" name="gambar_url" value="{{ old('gambar_url', str_starts_with((string) $service->gambar_path, 'http') ? $service->gambar_path : '') }}" placeholder="https://..."
                        class="mt-1.5 w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:bg-white" />
                </div>
            </div>

            <div class="flex flex-wrap gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_unggulan" value="1" @checked(old('is_unggulan', $service->is_unggulan)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span>Kartu Unggulan (Latar Gelap)</span>
                </label>
                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $service->is_aktif ?? true)) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span>Tampilkan di Landing Page</span>
                </label>
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="rounded-full bg-blue-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-blue-600/25 hover:bg-blue-500">
                    Simpan Layanan
                </button>
                <a href="{{ route('admin.services.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
