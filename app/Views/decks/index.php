<?php
$title = 'Danh sách Deck';
?>
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">📚 Danh sách Deck</h1>
                        <p class="text-gray-600">Khám phá các bộ từ vựng thú vị và bắt đầu học ngay</p>
                    </div>
                    <a href="/decks/create" 
                       class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>Tạo Deck mới
                    </a>
                </div>
            </div>
        </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-center">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" placeholder="Tìm kiếm deck..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tất cả danh mục</option>
                    <option value="toeic">TOEIC</option>
                    <option value="ielts">IELTS</option>
                    <option value="toefl">TOEFL</option>
                </select>
            </div>
            <div>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sắp xếp theo</option>
                    <option value="newest">Mới nhất</option>
                    <option value="popular">Phổ biến</option>
                    <option value="rating">Đánh giá cao</option>
                </select>
            </div>
            <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Lọc kết quả
            </button>
        </div>
    </div>

    <!-- Decks Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Sample Deck Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl">
            <div class="h-40 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1554224155-1696413565d3?auto=format&fit=crop&w=600&q=80')"></div>
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">TOEIC</span>
                    <div class="flex items-center text-yellow-400">
                        <i class="fas fa-star text-sm"></i>
                        <span class="ml-1 text-sm font-bold text-gray-700">4.5</span>
                    </div>
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 mb-2 truncate">Từ vựng TOEIC cơ bản</h3>
                <p class="text-gray-600 text-sm mb-4 h-10">Bộ từ vựng thiết yếu dành cho người mới bắt đầu luyện thi TOEIC.</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span class="flex items-center"><i class="fas fa-book-open mr-2 text-blue-500"></i>150 từ</span>
                    <span class="flex items-center"><i class="fas fa-users mr-2 text-indigo-500"></i>1.2k học viên</span>
                </div>
                
                <div class="flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        <i class="fas fa-play mr-2"></i>Học ngay
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors text-gray-600">
                        <i class="fas fa-heart text-red-500"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Add more deck cards here -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl">
            <div class="h-40 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=600&q=80')"></div>
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">IELTS</span>
                    <div class="flex items-center text-yellow-400">
                        <i class="fas fa-star text-sm"></i>
                        <span class="ml-1 text-sm font-bold text-gray-700">4.8</span>
                    </div>
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 mb-2 truncate">Academic Vocabulary</h3>
                <p class="text-gray-600 text-sm mb-4 h-10">Từ vựng học thuật nâng cao cho band 7.0+ IELTS.</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span class="flex items-center"><i class="fas fa-book-open mr-2 text-blue-500"></i>200 từ</span>
                    <span class="flex items-center"><i class="fas fa-users mr-2 text-indigo-500"></i>856 học viên</span>
                </div>
                
                <div class="flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        <i class="fas fa-play mr-2"></i>Học ngay
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors text-gray-600">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        <nav class="inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
            <a href="#" class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a href="#" aria-current="page" class="relative z-10 inline-flex items-center px-4 py-2 border border-blue-500 bg-blue-50 text-sm font-medium text-blue-600">1</a>
            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">2</a>
            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">3</a>
            <a href="#" class="relative inline-flex items-center px-3 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                <i class="fas fa-chevron-right"></i>
            </a>
        </nav>
    </div>
</div>
