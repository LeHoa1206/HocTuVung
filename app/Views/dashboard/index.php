<?php
$title = 'Dashboard - HocTuVung';
$content = '
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Welcome Header -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            👋 Chào mừng trở lại, ' . htmlspecialchars($user['name']) . '!
                        </h1>
                        <p class="text-gray-600">Hãy tiếp tục hành trình học từ vựng của bạn</p>
                    </div>
                    <div class="flex space-x-4">
                        <a href="/decks/create" 
                           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus mr-2"></i>Tạo Deck
                        </a>
                        <a href="/words/create" 
                           class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-book mr-2"></i>Thêm Từ
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-book text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Từ đã học</p>
                        <p class="text-2xl font-bold text-gray-900">' . ($studyStats['words_learned'] ?? 0) . '</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-layer-group text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Deck của bạn</p>
                        <p class="text-2xl font-bold text-gray-900">' . count($userDecks) . '</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-fire text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Streak</p>
                        <p class="text-2xl font-bold text-gray-900">' . ($studyStats['streak'] ?? 0) . ' ngày</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-trophy text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Điểm số</p>
                        <p class="text-2xl font-bold text-gray-900">' . ($studyStats['total_score'] ?? 0) . '</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- My Decks -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-layer-group text-blue-600 mr-2"></i>
                            Deck của bạn
                        </h2>
                        <a href="/decks" class="text-blue-600 hover:text-blue-500 font-medium">
                            Xem tất cả
                        </a>
                    </div>

                    ' . (empty($userDecks) ? '
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-layer-group text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có deck nào</h3>
                        <p class="text-gray-600 mb-6">Tạo deck đầu tiên để bắt đầu học từ vựng</p>
                        <a href="/decks/create" 
                           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus mr-2"></i>Tạo Deck Đầu Tiên
                        </a>
                    </div>
                    ' : '
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        ' . implode("", array_map(function($deck) {
                            return '
                            <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-semibold text-gray-900">' . htmlspecialchars($deck['title']) . '</h3>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                        ' . ($deck['actual_word_count'] ?? 0) . ' từ
                                    </span>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">' . htmlspecialchars($deck['description'] ?? '') . '</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-calendar mr-1"></i>
                                        ' . date('d/m/Y', strtotime($deck['created_at'])) . '
                                    </div>
                                    <a href="/decks/' . $deck['id'] . '" 
                                       class="text-blue-600 hover:text-blue-500 font-medium text-sm">
                                        Học ngay →
                                    </a>
                                </div>
                            </div>
                            ';
                        }, array_slice($userDecks, 0, 4))) . '
                    </div>
                    ') . '
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                        Hành động nhanh
                    </h3>
                    <div class="space-y-3">
                        <a href="/learn/flashcard" 
                           class="flex items-center p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl hover:from-blue-100 hover:to-indigo-100 transition-all duration-200">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-layer-group text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Học Flashcard</p>
                                <p class="text-sm text-gray-600">Ôn tập từ vựng</p>
                            </div>
                        </a>

                        <a href="/quiz/start" 
                           class="flex items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl hover:from-green-100 hover:to-emerald-100 transition-all duration-200">
                            <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-question-circle text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Làm Quiz</p>
                                <p class="text-sm text-gray-600">Kiểm tra kiến thức</p>
                            </div>
                        </a>

                        <a href="/dictionary" 
                           class="flex items-center p-3 bg-gradient-to-r from-purple-50 to-violet-50 rounded-xl hover:from-purple-100 hover:to-violet-100 transition-all duration-200">
                            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-book-open text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Từ điển</p>
                                <p class="text-sm text-gray-600">Tra cứu từ vựng</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Popular Decks -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-fire text-orange-600 mr-2"></i>
                        Deck phổ biến
                    </h3>
                    <div class="space-y-3">
                        ' . (empty($popularDecks) ? '
                        <p class="text-gray-600 text-sm">Chưa có deck phổ biến nào</p>
                        ' : implode("", array_map(function($deck) {
                            return '
                            <div class="flex items-center p-3 border border-gray-200 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-star text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">' . htmlspecialchars($deck['title']) . '</p>
                                    <p class="text-xs text-gray-600">' . ($deck['actual_word_count'] ?? 0) . ' từ</p>
                                </div>
                                <a href="/decks/' . $deck['id'] . '" 
                                   class="text-blue-600 hover:text-blue-500">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            ';
                        }, array_slice($popularDecks, 0, 3)))) . '
                    </div>
                </div>

                <!-- Study Progress -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-line text-green-600 mr-2"></i>
                        Tiến trình học
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span>Từ đã học</span>
                                <span>' . ($studyStats['words_learned'] ?? 0) . '</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full" 
                                     style="width: ' . min(100, (($studyStats['words_learned'] ?? 0) / 100) * 100) . '%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span>Streak hiện tại</span>
                                <span>' . ($studyStats['streak'] ?? 0) . ' ngày</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-2 rounded-full" 
                                     style="width: ' . min(100, (($studyStats['streak'] ?? 0) / 30) * 100) . '%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';