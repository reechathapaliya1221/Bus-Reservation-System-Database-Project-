<?php
$serverName = "localhost";
$connectionOptions = array(
    "Database" => "bus_reservation",
    "UID" => "recent",
    "PWD" => "recenta"
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "SQL Server Connection Failed:<br>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
    
    // Check if SQL Server driver is installed
    echo "<br><br>Checking PHP extensions:<br>";
    $extensions = get_loaded_extensions();
    foreach ($extensions as $ext) {
        if (strpos($ext, 'sqlsrv') !== false || strpos($ext, 'pdo_sqlsrv') !== false) {
            echo "✓ $ext is loaded<br>";
        }
    }
} else {
    echo "✓ SQL Server Connection Successful!<br>";
    
    // Test query
    $sql = "SELECT @@VERSION as version";
    $stmt = sqlsrv_query($conn, $sql);
    if ($stmt) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        echo "SQL Server Version: " . $row['version'];
    }
    
    sqlsrv_close($conn);
}
?>