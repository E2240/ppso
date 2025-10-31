<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user = getUserData($db, $_SESSION['user_id']);
$results = $db->fetchAll("
    SELECT r.*, p.product_name, p.profit 
    FROM results r 
    JOIN products p ON r.product_id = p.id 
    WHERE p.created_by = ? 
    ORDER BY r.created_at DESC
", [$_SESSION['user_id']]);

$resourceUtilization = calculateResourceUtilization($db, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Charts - PPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-industry me-2"></i>PPOS - Advanced Charts
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?php echo htmlspecialchars($user['username']); ?>!
                </span>
                <a class="nav-link" href="auth/logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="results/index.php">
                                <i class="fas fa-chart-bar me-2"></i>Basic Results
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="charts_demo.php">
                                <i class="fas fa-chart-line me-2"></i>Advanced Charts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="optimize/index.php">
                                <i class="fas fa-calculator me-2"></i>Optimize
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Advanced Visualization Methods</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="optimize/index.php" class="btn btn-primary">
                            <i class="fas fa-calculator me-2"></i>Run New Optimization
                        </a>
                    </div>
                </div>

                <?php if (empty($results)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No optimization results found</h5>
                        <p class="text-muted">Run your first optimization to see advanced charts here.</p>
                        <a href="optimize/index.php" class="btn btn-primary">
                            <i class="fas fa-calculator me-2"></i>Run Optimization
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Chart Selection Tabs -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <ul class="nav nav-tabs" id="chartTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profit-tab" data-bs-toggle="tab" data-bs-target="#profit" type="button" role="tab">
                                        <i class="fas fa-chart-line me-2"></i>Profit Analysis
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="efficiency-tab" data-bs-toggle="tab" data-bs-target="#efficiency" type="button" role="tab">
                                        <i class="fas fa-radar me-2"></i>Resource Efficiency
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="mix-tab" data-bs-toggle="tab" data-bs-target="#mix" type="button" role="tab">
                                        <i class="fas fa-chart-pie me-2"></i>Production Mix
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="scatter-tab" data-bs-toggle="tab" data-bs-target="#scatter" type="button" role="tab">
                                        <i class="fas fa-chart-scatter me-2"></i>Profit vs Resources
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="constraint-tab" data-bs-toggle="tab" data-bs-target="#constraint" type="button" role="tab">
                                        <i class="fas fa-chart-bar me-2"></i>Constraint Analysis
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bubble-tab" data-bs-toggle="tab" data-bs-target="#bubble" type="button" role="tab">
                                        <i class="fas fa-circle me-2"></i>Profit Margins
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tab Content -->
                    <div class="tab-content" id="chartTabContent">
                        <!-- Profit Analysis Tab -->
                        <div class="tab-pane fade show active" id="profit" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Profit Analysis by Product</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="profitChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resource Efficiency Tab -->
                        <div class="tab-pane fade" id="efficiency" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Resource Efficiency Analysis</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="efficiencyChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Production Mix Tab -->
                        <div class="tab-pane fade" id="mix" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Production Mix Distribution</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="mixChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scatter Plot Tab -->
                        <div class="tab-pane fade" id="scatter" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Profit vs Resource Usage Analysis</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="scatterChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Constraint Analysis Tab -->
                        <div class="tab-pane fade" id="constraint" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Resource Constraint Analysis</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="constraintChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bubble Chart Tab -->
                        <div class="tab-pane fade" id="bubble" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Profit Margin Analysis</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="bubbleChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Chart Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h4 class="text-primary">7</h4>
                                                <p class="text-muted">Chart Types</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h4 class="text-success">Interactive</h4>
                                                <p class="text-muted">Hover Effects</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h4 class="text-info">Responsive</h4>
                                                <p class="text-muted">Mobile Ready</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h4 class="text-warning">Real-time</h4>
                                                <p class="text-muted">Live Updates</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/charts.js"></script>
    <script>
        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($results)): ?>
            const pposCharts = new PPOSCharts();
            
            // Prepare data for charts
            const chartData = {
                products: <?php echo json_encode(array_map(function($r) {
                    return [
                        'name' => $r['product_name'],
                        'quantity' => floatval($r['optimal_quantity']),
                        'profit' => floatval($r['profit']),
                        'totalProfit' => floatval($r['total_profit']),
                        'resourceUsage' => 0 // This would need to be calculated from constraints
                    ];
                }, $results)); ?>,
                resources: <?php echo json_encode(array_map(function($r) {
                    return [
                        'name' => $r['resource_name'],
                        'utilization' => floatval($r['utilization_percentage']),
                        'available' => floatval($r['available_amount']),
                        'used' => floatval($r['used_amount'])
                    ];
                }, $resourceUtilization)); ?>,
                constraints: <?php echo json_encode(array_map(function($r) {
                    return [
                        'name' => $r['resource_name'],
                        'available' => floatval($r['available_amount']),
                        'used' => floatval($r['used_amount'])
                    ];
                }, $resourceUtilization)); ?>
            };

            // Create all charts
            pposCharts.createProfitAnalysisChart('profitChart', chartData);
            pposCharts.createResourceEfficiencyChart('efficiencyChart', chartData);
            pposCharts.createProductionMixChart('mixChart', chartData);
            pposCharts.createProfitResourceScatterChart('scatterChart', chartData);
            pposCharts.createConstraintAnalysisChart('constraintChart', chartData);
            pposCharts.createProfitMarginBubbleChart('bubbleChart', chartData);

            // Store charts instance globally for potential updates
            window.pposCharts = pposCharts;
            <?php endif; ?>
        });
    </script>
</body>
</html>
