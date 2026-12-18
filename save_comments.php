<?php
// NOTE: no blank line or space may appear before the "<?php" tag above,
// otherwise PHP sends output first and header() fails (this broke the JSON reply).

ini_set('display_errors', '0');          // never print PHP warnings into the JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$servername = "localhost";
$dbname     = "portfolio";
$dbuser     = "root";
$dbpassword = "";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function respond($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Connect, then create the database and table automatically if missing
    $conn = new mysqli($servername, $dbuser, $dbpassword);
    $conn->set_charset("utf8mb4");
    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($dbname);
    $conn->query(
        "CREATE TABLE IF NOT EXISTS comments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(80)  NOT NULL,
            email    VARCHAR(150) NOT NULL,
            topic    VARCHAR(100) NOT NULL,
            message  TEXT         NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4"
    );

    // GET: LOAD COMMENTS (public: everyone sees them; email is NOT sent out)
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $result = $conn->query(
            "SELECT id, username, topic, message, created_at
             FROM comments
             ORDER BY id DESC"
        );
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        respond(200, ['success' => true, 'comments' => $comments]);
    }

    // POST: SAVE COMMENT
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            $data = $_POST;
        }

        $visitor = trim($data['username'] ?? '');
        $email   = trim($data['email'] ?? '');
        $topic   = trim($data['topic'] ?? '');
        $message = trim($data['message'] ?? '');

        if ($visitor === '' || $email === '' || $topic === '' || $message === '') {
            respond(422, ['success' => false, 'message' => 'Please complete all fields.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            respond(422, ['success' => false, 'message' => 'Please enter a valid email address.']);
        }

        $visitor = mb_substr($visitor, 0, 80);
        $email   = mb_substr($email, 0, 150);
        $topic   = mb_substr($topic, 0, 100);
        $message = mb_substr($message, 0, 1500);

        $stmt = $conn->prepare(
            "INSERT INTO comments (username, email, topic, message) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $visitor, $email, $topic, $message);
        $stmt->execute();
        $newId = $conn->insert_id;

        $row = $conn->query(
            "SELECT id, username, topic, message, created_at FROM comments WHERE id = " . (int)$newId
        )->fetch_assoc();

        respond(200, [
            'success' => true,
            'message' => 'Comment posted successfully!',
            'comment' => $row
        ]);
    }

    respond(405, ['success' => false, 'message' => 'Method not allowed.']);

} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, [
        'success' => false,
        'message' => 'Could not connect to the database. Make sure MySQL is running in XAMPP.'
    ]);
}
