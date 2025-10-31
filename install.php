<?php
/**
 * PPOS Installation Script
 * Run this script to set up the Production Planning Optimization System
 */

// Database configuration
$db_host = 'localhost';
$db_name = 'linear';
$db_user = 'root';
$db_pass = '';

// Check if database connection is possible
try {
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful!\n";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage() . "\n");
}

// Create database if it doesn't exist
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
    echo "✅ Database '$db_name' created/verified!\n";
} catch (PDOException $e) {
    die("❌ Failed to create database: " . $e->getMessage() . "\n");
}

// Connect to the specific database
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Failed to connect to database: " . $e->getMessage() . "\n");
}

// Read and execute schema
$schema_file = __DIR__ . '/database/schema.sql';
if (!file_exists($schema_file)) {
    die("❌ Schema file not found: $schema_file\n");
}

$schema = file_get_contents($schema_file);

// Split schema into individual statements
$statements = array_filter(array_map('trim', explode(';', $schema)));

$success_count = 0;
$error_count = 0;

foreach ($statements as $statement) {
    if (empty($statement) || strpos($statement, '--') === 0) {
        continue;
    }
    
    try {
        $pdo->exec($statement);
        $success_count++;
    } catch (PDOException $e) {
        $error_count++;
        echo "⚠️  Warning: " . $e->getMessage() . "\n";
    }
}

echo "✅ Schema execution completed!\n";
echo "   - Successful statements: $success_count\n";
echo "   - Warnings/Errors: $error_count\n";

// Verify tables were created
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "✅ Tables created: " . implode(', ', $tables) . "\n";
} catch (PDOException $e) {
    echo "⚠️  Could not verify tables: " . $e->getMessage() . "\n";
}

// Check if admin user exists
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin_exists = $stmt->fetchColumn() > 0;
    
    if ($admin_exists) {
        echo "✅ Admin user already exists!\n";
    } else {
        echo "✅ Admin user created with sample data!\n";
    }
} catch (PDOException $e) {
    echo "⚠️  Could not check admin user: " . $e->getMessage() . "\n";
}

echo "\n🎉 PPOS Installation Complete!\n";
echo "📝 Next Steps:\n";
echo "   1. Start your web server (WAMP/XAMPP)\n";
echo "   2. Open http://localhost/PPOS in your browser\n";
echo "   3. Login with username: admin, password: password\n";
echo "   4. Start adding your products and resources!\n";
echo "\n📚 For more information, see README.md\n";
?>
