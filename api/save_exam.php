<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

// السماح ببيانات JSON من JavaScript
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    // بدء transaction
    $db->beginTransaction();
    
    // 1. حفظ البيانات الأساسية للاختبار
    $query = "INSERT INTO exams SET title=:title, subject=:subject, teacher_name=:teacher_name, created_at=NOW()";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":title", $data['title']);
    $stmt->bindParam(":subject", $data['subject']);
    $stmt->bindParam(":teacher_name", $data['teacher_name']);
    $stmt->execute();
    
    $exam_id = $db->lastInsertId();
    
    // 2. حفظ الأسئلة
    $questionQuery = "INSERT INTO questions (exam_id, question_text, question_type, option1, option2, option3, option4, correct_answer, question_order) 
                     VALUES (:exam_id, :question_text, :question_type, :option1, :option2, :option3, :option4, :correct_answer, :question_order)";
    $questionStmt = $db->prepare($questionQuery);
    
    $questionOrder = 1;
    
    // حفظ أسئلة الاختيار من متعدد
    foreach ($data['questions']['multipleChoice'] as $question) {
        $questionStmt->bindParam(":exam_id", $exam_id);
        $questionStmt->bindParam(":question_text", $question['question']);
        $questionStmt->bindValue(":question_type", 'multiple');
        $questionStmt->bindParam(":option1", $question['options'][0]);
        $questionStmt->bindParam(":option2", $question['options'][1]);
        $questionStmt->bindParam(":option3", $question['options'][2]);
        $questionStmt->bindParam(":option4", $question['options'][3]);
        $questionStmt->bindParam(":correct_answer", $question['correctAnswer']);
        $questionStmt->bindParam(":question_order", $questionOrder);
        $questionStmt->execute();
        $questionOrder++;
    }
    
    // حفظ أسئلة الصح والخطأ
    foreach ($data['questions']['trueFalse'] as $question) {
        $questionStmt->bindParam(":exam_id", $exam_id);
        $questionStmt->bindParam(":question_text", $question['question']);
        $questionStmt->bindValue(":question_type", 'truefalse');
        $questionStmt->bindValue(":option1", 'صح');
        $questionStmt->bindValue(":option2", 'خطأ');
        $questionStmt->bindValue(":option3", '');
        $questionStmt->bindValue(":option4", '');
        $questionStmt->bindParam(":correct_answer", $question['correctAnswer']);
        $questionStmt->bindParam(":question_order", $questionOrder);
        $questionStmt->execute();
        $questionOrder++;
    }
    
    // 3. حفظ مفتاح الإجابة
    $keyQuery = "INSERT INTO answer_keys (exam_id, answer_data, created_at) VALUES (:exam_id, :answer_data, NOW())";
    $keyStmt = $db->prepare($keyQuery);
    $keyStmt->bindParam(":exam_id", $exam_id);
    $keyStmt->bindParam(":answer_data", json_encode($data['answerKey'], JSON_UNESCAPED_UNICODE));
    $keyStmt->execute();
    
    // تأكيد العملية
    $db->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => 'تم حفظ الاختبار بنجاح',
        'examId' => $exam_id,
        'totalQuestions' => $questionOrder - 1
    ]);
    
} catch (Exception $e) {
    $db->rollBack();
    echo json_encode([
        'success' => false, 
        'message' => 'خطأ في حفظ البيانات: ' . $e->getMessage()
    ]);
}
?>