<?php
include 'auth.php';
requireLogin();
include 'db_connect.php';

// Get all transactions
try {
    $stmt = $pdo->query("SELECT * FROM transactions ORDER BY date_uploaded DESC");
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate statistics
    $total_count = count($transactions);
    $fraud_count = array_sum(array_column($transactions, 'is_fraud'));
    $legit_count = $total_count - $fraud_count;
} catch(PDOException $e) {
    $transactions = [];
    $total_count = $fraud_count = $legit_count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis Results - Fraud Detection System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h4><i class="fas fa-chart-line"></i> Transaction Analysis Results</h4>
                <div class="user-info">
                    <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="user-role"><?php echo ucfirst($_SESSION['role']); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="nav">
            <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="process.php" class="active"><i class="fas fa-chart-line"></i> View Results</a>
            <a href="check_single.php"><i class="fas fa-search"></i> Single Check</a>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-database"></i></div>
                <div class="stat-number stat-total"><?php echo number_format($total_count); ?></div>
                <div class="stat-label">Total Transactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon fraud-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-number stat-fraud"><?php echo number_format($fraud_count); ?></div>
                <div class="stat-label">Fraudulent</div>
                <div class="stat-percentage"><?php echo $total_count > 0 ? round(($fraud_count/$total_count)*100, 1) : 0; ?>%</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon legit-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number stat-legit"><?php echo number_format($legit_count); ?></div>
                <div class="stat-label">Legitimate</div>
                <div class="stat-percentage"><?php echo $total_count > 0 ? round(($legit_count/$total_count)*100, 1) : 0; ?>%</div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-table"></i> Transaction Details</h5>
                <p class="card-subtitle">Detailed analysis of all processed transactions</p>
            </div>
            <?php if (empty($transactions)): ?>
                <p style="text-align: center; color: #7f8c8d; font-size: 14px; padding: 20px;">
                    No transactions found. Please upload a CSV file first.
                </p>
                <div style="text-align: center;">
                    <a href="index.php" class="btn btn-primary">Upload Transactions</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Old Balance</th>
                                <th>New Balance</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?php echo $transaction['id']; ?></td>
                                <td><?php echo htmlspecialchars($transaction['transaction_type']); ?></td>
                                <td><?php echo number_format($transaction['amount'], 2); ?></td>
                                <td><?php echo number_format($transaction['old_balance'], 2); ?></td>
                                <td><?php echo number_format($transaction['new_balance'], 2); ?></td>
                                <td class="<?php echo $transaction['is_fraud'] ? 'fraud' : 'legitimate'; ?>">
                                    <?php echo $transaction['is_fraud'] ? 'Fraudulent' : 'Legitimate'; ?>
                                </td>
                                <td><?php echo date('Y-m-d H:i', strtotime($transaction['date_uploaded'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>