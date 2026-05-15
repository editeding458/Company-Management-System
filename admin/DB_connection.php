<?php  
$sName = "localhost";
$uName = "root";
$pass = "";
$db_name = "company_management_system";  

try {
    $conn = new PDO("mysql:host=$sName;dbname=$db_name", $uName, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if tables exist (simple check using one table)
    $check = $conn->query("SELECT 1 FROM users LIMIT 1");
} catch(PDOException $e) {
    if($e->getCode() === '42S02') { // Table doesn't exist
        try {
            $sql = file_get_contents(__DIR__.'/schema.sql');
            $conn->exec($sql);
            error_log("Database tables created successfully!");
        } catch(PDOException $ex) {
            die("Error creating tables: " . $ex->getMessage());
        }
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}