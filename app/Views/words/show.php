<?php
$title = 'Chi tiết từ vựng - HocTuVung';

// Helper function to convert JSON tags to string
function getTagsAsString($tags) {
    if (empty($tags)) return '';
    if (is_string($tags)) {
        $decoded = json_decode($tags, true);
        return is_array($decoded) ? implode(', ', $decoded) : $tags;
    }
    return is_array($tags) ? implode(', ', $tags) : '';
}

$content = '
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="/words" 
               class="inline-flex items-center text-gray-600 hover:text-gray-800 transition-colors bg-white rounded-xl px-4 py-2 shadow-sm hover:shadow-md">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại danh sách
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Word Card -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-book text-white text-2xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl font-bold text-white">' . htmlspecialchars($word['lemma']) . '</h1>
                                    <p class="text-blue-100 text-lg">' . htmlspecialchars($word['ipa'] ?? '') . '</p>
                                </div>
                            </div>
                            ' . (isset($user) && ($word['created_by'] == $user['id'] || $user['role'] == 'admin') ? '
                            <div class="flex space-x-2">
                                <a href="/words/edit?id=' . $word['id'] . '" 
                                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-xl transition-all duration-200"
                                   title="Sửa từ vựng">
                                    <i class="fas fa-edit mr-2"></i>Sửa
                                </a>
                                <button onclick="deleteWord(' . $word['id'] . ')" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition-all duration-200"
                                        title="Xóa từ vựng">
                                    <i class="fas fa-trash mr-2"></i>Xóa
                                </button>
                            </div>
                            ' : '') . '
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8">
                        <!-- Meanings -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-language text-blue-600 mr-2"></i>
                                Nghĩa và định nghĩa
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                ' . (!empty($word['meaning_en']) ? '
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <h4 class="font-medium text-gray-700 mb-2">Tiếng Anh</h4>
                                    <p class="text-gray-600">' . htmlspecialchars($word['meaning_en']) . '</p>
                                </div>
                                ' : '') . '
                                <div class="bg-blue-50 rounded-xl p-4">
                                    <h4 class="font-medium text-gray-700 mb-2">Tiếng Việt</h4>
                                    <p class="text-gray-600">' . htmlspecialchars($word['meaning_vn']) . '</p>
                                </div>
                            </div>
                        </div>

                        <!-- Examples -->
                        ' . (!empty($word['example_en']) || !empty($word['example_vn']) ? '
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-quote-left text-green-600 mr-2"></i>
                                Ví dụ sử dụng
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                ' . (!empty($word['example_en']) ? '
                                <div class="bg-green-50 rounded-xl p-4">
                                    <h4 class="font-medium text-gray-700 mb-2">Tiếng Anh</h4>
                                    <p class="text-gray-600 italic">"' . htmlspecialchars($word['example_en']) . '"</p>
                                </div>
                                ' : '') . '
                                ' . (!empty($word['example_vn']) ? '
                                <div class="bg-yellow-50 rounded-xl p-4">
                                    <h4 class="font-medium text-gray-700 mb-2">Tiếng Việt</h4>
                                    <p class="text-gray-600 italic">"' . htmlspecialchars($word['example_vn']) . '"</p>
                                </div>
                                ' : '') . '
                            </div>
                        </div>
                        ' : '') . '

                        <!-- Word Info -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-purple-50 rounded-xl p-4 text-center">
                                <i class="fas fa-tag text-purple-600 text-2xl mb-2"></i>
                                <h4 class="font-medium text-gray-700 mb-1">Loại từ</h4>
                                <p class="text-gray-600">' . ucfirst($word['pos']) . '</p>
                            </div>
                            <div class="bg-orange-50 rounded-xl p-4 text-center">
                                <i class="fas fa-star text-orange-600 text-2xl mb-2"></i>
                                <h4 class="font-medium text-gray-700 mb-1">Độ khó</h4>
                                <p class="text-gray-600">' . ucfirst($word['level']) . '</p>
                            </div>
                            <div class="bg-green-50 rounded-xl p-4 text-center">
                                <i class="fas fa-calendar text-green-600 text-2xl mb-2"></i>
                                <h4 class="font-medium text-gray-700 mb-1">Ngày tạo</h4>
                                <p class="text-gray-600">' . date('d/m/Y', strtotime($word['created_at'])) . '</p>
                            </div>
                        </div>

                        <!-- Tags -->
                        ' . (!empty($tags) ? '
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-hashtag text-indigo-600 mr-2"></i>
                                Tags
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                ' . implode("", array_map(function($tag) {
                                    return '<span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-sm rounded-full">' . htmlspecialchars($tag) . '</span>';
                                }, $tags)) . '
                            </div>
                        </div>
                        ' : '') . '

                        <!-- Actions -->
                        <div class="flex flex-wrap gap-4">
                            <button class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-play mr-2"></i>Bắt đầu học
                            </button>
                            <button class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-heart mr-2"></i>Yêu thích
                            </button>
                            <button class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-plus mr-2"></i>Thêm vào deck
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Related Words -->
                ' . (!empty($relatedWords) ? '
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-link text-blue-600 mr-2"></i>
                        Từ liên quan
                    </h3>
                    <div class="space-y-3">
                        ' . implode("", array_map(function($relatedWord) {
                            return '
                            <a href="/words/' . $relatedWord['id'] . '" 
                               class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900">' . htmlspecialchars($relatedWord['lemma']) . '</h4>
                                        <p class="text-sm text-gray-600">' . htmlspecialchars($relatedWord['meaning_vn']) . '</p>
                                    </div>
                                    <i class="fas fa-chevron-right text-gray-400"></i>
                                </div>
                            </a>
                            ';
                        }, $relatedWords)) . '
                    </div>
                </div>
                ' : '') . '

                <!-- Study Stats -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-bar text-green-600 mr-2"></i>
                        Thống kê học tập
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Lần học</span>
                            <span class="font-semibold text-gray-900">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Độ chính xác</span>
                            <span class="font-semibold text-gray-900">-</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Lần cuối học</span>
                            <span class="font-semibold text-gray-900">Chưa học</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteWord(wordId) {
    if (confirm("Bạn có chắc chắn muốn xóa từ vựng này?")) {
        // Create a form to submit DELETE request
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "/words/delete?id=" + wordId;
        
        // Add CSRF token
        const csrfInput = document.createElement("input");
        csrfInput.type = "hidden";
        csrfInput.name = "csrf_token";
        csrfInput.value = "' . $csrf_token . '";
        form.appendChild(csrfInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
