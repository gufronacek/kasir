<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Struk Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- ================= STRUK AREA ================= --}}
            <div class="bg-white shadow rounded-lg p-6 print-area">

                {{-- HEADER TOKO --}}
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold">TOKO SEDERHANA</h1>
                    <p class="text-sm text-gray-600">Jl. Contoh No. 123</p>
                    <p class="text-sm text-gray-600">Telp: 0812-xxxx-xxxx</p>
                </div>

                <hr class="mb-4">

                {{-- INFO TRANSAKSI --}}
                <div class="flex justify-between text-sm mb-4">
                    <div>
                        <p><strong>Kode:</strong> {{ $transaction->transaction_code }}</p>
                        <p><strong>Kasir:</strong> {{ $transaction->user->name }}</p>
                    </div>
                    <div class="text-right">
                        <p>{{ $transaction->created_at->format('d/m/Y') }}</p>
                        <p>{{ $transaction->created_at->format('H:i') }}</p>
                    </div>
                </div>

                {{-- TABEL ITEM --}}
                <table class="w-full text-sm border-t border-b mb-4">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 text-left">Produk</th>
                            <th class="py-2 text-right">Harga</th>
                            <th class="py-2 text-center">Qty</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td class="py-2">{{ $item->product->name }}</td>
                                <td class="py-2 text-right">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="py-2 text-center">{{ $item->qty }}</td>
                                <td class="py-2 text-right">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- RINGKASAN --}}
                <div class="text-sm space-y-2">
                    <div class="flex justify-between font-semibold">
                        <span>Total</span>
                        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Bayar</span>
                        <span>Rp {{ number_format($transaction->paid, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold">
                        <span>Kembalian</span>
                        <span>Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-4">

                {{-- FOOTER --}}
                <div class="text-center text-sm text-gray-600">
                    <p>Terima kasih atas kunjungan Anda</p>
                    <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
                </div>

                {{-- BUTTON (TIDAK IKUT PRINT) --}}
                <div class="flex justify-center gap-3 mt-6 no-print">
                    <button onclick="window.print()"
                            class="bg-gray-800 text-white px-4 py-2 rounded">
                        Cetak
                    </button>

                    <a href="{{ route('transactions.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Transaksi Baru
                    </a>

                    <a href="{{ route('transactions.index') }}"
                       class="bg-gray-400 text-white px-4 py-2 rounded">
                        Riwayat
                    </a>
                </div>

            </div>
            {{-- ================= END STRUK ================= --}}

        </div>
    </div>

    {{-- ================= PRINT STYLE ================= --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>

</x-app-layout>
