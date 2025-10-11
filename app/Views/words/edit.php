<?php
$title = 'Sửa từ vựng - HocTuVung';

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
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-red-50 to-pink-50">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-red-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Sửa từ vựng</h1>
                        <p class="text-orange-100 mt-1">Cập nhật thông tin từ vựng</p>
                    </div>
                </div>
            </div>
            
            <!-- Form -->
            <div class="p-8">
                <form action="/words/update" method="POST" class="space-y-8">
                    <input type="hidden" name="id" value="' . $word['id'] . '">
                    <input type="hidden" name="csrf_token" value="' . $csrf_token . '">
                    
                    <!-- Basic Info -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle text-orange-600 mr-2"></i>
                            Thông tin cơ bản
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="lemma" class="block text-sm font-medium text-gray-700">
                                    Từ vựng <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="lemma" 
                                       name="lemma" 
                                       value="' . htmlspecialchars($word['lemma']) . '"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       placeholder="Nhập từ vựng tiếng Anh">
                            </div>

                            <div class="space-y-2">
                                <label for="pos" class="block text-sm font-medium text-gray-700">
                                    Loại từ <span class="text-red-500">*</span>
                                </label>
                                <select id="pos" 
                                        name="pos"
                                        required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Chọn loại từ</option>
                                    <option value="noun"' . ($word['pos'] == 'noun' ? ' selected' : '') . '>📚 Danh từ (Noun)</option>
                                    <option value="verb"' . ($word['pos'] == 'verb' ? ' selected' : '') . '>🏃 Động từ (Verb)</option>
                                    <option value="adjective"' . ($word['pos'] == 'adjective' ? ' selected' : '') . '>🎨 Tính từ (Adjective)</option>
                                    <option value="adverb"' . ($word['pos'] == 'adverb' ? ' selected' : '') . '>⚡ Trạng từ (Adverb)</option>
                                    <option value="preposition"' . ($word['pos'] == 'preposition' ? ' selected' : '') . '>📍 Giới từ (Preposition)</option>
                                    <option value="conjunction"' . ($word['pos'] == 'conjunction' ? ' selected' : '') . '>🔗 Liên từ (Conjunction)</option>
                                    <option value="interjection"' . ($word['pos'] == 'interjection' ? ' selected' : '') . '>😮 Thán từ (Interjection)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="ipa" class="block text-sm font-medium text-gray-700">
                                    Phiên âm IPA
                                </label>
                                <input type="text" 
                                       id="ipa" 
                                       name="ipa"
                                       value="' . htmlspecialchars($word['ipa'] ?? '') . '"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       placeholder="/həˈloʊ/">
                            </div>

                            <div class="space-y-2">
                                <label for="level" class="block text-sm font-medium text-gray-700">
                                    Độ khó
                                </label>
                                <select id="level" 
                                        name="level"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                    <option value="easy"' . ($word['level'] == 'easy' ? ' selected' : '') . '>🟢 Dễ</option>
                                    <option value="medium"' . ($word['level'] == 'medium' ? ' selected' : '') . '>🟡 Trung bình</option>
                                    <option value="hard"' . ($word['level'] == 'hard' ? ' selected' : '') . '>🔴 Khó</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Meanings -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-language text-blue-600 mr-2"></i>
                            Nghĩa và định nghĩa
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="meaning_en" class="block text-sm font-medium text-gray-700">
                                    Nghĩa tiếng Anh
                                </label>
                                <textarea id="meaning_en" 
                                          name="meaning_en" 
                                          rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                          placeholder="English definition...">' . htmlspecialchars($word['meaning_en'] ?? '') . '</textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="meaning_vn" class="block text-sm font-medium text-gray-700">
                                    Nghĩa tiếng Việt <span class="text-red-500">*</span>
                                </label>
                                <textarea id="meaning_vn" 
                                          name="meaning_vn" 
                                          rows="3"
                                          required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                          placeholder="Nghĩa tiếng Việt...">' . htmlspecialchars($word['meaning_vn'] ?? '') . '</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Examples -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-quote-left text-purple-600 mr-2"></i>
                            Ví dụ sử dụng
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="example_en" class="block text-sm font-medium text-gray-700">
                                    Ví dụ tiếng Anh
                                </label>
                                <textarea id="example_en" 
                                          name="example_en" 
                                          rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                          placeholder="Example sentence in English...">' . htmlspecialchars($word['example_en'] ?? '') . '</textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="example_vn" class="block text-sm font-medium text-gray-700">
                                    Ví dụ tiếng Việt
                                </label>
                                <textarea id="example_vn" 
                                          name="example_vn" 
                                          rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                          placeholder="Ví dụ câu tiếng Việt...">' . htmlspecialchars($word['example_vn'] ?? '') . '</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-cog text-green-600 mr-2"></i>
                            Thông tin bổ sung
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="tags" class="block text-sm font-medium text-gray-700">
                                    Tags
                                </label>
                                <input type="text" 
                                       id="tags" 
                                       name="tags"
                                       value="' . htmlspecialchars(getTagsAsString($word['tags'] ?? '')) . '"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       placeholder="toeic, basic, common">
                                <p class="text-xs text-gray-500">Cách nhau bởi dấu phẩy</p>
                            </div>

                            <div class="space-y-2">
                                <label for="image_url" class="block text-sm font-medium text-gray-700">
                                    Hình ảnh
                                </label>
                                <input type="url" 
                                       id="image_url" 
                                       name="image_url"
                                       value="' . htmlspecialchars($word['image_url'] ?? '') . '"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       placeholder="https://example.com/image.jpg">
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-8 border-t border-gray-200">
                        <a href="/words" 
                           class="flex items-center px-6 py-3 text-gray-600 hover:text-gray-800 transition-colors bg-gray-100 hover:bg-gray-200 rounded-xl">
                            <i class="fas fa-arrow-left mr-2"></i>Quay lại
                        </a>
                        
                        <div class="flex space-x-4">
                            <button type="button" 
                                    onclick="window.history.back()"
                                    class="px-6 py-3 text-gray-600 hover:text-gray-800 transition-colors border border-gray-300 rounded-xl hover:bg-gray-50">
                                Hủy
                            </button>
                            <button type="submit" 
                                    class="px-8 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-xl hover:from-orange-700 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-save mr-2"></i>Cập nhật từ vựng
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
