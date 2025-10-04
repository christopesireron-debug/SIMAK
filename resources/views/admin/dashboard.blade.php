{{-- filepath: resources/views/admin/dashboard.blade.php --}}
@extends('template.main')

@section('content')
    <div class="container-xxl">
        <h4 class="py-1 mb-4">Dashboard Sistem Informasi Management dan Akuntansi Polda Maluku</h4>

        {{-- Row Cards Statistik --}}
        <div class="row mb-4">
            <!-- Card Perencanaan -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 dashboard-card">
                    <div class="card-body py-4 position-relative">
                        <div class="card-indicator" style="background:#7367F0;"></div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h1 class="fw-bold mb-0 card-number">{{ $countPerencanaan }}</h1>
                                <p class="text-muted mb-0 card-label">Perencanaan</p>
                            </div>
                            <i class="ti ti-calendar-event card-icon" style="color:#7367F0;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Penganggaran -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 dashboard-card">
                    <div class="card-body py-4 position-relative">
                        <div class="card-indicator" style="background:#28C76F;"></div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h1 class="fw-bold mb-0 card-number">{{ $countPenganggaran }}</h1>
                                <p class="text-muted mb-0 card-label">Penganggaran</p>
                            </div>
                            <i class="ti ti-clipboard-check card-icon" style="color:#28C76F;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Realisasi -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 dashboard-card">
                    <div class="card-body py-4 position-relative">
                        <div class="card-indicator" style="background:#EA5455;"></div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h1 class="fw-bold mb-0 card-number">{{ $countRealisasi }}</h1>
                                <p class="text-muted mb-0 card-label">Realisasi</p>
                            </div>
                            <i class="ti ti-chart-line card-icon" style="color:#EA5455;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row Charts --}}
        <div class="row">
            <!-- Grafik Perencanaan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 chart-card">
                    <div class="card-header bg-white py-3 chart-header">
                        <h5 class="mb-0 fw-bold text-dark">Grafik Perencanaan Tahun {{ date('Y') }}</h5>
                    </div>
                    <div class="card-body p-3 chart-container">
                        <canvas id="planningChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik Monitoring -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 chart-card">
                    <div class="card-header bg-white py-3 chart-header">
                        <h5 class="mb-0 fw-bold text-dark">Grafik Monitoring Tahun {{ date('Y') }}</h5>
                    </div>
                    <div class="card-body p-3 chart-container">
                        <canvas id="monitoringChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Grafik Penganggaran -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 chart-card">
                    <div class="card-header bg-white py-3 chart-header">
                        <h5 class="mb-0 fw-bold text-dark">Grafik Penganggaran Tahun {{ date('Y') }}</h5>
                    </div>
                    <div class="card-body p-3 chart-container">
                        <canvas id="budgetChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik Realisasi -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 chart-card">
                    <div class="card-header bg-white py-3 chart-header">
                        <h5 class="mb-0 fw-bold text-dark">Grafik Realisasi Tahun {{ date('Y') }}</h5>
                    </div>
                    <div class="card-body p-3 chart-container">
                        <canvas id="realizationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .dashboard-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .card-indicator {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            border-radius: 0 0 8px 8px;
        }

        .card-number {
            font-size: 3rem;
            color: #333;
        }

        .card-label {
            font-size: 1rem;
        }

        .card-icon {
            font-size: 3rem;
        }

        .chart-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .chart-header {
            border-bottom: 1px solid #e0e0e0;
        }

        .chart-container {
            height: 350px;
        }

        @media (max-width: 768px) {
            .card-number {
                font-size: 2rem;
            }

            .card-icon {
                font-size: 2rem;
            }

            .chart-container {
                height: 300px;
            }
        }
    </style>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Data dari controller
        const planningData = @json($monthlyPlanning);
        const completedData = @json($monthlyCompleted);
        const ongoingData = @json($monthlyOngoing);
        const plannedData = @json($monthlyPlanned);
        const penganggaranData = @json($monthlyPenganggaran);
        const realisasiData = @json($monthlyRealisasi);

        // Chart Perencanaan (Bar)
        const planningCtx = document.getElementById('planningChart').getContext('2d');
        new Chart(planningCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Perencanaan',
                    data: planningData,
                    backgroundColor: 'rgba(115, 103, 240, 0.8)',
                    borderColor: '#7367F0',
                    borderWidth: 1,
                    barThickness: 20,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 14
                        },
                        padding: 10
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                }
            }
        });

        // Chart Monitoring (Line)
        const monitoringCtx = document.getElementById('monitoringChart').getContext('2d');
        new Chart(monitoringCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                        label: 'Selesai',
                        data: completedData,
                        borderColor: '#28C76F',
                        backgroundColor: 'rgba(40,199,111,0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#28C76F',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Berlangsung',
                        data: ongoingData,
                        borderColor: '#FF9F43',
                        backgroundColor: 'rgba(255,159,67,0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#FF9F43',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Terencana',
                        data: plannedData,
                        borderColor: '#7367F0',
                        backgroundColor: 'rgba(115,103,240,0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#7367F0',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#666',
                            font: {
                                size: 12
                            },
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 14
                        },
                        padding: 10,
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false
                }
            }
        });

        // Chart Penganggaran (Bar)
        const budgetCtx = document.getElementById('budgetChart').getContext('2d');
        new Chart(budgetCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Penganggaran',
                    data: penganggaranData,
                    backgroundColor: 'rgba(40, 199, 111, 0.8)',
                    borderColor: '#28C76F',
                    borderWidth: 1,
                    barThickness: 20,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                }
            }
        });

        // Chart Realisasi (Line)
        const realizationCtx = document.getElementById('realizationChart').getContext('2d');
        new Chart(realizationCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Realisasi',
                    data: realisasiData,
                    borderColor: '#EA5455',
                    backgroundColor: 'rgba(234,84,85,0.1)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#EA5455',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                }
            }
        });
    </script>
@endsection