<?php
include 'auth.php';
requireLogin();
include 'db_connect.php';

// Function to detect fraud based on rules
function detectFraud($type, $amount, $old_balance, $new_balance) {
    // Rule 1: CASH_OUT with amount > 1000000 and new_balance = 0
    if ($type == 'CASH_OUT' && $amount > 1000000 && $new_balance == 0) {
        return 1;
    }
    
    // Rule 2: TRANSFER with old_balance = 0
    if ($type == 'TRANSFER' && $old_balance == 0) {
        return 1;
    }
    
    return 0; // Legitimate
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    // Validate file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'File upload error occurred.';
        $message_type = 'error';
    } elseif (pathinfo($file['name'], PATHINFO_EXTENSION) !== 'csv') {
        $message = 'Please upload a valid CSV file.';
        $message_type = 'error';
    } else {
        // Process CSV file
        $handle = fopen($file['tmp_name'], 'r');
        $row_count = 0;
        $success_count = 0;
        
        // Skip header row
        fgetcsv($handle);
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            $row_count++;
            
            if (count($data) >= 4) {
                $transaction_type = trim($data[0]);
                $amount = floatval($data[1]);
                $old_balance = floatval($data[2]);
                $new_balance = floatval($data[3]);
                
                // Detect fraud
                $is_fraud = detectFraud($transaction_type, $amount, $old_balance, $new_balance);
                
                // Insert into database
                try {
                    $stmt = $pdo->prepare("INSERT INTO transactions (transaction_type, amount, old_balance, new_balance, is_fraud) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$transaction_type, $amount, $old_balance, $new_balance, $is_fraud]);
                    $success_count++;
                } catch(PDOException $e) {
                    // Continue processing other rows
                }
            }
        }
        
        fclose($handle);
        
        if ($success_count > 0) {
            $message = "Successfully processed $success_count transactions from CSV file.";
            $message_type = 'success';
        } else {
            $message = 'No valid transactions found in the CSV file.';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Results - Fraud Detection System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h4><i class="fas fa-cloud-upload-alt"></i> Upload Results</h4>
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
            <a href="check_single.php"><i class="fas fa-search"></i> Single Check</a>
        </div>

        <!-- Message -->
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-arrow-right"></i> Next Steps</h5>
                <p class="card-subtitle">Choose your next action</p>
            </div>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="process.php" class="btn btn-primary"><i class="fas fa-chart-line"></i> View Analysis Results</a>
                <a href="index.php" class="btn btn-success"><i class="fas fa-upload"></i> Upload Another File</a>
            </div>
        </div>
    </div>
</body>
</html>