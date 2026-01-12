<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->is_admin ? 'Panel Admin - Daftar Keluhan' : 'Lapor Pak! - Form Pengaduan' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(!auth()->user()->is_admin)
            <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                <h3 class="text-lg font-bold mb-4">Buat Laporan Baru</h3>
                <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <input type="text" name="title" placeholder="Judul Keluhan (Contoh: AC Mati)" class="w-full border-gray-300 rounded-md" required>
                        
                        <select name="category_id" class="w-full border-gray-300 rounded-md">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="location" placeholder="Lokasi (Contoh: Gedung B Lantai 2)" class="w-full border-gray-300 rounded-md" required>
                        
                        <textarea name="description" placeholder="Jelaskan detail masalahnya..." class="w-full border-gray-300 rounded-md" required></textarea>
                        
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Upload Bukti Foto (Max 2MB)</label>
                            <input type="file" name="foto" class="w-full border border-gray-300 p-2 rounded-md" accept="image/*" required>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Kirim Laporan</button>
                    </div>
                </form>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Laporan</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3">Foto</th>
                                <th class="p-3">Keluhan</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">
                                    <img src="{{ asset('storage/' . $ticket->image_path) }}" class="w-20 h-20 object-cover rounded border">
                                </td>
                                <td class="p-3">
                                    <div class="font-bold">{{ $ticket->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->category->name }} | {{ $ticket->location }}</div>
                                    @if(auth()->user()->is_admin)
                                        <div class="text-xs text-blue-600 font-semibold">Pelapor: {{ $ticket->user->name }}</div>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if($ticket->status == 'pending')
                                        <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">Pending</span>
                                    @elseif($ticket->status == 'in_progress')
                                        <span class="bg-yellow-400 text-black px-2 py-1 rounded text-xs">In Progress</span>
                                    @else
                                        <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">Resolved</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if(auth()->user()->is_admin)
                                        <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="text-xs rounded border-gray-300 py-1">
                                                <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Set Pending</option>
                                                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>Set Progress</option>
                                                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Set Resolved</option>
                                            </select>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">No Action</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>