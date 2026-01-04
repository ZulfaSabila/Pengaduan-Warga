{{-- Nama : Alma Inna_202312057--}}
<x-app-layout>
    <div class="max-w-lg mx-auto py-8">

        <h1 class="text-2xl font-bold mb-4">Kirim Pengaduan</h1>

        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">Judul Laporan</label>
                <input type="text" name="judul" class="w-full border px-3 py-2 rounded"
                       value="{{ old('judul') }}" required>
                @error('judul')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium">Isi Laporan</label>
                <textarea name="isi_laporan" class="w-full border px-3 py-2 rounded" rows="5" required>{{ old('isi_laporan') }}</textarea>
                @error('isi_laporan')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Kirim Laporan
            </button>
        </form>

    </div>
</x-app-layout>
