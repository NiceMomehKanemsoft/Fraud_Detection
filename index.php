<?php
include 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Detection System - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h4><i class="fas fa-shield-alt"></i> Fraud Detection System</h4>
                <div class="user-info">
                    <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="user-role"><?php echo ucfirst($_SESSION['role']); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="nav">
            <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="process.php"><i class="fas fa-chart-line"></i> View Results</a>
            <a href="check_single.php"><i class="fas fa-search"></i> Single Check</a>
        </div>

        <!-- Upload Card -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-upload"></i> Upload Transaction Data</h5>
                <p class="card-subtitle">Upload CSV files for fraud analysis</p>
            </div>
            <form action="upload.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="csv_file"><i class="fas fa-file-csv"></i> Select CSV File:</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required>
                        <div class="file-input-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-analytics"></i> Upload & Analyze</button>
            </form>
        </div>

        <!-- Instructions Card -->
        <div class="card info-card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> CSV Format Requirements</h5>
            </div>
            <div class="requirements-list">
                <div class="requirement-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Required Columns:</strong>
                        <code>transaction_type, amount, old_balance, new_balance</code>
                    </div>
                </div>
                <div class="requirement-item">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                        <strong>Example:</strong>
                        <code>CASH_OUT, 1500000, 2000000, 500000</code>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <?php
        include 'db_connect.php';
        try {
            $total_stmt = $pdo->query("SELECT COUNT(*) as total FROM transactions");
            $total = $total_stmt->fetch()['total'];
            
            $fraud_stmt = $pdo->query("SELECT COUNT(*) as fraud FROM transactions WHERE is_fraud = 1");
            $fraud = $fraud_stmt->fetch()['fraud'];
            
            $legit = $total - $fraud;
        } catch(PDOException $e) {
            $total = $fraud = $legit = 0;
        }
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-database"></i></div>
                <div class="stat-number stat-total"><?php echo number_format($total); ?></div>
                <div class="stat-label">Total Transactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon fraud-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-number stat-fraud"><?php echo number_format($fraud); ?></div>
                <div class="stat-label">Fraudulent</div>
                <div class="stat-percentage"><?php echo $total > 0 ? round(($fraud/$total)*100, 1) : 0; ?>%</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon legit-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number stat-legit"><?php echo number_format($legit); ?></div>
                <div class="stat-label">Legitimate</div>
                <div class="stat-percentage"><?php echo $total > 0 ? round(($legit/$total)*100, 1) : 0; ?>%</div>
            </div>
        </div>
    </div>
</body>
</html>