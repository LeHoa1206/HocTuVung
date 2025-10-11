<?php
$title = 'Quản lý từ vựng - HocTuVung';
$content = '
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">📚 Quản lý từ vựng</h1>
                        <p class="text-gray-600">Quản lý và tổ chức từ vựng của bạn</p>
                    </div>
                    <div class="flex space-x-4">
                        <a href="/words/create" 
                           class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus mr-2"></i>Thêm từ mới
                        </a>
                        <a href="/words/import" 
                           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-upload mr-2"></i>Import CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-blue-600"></i>Tìm kiếm
                    </label>
                    <input type="text" 
                           placeholder="Tìm từ vựng..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-green-600"></i>Loại từ
                    </label>
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        <option value="">Tất cả loại từ</option>
                        <option value="noun">Danh từ</option>
                        <option value="verb">Động từ</option>
                        <option value="adjective">Tính từ</option>
                        <option value="adverb">Trạng từ</option>
                        <option value="preposition">Giới từ</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sort mr-2 text-purple-600"></i>Sắp xếp
                    </label>
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        <option value="newest">Mới nhất</option>
                        <option value="oldest">Cũ nhất</option>
                        <option value="alphabetical">A-Z</option>
                        <option value="difficulty">Độ khó</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white px-4 py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-search mr-2"></i>Tìm kiếm
                    </button>
                </div>
            </div>
        </div>

        <!-- Words Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            ' . (empty($words) ? '
            <div class="col-span-full">
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có từ vựng nào</h3>
                    <p class="text-gray-600 mb-6">Thêm từ vựng đầu tiên để bắt đầu học</p>
                    <a href="/words/create" 
                       class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-3 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>Thêm từ vựng đầu tiên
                    </a>
                </div>
            </div>
            ' : implode("", array_map(function($word) use ($user) {
                $posColors = [
                    'noun' => 'blue',
                    'verb' => 'green', 
                    'adjective' => 'purple',
                    'adverb' => 'orange',
                    'preposition' => 'red',
                    'conjunction' => 'indigo',
                    'interjection' => 'pink'
                ];
                $posNames = [
                    'noun' => 'Danh từ',
                    'verb' => 'Động từ',
                    'adjective' => 'Tính từ', 
                    'adverb' => 'Trạng từ',
                    'preposition' => 'Giới từ',
                    'conjunction' => 'Liên từ',
                    'interjection' => 'Thán từ'
                ];
                $levelNames = [
                    'easy' => 'Dễ',
                    'medium' => 'Trung bình',
                    'hard' => 'Khó'
                ];
                $levelColors = [
                    'easy' => 'green',
                    'medium' => 'yellow',
                    'hard' => 'red'
                ];
                
                $posColor = $posColors[$word['pos']] ?? 'gray';
                $posName = $posNames[$word['pos']] ?? ucfirst($word['pos']);
                $levelName = $levelNames[$word['level']] ?? ucfirst($word['level']);
                $levelColor = $levelColors[$word['level']] ?? 'gray';
                
                // Process tags
                $tags = [];
                if (!empty($word['tags'])) {
                    $tags = is_string($word['tags']) ? json_decode($word['tags'], true) : $word['tags'];
                    $tags = is_array($tags) ? $tags : [];
                }
                
                return '
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-' . $posColor . '-500 to-' . $posColor . '-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-book text-white"></i>
                                </div>
                                <div>
                                    <a href="/words/' . $word['id'] . '" class="hover:text-blue-600 transition-colors">
                                        <h3 class="font-bold text-gray-900">' . htmlspecialchars($word['lemma']) . '</h3>
                                        <p class="text-sm text-gray-600">' . htmlspecialchars($word['ipa'] ?? '') . '</p>
                                    </a>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                ' . (isset($user) && ($word['created_by'] == $user['id'] || $user['role'] == 'admin') ? '
                                <a href="/words/edit?id=' . $word['id'] . '" 
                                   class="text-blue-600 hover:text-blue-500 p-2 rounded-lg hover:bg-blue-50 transition-all duration-200"
                                   title="Sửa từ vựng">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteWord(' . $word['id'] . ')" 
                                        class="text-red-600 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition-all duration-200"
                                        title="Xóa từ vựng">
                                    <i class="fas fa-trash"></i>
                                </button>
                                ' : '
                                <span class="text-gray-400 p-2" title="Không có quyền chỉnh sửa">
                                    <i class="fas fa-lock"></i>
                                </span>
                                ') . '
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-gray-700 mb-2">
                                <span class="font-medium">Nghĩa:</span> ' . htmlspecialchars($word['meaning_vn']) . '
                            </p>
                            <p class="text-gray-600 text-sm mb-2">
                                <span class="font-medium">Loại từ:</span> 
                                <span class="px-2 py-1 bg-' . $posColor . '-100 text-' . $posColor . '-800 text-xs rounded-full">' . $posName . '</span>
                            </p>
                            ' . (!empty($tags) ? '
                            <div class="flex flex-wrap gap-1">
                                <span class="text-xs text-gray-500">Tags:</span>
                                ' . implode("", array_map(function($tag) {
                                    return '<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">' . htmlspecialchars($tag) . '</span>';
                                }, $tags)) . '
                            </div>
                            ' : '') . '
                        </div>
                        
                        ' . (!empty($word['example_en']) ? '
                        <div class="mb-4">
                            <p class="text-gray-600 text-sm">
                                <span class="font-medium">Ví dụ:</span> "' . htmlspecialchars($word['example_en']) . '"
                            </p>
                        </div>
                        ' : '') . '
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-star text-' . $levelColor . '-500 mr-1"></i>
                                <span>Độ khó: ' . $levelName . '</span>
                            </div>
                            <div class="flex space-x-2">
                                <button class="text-green-600 hover:text-green-500 text-sm">
                                    <i class="fas fa-play mr-1"></i>Học
                                </button>
                                <button class="text-purple-600 hover:text-purple-500 text-sm">
                                    <i class="fas fa-heart mr-1"></i>Yêu thích
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }, $words))) . '
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            <nav class="flex space-x-2">
                <button class="px-4 py-2 text-gray-500 hover:text-gray-700 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-xl shadow-lg">1</button>
                <button class="px-4 py-2 text-gray-500 hover:text-gray-700 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200">2</button>
                <button class="px-4 py-2 text-gray-500 hover:text-gray-700 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200">3</button>
                <button class="px-4 py-2 text-gray-500 hover:text-gray-700 bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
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