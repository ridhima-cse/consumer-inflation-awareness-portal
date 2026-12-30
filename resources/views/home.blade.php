<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WPI Dashboard | Consumer Inflation Awareness Portal</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        header {
            background: #12345a;
            color: white;
            padding: 22px 6%;
        }

        header h1 { margin: 0; font-size: 25px; }
        header p { margin-bottom: 0; color: #dbeafe; }

        main { padding: 30px 6%; }

        .section-title { margin-bottom: 20px; }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
        }

        .card, .chart-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .card h3 {
            font-size: 15px;
            color: #64748b;
            margin-top: 0;
        }

        .value {
            font-size: 27px;
            font-weight: bold;
            color: #12345a;
        }

        .chart-box { margin-top: 28px; }

        .chart-container {
            position: relative;
            height: 380px;
        }

        select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 20px;
            min-width: 220px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
        .analysis-section {
    background: white;
    padding: 25px;
    margin: 30px 0;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.analysis-section h2 {
    margin-bottom: 8px;
    color: #1e293b;
}

.analysis-section p {
    color: #64748b;
    margin-bottom: 20px;
}

.table-container {
    width: 100%;
    overflow-x: auto;
}

.analysis-section table {
    width: 100%;
    border-collapse: collapse;
}

.analysis-section th,
.analysis-section td {
    padding: 13px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.analysis-section th {
    background: #1e3a5f;
    color: white;
}

.analysis-section tr:hover {
    background: #f1f5f9;
}
.analysis-section {
    background: #ffffff;
    padding: 25px;
    margin: 25px 0;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
}

.analysis-section h2 {
    color: #1e3a5f;
    margin-bottom: 12px;
}

.analysis-section p {
    color: #475569;
    line-height: 1.7;
}

.table-container {
    width: 100%;
    overflow-x: auto;
}

.analysis-section table {
    width: 100%;
    border-collapse: collapse;
}

.analysis-section th,
.analysis-section td {
    padding: 13px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.analysis-section th {
    background: #1e3a5f;
    color: white;
}

.analysis-section tr:hover {
    background: #f1f5f9;
}
body {
    background: #090d14 !important;
    color: #e2e8f0 !important;
    font-family: 'Segoe UI', sans-serif;
}

header {
    background: #101722 !important;
    color: #f8fafc !important;
    border-bottom: 1px solid #263548;
    padding: 30px 5% !important;
}

main {
    background: #090d14 !important;
}

h1, h2, h3 {
    color: #f1f5f9 !important;
}

p {
    color: #a6b3c4;
}

.card,
section,
.analysis-section,
.source-card {
    background: #151d29 !important;
    color: #e2e8f0 !important;
    border: 1px solid #283548 !important;
    border-radius: 14px !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25) !important;
}

.card {
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
    border-color: #35d0b0 !important;
}

.card h3 {
    color: #94a3b8 !important;
}

.card .value {
    color: #35d0b0 !important;
}

select {
    background: #101722 !important;
    color: #f1f5f9 !important;
    border: 1px solid #35445a !important;
    padding: 12px !important;
    border-radius: 8px !important;
}

table {
    color: #e2e8f0 !important;
}

.analysis-section th {
    background: #202c3b !important;
    color: #35d0b0 !important;
}

.analysis-section td {
    border-bottom: 1px solid #283548 !important;
}

.analysis-section tr:hover {
    background: #202c3b !important;
}

.source-badge {
    background: #12382f !important;
    color: #55e0bb !important;
}

.source-link {
    background: #167d6b !important;
    color: white !important;
    border-radius: 8px;
}

.source-link:hover {
    background: #1da58d !important;
}

footer {
    background: #101722 !important;
    color: #94a3b8 !important;
    border-top: 1px solid #263548;
    padding: 22px !important;
}

a {
    color: #35d0b0;
}

canvas {
    max-width: 100%;
}

/* DARK CHART AND CONTENT PANELS */

.chart-box {
    background: #151d29 !important;
    color: #e2e8f0 !important;
    border: 1px solid #283548 !important;
    border-radius: 16px !important;
    padding: 28px !important;
    margin: 25px 0 !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}

.chart-box h2 {
    color: #f1f5f9 !important;
    margin-bottom: 12px;
}

.chart-box p,
.chart-box label {
    color: #a6b3c4 !important;
}

.chart-container {
    background: #151d29 !important;
    border-radius: 12px;
    padding: 15px 5px;
}

.chart-box select {
    background: #101722 !important;
    color: #f1f5f9 !important;
    border: 1px solid #35445a !important;
}

.analysis-section {
    background: #151d29 !important;
    color: #e2e8f0 !important;
}
.chart-container {
    position: relative !important;
    width: 100% !important;
    height: 420px !important;
    min-height: 420px !important;
    background: #151d29 !important;
    display: block !important;
}

.chart-container canvas {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
}

/* FINAL DASHBOARD POLISH */

.analysis-section p,
.chart-box p {
    color: #b8c5d6 !important;
    line-height: 1.8;
}

.analysis-section h2,
.chart-box h2 {
    color: #f8fafc !important;
    font-weight: 700;
}

.analysis-section table {
    width: 100%;
    border-collapse: collapse;
}

.analysis-section th {
    background: #202c3b;
    color: #35d0b0;
    padding: 15px 18px;
    text-align: left;
}

.analysis-section td {
    padding: 14px 18px;
    color: #dbe5f1;
}

.analysis-section tbody tr:nth-child(even) {
    background: #1a2432;
}

.analysis-section tbody tr:hover {
    background: #253448;
}

footer {
    text-align: center;
    font-size: 13px;
    letter-spacing: 0.5px;
    color: #94a3b8 !important;
}
.clickable-card {
    cursor: pointer;
    transition: all 0.25s ease;
}

.clickable-card:hover {
    transform: translateY(-6px);
    border-color: #35d0b0 !important;
    box-shadow: 0 8px 25px rgba(53,208,176,0.15);
}

.clickable-card.active {
    border: 1px solid #35d0b0 !important;
    box-shadow: 0 0 15px rgba(53,208,176,0.18);
}
.date-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 15px;
    margin: 20px 0;
}

.date-filter label {
    display: block;
    color: #a6b3c4;
    margin-bottom: 7px;
}

.date-filter input {
    background: #101722;
    color: #f1f5f9;
    border: 1px solid #35445a;
    padding: 12px;
    border-radius: 8px;
}

.filter-btn {
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    background: #167d6b;
    color: white;
}

.reset-btn {
    background: #35445a;
}
</style>
<p>
    <strong>Data Source:</strong>
    Office of the Economic Adviser, Ministry of Commerce
    and Industry, Government of India.
</p>

<p>
    <a href="https://eaindustry.nic.in/download_data_2223.asp"
       target="_blank" rel="noopener noreferrer">
        View Official WPI Data
    </a>
</p>
</head>

<body>

<header>
    <h1>Consumer Inflation Awareness Portal</h1>
    <p>Wholesale Price Index (WPI) Analytics Dashboard | Base Year 2022–23</p>
</header>

<main>
    <h2 class="section-title">WPI Overview</h2>

    
<div class="cards">
    @foreach($summaryCards as $card)
       <div class="card clickable-card"
     data-category="{{ $card['name'] }}">
            <h3>{{ $card['name'] }}</h3>

            <div class="value">
                {{ $card['latest'] !== null
                    ? number_format($card['latest'], 2)
                    : 'N/A' }}
            </div>

            <p>Latest available WPI index</p>

            <p>
                <strong>MoM Change:</strong>
                {{ $card['mom'] !== null
                    ? number_format($card['mom'], 2) . '%'
                    : 'N/A' }}
            </p>

            <p>
                <strong>YoY Change:</strong>
                {{ $card['yoy'] !== null
                    ? number_format($card['yoy'], 2) . '%'
                    : 'N/A' }}
            </p>
        </div>
    @endforeach
</div>


    <div class="chart-box">
        <h2>Monthly WPI Trends</h2>
        <div style="margin: 15px 0;">
    <a
        href="{{ route('wpi.export', request()->only(['start_month', 'end_month', 'commodity_search'])) }}"
        class="filter-btn"
        style="display: inline-block; text-decoration: none;"
    >
        Download WPI Data (CSV)
    </a>
</div>
        <p>Compare the movement of major WPI categories over time.</p>
        <form method="GET" action="{{ url('/') }}" class="date-filter">

    <div>
        <label for="start_month">Start Month</label>
        <input
            type="month"
            id="start_month"
            name="start_month"
            value="{{ request('start_month') }}"
        >
    </div>

    <div>
        <label for="end_month">End Month</label>
        <input
            type="month"
            id="end_month"
            name="end_month"
            value="{{ request('end_month') }}"
        >
    </div>

    <button type="submit" class="filter-btn">Apply Filter</button>

    <a href="{{ url('/') }}" class="filter-btn reset-btn">
        Reset
    </a>

</form>
<form method="GET" action="{{ url('/') }}" class="date-filter">

    <div>
        <label for="commodity_search">Search Any Commodity</label>

        <input
            type="text"
            id="commodity_search"
            name="commodity_search"
            list="commodityList"
            placeholder="Type wheat, rice, etc."
            value="{{ $commoditySearch }}"
        >

        <datalist id="commodityList">
            @foreach($allCommodities as $commodity)
                <option value="{{ $commodity->commodity_name }}">
            @endforeach
        </datalist>
    </div>

    <input type="hidden" name="start_month" value="{{ request('start_month') }}">
    <input type="hidden" name="end_month" value="{{ request('end_month') }}">

    <button type="submit" class="filter-btn">
        Search Commodity
    </button>

    <a href="{{ url('/') }}" class="filter-btn reset-btn">
        Clear Search
    </a>

</form>

        <label for="categoryFilter">Select category:</label><br>
        <select id="categoryFilter">
            <option value="all">All Categories</option>
            @foreach($chartDatasets as $dataset)
                <option value="{{ $dataset['label'] }}">
                    {{ $dataset['label'] }}
                </option>
            @endforeach
        </select>

        <div class="chart-container">
            <canvas id="wpiChart"></canvas>
        </div>
    </div>

    <div class="chart-box">
        <h2>About the Data</h2>
        <p>
            This dashboard uses monthly Wholesale Price Index data
            published by the Office of the Economic Adviser,
            Government of India.
        </p>
        <p>
            WPI tracks changes in prices at the wholesale level.
            It is different from the Consumer Price Index (CPI),
            which measures retail-level price changes.
        </p>
    </div>
    <section class="analysis-section">
    <h2>WPI Insights</h2>
    <p>{{ $wpiInsight ?? 'No WPI insights available yet.' }}</p>
</section>
    <section class="analysis-section">
    <h2>Monthly WPI Analysis</h2>
    <p>Month-wise Wholesale Price Index for All Commodities</p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>WPI Index</th>
                    <th>MoM Change (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthlyAnalysis as $record)
                    <tr>
                        <td>{{ $record['month'] }}</td>
                        <td>{{ number_format($record['index'], 2) }}</td>
                        <td>
                            {{ $record['mom'] !== null
                                ? number_format($record['mom'], 2) . '%'
                                : 'N/A' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
</main>

<footer>
    Winter Internship Project | WPI Data Analytics Dashboard
</footer>

<script>
    const labels = @json($chartLabels);
    const originalDatasets = @json($chartDatasets);
    const searchedCommodityDataset = @json($commoditySearchDataset);

    const ctx = document.getElementById('wpiChart');

const chart = new Chart(ctx, {
    type: 'line',

    data: {
        labels: labels,
        datasets: (
    searchedCommodityDataset
        ? [...originalDatasets, searchedCommodityDataset]
        : originalDatasets
).map(dataset => ({
    label: dataset.label,
    data: dataset.data,
    borderWidth: 2,
    tension: 0.3,
    fill: false
}))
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
                position: 'bottom',
                labels: {
                    color: '#e2e8f0',
                    padding: 20
                }
            }
        },

        scales: {
            y: {
                beginAtZero: false,
                title: {
                    display: true,
                    text: 'WPI Index Value',
                    color: '#cbd5e1'
                },
                ticks: {
                    color: '#94a3b8'
                },
                grid: {
                    color: '#283548'
                }
            },

            x: {
                title: {
                    display: true,
                    text: 'Month',
                    color: '#cbd5e1'
                },
                ticks: {
                    color: '#94a3b8'
                },
                grid: {
                    color: '#283548'
                }
            }
        }
    }
});
   
const categoryFilter = document.getElementById('categoryFilter');

// Update the chart when the dropdown changes
categoryFilter.addEventListener('change', function () {
    const selected = this.value;

    chart.data.datasets.forEach(dataset => {
        dataset.hidden = selected !== 'all' && dataset.label !== selected;
    });

    chart.update();
});

// Make summary cards clickable
document.querySelectorAll('.clickable-card').forEach(card => {
    card.addEventListener('click', function () {
        const selectedCategory = this.dataset.category.trim().toLowerCase();

        const matchingOption = Array.from(categoryFilter.options).find(option =>
            option.value.trim().toLowerCase() === selectedCategory ||
            option.textContent.trim().toLowerCase() === selectedCategory
        );

        if (!matchingOption) {
            console.warn('No matching chart category:', this.dataset.category);
            return;
        }

        categoryFilter.value = matchingOption.value;
        categoryFilter.dispatchEvent(new Event('change'));

        document.querySelectorAll('.clickable-card').forEach(item => {
            item.classList.remove('active');
        });

        this.classList.add('active');

        document.querySelector('.chart-box').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
});

</script>

</body>
</html>
