<?php
// api/import_questions.php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_FILES['questions_file']) {
    $database = new Database();
    $db = $database->getConnection();
    
    $jsonData = file_get_contents($_FILES['questions_file']['tmp_name']);
    $questions = json_decode($jsonData, true);
    
    $imported = 0;
    
    foreach ($questions as $q) {
        $query = "INSERT INTO questions (question_text, option1, option2, option3, option4, correct_answer) 
                  VALUES (:question, :opt1, :opt2, :opt3, :opt4, :correct)";
        
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':question' => $q['question'],
            ':opt1' => $q['options'][0],
            ':opt2' => $q['options'][1],
            ':opt3' => $q['options'][2],
            ':opt4' => $q['options'][3],
            ':correct' => $q['correctAnswer']
        ]);
        
        $imported++;
    }
    
    echo json_encode(['success' => true, 'count' => $imported]);
} else {
    echo json_encode(['success' => false, 'error' => 'No file uploaded']);
}
?>