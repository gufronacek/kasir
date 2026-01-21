<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 px-6">

        <!-- ===============================
             GRID KARTU RINGKASAN
        =============================== -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- PENJUALAN HARI INI -->
            <div class="bg-white shadow rounded-lg p-5">
                <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                <h3 class="text-2xl font-bold text-green-600 mt-2">
                    Rp {{ number_format($totalToday, 0, ',', '.') }}
                </h3>
            </div>

            <!-- PENJUALAN BULAN INI -->
            <div class="bg-white shadow rounded-lg p-5">
                <p class="text-sm text-gray-500">Penjualan Bulan Ini</p>
                <h3 class="text-2xl font-bold text-blue-600 mt-2">
                    Rp {{ number_format($totalMonth, 0, ',', '.') }}
                </h3>
            </div>

            <!-- TRANSAKSI HARI INI -->
            <div class="bg-white shadow rounded-lg p-5">
                <p class="text-sm text-gray-500">Transaksi Hari Ini</p>
                <h3 class="text-2xl font-bold text-purple-600 mt-2">
                    {{ $transactionsToday }}
                </h3>
            </div>

            <!-- TOTAL PRODUK -->
            <div class="bg-white shadow rounded-lg p-5">
                <p class="text-sm text-gray-500">Total Produk</p>
                <h3 class="text-2xl font-bold text-orange-600 mt-2">
                    {{ $totalProducts }}
                </h3>
            </div>

        </div>

        <!-- ===============================
             GRAFIK PENJUALAN
        =============================== -->
        <div class="bg-white shadow rounded-lg p-6 mt-10">
            <h3 class="text-lg font-semibold mb-4">
                Grafik Penjualan 7 Hari Terakhir
            </h3>

            <canvas id="salesChart" height="100"></canvas>
        </div>

    </div>

    <!-- ===============================
         CHART.JS
    =============================== -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Total Penjualan',
                    data: @json($data),
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
