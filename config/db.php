<?php
$host = "localhost";
$db   = "np03cs4s250042";
$user = "np03cs4s250042";
$pass = "JEC7vP04A1";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, $options);
} catch (PDOException $e) {
    // Database may not exist – create it and set up tables
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, $options);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`");
    $pdo->exec("USE `$db`");

    $sql = [
        "DROP TABLE IF EXISTS donations",
        "DROP TABLE IF EXISTS donors",
        "CREATE TABLE donors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(30) DEFAULT NULL,
            location VARCHAR(150) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE donations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            donor_id INT NOT NULL,
            amount DECIMAL(12,2) NOT NULL,
            donation_date DATE NOT NULL,
            note VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
            KEY idx_donation_date (donation_date),
            KEY idx_amount (amount)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "INSERT INTO donors (name, email, phone, location) VALUES
        ('Alice Johnson', 'alice@example.com', '555-0101', 'New York, NY'),
        ('Bob Smith', 'bob@example.com', '555-0102', 'Los Angeles, CA'),
        ('Carol Williams', 'carol@example.com', '555-0103', 'Chicago, IL'),
        ('David Brown', 'david@example.com', '555-0104', 'Houston, TX'),
        ('Eve Davis', 'eve@example.com', '555-0105', 'Phoenix, AZ')",
        "INSERT INTO donations (donor_id, amount, donation_date, note) VALUES
        (1, 100.00, '2025-01-05', 'Monthly pledge'),
        (1, 50.00, '2025-01-20', 'Extra gift'),
        (2, 250.00, '2025-01-10', NULL),
        (3, 75.00, '2025-01-15', NULL),
        (4, 500.00, '2025-01-25', 'Campaign support'),
        (5, 30.00, '2025-02-01', NULL),
        (2, 100.00, '2025-02-02', NULL)"
    ];
    foreach ($sql as $stmt) {
        $pdo->exec($stmt);
    }
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, $options);
}

// If DB exists but tables are empty or missing, ensure tables and sample data
try {
    $count = $pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn();
} catch (PDOException $e) {
    // Tables don't exist – create them and insert sample data
    $pdo->exec("CREATE TABLE IF NOT EXISTS donors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(30) DEFAULT NULL,
        location VARCHAR(150) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS donations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        donor_id INT NOT NULL,
        amount DECIMAL(12,2) NOT NULL,
        donation_date DATE NOT NULL,
        note VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
        KEY idx_donation_date (donation_date),
        KEY idx_amount (amount)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $count = 0;
}

if ((int)$count === 0) {
    try {
        $pdo->exec("INSERT INTO donors (name, email, phone, location) VALUES
            ('Alice Johnson', 'alice@example.com', '555-0101', 'New York, NY'),
            ('Bob Smith', 'bob@example.com', '555-0102', 'Los Angeles, CA'),
            ('Carol Williams', 'carol@example.com', '555-0103', 'Chicago, IL'),
            ('David Brown', 'david@example.com', '555-0104', 'Houston, TX'),
            ('Eve Davis', 'eve@example.com', '555-0105', 'Phoenix, AZ')");
        $pdo->exec("INSERT INTO donations (donor_id, amount, donation_date, note) VALUES
            (1, 100.00, '2025-01-05', 'Monthly pledge'),
            (1, 50.00, '2025-01-20', 'Extra gift'),
            (2, 250.00, '2025-01-10', NULL),
            (3, 75.00, '2025-01-15', NULL),
            (4, 500.00, '2025-01-25', 'Campaign support'),
            (5, 30.00, '2025-02-01', NULL),
            (2, 100.00, '2025-02-02', NULL)");
    } catch (PDOException $e) {
        // Ignore duplicate or other insert errors
    }
}
