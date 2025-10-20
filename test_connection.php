<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if($db) {
    echo "✅ تم الاتصال بقاعدة البيانات بنجاح!";
} else {
    echo "❌ فشل الاتصال بقاعدة البيانات";
}
?>