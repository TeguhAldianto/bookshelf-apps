<x-filament-panels::page>
    <div class="space-y-8">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @php
                $mainStats = [
                    ['label' => 'Total Buku', 'value' => $stats['total_books'], 'icon' => 'heroicon-o-book-open', 'color' => 'bg-sky-500'],
                    ['label' => 'Total Halaman', 'value' => number_format($stats['total_pages']), 'icon' => 'heroicon-o-document-text', 'color' => 'bg-emerald-500'],
                    ['label' => 'Rata-rata Rating', 'value' => $stats['average_rating'] ? number_format($stats['average_rating'], 1) . ' / 5' : 'N/A', 'icon' => 'heroicon-o-star', 'color' => 'bg-amber-500'],
                    ['label' => 'Rata-rata Halaman', 'value' => number_format($stats['average_pages'], 0), 'icon' => 'heroicon-o-document-duplicate', 'color' => 'bg-indigo-500'],
                ];
            @endphp

            @foreach ($mainStats as $stat)
                <div class="relative overflow-hidden rounded-xl bg-white p-6 shadow-sm">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full {{ $stat['color'] }} opacity-20"></div>
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full {{ $stat['color'] }} text-white">
                            <x-heroicon-o-book-open class="h-6 w-6" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $stat['value'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-filament::section>
                    <x-slot name="heading">Buku Selesai Dibaca Tahun Ini</x-slot>
                    <div class="h-80">
                        <canvas x-data="{
                            chart: null,
                            init() {
                                let chart = new Chart(this.$el, {
                                    type: 'bar',
                                    data: {
                                        labels: @js($stats['monthly_completions']['labels']),
                                        datasets: [{
                                            label: 'Jumlah Buku',
                                            data: @js($stats['monthly_completions']['data']),
                                            backgroundColor: '#3b82f6',
                                            borderColor: '#3b82f6',
                                            borderWidth: 1,
                                            borderRadius: 4,
                                        }],
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { display: false } },
                                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                                    }
                                });
                                this.chart = chart;
                            }
                        }"></canvas>
                    </div>
                </x-filament::section>
            </div>

            <div>
                <x-filament::section>
                    <x-slot name="heading">Distribusi Status</x-slot>
                    <div class="h-80">
                        <canvas x-data="{
                            chart: null,
                            init() {
                                let chart = new Chart(this.$el, {
                                    type: 'doughnut',
                                    data: {
                                        labels: @js(array_keys($stats['books_by_status']->toArray())),
                                        datasets: [{
                                            data: @js(array_values($stats['books_by_status']->toArray())),
                                            backgroundColor: ['#6b7280', '#3b82f6', '#16a34a'],
                                            hoverOffset: 4
                                        }],
                                    },
                                    options: { responsive: true, maintainAspectRatio: false }
                                });
                                this.chart = chart;
                            }
                        }"></canvas>
                    </div>
                </x-filament::section>
            </div>
        </div>

        <x-filament::section>
            <x-slot name="heading">Buku Berdasarkan Kategori</x-slot>
            <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($stats['books_by_category'] as $category)
                    <div class="flex items-center space-x-3">
                        <div class="h-2 w-2 rounded-full" style="background-color: {{ $category->color }};"></div>
                        <span class="flex-1 text-sm font-medium text-gray-700">{{ $category->name }}</span>
                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600">{{ $category->books_count }}</span>
                    </div>
                @endforeach
            </div>
        </x-filament::section>
    </div>

    @assets
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endassets
</x-filament-panels::page>
