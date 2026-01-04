{{-- Nama : Puspitasari Alfaris_202312032--}}
<x-app-layout>
    <div class="max-w-lg mx-auto py-8">

        <h1 class="text-2xl font-bold mb-4">
            @if(auth()->user()->role=='admin')
                Update Status / Balas Laporan
            @else
                Edit Pengaduan
            @endif
        </h1>

        <form action="{{ route('pengaduan.update',$pengaduan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- USER EDIT -->
            @if(auth()->user()->role=='user')

                <div class="mb-4">
                    <label class="block font-medium">Judul</label>
                    <input type="text" name="judul" class="w-full border px-3 py-2 rounded"
                           value="{{ $pengaduan->judul }}" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Isi Laporan</label>
                    <textarea name="isi_laporan" rows="5" class="w-full border px-3 py-2 rounded"
                              required>{{ $pengaduan->isi_laporan }}</textarea>
                </div>

            @endif


            <!-- ADMIN EDIT -->
            @if(auth()->user()->role=='admin')

                <div class="mb-4">
                    <label class="block font-medium">Status</label>
                    <select name="status" class="w-full border px-3 py-2 rounded">
                        <option value="baru"      {{ $pengaduan->status=='baru'?'selected':'' }}>Baru</option>
                        <option value="diterima"  {{ $pengaduan->status=='diterima'?'selected':'' }}>Diterima</option>
                        <option value="diproses"  {{ $pengaduan->status=='diproses'?'selected':'' }}>Diproses</option>
                        <option value="selesai"   {{ $pengaduan->status=='selesai'?'selected':'' }}>Selesai</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Balasan Admin</label>
                    <textarea name="balasan_admin" rows="5" class="w-full border px-3 py-2 rounded">{{ $pengaduan->balasan_admin }}</textarea>
                </div>

            @endif

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Simpan Perubahan
            </button>

        </form>

    </div>
</x-app-layout>
