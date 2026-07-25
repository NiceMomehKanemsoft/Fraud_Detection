-- Create database
CREATE DATABASE IF NOT EXISTS fraud_detection;
USE fraud_detection;

-- Create transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_type VARCHAR(20) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    old_balance DECIMAL(15,2) NOT NULL,
    new_balance DECIMAL(15,2) NOT NULL,
    is_fraud TINYINT(1) DEFAULT 0,
    date_uploaded TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);