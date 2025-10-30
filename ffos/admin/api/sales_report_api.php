<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ffos_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Optional date filter (like your report page)
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

// SQL Query (same as your report)
$sql = "
SELECT 
    o.id,
    o.code,
    o.queue,
    o.total_amount,
    o.date_created,
    IFNULL(u.username, 'N/A') AS processed_by
FROM order_list o
LEFT JOIN users u ON o.user_id = u.id
WHERE DATE(o.date_created) = '{$date}'
ORDER BY o.date_created ASC
";

$result = $conn->query($sql);
$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Output JSON
echo json_encode([
    "date" => $date,
    "records" => $data,
    "count" => count($data)
], JSON_PRETTY_PRINT);

$conn->close();
?>
