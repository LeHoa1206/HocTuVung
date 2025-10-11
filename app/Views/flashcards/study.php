<?php
$title = 'Học Flashcard - ' . htmlspecialchars($deck['title']);
$content = '
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="/flashcards" class="text-gray-600 hover:text-gray-800 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">' . htmlspecialchars($deck['title']) . '</h1>
                        <p class="text-gray-600">' . count($words) . ' từ • ' . ucfirst($mode) . ' mode</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Tiến độ</div>
                        <div class="text-lg font-bold text-gray-900">
                            <span id="current-card">1</span> / <span id="total-cards">' . count($words) . '</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-brain text-white"></i>
                    </div>
                </div>
            </div>
            
            <!-- Progress Bar -->
            <div class="mt-4">
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div id="progress-bar" class="bg-gradient-to-r from-purple-600 to-pink-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <!-- Flashcard Container -->
        <div class="relative">
            <!-- Flashcard -->
            <div id="flashcard" class="bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all duration-500 hover:scale-105">
                <!-- Front Side -->
                <div id="card-front" class="p-12 text-center">
                    <div class="mb-8">
                        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-book text-white text-2xl"></i>
                        </div>
                        <h2 id="word-lemma" class="text-4xl font-bold text-gray-900 mb-4">Loading...</h2>
                        <p id="word-ipa" class="text-xl text-gray-600 mb-2">Loading...</p>
                        <p id="word-pos" class="text-lg text-blue-600 font-medium">Loading...</p>
                    </div>
                    
                    <!-- Audio Button -->
                    <button id="play-audio" class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-8 py-3 rounded-xl hover:from-green-600 hover:to-emerald-600 transition-all duration-200 shadow-lg hover:shadow-xl mb-6">
                        <i class="fas fa-volume-up mr-2"></i>Phát âm
                    </button>
                    
                    <div class="text-gray-500 text-sm">
                        Nhấn để xem nghĩa
                    </div>
                </div>

                <!-- Back Side -->
                <div id="card-back" class="p-12 text-center hidden">
                    <div class="mb-8">
                        <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-lightbulb text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Nghĩa</h3>
                        <p id="word-meaning-vn" class="text-xl text-gray-700 mb-4">Loading...</p>
                        <p id="word-meaning-en" class="text-lg text-gray-600 mb-6">Loading...</p>
                        
                        <!-- Example -->
                        <div id="word-example" class="bg-gray-50 rounded-xl p-4 mb-6 hidden">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Ví dụ:</h4>
                            <p id="word-example-en" class="text-gray-800 italic mb-2">Loading...</p>
                            <p id="word-example-vn" class="text-gray-600">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div id="action-buttons" class="mt-8 flex justify-center space-x-4 hidden">
                <button id="btn-incorrect" class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-8 py-4 rounded-xl hover:from-red-600 hover:to-pink-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-times mr-2"></i>Sai
                </button>
                <button id="btn-hard" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-4 rounded-xl hover:from-orange-600 hover:to-red-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-exclamation mr-2"></i>Khó
                </button>
                <button id="btn-correct" class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-8 py-4 rounded-xl hover:from-green-600 hover:to-emerald-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-check mr-2"></i>Đúng
                </button>
                <button id="btn-easy" class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-8 py-4 rounded-xl hover:from-blue-600 hover:to-indigo-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-star mr-2"></i>Dễ
                </button>
            </div>

            <!-- Navigation -->
            <div class="mt-8 flex justify-center space-x-4">
                <button id="btn-previous" class="bg-gray-500 text-white px-6 py-3 rounded-xl hover:bg-gray-600 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-chevron-left mr-2"></i>Trước
                </button>
                <button id="btn-flip" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-sync-alt mr-2"></i>Lật thẻ
                </button>
                <button id="btn-next" class="bg-gray-500 text-white px-6 py-3 rounded-xl hover:bg-gray-600 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    Tiếp<i class="fas fa-chevron-right ml-2"></i>
                </button>
            </div>
        </div>

        <!-- Study Stats -->
        <div class="mt-8 bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-line text-purple-600 mr-2"></i>
                Thống kê buổi học
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600" id="correct-count">0</div>
                    <div class="text-sm text-gray-600">Đúng</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-red-600" id="incorrect-count">0</div>
                    <div class="text-sm text-gray-600">Sai</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600" id="accuracy">0%</div>
                    <div class="text-sm text-gray-600">Độ chính xác</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600" id="time-spent">0s</div>
                    <div class="text-sm text-gray-600">Thời gian</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Flashcard data
const words = ' . json_encode($words) . ';
const deckId = ' . $deck['id'] . ';
const mode = "' . $mode . '";

let currentIndex = 0;
let isFlipped = false;
let startTime = Date.now();
let stats = {
    correct: 0,
    incorrect: 0,
    hard: 0,
    easy: 0
};

// Initialize
document.addEventListener("DOMContentLoaded", function() {
    loadCard();
    updateProgress();
    startTimer();
});

function loadCard() {
    if (currentIndex >= words.length) {
        showCompletion();
        return;
    }
    
    const word = words[currentIndex];
    document.getElementById("word-lemma").textContent = word.lemma;
    document.getElementById("word-ipa").textContent = word.ipa || "";
    document.getElementById("word-pos").textContent = getPosName(word.pos);
    document.getElementById("word-meaning-vn").textContent = word.meaning_vn;
    document.getElementById("word-meaning-en").textContent = word.meaning_en || "";
    
    // Show example if exists
    const exampleDiv = document.getElementById("word-example");
    if (word.example_en || word.example_vn) {
        document.getElementById("word-example-en").textContent = word.example_en || "";
        document.getElementById("word-example-vn").textContent = word.example_vn || "";
        exampleDiv.classList.remove("hidden");
    } else {
        exampleDiv.classList.add("hidden");
    }
    
    // Reset card state
    document.getElementById("card-front").classList.remove("hidden");
    document.getElementById("card-back").classList.add("hidden");
    document.getElementById("action-buttons").classList.add("hidden");
    isFlipped = false;
    
    updateProgress();
}

function flipCard() {
    if (isFlipped) return;
    
    document.getElementById("card-front").classList.add("hidden");
    document.getElementById("card-back").classList.remove("hidden");
    document.getElementById("action-buttons").classList.remove("hidden");
    isFlipped = true;
}

function submitResult(result) {
    const word = words[currentIndex];
    const timeSpent = Math.floor((Date.now() - startTime) / 1000);
    
    // Update stats
    stats[result]++;
    updateStats();
    
    // Send result to server
    fetch("/flashcards/submit", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({
            word_id: word.id,
            deck_id: deckId,
            result: result,
            time_spent: timeSpent
        })
    });
    
    // Move to next card
    currentIndex++;
    startTime = Date.now();
    loadCard();
}

function updateProgress() {
    const progress = ((currentIndex + 1) / words.length) * 100;
    document.getElementById("progress-bar").style.width = progress + "%";
    document.getElementById("current-card").textContent = currentIndex + 1;
}

function updateStats() {
    const total = stats.correct + stats.incorrect + stats.hard + stats.easy;
    const accuracy = total > 0 ? Math.round((stats.correct / total) * 100) : 0;
    
    document.getElementById("correct-count").textContent = stats.correct;
    document.getElementById("incorrect-count").textContent = stats.incorrect;
    document.getElementById("accuracy").textContent = accuracy + "%";
}

function startTimer() {
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById("time-spent").textContent = elapsed + "s";
    }, 1000);
}

function showCompletion() {
    alert("Hoàn thành! Bạn đã học xong " + words.length + " từ.");
    window.location.href = "/flashcards";
}

function getPosName(pos) {
    const posNames = {
        "noun": "Danh từ",
        "verb": "Động từ", 
        "adjective": "Tính từ",
        "adverb": "Trạng từ",
        "preposition": "Giới từ",
        "conjunction": "Liên từ",
        "interjection": "Thán từ"
    };
    return posNames[pos] || pos;
}

// Event listeners
document.getElementById("btn-flip").addEventListener("click", flipCard);
document.getElementById("btn-incorrect").addEventListener("click", () => submitResult("incorrect"));
document.getElementById("btn-hard").addEventListener("click", () => submitResult("hard"));
document.getElementById("btn-correct").addEventListener("click", () => submitResult("correct"));
document.getElementById("btn-easy").addEventListener("click", () => submitResult("easy"));

// Audio functionality
document.getElementById("play-audio").addEventListener("click", function() {
    const word = words[currentIndex];
    if (word.lemma) {
        // Use Web Speech API for pronunciation
        if ("speechSynthesis" in window) {
            const utterance = new SpeechSynthesisUtterance(word.lemma);
            utterance.lang = "en-US";
            utterance.rate = 0.8;
            speechSynthesis.speak(utterance);
        }
    }
});

// Keyboard shortcuts
document.addEventListener("keydown", function(e) {
    if (e.key === " " || e.key === "Enter") {
        e.preventDefault();
        if (!isFlipped) {
            flipCard();
        }
    } else if (e.key === "1" && isFlipped) {
        submitResult("incorrect");
    } else if (e.key === "2" && isFlipped) {
        submitResult("hard");
    } else if (e.key === "3" && isFlipped) {
        submitResult("correct");
    } else if (e.key === "4" && isFlipped) {
        submitResult("easy");
    }
});
</script>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
