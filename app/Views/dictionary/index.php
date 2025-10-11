<?php
$title = 'Từ điển - HocTuVung';
$content = '
<div class="space-y-6">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-3xl font-bold text-gray-900">Từ điển</h1>
        <p class="mt-2 text-lg text-gray-600">Tra cứu từ vựng tiếng Anh</p>
    </div>

    <!-- Search Box -->
    <div class="max-w-2xl mx-auto">
        <div class="relative search-container">
            <input type="text" id="dictionary-search" 
                   placeholder="Nhập từ vựng cần tra cứu..." 
                   class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   value="' . htmlspecialchars($search ?? '') . '">
            <div class="absolute right-3 top-3">
                <i class="fas fa-search text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Search Results -->
    ' . (!empty($words) ? '
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    Kết quả tìm kiếm cho "' . htmlspecialchars($search) . '"
                </h2>
                
                <div class="space-y-6">
                    ' . implode('', array_map(function($word) {
                        return '
                        <div class="border-b border-gray-200 pb-6 last:border-b-0">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-gray-900">' . htmlspecialchars($word['lemma']) . '</h3>
                                    ' . ($word['ipa'] ? '<p class="text-lg text-gray-600 mt-1">' . htmlspecialchars($word['ipa']) . '</p>' : '') . '
                                    ' . ($word['pos'] ? '<span class="inline-block bg-blue-100 text-blue-800 text-sm px-2 py-1 rounded-full mt-2">' . htmlspecialchars($word['pos']) . '</span>' : '') . '
                                    
                                    <div class="mt-4">
                                        <h4 class="font-semibold text-gray-900 mb-2">Nghĩa tiếng Việt:</h4>
                                        <p class="text-gray-700">' . htmlspecialchars($word['meaning_vn'] ?? $word['meaning_en']) . '</p>
                                    </div>
                                    
                                    ' . ($word['meaning_en'] && $word['meaning_en'] !== $word['meaning_vn'] ? '
                                    <div class="mt-3">
                                        <h4 class="font-semibold text-gray-900 mb-2">English meaning:</h4>
                                        <p class="text-gray-700">' . htmlspecialchars($word['meaning_en']) . '</p>
                                    </div>
                                    ' : '') . '
                                    
                                    ' . ($word['example_en'] ? '
                                    <div class="mt-3">
                                        <h4 class="font-semibold text-gray-900 mb-2">Ví dụ:</h4>
                                        <p class="text-gray-700 italic">"' . htmlspecialchars($word['example_en']) . '"</p>
                                        ' . ($word['example_vn'] ? '<p class="text-gray-600 mt-1">"' . htmlspecialchars($word['example_vn']) . '"</p>' : '') . '
                                    </div>
                                    ' : '') . '
                                </div>
                                
                                <div class="ml-6 flex flex-col space-y-2">
                                    <a href="/words/' . $word['id'] . '" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-center">
                                        <i class="fas fa-eye mr-1"></i>Chi tiết
                                    </a>
                                    <button onclick="addToDeck(' . $word['id'] . ')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-plus mr-1"></i>Thêm vào deck
                                    </button>
                                </div>
                            </div>
                        </div>
                        ';
                    }, $words)) . '
                </div>
            </div>
        </div>
    </div>
    ' : ($search ? '
    <div class="max-w-2xl mx-auto text-center">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-search text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Không tìm thấy từ vựng</h3>
            <p class="text-gray-600 mb-4">Không có kết quả nào cho "' . htmlspecialchars($search) . '"</p>
            <p class="text-sm text-gray-500">Hãy thử với từ khóa khác hoặc kiểm tra chính tả</p>
        </div>
    </div>
    ' : '
    <div class="max-w-2xl mx-auto text-center">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Chào mừng đến với từ điển</h3>
            <p class="text-gray-600 mb-4">Nhập từ vựng vào ô tìm kiếm để bắt đầu tra cứu</p>
            <div class="flex justify-center space-x-4">
                <a href="/words" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-list mr-1"></i>Xem tất cả từ vựng
                </a>
                <a href="/words/create" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-plus mr-1"></i>Thêm từ vựng
                </a>
            </div>
        </div>
    </div>
    ')) . '
</div>

<script>
function addToDeck(wordId) {
    // Show modal to select deck or create new one
    if (confirm("Bạn muốn thêm từ này vào deck nào?")) {
        // This would open a modal or redirect to deck selection
        window.location.href = "/decks?add_word=" + wordId;
    }
}
</script>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
?>