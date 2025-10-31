<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user = getUserData($db, $_SESSION['user_id']);

// Get optimization data
$products = $db->fetchAll("SELECT * FROM products WHERE created_by = ?", [$_SESSION['user_id']]);
$resources = $db->fetchAll("SELECT * FROM resources WHERE created_by = ?", [$_SESSION['user_id']]);
$constraints = $db->fetchAll("
    SELECT c.*, p.product_name, res.resource_name 
    FROM constraints c
    JOIN products p ON c.product_id = p.id
    JOIN resources res ON c.resource_id = res.id
    WHERE p.created_by = ?
", [$_SESSION['user_id']]);

$results = $db->fetchAll("
    SELECT r.*, p.product_name, p.profit 
    FROM results r 
    JOIN products p ON r.product_id = p.id 
    WHERE p.created_by = ? 
    ORDER BY r.created_at DESC
", [$_SESSION['user_id']]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mathematical Dashboard - PPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']]
            }
        };
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-calculator me-2"></i>PPOS - Mathematical Dashboard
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
                            <a class="nav-link active" href="mathematical_dashboard.php">
                                <i class="fas fa-calculator me-2"></i>Mathematical Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="optimize/index.php">
                                <i class="fas fa-chart-line me-2"></i>Optimize
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="results/index.php">
                                <i class="fas fa-chart-bar me-2"></i>Results
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Mathematical Analysis Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="optimize/index.php" class="btn btn-primary">
                            <i class="fas fa-calculator me-2"></i>Run Optimization
                        </a>
                    </div>
                </div>

                <?php if (empty($products) || empty($resources) || empty($constraints)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calculator fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No optimization data found</h5>
                        <p class="text-muted">Please add products, resources, and constraints to see mathematical analysis.</p>
                        <a href="optimize/index.php" class="btn btn-primary">
                            <i class="fas fa-calculator me-2"></i>Run Optimization
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Mathematical Methods Tabs -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <ul class="nav nav-tabs" id="mathTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="formulation-tab" data-bs-toggle="tab" data-bs-target="#formulation" type="button" role="tab">
                                        <i class="fas fa-edit me-2"></i>Problem Formulation
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="graphical-tab" data-bs-toggle="tab" data-bs-target="#graphical" type="button" role="tab">
                                        <i class="fas fa-chart-area me-2"></i>Graphical Method
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="simplex-tab" data-bs-toggle="tab" data-bs-target="#simplex" type="button" role="tab">
                                        <i class="fas fa-table me-2"></i>Simplex Method
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="dual-tab" data-bs-toggle="tab" data-bs-target="#dual" type="button" role="tab">
                                        <i class="fas fa-exchange-alt me-2"></i>Dual Program
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="sensitivity-tab" data-bs-toggle="tab" data-bs-target="#sensitivity" type="button" role="tab">
                                        <i class="fas fa-chart-line me-2"></i>Sensitivity Analysis
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tab Content -->
                    <div class="tab-content" id="mathTabContent">
                        <!-- Problem Formulation Tab -->
                        <div class="tab-pane fade show active" id="formulation" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Linear Programming Problem Formulation</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Decision Variables:</h6>
                                                    <div class="math-container">
                                                        <?php foreach ($products as $index => $product): ?>
                                                        <p>$x_{<?php echo $index + 1; ?>}$ = Number of <?php echo htmlspecialchars($product['product_name']); ?> to produce</p>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    
                                                    <h6 class="mt-4">Objective Function:</h6>
                                                    <div class="math-container">
                                                        <p>Maximize: $Z = <?php 
                                                        $objTerms = [];
                                                        foreach ($products as $index => $product) {
                                                            $objTerms[] = $product['profit'] . 'x_' . ($index + 1);
                                                        }
                                                        echo implode(' + ', $objTerms);
                                                        ?>$</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Constraints:</h6>
                                                    <div class="math-container">
                                                        <?php 
                                                        $constraintIndex = 1;
                                                        foreach ($resources as $resource): 
                                                            $constraintTerms = [];
                                                            foreach ($products as $pIndex => $product) {
                                                                $usage = 0;
                                                                foreach ($constraints as $constraint) {
                                                                    if ($constraint['product_id'] == $product['id'] && $constraint['resource_id'] == $resource['id']) {
                                                                        $usage = $constraint['usage_amount'];
                                                                        break;
                                                                    }
                                                                }
                                                                if ($usage > 0) {
                                                                    $constraintTerms[] = $usage . 'x_' . ($pIndex + 1);
                                                                }
                                                            }
                                                            if (!empty($constraintTerms)):
                                                        ?>
                                                        <p>$<?php echo implode(' + ', $constraintTerms); ?> \leq <?php echo $resource['available_amount']; ?>$ (<?php echo htmlspecialchars($resource['resource_name']); ?>)</p>
                                                        <?php 
                                                        $constraintIndex++;
                                                        endif;
                                                        endforeach; 
                                                        ?>
                                                        <p>$x_1, x_2, \ldots, x_{<?php echo count($products); ?>} \geq 0$ (Non-negativity)</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Graphical Method Tab -->
                        <div class="tab-pane fade" id="graphical" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Graphical Solution</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="graphicalChart" width="400" height="400"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Feasible Region Analysis</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="math-container">
                                                <h6>Constraint Lines:</h6>
                                                <?php 
                                                $lineIndex = 1;
                                                foreach ($resources as $resource): 
                                                    $constraintTerms = [];
                                                    foreach ($products as $pIndex => $product) {
                                                        $usage = 0;
                                                        foreach ($constraints as $constraint) {
                                                            if ($constraint['product_id'] == $product['id'] && $constraint['resource_id'] == $resource['id']) {
                                                                $usage = $constraint['usage_amount'];
                                                                break;
                                                            }
                                                        }
                                                        if ($usage > 0) {
                                                            $constraintTerms[] = $usage . 'x_' . ($pIndex + 1);
                                                        }
                                                    }
                                                    if (!empty($constraintTerms)):
                                                ?>
                                                <p>Line <?php echo $lineIndex; ?>: $<?php echo implode(' + ', $constraintTerms); ?> = <?php echo $resource['available_amount']; ?>$</p>
                                                <?php 
                                                $lineIndex++;
                                                endif;
                                                endforeach; 
                                                ?>
                                                
                                                <h6 class="mt-4">Corner Points:</h6>
                                                <div id="cornerPoints">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                                
                                                <h6 class="mt-4">Optimal Solution:</h6>
                                                <div id="optimalSolution">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Simplex Method Tab -->
                        <div class="tab-pane fade" id="simplex" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Simplex Method Solution</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="math-container">
                                                <h6>Initial Simplex Tableau:</h6>
                                                <div id="initialTableau">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                                
                                                <h6 class="mt-4">Iterations:</h6>
                                                <div id="simplexIterations">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                                
                                                <h6 class="mt-4">Final Solution:</h6>
                                                <div id="finalSolution">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dual Program Tab -->
                        <div class="tab-pane fade" id="dual" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Dual Linear Programming Problem</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="math-container">
                                                <h6>Dual Variables:</h6>
                                                <p>$y_1, y_2, \ldots, y_{<?php echo count($resources); ?>}$ = Shadow prices for resources</p>
                                                
                                                <h6 class="mt-4">Dual Objective Function:</h6>
                                                <p>Minimize: $W = <?php 
                                                $dualTerms = [];
                                                foreach ($resources as $index => $resource) {
                                                    $dualTerms[] = $resource['available_amount'] . 'y_' . ($index + 1);
                                                }
                                                echo implode(' + ', $dualTerms);
                                                ?>$</p>
                                                
                                                <h6 class="mt-4">Dual Constraints:</h6>
                                                <?php foreach ($products as $pIndex => $product): ?>
                                                <p>$<?php 
                                                $dualConstraintTerms = [];
                                                foreach ($resources as $rIndex => $resource) {
                                                    $usage = 0;
                                                    foreach ($constraints as $constraint) {
                                                        if ($constraint['product_id'] == $product['id'] && $constraint['resource_id'] == $resource['id']) {
                                                            $usage = $constraint['usage_amount'];
                                                            break;
                                                        }
                                                    }
                                                    if ($usage > 0) {
                                                        $dualConstraintTerms[] = $usage . 'y_' . ($rIndex + 1);
                                                    }
                                                }
                                                echo implode(' + ', $dualConstraintTerms);
                                                ?> \geq <?php echo $product['profit']; ?>$ (<?php echo htmlspecialchars($product['product_name']); ?>)</p>
                                                <?php endforeach; ?>
                                                
                                                <h6 class="mt-4">Shadow Prices:</h6>
                                                <div id="shadowPrices">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sensitivity Analysis Tab -->
                        <div class="tab-pane fade" id="sensitivity" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Objective Function Sensitivity</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="sensitivityChart" width="400" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Right-Hand Side Sensitivity</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="math-container">
                                                <h6>Allowable Ranges:</h6>
                                                <div id="allowableRanges">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
                                                
                                                <h6 class="mt-4">Reduced Costs:</h6>
                                                <div id="reducedCosts">
                                                    <!-- Will be populated by JavaScript -->
                                                </div>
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
    <script src="assets/js/mathematical_analysis.js"></script>
    <script>
        // Initialize mathematical analysis when page loads
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($products) && !empty($resources) && !empty($constraints)): ?>
            const mathAnalysis = new MathematicalAnalysis();
            
            // Prepare data for analysis
            const analysisData = {
                products: <?php echo json_encode($products); ?>,
                resources: <?php echo json_encode($resources); ?>,
                constraints: <?php echo json_encode($constraints); ?>,
                results: <?php echo json_encode($results); ?>
            };

            // Initialize all mathematical methods
            mathAnalysis.initializeGraphicalMethod(analysisData);
            mathAnalysis.initializeSimplexMethod(analysisData);
            mathAnalysis.initializeDualProgram(analysisData);
            mathAnalysis.initializeSensitivityAnalysis(analysisData);

            // Store analysis instance globally
            window.mathAnalysis = mathAnalysis;
            <?php endif; ?>
        });
    </script>
</body>
</html>
