<?php
$title = 'Quiz - HocTuVung';
$content = '
<div class="max-w-4xl mx-auto">
    <!-- Quiz Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">' . htmlspecialchars($deck['title']) . '</h1>
                <p class="text-gray-600">Quiz: ' . ucfirst(str_replace('_', ' ', $quizType)) . '</p>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">Câu hỏi</div>
                <div class="text-2xl font-bold text-blue-600">1 / ' . count($questions) . '</div>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-4">
            <div class="bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full progress-bar" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <!-- Quiz Content -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form id="quiz-form" method="POST" action="/quiz/submit">
            <input type="hidden" name="csrf_token" value="' . $csrf_token . '">
            <input type="hidden" name="deck_id" value="' . $deck['id'] . '">
            <input type="hidden" name="time_taken" id="time-taken" value="0">
            
            <div id="quiz-container">
                <!-- Questions will be loaded here -->
            </div>
            
            <div class="flex justify-between mt-6">
                <button type="button" id="prev-btn" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors" disabled>
                    <i class="fas fa-arrow-left mr-1"></i>Trước
                </button>
                <button type="button" id="next-btn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Tiếp <i class="fas fa-arrow-right ml-1"></i>
                </button>
                <button type="submit" id="submit-btn" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors hidden">
                    <i class="fas fa-check mr-1"></i>Hoàn thành
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const questions = ' . json_encode($questions) . ';
const quizType = "' . $quizType . '";
let currentQuestion = 0;
let startTime = Date.now();
let answers = {};

// Initialize quiz
document.addEventListener("DOMContentLoaded", function() {
    loadQuestion(0);
    updateProgress();
    
    // Start timer
    setInterval(updateTimer, 1000);
});

function loadQuestion(index) {
    if (index < 0 || index >= questions.length) return;
    
    currentQuestion = index;
    const question = questions[index];
    const container = document.getElementById("quiz-container");
    
    let html = `
        <div class="question-container">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Câu ` + (index + 1) + `: ` + question.question + `</h2>
    `;
    
    if (quizType === "multiple_choice") {
        html += "<div class=\"space-y-3\">";
        question.options.forEach((option, optionIndex) => {
            const isChecked = answers[index] === option.id ? "checked" : "";
            html += "<label class=\"quiz-option flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors\">" +
                "<input type=\"radio\" name=\"answer_" + index + "\" value=\"" + option.id + "\" " + isChecked + " class=\"mr-3\">" +
                "<span>" + option.text + "</span>" +
                "</label>";
        });
        html += "</div>";
    } else if (quizType === "fill_blank") {
        const currentAnswer = answers[index] || "";
        html += "<div class=\"space-y-4\">" +
            "<div class=\"text-lg text-gray-700 p-4 bg-gray-50 rounded-lg\">" + question.sentence + "</div>" +
            "<div>" +
                "<label class=\"block text-sm font-medium text-gray-700 mb-2\">Câu trả lời:</label>" +
                "<input type=\"text\" name=\"answer_" + index + "\" value=\"" + currentAnswer + "\" " +
                "class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500\" " +
                "placeholder=\"Nhập từ còn thiếu\">" +
            "</div>" +
            "<div class=\"text-sm text-gray-600\">" +
                "<strong>Gợi ý:</strong> " + question.hint +
            "</div>" +
        "</div>";
    }
    
    html += "</div>";
    container.innerHTML = html;
    
    // Update buttons
    updateButtons();
}

function updateButtons() {
    const prevBtn = document.getElementById("prev-btn");
    const nextBtn = document.getElementById("next-btn");
    const submitBtn = document.getElementById("submit-btn");
    
    prevBtn.disabled = currentQuestion === 0;
    
    if (currentQuestion === questions.length - 1) {
        nextBtn.classList.add("hidden");
        submitBtn.classList.remove("hidden");
    } else {
        nextBtn.classList.remove("hidden");
        submitBtn.classList.add("hidden");
    }
}

function updateProgress() {
    const progress = ((currentQuestion + 1) / questions.length) * 100;
    document.querySelector(".progress-bar").style.width = progress + "%";
}

function updateTimer() {
    const elapsed = Math.floor((Date.now() - startTime) / 1000);
    document.getElementById("time-taken").value = elapsed;
}

// Event listeners
document.addEventListener("click", function(e) {
    if (e.target.id === "next-btn") {
        saveCurrentAnswer();
        if (currentQuestion < questions.length - 1) {
            loadQuestion(currentQuestion + 1);
            updateProgress();
        }
    } else if (e.target.id === "prev-btn") {
        saveCurrentAnswer();
        if (currentQuestion > 0) {
            loadQuestion(currentQuestion - 1);
            updateProgress();
        }
    }
});

function saveCurrentAnswer() {
    const question = questions[currentQuestion];
    
    if (quizType === "multiple_choice") {
        const selected = document.querySelector("input[name=\"answer_" + currentQuestion + "\"]:checked");
        if (selected) {
            answers[currentQuestion] = parseInt(selected.value);
        }
    } else if (quizType === "fill_blank") {
        const input = document.querySelector("input[name=\"answer_" + currentQuestion + "\"]");
        if (input) {
            answers[currentQuestion] = input.value.trim();
        }
    }
}

// Form submission
document.getElementById("quiz-form").addEventListener("submit", function(e) {
    e.preventDefault();
    saveCurrentAnswer();
    
    // Prepare answers for submission
    const formData = new FormData(this);
    const answersArray = [];
    
    questions.forEach((question, index) => {
        const answer = answers[index];
        let isCorrect = false;
        
        if (quizType === "multiple_choice") {
            isCorrect = answer === question.correct_answer;
        } else if (quizType === "fill_blank") {
            isCorrect = answer && answer.toLowerCase() === question.correct_answer.toLowerCase();
        }
        
        answersArray.push({
            question_id: question.word_id,
            answer: answer,
            is_correct: isCorrect
        });
    });
    
    formData.append("answers", JSON.stringify(answersArray));
    
    // Submit via AJAX
    fetch("/quiz/submit", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show results
            showResults(data);
        } else {
            alert("Có lỗi xảy ra: " + data.message);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Có lỗi xảy ra khi gửi bài quiz");
    });
});

function showResults(data) {
    const container = document.getElementById("quiz-container");
    container.innerHTML = `
        <div class="text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Hoàn thành!</h2>
            <p class="text-lg text-gray-600 mb-4">Kết quả của bạn:</p>
            
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <div class="text-3xl font-bold text-blue-600">${data.score}%</div>
                        <div class="text-sm text-gray-600">Điểm số</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-green-600">${data.correct_answers}</div>
                        <div class="text-sm text-gray-600">Câu đúng</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-purple-600">${data.total_questions}</div>
                        <div class="text-sm text-gray-600">Tổng câu</div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center space-x-4">
                <a href="/decks/${data.deck_id}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i>Quay lại deck
                </a>
                <button onclick="location.reload()" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-redo mr-1"></i>Làm lại
                </button>
            </div>
        </div>
    `;
    
    // Hide form buttons
    document.getElementById("prev-btn").style.display = "none";
    document.getElementById("next-btn").style.display = "none";
    document.getElementById("submit-btn").style.display = "none";
}
</script>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
