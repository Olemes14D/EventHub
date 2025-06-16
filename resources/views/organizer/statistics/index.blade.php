@extends('layouts.organizer')

@section('title', 'Statistiques et Analytics')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Statistiques</h1>
        <div class="flex space-x-3">
            <select id="eventFilter" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="">Tous les événements</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}">{{ $event->title }}</option>
                @endforeach
            </select>
            <select id="periodFilter" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="7">7 derniers jours</option>
                <option value="30" selected>30 derniers jours</option>
                <option value="90">90 derniers jours</option>
                <option value="365">1 an</option>
            </select>
            <button onclick="exportStats()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-download mr-2"></i>Exporter
            </button>
        </div>
    </div>

    <!-- KPIs principaux -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Événements organisés</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_events'] }}</p>
                    <p class="text-sm text-green-600">
                        <i class="fas fa-arrow-up"></i> +{{ $stats['events_growth'] }}% ce mois
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-ticket-alt text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Tickets vendus</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_tickets_sold']) }}</p>
                    <p class="text-sm text-green-600">
                        <i class="fas fa-arrow-up"></i> +{{ $stats['tickets_growth'] }}% ce mois
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-euro-sign text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Revenus totaux</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_revenue'], 0) }}€</p>
                    <p class="text-sm text-green-600">
                        <i class="fas fa-arrow-up"></i> +{{ $stats['revenue_growth'] }}% ce mois
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-eye text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Vues totales</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_views']) }}</p>
                    <p class="text-sm text-green-600">
                        <i class="fas fa-arrow-up"></i> +{{ $stats['views_growth'] }}% ce mois
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques principaux -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Évolution des ventes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Évolution des ventes</h3>
                <div class="flex space-x-2">
                    <button onclick="toggleChart('sales', 'revenue')" class="text-sm px-3 py-1 bg-blue-100 text-blue-600 rounded">Revenus</button>
                    <button onclick="toggleChart('sales', 'tickets')" class="text-sm px-3 py-1 bg-gray-100 text-gray-600 rounded">Tickets</button>
                </div>
            </div>
            <canvas id="salesChart" height="300"></canvas>
        </div>

        <!-- Répartition par catégorie -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Répartition par catégorie</h3>
            <canvas id="categoryChart" height="300"></canvas>
        </div>
    </div>

    <!-- Tableaux détaillés -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Top événements -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top événements</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-sm font-medium text-gray-600">Événement</th>
                            <th class="text-right py-2 text-sm font-medium text-gray-600">Tickets</th>
                            <th class="text-right py-2 text-sm font-medium text-gray-600">Revenus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topEvents as $event)
                        <tr class="border-b">
                            <td class="py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $event->title }}</div>
                                <div class="text-xs text-gray-500">{{ $event->start_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-right py-3 text-sm text-gray-900">{{ $event->tickets_sold }}</td>
                            <td class="text-right py-3 text-sm font-medium text-gray-900">{{ number_format($event->revenue, 0) }}€</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sources de trafic -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Sources de trafic</h3>
            <div class="space-y-4">
                @foreach($trafficSources as $source)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $source['color'] }}"></div>
                        <span class="text-sm text-gray-700">{{ $source['name'] }}</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">{{ number_format($source['visits']) }}</div>
                        <div class="text-xs text-gray-500">{{ $source['percentage'] }}%</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Analytics avancés -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Taux de conversion -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Taux de conversion</h3>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $stats['conversion_rate'] }}%</div>
                <p class="text-sm text-gray-600">Visiteurs → Acheteurs</p>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Vues d'événement</span>
                    <span class="font-medium">{{ number_format($stats['event_views']) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Commandes</span>
                    <span class="font-medium">{{ number_format($stats['orders']) }}</span>
                </div>
            </div>
        </div>

        <!-- Panier moyen -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Panier moyen</h3>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">{{ number_format($stats['average_order'], 0) }}€</div>
                <p class="text-sm text-gray-600">Par commande</p>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tickets/commande</span>
                    <span class="font-medium">{{ $stats['avg_tickets_per_order'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Prix moyen ticket</span>
                    <span class="font-medium">{{ number_format($stats['avg_ticket_price'], 2) }}€</span>
                </div>
            </div>
        </div>

        <!-- Satisfaction client -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Engagement</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Messages reçus</span>
                        <span class="font-medium">{{ $stats['messages_count'] }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ min($stats['messages_count'] / 10 * 100, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique temporel détaillé -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Analyse temporelle</h3>
            <div class="flex space-x-2">
                <button onclick="setTimeRange('day')" class="text-sm px-3 py-1 bg-gray-100 text-gray-600 rounded">Jour</button>
                <button onclick="setTimeRange('week')" class="text-sm px-3 py-1 bg-blue-100 text-blue-600 rounded">Semaine</button>
                <button onclick="setTimeRange('month')" class="text-sm px-3 py-1 bg-gray-100 text-gray-600 rounded">Mois</button>
            </div>
        </div>
        <canvas id="timeAnalysisChart" height="400"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Configuration Chart.js
Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = '#6B7280';

// Données pour les graphiques
const salesData = @json($chartData['sales']);
const categoryData = @json($chartData['categories']);
const timeAnalysisData = @json($chartData['timeAnalysis']);

// Graphique des ventes
let salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: salesData.labels,
        datasets: [{
            label: 'Revenus (€)',
            data: salesData.revenue,
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + '€';
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Graphique des catégories
const categoryChart = new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: categoryData.labels,
        datasets: [{
            data: categoryData.values,
            backgroundColor: [
                '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
                '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    }
});

// Graphique d'analyse temporelle
let timeAnalysisChart = new Chart(document.getElementById('timeAnalysisChart'), {
    type: 'bar',
    data: {
        labels: timeAnalysisData.labels,
        datasets: [{
            label: 'Vues',
            data: timeAnalysisData.views,
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: '#3B82F6',
            borderWidth: 1
        }, {
            label: 'Ventes',
            data: timeAnalysisData.sales,
            backgroundColor: 'rgba(16, 185, 129, 0.5)',
            borderColor: '#10B981',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Fonctions de contrôle
function toggleChart(chartType, dataType) {
    if (chartType === 'sales') {
        const newData = dataType === 'revenue' ? salesData.revenue : salesData.tickets;
        const label = dataType === 'revenue' ? 'Revenus (€)' : 'Tickets vendus';
        const color = dataType === 'revenue' ? '#3B82F6' : '#10B981';

        salesChart.data.datasets[0].data = newData;
        salesChart.data.datasets[0].label = label;
        salesChart.data.datasets[0].borderColor = color;
        salesChart.data.datasets[0].backgroundColor = color + '1A';
        salesChart.update();

        // Mise à jour des boutons actifs
        document.querySelectorAll(`[onclick*="toggleChart('sales'"]`).forEach(btn => {
            btn.className = 'text-sm px-3 py-1 bg-gray-100 text-gray-600 rounded';
        });
        event.target.className = 'text-sm px-3 py-1 bg-blue-100 text-blue-600 rounded';
    }
}

function setTimeRange(range) {
    // Mise à jour des données selon la plage
    fetch(`/organizer/statistics/time-analysis?range=${range}`)
        .then(response => response.json())
        .then(data => {
            timeAnalysisChart.data.labels = data.labels;
            timeAnalysisChart.data.datasets[0].data = data.views;
            timeAnalysisChart.data.datasets[1].data = data.sales;
            timeAnalysisChart.update();
        });

    // Mise à jour des boutons actifs
    document.querySelectorAll(`[onclick*="setTimeRange"]`).forEach(btn => {
        btn.className = 'text-sm px-3 py-1 bg-gray-100 text-gray-600 rounded';
    });
    event.target.className = 'text-sm px-3 py-1 bg-blue-100 text-blue-600 rounded';
}

// Filtres en temps réel
document.getElementById('eventFilter').addEventListener('change', function() {
    updateStatistics();
});

document.getElementById('periodFilter').addEventListener('change', function() {
    updateStatistics();
});

function updateStatistics() {
    const eventId = document.getElementById('eventFilter').value;
    const period = document.getElementById('periodFilter').value;

    fetch(`/organizer/statistics?event_id=${eventId}&period=${period}`)
        .then(response => response.json())
        .then(data => {
            // Mise à jour des KPIs
            updateKPIs(data.stats);

            // Mise à jour des graphiques
            updateCharts(data.chartData);
        });
}

function updateKPIs(stats) {
    // Mise à jour des valeurs principales
    document.querySelector('[data-kpi="events"]').textContent = stats.total_events;
    document.querySelector('[data-kpi="tickets"]').textContent = new Intl.NumberFormat().format(stats.total_tickets_sold);
    document.querySelector('[data-kpi="revenue"]').textContent = new Intl.NumberFormat().format(stats.total_revenue) + '€';
    document.querySelector('[data-kpi="views"]').textContent = new Intl.NumberFormat().format(stats.total_views);
}

function updateCharts(chartData) {
    // Mise à jour du graphique des ventes
    salesChart.data.labels = chartData.sales.labels;
    salesChart.data.datasets[0].data = chartData.sales.revenue;
    salesChart.update();

    // Mise à jour du graphique des catégories
    categoryChart.data.labels = chartData.categories.labels;
    categoryChart.data.datasets[0].data = chartData.categories.values;
    categoryChart.update();
}

// Export des statistiques
function exportStats() {
    const eventId = document.getElementById('eventFilter').value;
    const period = document.getElementById('periodFilter').value;

    window.location.href = `/organizer/statistics/export?event_id=${eventId}&period=${period}`;
}

// Actualisation automatique toutes les 5 minutes
setInterval(updateStatistics, 300000);
</script>
@endpush
@endsection1">
                        <span class="text-gray-600">Événements favoris</span>
                        <span class="font-medium">{{ $stats['favorites'] }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $stats['favorites_percentage'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Taux check-in</span>
                        <span class="font-medium">{{ $stats['checkin_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['checkin_rate'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-
