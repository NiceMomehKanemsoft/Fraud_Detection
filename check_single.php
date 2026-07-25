<?php
include 'auth.php';
requireLogin();
include 'db_connect.php';

// Function to detect fraud
function detectFraud($type, $amount, $old_balance, $new_balance) {
    if ($type == 'CASH_OUT' && $amount > 1000000 && $new_balance == 0) {
        return 1;
    }
    if ($type == 'TRANSFER' && $old_balance == 0) {
        return 1;
    }
    return 0;
}

$result = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $transaction_type = $_POST['transaction_type'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $old_balance = floatval($_POST['old_balance'] ?? 0);
    $new_balance = floatval($_POST['new_balance'] ?? 0);
    
    if ($transaction_type && $amount > 0) {
        $is_fraud = detectFraud($transaction_type, $amount, $old_balance, $new_balance);
        $result = [
            'type' => $transaction_type,
            'amount' => $amount,
            'old_balance' => $old_balance,
            'new_balance' => $new_balance,
            'is_fraud' => $is_fraud
        ];
        
        // Save to database
        try {
            $stmt = $pdo->prepare("INSERT INTO transactions (transaction_type, amount, old_balance, new_balance, is_fraud) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$transaction_type, $amount, $old_balance, $new_balance, $is_fraud]);
        } catch(PDOException $e) {
            // Continue without saving
        }
    } else {
        $message = 'Please fill in all required fields with valid values.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Transaction Check - Fraud Detection System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h4><i class="fas fa-search"></i> Single Transaction Fraud Check</h4>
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
            <a href="process.php"><i class="fas fa-chart-line"></i> View Results</a>
            <a href="check_single.php" class="active"><i class="fas fa-search"></i> Single Check</a>
        </div>

        <!-- Input Form -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-edit"></i> Enter Transaction Details</h5>
                <p class="card-subtitle">Input transaction data for real-time fraud analysis</p>
            </div>
            
            <?php if ($message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="transaction_type">Transaction Type:</label>
                    <select name="transaction_type" id="transaction_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="CASH_OUT" <?php echo (isset($_POST['transaction_type']) && $_POST['transaction_type'] == 'CASH_OUT') ? 'selected' : ''; ?>>CASH_OUT</option>
                        <option value="TRANSFER" <?php echo (isset($_POST['transaction_type']) && $_POST['transaction_type'] == 'TRANSFER') ? 'selected' : ''; ?>>TRANSFER</option>
                        <option value="PAYMENT" <?php echo (isset($_POST['transaction_type']) && $_POST['transaction_type'] == 'PAYMENT') ? 'selected' : ''; ?>>PAYMENT</option>
                        <option value="DEBIT" <?php echo (isset($_POST['transaction_type']) && $_POST['transaction_type'] == 'DEBIT') ? 'selected' : ''; ?>>DEBIT</option>
                        <option value="CASH_IN" <?php echo (isset($_POST['transaction_type']) && $_POST['transaction_type'] == 'CASH_IN') ? 'selected' : ''; ?>>CASH_IN</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount:</label>
                    <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0" 
                           value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="old_balance">Old Balance:</label>
                    <input type="number" name="old_balance" id="old_balance" class="form-control" step="0.01" min="0" 
                           value="<?php echo htmlspecialchars($_POST['old_balance'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="new_balance">New Balance:</label>
                    <input type="number" name="new_balance" id="new_balance" class="form-control" step="0.01" min="0" 
                           value="<?php echo htmlspecialchars($_POST['new_balance'] ?? ''); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-shield-alt"></i> Check for Fraud</button>
            </form>
        </div>

        <!-- Result -->
        <?php if ($result): ?>
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-clipboard-check"></i> Analysis Result</h5>
                <p class="card-subtitle">Fraud detection analysis completed</p>
            </div>
            <div class="table-container">
                <table>
                    <tr>
                        <th>Transaction Type</th>
                        <td><?php echo htmlspecialchars($result['type']); ?></td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td><?php echo number_format($result['amount'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Old Balance</th>
                        <td><?php echo number_format($result['old_balance'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>New Balance</th>
                        <td><?php echo number_format($result['new_balance'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td class="<?php echo $result['is_fraud'] ? 'fraud' : 'legitimate'; ?>">
                            <?php echo $result['is_fraud'] ? 'Fraudulent' : 'Legitimate'; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>