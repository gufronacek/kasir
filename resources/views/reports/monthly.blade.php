<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            📊 Laporan Penjualan Bulanan
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- CARD --}}
        <div class="bg-white shadow rounded-lg p-6">

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">Bulan</th>
                            <th class="px-4 py-3 text-center">Jumlah Transaksi</th>
                            <th class="px-4 py-3 text-right">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @php
                            $grandTotal = 0;
                            $grandCount = 0;
                        @endphp

                        @forelse ($reports as $row)
                            @php
                                $grandTotal += $row->total_penjualan;
                                $grandCount += $row->total_transaksi;
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::create($row->tahun, $row->bulan)->format('F Y') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    {{ $row->total_transaksi }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    Rp {{ number_format($row->total_penjualan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-6 text-gray-500">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    {{-- FOOTER TOTAL --}}
                    @if ($reports->count())
                        <tfoot class="bg-gray-100 font-semibold">
                            <tr>
                                <td class="px-4 py-3">TOTAL</td>
                                <td class="px-4 py-3 text-center">{{ $grandCount }}</td>
                                <td class="px-4 py-3 text-right">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
