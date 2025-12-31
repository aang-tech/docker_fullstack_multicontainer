<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getDBConnection();

// GET - Fetch all reviews
if ($method === 'GET') {
    try {
        $stmt = $pdo->query("SELECT id, name, email, rating, comment, created_at FROM reviews ORDER BY created_at DESC");
        $reviews = $stmt->fetchAll();

        // Format timestamps
        foreach ($reviews as &$review) {
            $review['created_at'] = date('M d, Y h:i A', strtotime($review['created_at']));
        }

        echo json_encode(['success' => true, 'data' => $reviews]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// POST - Create new review
if ($method === 'POST') {
    try {
        $input = json_decode(file_get_contents('php://input'), true);

        // Validate input
        if (empty($input['name']) || empty($input['email']) || empty($input['rating']) || empty($input['comment'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'All fields are required']);
            exit;
        }

        // Validate email
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid email format']);
            exit;
        }

        // Validate rating
        $rating = intval($input['rating']);
        if ($rating < 1 || $rating > 5) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Rating must be between 1 and 5']);
            exit;
        }

        // Insert review
        $stmt = $pdo->prepare("INSERT INTO reviews (name, email, rating, comment) VALUES (?, ?, ?, ?) RETURNING id, created_at");
        $stmt->execute([
            htmlspecialchars($input['name']),
            htmlspecialchars($input['email']),
            $rating,
            htmlspecialchars($input['comment'])
        ]);

        $result = $stmt->fetch();

        echo json_encode([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data' => [
                'id' => $result['id'],
                'name' => $input['name'],
                'email' => $input['email'],
                'rating' => $rating,
                'comment' => $input['comment'],
                'created_at' => date('M d, Y h:i A', strtotime($result['created_at']))
            ]
        ]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>
