<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Data</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
</head>
<body>
<?php
session_start();
require 'includes/dbhandler.inc.php'; 

$weeklySales = [];
$sql = "SELECT WEEK(order_date) AS week, SUM(price * quantity) AS total_sales
        FROM order_items
        JOIN orders ON order_items.order_id = orders.order_id
        WHERE YEAR(order_date) = YEAR(CURDATE())
        GROUP BY WEEK(order_date)";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $weeklySales[$row['week']] = $row['total_sales'];
}

$monthlySales = [];
$sql = "SELECT MONTH(order_date) AS month, SUM(price * quantity) AS total_sales
        FROM order_items
        JOIN orders ON order_items.order_id = orders.order_id
        WHERE YEAR(order_date) = YEAR(CURDATE())
        GROUP BY MONTH(order_date)";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $monthlySales[$row['month']] = $row['total_sales'];
}

$yearlySales = [];
$sql = "SELECT YEAR(order_date) AS year, SUM(price * quantity) AS total_sales
        FROM order_items
        JOIN orders ON order_items.order_id = orders.order_id
        GROUP BY YEAR(order_date)";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $yearlySales[$row['year']] = $row['total_sales'];
}

?>

    <h2>Weekly Sales Data</h2>
    <canvas id="weeklyChart" style="width:100%;max-width:800px"></canvas>
    <h2>Monthly Sales Data</h2>
    <canvas id="monthlyChart" style="width:100%;max-width:800px"></canvas>
    <h2>Yearly Sales Data</h2>
    <canvas id="yearlyChart" style="width:100%;max-width:800px"></canvas>


    <script>
        const weeklyLabels = <?= json_encode(array_keys($weeklySales)); ?>;
        const weeklyData = <?= json_encode(array_values($weeklySales)); ?>;
        const monthlyLabels = <?= json_encode(array_keys($monthlySales)); ?>;
        const monthlyData = <?= json_encode(array_values($monthlySales)); ?>;
        const yearlyLabels = <?= json_encode(array_keys($yearlySales)); ?>;
        const yearlyData = <?= json_encode(array_values($yearlySales)); ?>;

        createChart('weeklyChart', 'Weekly Sales', weeklyLabels, weeklyData, 'rgba(75, 192, 192, 0.2)', 'rgba(75, 192, 192, 1)');
        createChart('monthlyChart', 'Monthly Sales', monthlyLabels, monthlyData, 'rgba(54, 162, 235, 0.2)', 'rgba(54, 162, 235, 1)');
        createChart('yearlyChart', 'Yearly Sales', yearlyLabels, yearlyData, 'rgba(255, 206, 86, 0.2)', 'rgba(255, 206, 86, 1)');


        function createChart(chartId, label, labels, data, bgColor, borderColor) {
            const ctx = document.getElementById(chartId).getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: label,
                        data: data,
                        backgroundColor: bgColor,
                        borderColor: borderColor,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{ ticks: { beginAtZero: true } }]
                    },
                    title: {
                        display: true,
                        text: label
                    }
                }
            });
        }
    </script>
      
</body>
</html>
