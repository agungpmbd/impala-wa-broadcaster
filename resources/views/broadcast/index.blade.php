<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📢 {{ __('Pusat Penyiaran Pesan (Broadcast)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
                    <p class="font-bold">Sukses!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <div class="lg:col-span-5 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex items-center mb-6">
                            <div class="bg-blue-100 p-2 rounded-full mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-gray-800">Buat Kampanye Baru</h3>
                        </div>
                        
                        <form action="{{ route('broadcast.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1">Judul Kampanye (Internal)</label>
                                <input type="text" name="title" class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md shadow-sm text-sm" placeholder="Contoh: Promo Spesial Kemerdekaan" required>
                            </div>

                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1">Isi Pesan Teks</label>
                                <textarea name="message" rows="4" class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md shadow-sm text-sm" placeholder="Ketik pesan Anda di sini... (Ketik [Nama] untuk menyebut nama kontak secara otomatis)" required></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="p-3 border border-gray-200 rounded-lg bg-gray-50 hover:bg-gray-100 transition">
                                    <label class="block text-gray-700 text-xs font-bold mb-2">📂 Unggah Kontak Target (Excel)</label>
                                    <input type="file" name="excel_file" accept=".xlsx, .xls, .csv" class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200" required>
                                    <p class="text-[10px] text-gray-500 mt-1 leading-tight">*Wajib: Kolom A = Nama, Kolom B = No WhatsApp.</p>
                                </div>
                                
                                <div class="p-3 border border-gray-200 rounded-lg bg-gray-50 hover:bg-gray-100 transition">
                                    <label class="block text-gray-700 text-xs font-bold mb-2">🖼️ Lampiran Gambar</label>
                                    <input type="file" name="media_file" accept="image/*" class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-green-100 file:text-green-700 hover:file:bg-green-200">
                                    <p class="text-[10px] text-gray-500 mt-1 leading-tight">*Opsional. Format JPG/PNG, Maksimal 2MB.</p>
                                </div>
                            </div>
                            
                            <div class="p-4 border border-blue-100 rounded-lg bg-blue-50/50">
                                <label class="block text-gray-800 text-sm font-bold mb-3 border-b border-blue-200 pb-2">📱 Pilih WhatsApp Pengirim</label>
                                <p class="text-xs text-gray-500 mb-3 leading-tight">Pilih lebih dari satu nomor untuk membagi beban pengiriman (Load Balancing) secara otomatis.</p>
                                <div class="grid grid-cols-2 gap-3">
                                    @forelse($devices as $dev)
                                        <label class="inline-flex items-center cursor-pointer bg-white p-2 rounded border border-gray-200 shadow-sm hover:border-blue-400 transition">
                                            <input type="checkbox" name="devices[]" value="{{ $dev->instance_name }}" class="form-checkbox h-4 w-4 text-blue-600 rounded focus:ring-blue-500" checked>
                                            <span class="ml-2 text-gray-700 text-sm font-medium truncate">{{ $dev->instance_name }}</span>
                                        </label>
                                    @empty
                                        <p class="text-red-500 text-xs italic font-bold col-span-2">⚠️ Belum ada WhatsApp yang terhubung!</p>
                                    @endforelse
                                </div>
                            </div>

                            <button type="submit" class="w-full flex justify-center items-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-lg mt-4">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Simpan sebagai Draf
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-6 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-extrabold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Riwayat Kampanye
                        </h3>
                    </div>
                    
                    <div class="p-0 overflow-x-auto flex-grow">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Judul Kampanye</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal Dibuat</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($campaigns as $camp)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900">{{ $camp->title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($camp->status == 'PENDING')
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    DRAF
                                                </span>
                                            @elseif($camp->status == 'PROCESSING')
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 animate-pulse">
                                                    MENGIRIM...
                                                </span>
                                            @else
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    SELESAI
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $camp->created_at->format('d M Y') }}
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                                                <button @click="open = !open" type="button" class="text-gray-400 hover:text-gray-800 focus:outline-none p-2 rounded-full hover:bg-gray-100 transition ease-in-out duration-150" aria-expanded="true" aria-haspopup="true">
                                                    <span class="sr-only">Buka opsi</span>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                                </button>

                                                <div x-show="open" 
                                                     x-transition:enter="transition ease-out duration-100" 
                                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                                     x-transition:leave="transition ease-in duration-75" 
                                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                                     x-transition:leave-end="transform opacity-0 scale-95" 
                                                     class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50" 
                                                     style="display: none;" 
                                                     role="menu" aria-orientation="vertical" tabindex="-1">
                                                    
                                                    <div class="py-1" role="none">
                                                        
                                                        @if($camp->status == 'PENDING')
                                                            <form action="{{ route('broadcast.execute', $camp->id) }}" method="POST" class="block">
                                                                @csrf
                                                                <button type="submit" class="group flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900" onclick="return confirm('Apakah Anda yakin ingin memulai proses pengiriman pesan ini sekarang?')" role="menuitem">
                                                                    <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                    Mulai Kirim
                                                                </button>
                                                            </form>
                                                        @else
                                                            <a href="{{ route('broadcast.report', $camp->id) }}" class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900" role="menuitem">
                                                                <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                                                Lihat Laporan
                                                            </a>
                                                        @endif

                                                        <div class="border-t border-gray-100 my-1"></div>

                                                        <form action="{{ route('broadcast.destroy', $camp->id) }}" method="POST" class="block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="group flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700" onclick="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus data kampanye ini secara permanen?')" role="menuitem">
                                                                <svg class="mr-3 h-5 w-5 text-red-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                Hapus Kampanye
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                            <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                            <p class="italic">Belum ada riwayat kampanye pengiriman pesan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
