<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKA — Tabel & Grafik Running Time</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen antialiased">

    <!-- Navbar -->
    <nav class="sticky top-0 z-30 border-b border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-sm font-bold tracking-tight text-white">WHO Global Health Observatory</h1>
                    <p class="text-xs text-slate-400">Visualisasi Grafik Running Time</p>
                </div>
            </div>

            <div class="flex items-center gap-2 bg-slate-900 p-1 rounded-xl border border-slate-800">
                <a href="{{ route('dashboard.index') }}"
                    class="px-4 py-1.5 rounded-lg text-xs font-medium text-slate-400 hover:text-white transition">
                    1. Simulasi Data
                </a>
                <a href="{{ route('dashboard.analysis') }}"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white shadow">
                    2. Tabel & Grafik Benchmark
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <section class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <form method="GET" action="{{ route('dashboard.analysis') }}"
                class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Variasi Ukuran Input / N (Pisahkan dengan koma)
                    </label>
                    <input type="text" name="sizes" value="{{ $rawSizes }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm font-mono text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Acuan Urut
                    </label>
                    <select name="sort_by"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="Age" {{ $sortBy === 'Age' ? 'selected' : '' }}>Age</option>
                        <option value="Medical Condition" {{ $sortBy === 'Medical Condition' ? 'selected' : '' }}>
                            Diagnosis</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Urutan
                    </label>
                    <select name="order"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Ascending</option>
                        <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Descending</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Skenario Kasus
                    </label>
                    <select name="scenario"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="average" {{ ($scenario ?? 'average') === 'average' ? 'selected' : '' }}>Average
                            (Acak)</option>
                        <option value="best" {{ ($scenario ?? 'average') === 'best' ? 'selected' : '' }}>Best
                            (Terurut)</option>
                        <option value="worst" {{ ($scenario ?? 'average') === 'worst' ? 'selected' : '' }}>Worst
                            (Terbalik)</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition shadow-lg shadow-indigo-600/25 cursor-pointer">
                        Uji & Perbarui Grafik
                    </button>
                </div>
            </form>

            <div class="mt-4 pt-4 border-t border-slate-800/80 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400">Skenario Uji Cepat:</span>
                <a href="{{ route('dashboard.analysis', ['sizes' => '1,10,50,100,250,500,1000', 'order' => $order, 'sort_by' => $sortBy, 'scenario' => $scenario ?? 'average']) }}"
                    class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-300 hover:border-indigo-500">
                    Skala Kecil (1 - 1.000)
                </a>
                <a href="{{ route('dashboard.analysis', ['sizes' => '10,50,100,500,1000,2500,5000,10000,20000', 'order' => $order, 'sort_by' => $sortBy, 'scenario' => $scenario ?? 'average']) }}"
                    class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-300 hover:border-indigo-500">
                    Skala Menengah (10 - 20.000)
                </a>
                <a href="{{ route('dashboard.analysis', ['sizes' => '100,1000,5000,10000,20000,30000', 'order' => $order, 'sort_by' => $sortBy, 'scenario' => $scenario ?? 'average']) }}"
                    class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-300 hover:border-indigo-500">
                    Skala Besar (100 - 30.000)
                </a>
            </div>
        </section>

        <!-- Visualisasi Grafik Running Time (Fitur 5) -->
        <section class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-base font-bold text-white">Visualisasi Grafik Running Time (ms)</h2>
                    <p class="text-xs text-slate-400">Perbandingan pertumbuhan waktu eksekusi Merge Sort Rekursif vs
                        Iteratif terhadap ukuran masukan (N)</p>
                </div>
                <span
                    class="text-xs font-mono px-3 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-400">
                    Dataset tersedia: {{ number_format($totalAvailable) }} baris
                </span>
            </div>

            <div class="relative h-[360px] w-full">
                <canvas id="runtimeChart"></canvas>
            </div>
        </section>

        <!-- Tabel Perbandingan Running Time (Fitur 4) -->
        <section class="bg-slate-900/70 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="px-6 py-4 border-b border-slate-800">
                <h2 class="text-base font-bold text-white">Tabel Perbandingan Running Time</h2>
                <p class="text-xs text-slate-400">Data ini dapat langsung disalin ke dalam Bab Analisis Laporan Tugas
                    Besar</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-slate-950 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3.5 px-6">Input Size (N)</th>
                            <th class="py-3.5 px-6 text-indigo-400">Rekursif (ms)</th>
                            <th class="py-3.5 px-6 text-cyan-400">Iteratif (ms)</th>
                            <th class="py-3.5 px-6">Selisih (ms)</th>
                            <th class="py-3.5 px-6">Lebih Cepat</th>
                            <th class="py-3.5 px-6 text-center">Validasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm font-mono">
                        @foreach ($benchmark as $row)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3 px-6 font-bold text-white">{{ number_format($row['size']) }}</td>
                                <td class="py-3 px-6 text-indigo-300">{{ number_format($row['recursive'], 4) }} ms</td>
                                <td class="py-3 px-6 text-cyan-300">{{ number_format($row['iterative'], 4) }} ms</td>
                                <td class="py-3 px-6 text-slate-400">{{ number_format($row['diff'], 4) }} ms</td>
                                <td class="py-3 px-6 font-sans">
                                    @if ($row['faster'] === 'Iteratif')
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30">
                                            Iteratif
                                        </span>
                                    @elseif($row['faster'] === 'Rekursif')
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/30">
                                            Rekursif
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs bg-slate-800 text-slate-300">Setara</span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-center font-sans">
                                    @if ($row['sameResult'])
                                        <span class="text-xs text-emerald-400">✓ Valid</span>
                                    @else
                                        <span class="text-xs text-rose-400">✕ Mismatch</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <script>
        const chartData = @json($chartData);
        const ctx = document.getElementById('runtimeChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.sizes.map(n => 'N = ' + n.toLocaleString('id-ID')),
                datasets: [{
                        label: 'Merge Sort Rekursif (ms)',
                        data: chartData.recursive,
                        borderColor: '#818cf8',
                        backgroundColor: 'rgba(129, 140, 248, 0.15)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.25,
                        fill: true
                    },
                    {
                        label: 'Merge Sort Iteratif (ms)',
                        data: chartData.iterative,
                        borderColor: '#22d3ee',
                        backgroundColor: 'rgba(34, 211, 238, 0.15)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.25,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1',
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#cbd5e1',
                        borderColor: '#334155',
                        borderWidth: 1,
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y.toFixed(4)} ms`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(51, 65, 85, 0.4)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'JetBrains Mono',
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(51, 65, 85, 0.4)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'JetBrains Mono',
                                size: 11
                            },
                            callback: (val) => val + ' ms'
                        },
                        title: {
                            display: true,
                            text: 'Execution Time (milidetik)',
                            color: '#94a3b8'
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
