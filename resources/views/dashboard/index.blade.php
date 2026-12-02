<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKA — WHO Global Health Observatory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen antialiased selection:bg-indigo-500 selection:text-white">
    <nav class="sticky top-0 z-30 border-b border-slate-800/80 bg-slate-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-sm font-bold tracking-tight text-white">WHO Global Health Observatory</h1>
                    <p class="text-xs text-slate-400">Merge Sort: Rekursif Top-Down vs Iteratif Bottom-Up</p>
                </div>
            </div>

            <div class="flex items-center gap-2 bg-slate-900 p-1 rounded-xl border border-slate-800">
                <a href="{{ route('dashboard.index') }}"
                   class="px-4 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white shadow">
                    1. Simulasi Data
                </a>
                <a href="{{ route('dashboard.analysis') }}"
                   class="px-4 py-1.5 rounded-lg text-xs font-medium text-slate-400 hover:text-white transition">
                    2. Tabel & Grafik
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Control Panel (Fitur 2 & 3) -->
        <section class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <form method="GET" action="{{ route('dashboard.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <input type="hidden" name="run" value="1">

                <!-- Input Size -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Ukuran Input (N)
                    </label>
                    <input type="number" name="size" min="1" max="50000" value="{{ $inputSize }}" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm font-mono text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Pilihan Algoritma -->
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Metode Algoritma
                    </label>
                    <select name="method"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="both" {{ $method === 'both' ? 'selected' : '' }}>Bandingkan Keduanya</option>
                        <option value="recursive" {{ $method === 'recursive' ? 'selected' : '' }}>Rekursif (Top-Down)</option>
                        <option value="iterative" {{ $method === 'iterative' ? 'selected' : '' }}>Iteratif (Bottom-Up)</option>
                    </select>
                </div>

                <!-- Acuan Pengurutan (Baru) -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Urut Berdasarkan
                    </label>
                    <select name="sort_by"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="Age" {{ $sortBy === 'Age' ? 'selected' : '' }}>Age (Usia)</option>
                        <option value="Medical Condition" {{ $sortBy === 'Medical Condition' ? 'selected' : '' }}>Diagnosis (Medical Condition)</option>
                    </select>
                </div>

                <!-- Urutan -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Urutan
                    </label>
                    <select name="order"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Ascending (A–Z / 0–9)</option>
                        <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Descending (Z–A / 9–0)</option>
                    </select>
                </div>

                <!-- Tombol Aksi -->
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition shadow-lg shadow-indigo-600/25 cursor-pointer">
                        Jalankan Sorting
                    </button>
                    <a href="{{ route('dashboard.index', ['size' => $inputSize, 'sort_by' => $sortBy]) }}"
                    class="px-3.5 py-2.5 rounded-xl border border-slate-700 hover:bg-slate-800 text-slate-300 text-sm transition flex items-center justify-center">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Status Dataset</p>
                <div class="mt-2 flex items-center gap-2">
                    @if(!$isRun)
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                        <span class="text-base font-bold text-amber-300">Data Mentah (Acak)</span>
                    @else
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        <span class="text-base font-bold text-emerald-300">Terurut ({{ strtoupper($order) }})</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1 font-mono">N = {{ number_format($inputSize) }} baris</p>
            </div>

            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Waktu Baca CSV</p>
                <p class="mt-2 text-2xl font-bold font-mono text-slate-200">{{ number_format($readTimeMs, 2) }} <span class="text-xs font-normal text-slate-400">ms</span></p>
                <p class="text-xs text-slate-500 mt-1">I/O Disk Overhead</p>
            </div>

            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Running Time Rekursif</p>
                <p class="mt-2 text-2xl font-bold font-mono text-indigo-400">
                    {{ isset($timings['recursive']) ? number_format($timings['recursive'], 4) . ' ms' : '—' }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Kompleksitas: Θ(n log n)</p>
            </div>

            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400">Running Time Iteratif</p>
                <p class="mt-2 text-2xl font-bold font-mono text-cyan-400">
                    {{ isset($timings['iterative']) ? number_format($timings['iterative'], 4) . ' ms' : '—' }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Kompleksitas: Θ(n log n)</p>
            </div>
        </section>

        <!-- Data Preview Table -->
        <section class="bg-slate-900/70 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="px-6 py-4 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-white">Preview Dataset Pasien (Acuan Urut: <span class="text-indigo-400 font-mono">{{ $sortBy }}</span>)</h2>
                    <p class="text-xs text-slate-400">
                        Menampilkan maksimal {{ count($rows) }} dari {{ number_format($inputSize) }} data yang diproses.
                    </p>
                </div>

                @if($isRun &&$sameResult !== null)
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $sameResult ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/10 text-rose-300 border border-rose-500/30' }}">
                        {{ $sameResult ? '✓ Output Rekursif & Iteratif Sama' : '✕ Output Berbeda' }}
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto max-h-[480px]">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-950 sticky top-0 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-4 font-mono">#</th>
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4 text-indigo-400">Age (Key)</th>
                            <th class="py-3 px-4">Gender</th>
                            <th class="py-3 px-4">Medical Condition</th>
                            <th class="py-3 px-4">Admission Type</th>
                            <th class="py-3 px-4 text-right">Billing Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm">
                        @forelse($rows as $idx =>$row)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-2.5 px-4 font-mono text-xs text-slate-500">{{ $idx + 1 }}</td>
                                <td class="py-2.5 px-4 font-medium text-slate-200">{{ $row['Name'] ?? '-' }}</td>
                                <td class="py-2.5 px-4 font-mono font-bold text-indigo-300">{{ $row['Age'] ?? '-' }}</td>
                                <td class="py-2.5 px-4 text-slate-400">{{ $row['Gender'] ?? '-' }}</td>
                                <td class="py-2.5 px-4">
                                    <span class="px-2 py-0.5 rounded-md text-xs bg-slate-800 text-slate-300 border border-slate-700">
                                        {{ $row['Medical Condition'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 text-slate-400">{{ $row['Admission Type'] ?? '-' }}</td>
                                <td class="py-2.5 px-4 font-mono text-right text-slate-300">
                                    ${{ number_format((float)($row['Billing Amount'] ?? 0), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">Dataset CSV tidak ditemukan atau kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>