<?php
// advanced_exam.php
require_once 'config/database.php';

class AdvancedExamSystem {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // حفظ سؤال جديد
    public function saveQuestion($questionData) {
        $query = "INSERT INTO questions (question_text, option1, option2, option3, option4, correct_answer, category, difficulty) 
                  VALUES (:question_text, :option1, :option2, :option3, :option4, :correct_answer, :category, :difficulty)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($questionData);
    }
    
    // جلب الأسئلة
    public function getQuestions($limit = 25) {
        $query = "SELECT * FROM questions ORDER BY RAND() LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // حفظ إعدادات الامتحان
    public function saveExamSettings($settings) {
        $query = "INSERT INTO exams (title, teacher_name, class_name, additional_text, footer_text, num_questions) 
                  VALUES (:title, :teacher_name, :class_name, :additional_text, :footer_text, :num_questions)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($settings);
    }
}
?>