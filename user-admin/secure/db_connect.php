<?php
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$port = isset($_ENV['DB_PORT']) ? (int)$_ENV['DB_PORT'] : 3306;
$conn = new mysqli($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME'], $port);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

function generate_uiq_id($conn)
{
    $year = date("Y");
    $chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";

    while (true) {
        $random = "";
        $hasNumber = false;
        $hasAlpha = false;

        for ($i = 0; $i < 6; $i++) {
            $c = $chars[rand(0, strlen($chars) - 1)];
            $random .= $c;
            if (is_numeric($c))
                $hasNumber = true;
            if (ctype_alpha($c))
                $hasAlpha = true;
        }

        // Ensure combination of both
        if (!$hasNumber || !$hasAlpha)
            continue;

        $uiq = "MON" . $year . $random;

        $stmt = $conn->prepare("SELECT id FROM users WHERE uiq_id = ?");
        $stmt->bind_param("s", $uiq);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if (!$exists) {
            return $uiq;
        }
    }
}

/**
 * Sends a notification to the configured Google Apps Script Web App
 */
function send_apps_script_notification($data)
{
    $url = 'https://script.google.com/macros/s/AKfycbxktYLQr0YeZWHzRdGTnQQzKuA45zTYEoFhmnul0LYjQdtEQEr5Q4bZ9cpQJmAjnqOE5g/exec';

    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n",
            'method' => 'POST',
            'content' => json_encode($data),
            'follow_location' => 1,
            'timeout' => 10
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    return $result !== false;
}
?>