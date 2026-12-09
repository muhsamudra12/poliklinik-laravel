<x-layouts.app title="Riwayat Pendaftaran">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
    </div>

    @if(session('message'))
    <div class="alert {{ session('type') == 'success' ? 'alert-success' : 'alert-error' }} mb-4 rounded-xl shadow-sm">
        <span>{{ session('message') }}</span>
    </div>
    @endif

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayats as $r)
                        @php $sudah = $r->periksas->isNotEmpty(); @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $r->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $r->jadwalPeriksa->dokter->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $r->jadwalPeriksa->hari }},
                                {{ \Carbon\Carbon::parse($r->jadwalPeriksa->jam_mulai)->format('H:i') }}
                                - {{ \Carbon\Carbon::parse($r->jadwalPeriksa->jam_selesai)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm">
                                    {{ $r->no_antrian }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($sudah)
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-green-100 text-green-700 whitespace-nowrap">Sudah Diperiksa</span>
                                @else
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-700 whitespace-nowrap">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($sudah)
                                <a href="{{ route('pasien.riwayat.show', $r->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-2 bg-[#2d4499] hover:bg-[#1e2d6b] text-white rounded-lg text-xs font-semibold transition">
                                    <i class="fas fa-eye text-xs"></i> Detail
                                </a>
                                @else
                                <span class="text-slate-300 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-14 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada riwayat pendaftaran
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>