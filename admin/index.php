<?php
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';

Auth::requireAdmin();

include 'partials/header.php';
include 'partials/sidebar.php';

$db = new Database();
$conn = $db->connect();

/* Totals */
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_licenses = $conn->query("SELECT COUNT(*) FROM licenses")->fetchColumn();

/* Total revenue */
$total_revenue = $conn->query("SELECT SUM(amount) FROM orders WHERE status='paid'")->fetchColumn();
$total_revenue = $total_revenue ?: 0;

/* This month revenue */
$this_month = date('Y-m');
$stmt = $conn->prepare("
    SELECT SUM(amount) 
    FROM orders 
    WHERE status='paid' 
    AND DATE_FORMAT(created_at, '%Y-%m')=?
");
$stmt->execute([$this_month]);
$monthly_revenue = $stmt->fetchColumn();
$monthly_revenue = $monthly_revenue ?: 0;

/* Revenue by month */
$chart_stmt = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
           SUM(amount) as revenue
    FROM orders
    WHERE status='paid'
    GROUP BY month
    ORDER BY month ASC
");

$months = [];
$revenues = [];

while ($row = $chart_stmt->fetch(PDO::FETCH_ASSOC)) {
    $months[] = $row['month'];
    $revenues[] = $row['revenue'];
}
?>

<!-- MAIN CONTENT -->
<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">Admin Overview</h1>

<!-- Metrics -->
<div class="grid grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Total Users</p>
        <h3 class="text-2xl font-bold"><?= $total_users ?></h3>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Total Licenses</p>
        <h3 class="text-2xl font-bold"><?= $total_licenses ?></h3>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Total Revenue</p>
        <h3 class="text-2xl font-bold">
            $<?= number_format($total_revenue,2) ?>
        </h3>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">This Month</p>
        <h3 class="text-2xl font-bold text-green-600">
            $<?= number_format($monthly_revenue,2) ?>
        </h3>
    </div>

</div>

<!-- Revenue Chart -->
<div class="bg-white p-8 rounded shadow">
    <h2 class="text-xl font-semibold mb-6">Revenue Analytics</h2>
    <canvas id="revenueChart"></canvas>
</div>

</div> <!-- END flex-1 -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('revenueChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($months); ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode($revenues); ?>,
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,0.1)',
            tension: 0.3,
            fill: true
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

</div> <!-- END flex -->
</body>
</html>
