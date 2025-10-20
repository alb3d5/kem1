<?php
// question_manager.php
require_once 'advanced_exam.php';
$examSystem = new AdvancedExamSystem();

// معالجة إضافة سؤال جديد
if ($_POST['action'] == 'add_question') {
    $result = $examSystem->saveQuestion($_POST);
    if ($result) {
        echo "✅ تم حفظ السؤال بنجاح";
    }
}
?>

<!-- واجهة إضافة الأسئلة -->
<div class="control-section">
    <h3>إدارة الأسئلة</h3>
    <form id="questionForm">
        <div class="form-group">
            <label>نص السؤال:</label>
            <textarea name="question_text" required></textarea>
        </div>
        <div class="form-group">
            <label>الخيار الأول:</label>
            <input type="text" name="option1" required>
        </div>
        <div class="form-group">
            <label>الخيار الثاني:</label>
            <input type="text" name="option2" required>
        </div>
        <div class="form-group">
            <label>الخيار الثالث:</label>
            <input type="text" name="option3" required>
        </div>
        <div class="form-group">
            <label>الخيار الرابع:</label>
            <input type="text" name="option4" required>
        </div>
        <div class="form-group">
            <label>الإجابة الصحيحة:</label>
            <select name="correct_answer" required>
                <option value="0">الخيار الأول</option>
                <option value="1">الخيار الثاني</option>
                <option value="2">الخيار الثالث</option>
                <option value="3">الخيار الرابع</option>
            </select>
        </div>
        <button type="submit">حفظ السؤال</button>
    </form>
</div>