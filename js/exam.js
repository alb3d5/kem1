// js/exam.js

// دالة محسنة للاتصال مع الخادم
async function generateExamFromDatabase() {
    const numQuestions = parseInt(document.getElementById('numQuestions').value);
    
    try {
        const response = await fetch('api/get_questions.php?limit=' + numQuestions);
        const questions = await response.json();
        
        if (questions.error) {
            throw new Error(questions.error);
        }
        
        // استخدام الكود الأصلي لعرض الأسئلة
        generateExamWithQuestions(questions);
    } catch (error) {
        console.error('Error fetching questions:', error);
        alert('خطأ في جلب الأسئلة من قاعدة البيانات: ' + error.message);
    }
}

// دالة لاستيراد الأسئلة من قاعدة البيانات
async function importQuestionsToDatabase() {
    const fileInput = document.getElementById('fileInput');
    const file = fileInput.files[0];
    
    if (!file) {
        alert('يرجى اختيار ملف JSON');
        return;
    }
    
    const formData = new FormData();
    formData.append('questions_file', file);
    
    try {
        const response = await fetch('api/import_questions.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        if (result.success) {
            alert(`✅ تم استيراد ${result.count} سؤال إلى قاعدة البيانات`);
        } else {
            alert('❌ فشل في استيراد الأسئلة: ' + result.error);
        }
    } catch (error) {
        console.error('Error importing questions:', error);
        alert('خطأ في استيراد الأسئلة: ' + error.message);
    }
}

// دالة مساعدة لعرض الأسئلة (من الكود الأصلي)
function generateExamWithQuestions(questions) {
    const numQuestions = parseInt(document.getElementById('numQuestions').value);
    const examTitle = document.getElementById('examTitle').value;
    const teacherName = document.getElementById('teacherName').value;
    const className = document.getElementById('className').value;
    const additionalText = document.getElementById('additionalText').value;
    const footerText = document.getElementById('footerText').value;
    const fontSize = document.getElementById('fontSize').value;
    
    // تحديث الهيدر والتذييل
    document.getElementById('headerTitle').textContent = examTitle;
    document.getElementById('classInfo').textContent = className;
    document.getElementById('additionalInfo').textContent = additionalText;
    document.getElementById('footerTextDisplay').textContent = footerText;
    
    // تطبيق إعدادات الأعمدة
    document.getElementById('thQuestionNumber').style.width = document.getElementById('colQuestionNumber').value;
    document.getElementById('thQuestion').style.width = document.getElementById('colQuestion').value;
    
    // تطبيق حجم الخط
    document.querySelector('table').style.fontSize = fontSize;
    
    // استخدام الأسئلة المستلمة من قاعدة البيانات
    const selectedQuestions = questions.slice(0, numQuestions);
    
    // بناء جدول الأسئلة
    const questionsBody = document.getElementById('questionsBody');
    questionsBody.innerHTML = '';
    
    selectedQuestions.forEach((q, index) => {
        const { shuffledOptions } = shuffleOptions(q.options, q.correctAnswer);
        
        // الصف الأول: رقم السؤال + نص السؤال
        const questionRow = document.createElement('tr');
        questionRow.className = 'question-row';
        
        const numberCell = document.createElement('td');
        numberCell.className = 'question-number';
        numberCell.textContent = index + 1;
        numberCell.rowSpan = 2;
        numberCell.style.width = document.getElementById('colQuestionNumber').value;
        
        const questionCell = document.createElement('td');
        questionCell.className = 'question-text';
        questionCell.textContent = q.question;
        questionCell.colSpan = 8;
        questionCell.style.width = document.getElementById('colQuestion').value;
        
        questionRow.appendChild(numberCell);
        questionRow.appendChild(questionCell);
        questionsBody.appendChild(questionRow);
        
        // الصف الثاني: الخيارات فقط (مخلوطة)
        const optionsRow = document.createElement('tr');
        optionsRow.className = 'options-row';
        
        const optionLetters = ['أ', 'ب', 'ج', 'د'];
        shuffledOptions.forEach((option, optIndex) => {
            const letterCell = document.createElement('td');
            letterCell.className = 'option-letter';
            letterCell.textContent = optionLetters[optIndex];
            letterCell.style.width = document.getElementById('colOptionLetter').value;
            
            const optionCell = document.createElement('td');
            optionCell.className = 'option-text';
            optionCell.textContent = option;
            optionCell.style.width = document.getElementById('colOptionText').value;
            
            optionsRow.appendChild(letterCell);
            optionsRow.appendChild(optionCell);
        });
        
        questionsBody.appendChild(optionsRow);
    });
}

// دالة خلط الخيارات (من الكود الأصلي)
function shuffleOptions(options, correctAnswer) {
    const shuffled = [...options];
    const correctOption = shuffled[correctAnswer];
    
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    
    const newCorrectAnswer = shuffled.indexOf(correctOption);
    
    return {
        shuffledOptions: shuffled,
        newCorrectAnswer: newCorrectAnswer
    };
}