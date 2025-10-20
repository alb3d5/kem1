<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'exams';
    private $username = 'exams';
    private $password = 'exams2030!@#';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "خطأ في الاتصال بقاعدة البيانات: " . $this->arabicMessage($exception->getMessage());
        }
        return $this->conn;
    }

    private function arabicMessage($message) {
        $messages = [
            "SQLSTATE[HY000] [1045] Access denied for user" => "خطأ في اسم المستخدم أو كلمة المرور",
            "SQLSTATE[HY000] [1049] Unknown database" => "قاعدة البيانات غير موجودة",
            "SQLSTATE[42S02] Base table or view not found" => "الجداول غير موجودة - يرجى تشغيل ملف إنشاء الجداول"
        ];
        
        foreach ($messages as $en => $ar) {
            if (strpos($message, $en) !== false) {
                return $ar;
            }
        }
        
        return $message;
    }
}
?>