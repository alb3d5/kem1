<?php
// api/get_questions.php
require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;

try {
    $query = "SELECT * FROM questions ORDER BY RAND() LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // تحويل البيانات للتنسيق المتوقع في JavaScript
    $formattedQuestions = [];
    foreach ($questions as $q) {
        $formattedQuestions[] = [
            'question' => $q['question_text'],
            'options' => [$q['option1'], $q['option2'], $q['option3'], $q['option4']],
            'correctAnswer' => $q['correct_answer']
        ];
    }
    
    echo json_encode($formattedQuestions);
    
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>