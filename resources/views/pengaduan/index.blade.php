{{-- Nama : Zulfa Sabila_202312017--}}
<x-app-layout>
    <div class="py-6 max-w-6xl mx-auto">

        <h1 class="text-2xl font-bold mb-4">Daftar Pengaduan Warga</h1>

        @if (session('success'))
            <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- ========================= -->
        <!-- SEARCH & FILTER (ADMIN) -->
        <!-- ========================= -->
        @if(auth()->user()->role=='admin')
        <form method="GET" action="{{ route('pengaduan.index') }}" class="mb-4">
            <div class="flex flex-col md:flex-row gap-3 items-center">

                <!-- Search -->
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau isi pengaduan..."
                    class="w-full md:w-1/2 px-4 py-2 border rounded focus:ring focus:ring-blue-200"
                >

                <!-- Filter Status -->
                <select
                    name="status"
                    class="w-full md:w-1/4 px-4 py-2 border rounded focus:ring focus:ring-blue-200"
                >
                    <option value="">-- Semua Status --</option>
                    <option value="baru" {{ request('status')=='baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ request('status')=='diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <!-- Tombol -->
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                    >
                        Cari
                    </button>

                    <a
                        href="{{ route('pengaduan.index') }}"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400"
                    >
                        Reset
                    </a>
                </div>

            </div>
        </form>
        @endif

        <!-- ========================= -->
        <!-- TOMBOL AKSI -->
        <!-- ========================= -->
        <div class="flex gap-3 mb-4">
            @if(auth()->user()->role=='user')
                <a href="{{ route('pengaduan.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Buat Pengaduan
                </a>
            @endif

            @if(auth()->user()->role=='admin')
                <a href="{{ route('pengaduan.exportExcel') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Export Excel
                </a>

                <a href="{{ route('pengaduan.exportPDF') }}"
                   class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Export PDF
                </a>
            @endif
        </div>

        <!-- ========================= -->
        <!-- TABEL -->
        <!-- ========================= -->
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-3 py-2">No</th>
                        <th class="border px-3 py-2">Judul</th>
                        <th class="border px-3 py-2">Status</th>
                        <th class="border px-3 py-2">Balasan</th>
                        <th class="border px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $p)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-3 py-2 text-center">
                            {{ $data->firstItem() + $i }}
                        </td>
                        <td class="border px-3 py-2">
                            {{ $p->judul }}
                        </td>
                        <td class="border px-3 py-2 capitalize">
                            <span class="px-2 py-1 rounded text-xs
                                @if($p->status=='baru') bg-yellow-200 text-yellow-800
                                @elseif($p->status=='diproses') bg-blue-200 text-blue-800
                                @else bg-green-200 text-green-800 @endif">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="border px-3 py-2">
                            {{ $p->balasan_admin ?? '-' }}
                        </td>
                        <td class="border px-3 py-2">
                            <div class="flex flex-wrap gap-2">

                                @if(auth()->user()->role=='user' && $p->status=='baru')
                                    <a href="{{ route('pengaduan.edit',$p->id) }}"
                                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->role=='admin' || $p->user_id == auth()->id())
                                <form method="POST"
                                      action="{{ route('pengaduan.destroy',$p->id) }}"
                                      onsubmit="return confirm('Hapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-600 text-white rounded">
                                        Hapus
                                    </button>
                                </form>
                                @endif

                                @if(auth()->user()->role=='admin')
                                    <a href="{{ route('pengaduan.edit',$p->id) }}"
                                       class="px-3 py-1 bg-blue-600 text-white rounded">
                                        Ubah Status / Balas
                                    </a>
                                @endif

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            Data tidak ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ========================= -->
        <!-- PAGINATION ADMIN -->
        <!-- ========================= -->
        @if(auth()->user()->role=='admin')
        <div class="mt-6 flex flex-col md:flex-row items-center justify-between text-sm text-gray-600">

            <div>
                Menampilkan 
                <span class="font-semibold">{{ $data->firstItem() }}</span>
                sampai
                <span class="font-semibold">{{ $data->lastItem() }}</span>
                dari
                <span class="font-semibold">{{ $data->total() }}</span>
                data
            </div>

            <div class="mt-3 md:mt-0">
                {{ $data->links('pagination::tailwind') }}
            </div>

        </div>
        @endif

        <!-- ========================= -->
         <!-- PAGINATION USER -->
          <!-- ========================= -->
           @if(auth()->user()->role=='user' && $data->hasPages())
           <div class="mt-6 flex justify-center">
            {{ $data->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</x-app-layout>
