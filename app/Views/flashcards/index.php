<?php
$title = 'Học Flashcard - HocTuVung';
$content = '
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-red-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full mb-6">
                <i class="fas fa-brain text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Học Flashcard Thông Minh</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Hệ thống học từ vựng với Spaced Repetition System (SRS) giúp bạn ghi nhớ lâu dài
            </p>
        </div>

        <!-- Study Modes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-play text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Học Bình Thường</h3>
                <p class="text-gray-600 mb-4">Học tất cả từ trong deck</p>
                <div class="text-sm text-gray-500">Tốt cho người mới bắt đầu</div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-redo text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Ôn Tập SRS</h3>
                <p class="text-gray-600 mb-4">Chỉ học từ cần ôn theo thuật toán</p>
                <div class="text-sm text-gray-500">Tối ưu cho ghi nhớ lâu dài</div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Từ Mới</h3>
                <p class="text-gray-600 mb-4">Chỉ học từ chưa từng học</p>
                <div class="text-sm text-gray-500">Mở rộng vốn từ vựng</div>
            </div>
        </div>

        <!-- My Decks -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-folder text-purple-600 mr-3"></i>
                Deck của tôi
            </h2>
            
            ' . (empty($ownedDecks) ? '
            <div class="text-center py-12 bg-white rounded-2xl shadow-lg">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-folder-open text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có deck nào</h3>
                <p class="text-gray-600 mb-6">Tạo deck đầu tiên để bắt đầu học</p>
                <a href="/decks/create" 
                   class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-2"></i>Tạo deck mới
                </a>
            </div>
            ' : '
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                ' . implode("", array_map(function($deck) {
                    return '
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-layer-group text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">' . htmlspecialchars($deck['title']) . '</h3>
                                        <p class="text-sm text-gray-600">' . $deck['word_count'] . ' từ</p>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Sở hữu</span>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4">' . htmlspecialchars($deck['description'] ?? '') . '</p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-eye mr-1"></i>
                                    <span>' . $deck['study_count'] . ' lượt học</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-star mr-1"></i>
                                    <span>' . number_format($deck['rating'], 1) . '</span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="/flashcards/study?deck_id=' . $deck['id'] . '&mode=normal" 
                                   class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-center py-2 px-4 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-play mr-1"></i>Học
                                </a>
                                <a href="/flashcards/study?deck_id=' . $deck['id'] . '&mode=review" 
                                   class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-center py-2 px-4 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-redo mr-1"></i>Ôn tập
                                </a>
                            </div>
                        </div>
                    </div>
                    ';
                }, $ownedDecks)) . '
            </div>
            ') . '
        </div>

        <!-- Subscribed Decks -->
        ' . (!empty($subscribedDecks) ? '
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-heart text-red-600 mr-3"></i>
                Deck đã đăng ký
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                ' . implode("", array_map(function($deck) {
                    return '
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-500 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-heart text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">' . htmlspecialchars($deck['title']) . '</h3>
                                        <p class="text-sm text-gray-600">by ' . htmlspecialchars($deck['owner_name']) . '</p>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Đã đăng ký</span>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4">' . htmlspecialchars($deck['description'] ?? '') . '</p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-eye mr-1"></i>
                                    <span>' . $deck['study_count'] . ' lượt học</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-star mr-1"></i>
                                    <span>' . number_format($deck['rating'], 1) . '</span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="/flashcards/study?deck_id=' . $deck['id'] . '&mode=normal" 
                                   class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-center py-2 px-4 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-play mr-1"></i>Học
                                </a>
                                <a href="/flashcards/study?deck_id=' . $deck['id'] . '&mode=review" 
                                   class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-center py-2 px-4 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-redo mr-1"></i>Ôn tập
                                </a>
                            </div>
                        </div>
                    </div>
                    ';
                }, $subscribedDecks)) . '
            </div>
        </div>
        ' : '') . '

        <!-- Popular Decks -->
        ' . (!empty($popularDecks) ? '
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-fire text-orange-600 mr-3"></i>
                Deck phổ biến
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                ' . implode("", array_map(function($deck) {
                    return '
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-fire text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">' . htmlspecialchars($deck['title']) . '</h3>
                                        <p class="text-sm text-gray-600">by ' . htmlspecialchars($deck['owner_name']) . '</p>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Phổ biến</span>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4">' . htmlspecialchars($deck['description'] ?? '') . '</p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-eye mr-1"></i>
                                    <span>' . $deck['study_count'] . ' lượt học</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-star mr-1"></i>
                                    <span>' . number_format($deck['rating'], 1) . '</span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="/flashcards/study?deck_id=' . $deck['id'] . '&mode=normal" 
                                   class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-center py-2 px-4 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-play mr-1"></i>Học
                                </a>
                                <button class="flex-1 bg-gradient-to-r from-gray-600 to-gray-700 text-white text-center py-2 px-4 rounded-xl hover:from-gray-700 hover:to-gray-800 transition-all duration-200 text-sm font-medium">
                                    <i class="fas fa-plus mr-1"></i>Đăng ký
                                </button>
                            </div>
                        </div>
                    </div>
                    ';
                }, $popularDecks)) . '
            </div>
        </div>
        ' : '') . '
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
