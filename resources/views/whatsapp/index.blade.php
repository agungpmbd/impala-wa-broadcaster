<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
            <svg class="w-6 h-6 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            {{ __('Manajemen Mesin WhatsApp') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Sukses!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Error!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if(session('qr_code'))
                <div id="qr-container" class="mb-6 bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden flex flex-col md:flex-row animate-pulse">
                    <div class="bg-gray-900 p-8 flex justify-center items-center">
                        <div class="bg-white p-2 rounded-lg shadow-inner">
                            <img src="{{ session('qr_code') }}" alt="QR Code" class="w-48 h-48">
                        </div>
                    </div>
                    <div class="p-6 flex flex-col justify-center flex-grow">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Pindai QR Code Sesi: <span id="current-instance" class="text-blue-600">{{ session('instance_name') }}</span></h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            1. Buka aplikasi WhatsApp di HP Anda.<br>
                            2. Ketuk Menu (tiga titik) atau Pengaturan.<br>
                            3. Pilih <b>Perangkat Taut (Linked Devices)</b>.<br>
                            4. Arahkan kamera ke gambar QR di samping.
                        </p>
                        <div class="flex items-center text-sm font-bold text-yellow-600 bg-yellow-50 p-2 rounded border border-yellow-200 w-fit">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Menunggu pindaian... (Pembaruan otomatis aktif)
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <div class="lg:col-span-4 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-extrabold text-gray-800 mb-4 flex items-center">
                            <div class="bg-blue-100 p-2 rounded-full mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                            Tambah Sesi WA
                        </h3>

                        <form action="/whatsapp/create" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Sesi (Tanpa Spasi)</label>
                                <input type="text" name="instance_name" class="w-full border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 rounded-md shadow-sm text-sm" placeholder="Contoh: WA_MARKETING_1" required>
                            </div>
                            <button type="submit" class="w-full flex justify-center items-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md mt-2">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Buat Sesi & Tampilkan QR
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-8 bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-6 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-extrabold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Daftar Mesin WA Anda
                        </h3>
                    </div>

                    <div class="p-0 overflow-x-auto flex-grow">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nama Sesi</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($devices ?? [] as $dev)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                                                    <svg class="h-6 w-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-extrabold text-gray-900">{{ $dev->instance_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($dev->status == 'CONNECTED')
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    🟢 TERHUBUNG
                                                </span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                    ⏳ TERPUTUS
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                                                <button @click="open = !open" type="button" class="text-gray-400 hover:text-gray-800 focus:outline-none p-2 rounded-full hover:bg-gray-100 transition ease-in-out duration-150" id="menu-button" aria-expanded="true" aria-haspopup="true">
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
                                                     role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                                                    
                                                    <div class="py-1" role="none">
                                                        <a href="/whatsapp/check/{{ $dev->instance_name }}" class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900" role="menuitem">
                                                            <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                                            Cek Status Koneksi
                                                        </a>

                                                        @if($dev->status != 'CONNECTED')
                                                            <a href="{{ route('whatsapp.reconnect', $dev->instance_name) }}" class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900" role="menuitem">
                                                                <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                                Tautkan Ulang Sesi
                                                            </a>
                                                        @endif

                                                        <div class="border-t border-gray-100 mt-1 mb-1"></div>

                                                        <form action="{{ route('whatsapp.destroy', $dev->id) }}" method="POST" class="block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="group flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50" onclick="return confirm('Peringatan: Apakah Anda yakin ingin memutuskan dan menghapus sesi perangkat ini secara permanen?')" role="menuitem">
                                                                <svg class="mr-3 h-5 w-5 text-red-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                Hapus Perangkat
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                                            <p class="italic">Belum ada perangkat WhatsApp yang terdaftar.</p>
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

    @if(session('qr_code') && session('instance_name'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const instanceName = "{{ session('instance_name') }}";
            let checkInterval;

            function pingServer() {
                fetch(`/whatsapp/api-check/${instanceName}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.connected === true) {
                            clearInterval(checkInterval);
                            window.location.reload(); 
                        }
                    })
                    .catch(error => console.error('Radar Error:', error));
            }

            checkInterval = setInterval(pingServer, 3000);
            setTimeout(() => { clearInterval(checkInterval); }, 120000);
        });
    </script>
    @endif
</x-app-layout>
