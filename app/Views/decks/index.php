<?php
$title = 'Danh sách Deck';
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">📚 Danh sách Deck</h1>
                        <p class="text-gray-600">Khám phá các bộ từ vựng thú vị và bắt đầu học ngay</p>
                    </div>
                    <a href="/decks/create" 
                       class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>Tạo Deck Mới
                    </a>
                </div>
            </div>
        </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-wrap gap-4">
            <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Tất cả danh mục</option>
                <option value="toeic">TOEIC</option>
                <option value="ielts">IELTS</option>
                <option value="toefl">TOEFL</option>
                <option value="giao-tiep">Giao tiếp</option>
                <option value="chuyen-nganh">Chuyên ngành</option>
            </select>
            
            <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Sắp xếp theo</option>
                <option value="newest">Mới nhất</option>
                <option value="popular">Phổ biến</option>
                <option value="rating">Đánh giá cao</option>
            </select>
            
            <input type="text" 
                   placeholder="Tìm kiếm deck..."
                   class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    <!-- Decks Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Sample Deck Card -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">TOEIC</span>
                    <div class="flex items-center text-yellow-500">
                        <i class="fas fa-star"></i>
                        <span class="ml-1 text-sm text-gray-600">4.5</span>
                    </div>
                </div>
                
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Từ vựng TOEIC cơ bản</h3>
                <p class="text-gray-600 text-sm mb-4">Bộ từ vựng cơ bản cho kỳ thi TOEIC</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-book mr-1"></i>150 từ</span>
                    <span><i class="fas fa-users mr-1"></i>1.2k học viên</span>
                </div>
                
                <div class="flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                        <i class="fas fa-play mr-1"></i>Học ngay
                    </button>
                    <button class="px-3 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Add more deck cards here -->
        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">IELTS</span>
                    <div class="flex items-center text-yellow-500">
                        <i class="fas fa-star"></i>
                        <span class="ml-1 text-sm text-gray-600">4.8</span>
                    </div>
                </div>
                
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Academic Vocabulary</h3>
                <p class="text-gray-600 text-sm mb-4">Từ vựng học thuật cho IELTS</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-book mr-1"></i>200 từ</span>
                    <span><i class="fas fa-users mr-1"></i>856 học viên</span>
                </div>
                
                <div class="flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                        <i class="fas fa-play mr-1"></i>Học ngay
                    </button>
                    <button class="px-3 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        <nav class="flex space-x-2">
            <button class="px-3 py-2 text-gray-500 hover:text-gray-700">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="px-3 py-2 bg-blue-600 text-white rounded-md">1</button>
            <button class="px-3 py-2 text-gray-500 hover:text-gray-700">2</button>
            <button class="px-3 py-2 text-gray-500 hover:text-gray-700">3</button>
            <button class="px-3 py-2 text-gray-500 hover:text-gray-700">
                <i class="fas fa-chevron-right"></i>
            </button>
        </nav>
    </div>
</div>
