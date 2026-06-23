@extends('layouts.app')

@section('title', 'Productivity Analytics & Habit Insights')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8" x-data="analyticsDashboard()" x-init="loadDashboardData()">
    
    <!-- 1. AI Habit analysis report panel -->
    @if($latestAnalysis)
    <div class="relative rounded-3xl bg-gradient-to-r from-[#0F1117] via-[#1A1D26] to-[#12151E] border border-[#4F6EF7]/20 p-8 overflow-hidden shadow-lg shadow-[#4F6EF7]/5 animate-sparkle">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-20"></div>
        <div class="absolute -right-[10%] -top-[20%] w-[35%] h-[70%] bg-[#10B981]/5 filter blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white text-xl shrink-0 shadow-lg shadow-[#4F6EF7]/20">
                    🤖
                </div>
                <div>
                    <h2 class="text-md font-extrabold text-white tracking-tight flex items-center gap-2">
                        <span>AI Habit & Focus Analysis Report</span>
                    </h2>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-0.5">Analysed at: {{ $latestAnalysis->analysed_at->toDayDateTimeString() }}</p>

                    <!-- Suggestions list -->
                    <ul class="mt-4 space-y-2 text-xs font-medium text-slate-300">
                        @foreach($latestAnalysis->suggestions_json as $suggestion)
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#10B981]">✨</span>
                                <span class="leading-relaxed">{{ $suggestion }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Peak stats panel -->
            <div class="shrink-0 bg-slate-900/60 border border-slate-800 rounded-2xl p-4 space-y-2 text-xs font-bold w-full md:w-[240px]">
                <div class="flex justify-between">
                    <span class="text-slate-500 uppercase tracking-widest text-[9px]">Peak Focus window</span>
                    <span class="text-white" x-text="patterns.peak_hours || '{{ $latestAnalysis->productivity_patterns_json['peak_hours'] }}'"></span>
                </div>
                <div class="flex justify-between border-t border-slate-800/80 pt-2">
                    <span class="text-slate-500 uppercase tracking-widest text-[9px]">Most Productive day</span>
                    <span class="text-[#10B981]" x-text="patterns.most_productive_day || '{{ $latestAnalysis->productivity_patterns_json['most_productive_day'] }}'"></span>
                </div>
                <div class="flex justify-between border-t border-slate-800/80 pt-2">
                    <span class="text-slate-500 uppercase tracking-widest text-[9px]">Average focus score</span>
                    <span class="text-amber-400" x-text="patterns.average_score || '{{ $latestAnalysis->productivity_patterns_json['average_productivity_score'] ?? $latestAnalysis->productivity_patterns_json['average_score'] ?? 0 }}/5'"></span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- 2. Chart sections grids -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Weekly Study Hours (Bar Chart) -->
        <div class="glass-panel p-6 rounded-3xl space-y-4">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Weekly study hours velocity</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Hours logged per day</span>
            </div>
            <div class="relative min-h-[300px] flex items-center justify-center">
                <canvas id="weeklyHoursChart" class="w-full"></canvas>
            </div>
        </div>

        <!-- Subject Time Distribution (Doughnut Chart) -->
        <div class="glass-panel p-6 rounded-3xl space-y-4">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Curriculum time distribution</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Hours logged per subject</span>
            </div>
            <div class="relative min-h-[300px] flex items-center justify-center">
                <canvas id="subjectTimeChart" class="w-full max-w-[280px]"></canvas>
            </div>
        </div>

        <!-- Focus productivity score trend (Line Chart) -->
        <div class="col-span-full glass-panel p-6 rounded-3xl space-y-4">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Concentration Productivity score trend</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Focus ratings over last 10 study sessions</span>
            </div>
            <div class="relative min-h-[300px] flex items-center justify-center">
                <canvas id="productivityTrendChart" class="w-full"></canvas>
            </div>
        </div>

    </div>

</div>

<script>
    function analyticsDashboard() {
        return {
            patterns: {
                peak_hours: '',
                most_productive_day: '',
                average_score: ''
            },

            loadDashboardData() {
                // Fetch datasets from endpoint
                fetch('{{ route("api.analytics.dashboard") }}')
                .then(r => r.json())
                .then(data => {
                    this.renderWeeklyChart(data.weekly);
                    this.renderDistributionChart(data.distribution);
                    this.renderTrendChart(data.trend);
                })
                .catch(e => console.warn('Analytics loading failure:', e));
            },

            renderWeeklyChart(weekly) {
                const ctx = document.getElementById('weeklyHoursChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: weekly.labels,
                        datasets: [{
                            label: 'Study Hours',
                            data: weekly.data,
                            backgroundColor: 'rgba(79, 110, 247, 0.75)',
                            borderColor: '#4F6EF7',
                            borderWidth: 1.5,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: '#64748b' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b' }
                            }
                        }
                    }
                });
            },

            renderDistributionChart(dist) {
                const ctx = document.getElementById('subjectTimeChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: dist.labels,
                        datasets: [{
                            data: dist.data,
                            backgroundColor: dist.colors,
                            borderColor: '#1A1D26',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#94a3b8',
                                    boxWidth: 12,
                                    font: { size: 10 }
                                }
                            }
                        }
                    }
                });
            },

            renderTrendChart(trend) {
                const ctx = document.getElementById('productivityTrendChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: trend.labels,
                        datasets: [{
                            label: 'Focus Score',
                            data: trend.data,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.05)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#10B981'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                min: 1,
                                max: 5,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { stepSize: 1, color: '#64748b' }
                            },
                            x: {
                                grid: { color: 'rgba(255, 255, 255, 0.03)' },
                                ticks: { color: '#64748b' }
                            }
                        }
                    }
                });
            }
        }
    }
</script>
@endsection
