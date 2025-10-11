<?php
$title = 'Tạo Deck Mới';
$user = $this->auth->user();
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-layer-group text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Tạo Deck Mới</h1>
                        <p class="text-blue-100 mt-1">Tạo một bộ từ vựng mới để học tập hiệu quả</p>
                    </div>
                </div>
            </div>
            
            <!-- Form -->
            <div class="p-8">

                <form action="/decks" method="POST" class="space-y-8">
                    <!-- Basic Info -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                            Thông tin cơ bản
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="title" class="block text-sm font-medium text-gray-700">
                                    Tên Deck <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="Ví dụ: Từ vựng TOEIC cơ bản">
                            </div>

                            <div class="space-y-2">
                                <label for="category" class="block text-sm font-medium text-gray-700">
                                    Danh mục
                                </label>
                                <select id="category" 
                                        name="category"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Chọn danh mục</option>
                                    <option value="toeic">📚 TOEIC</option>
                                    <option value="ielts">🎓 IELTS</option>
                                    <option value="toefl">🌍 TOEFL</option>
                                    <option value="giao-tiep">💬 Giao tiếp</option>
                                    <option value="chuyen-nganh">🔬 Chuyên ngành</option>
                                    <option value="khac">📖 Khác</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-align-left text-green-600 mr-2"></i>
                            Mô tả chi tiết
                        </h3>
                        
                        <div class="space-y-2">
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Mô tả deck
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Mô tả ngắn gọn về deck này..."></textarea>
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-cog text-purple-600 mr-2"></i>
                            Cài đặt
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="visibility" class="block text-sm font-medium text-gray-700">
                                    Quyền riêng tư
                                </label>
                                <select id="visibility" 
                                        name="visibility"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="public">🌍 Công khai</option>
                                    <option value="private">🔒 Riêng tư</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="tags" class="block text-sm font-medium text-gray-700">
                                    Tags
                                </label>
                                <input type="text" 
                                       id="tags" 
                                       name="tags"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="toeic, cơ bản, từ vựng">
                                <p class="text-xs text-gray-500">Cách nhau bởi dấu phẩy</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-8 border-t border-gray-200">
                        <a href="/dashboard" 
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
                                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-plus mr-2"></i>Tạo Deck
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
