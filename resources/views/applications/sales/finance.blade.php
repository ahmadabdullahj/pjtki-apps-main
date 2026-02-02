<x-app-layout title="Keuangan Sales">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-900 to-purple-800 rounded-2xl p-8 text-white mb-8 relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl md:text-4xl font-bold mb-4">Laporan Keuangan</h1>
            <p class="text-purple-100 text-base md:text-lg mb-6 max-w-2xl">
                Pantau komisi, bonus, dan pendapatan dari aktivitas sales Anda.
            </p>
            <div class="flex flex-wrap gap-3">
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-wallet text-green-300 mr-2"></i>
                    <span class="text-sm">Komisi Cair</span>
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-chart-line text-yellow-300 mr-2"></i>
                    <span class="text-sm">Performa</span>
                </div>
            </div>
        </div>
        <div class="absolute -right-20 -bottom-20 opacity-10">
            <i class="fas fa-coins text-[300px]"></i>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Komisi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="w-16 h-16 rounded-full bg-green-50 flex items-center justify-center text-green-600 mr-4">
                <i class="fas fa-money-bill-wave text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Komisi</p>
                <h3 class="text-2xl font-bold text-gray-900">Rp 0</h3>
                <span class="text-green-600 text-xs font-medium"><i class="fas fa-arrow-up"></i> 0% bulan ini</span>
            </div>
        </div>

        <!-- Pending Komisi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="w-16 h-16 rounded-full bg-yellow-50 flex items-center justify-center text-yellow-600 mr-4">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Komisi Pending</p>
                <h3 class="text-2xl font-bold text-gray-900">Rp 0</h3>
                <span class="text-yellow-600 text-xs font-medium">Menunggu pencairan</span>
            </div>
        </div>

        <!-- Total Penjualan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="w-16 h-16 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 mr-4">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-gray-900">0</h3>
                <span class="text-gray-400 text-xs font-medium">Kandidat direkrut</span>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Riwayat Komisi</h3>
            <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Keterangan</th>
                        <th class="px-6 py-4 font-semibold">Tipe</th>
                        <th class="px-6 py-4 font-semibold text-right">Jumlah</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-file-invoice-dollar text-gray-400 text-xl"></i>
                                </div>
                                <p>Belum ada data komisi tersedia.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
