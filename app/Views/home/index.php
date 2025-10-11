<?php
$title = 'HocTuVung - Học từ vựng thông minh';
$content = '
<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Học từ vựng </span>
                        <span class="block text-blue-600 xl:inline">thông minh</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Nền tảng học từ vựng tiếng Anh hiện đại với AI, flashcard, SRS và nhiều tính năng học tập thú vị. 
                        Giúp bạn học từ vựng hiệu quả và nhớ lâu hơn.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-xl shadow">
                            <a href="/auth/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transform hover:scale-105 transition-all duration-300">
                                <i class="fas fa-rocket mr-2"></i>
                                Bắt đầu miễn phí
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="/decks" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-blue-700 bg-blue-100 hover:bg-blue-200 md:py-4 md:text-lg md:px-10 transform hover:scale-105 transition-all duration-300">
                                <i class="fas fa-play mr-2"></i>
                                Khám phá ngay
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <div class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full relative">
            <img class="h-full w-full object-cover" src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Học tập">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-600 opacity-50"></div>
            <i class="fas fa-brain absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-white text-8xl opacity-75 animate-pulse"></i>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Tính năng</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Mọi thứ bạn cần để học từ vựng hiệu quả
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Chúng tôi cung cấp đầy đủ các công cụ và phương pháp học từ vựng tiên tiến nhất
            </p>
        </div>

        <div class="mt-10">
            <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 md:gap-x-8 md:gap-y-10">
                <div class="relative p-4 rounded-lg hover:bg-gray-50 transition-all">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-lg">
                            <i class="fas fa-layer-group text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Flashcard & SRS</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Hệ thống flashcard thông minh với Spaced Repetition System giúp bạn nhớ từ vựng lâu dài.
                    </dd>
                </div>

                <div class="relative p-4 rounded-lg hover:bg-gray-50 transition-all">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-lg">
                            <i class="fas fa-robot text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">AI Chat & Hỗ trợ</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Chatbot AI thông minh giúp giải thích từ vựng, tạo bài tập và đưa ra lời khuyên học tập.
                    </dd>
                </div>

                <div class="relative p-4 rounded-lg hover:bg-gray-50 transition-all">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-lg">
                            <i class="fas fa-gamepad text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Quiz & Minigame</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Nhiều dạng bài tập và trò chơi thú vị giúp việc học từ vựng không còn nhàm chán.
                    </dd>
                </div>

                <div class="relative p-4 rounded-lg hover:bg-gray-50 transition-all">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-lg">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Theo dõi tiến trình</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Dashboard chi tiết giúp bạn theo dõi tiến trình học tập và đưa ra kế hoạch học phù hợp.
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-blue-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="text-center p-4 rounded-lg hover:bg-white hover:shadow-lg transition-all">
                <div class="flex items-center justify-center text-blue-600 mb-2">
                    <i class="fas fa-book-open text-4xl mr-3"></i>
                    <div class="text-4xl font-bold">10,000+</div>
                </div>
                <div class="text-gray-600 font-medium">Từ vựng</div>
            </div>
            <div class="text-center p-4 rounded-lg hover:bg-white hover:shadow-lg transition-all">
                <div class="flex items-center justify-center text-blue-600 mb-2">
                    <i class="fas fa-layer-group text-4xl mr-3"></i>
                    <div class="text-4xl font-bold">5,000+</div>
                </div>
                <div class="text-gray-600 font-medium">Deck học tập</div>
            </div>
            <div class="text-center p-4 rounded-lg hover:bg-white hover:shadow-lg transition-all">
                <div class="flex items-center justify-center text-blue-600 mb-2">
                    <i class="fas fa-users text-4xl mr-3"></i>
                    <div class="text-4xl font-bold">1,000+</div>
                </div>
                <div class="text-gray-600 font-medium">Người dùng</div>
            </div>
            <div class="text-center p-4 rounded-lg hover:bg-white hover:shadow-lg transition-all">
                <div class="flex items-center justify-center text-blue-600 mb-2">
                    <i class="fas fa-smile-beam text-4xl mr-3"></i>
                    <div class="text-4xl font-bold">95%</div>
                </div>
                <div class="text-gray-600 font-medium">Hài lòng</div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-white">
    <div class="max-w-4xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <div class="p-8 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 shadow-2xl">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Sẵn sàng để bứt phá?</span>
                <span class="block">Tạo tài khoản miễn phí ngay hôm nay.</span>
            </h2>
            <p class="mt-4 text-lg leading-6 text-blue-100">
                Tham gia cùng hàng nghìn người đang học từ vựng hiệu quả với HocTuVung.
            </p>
            <a href="/auth/register" class="mt-8 w-full inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-blue-600 bg-white hover:bg-blue-50 sm:w-auto transform hover:scale-105 transition-all duration-300 shadow-lg">
                <i class="fas fa-user-plus mr-2"></i>
                Đăng ký miễn phí
            </a>
        </div>
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Flashcard & SRS</p>
                    <p class="mt-2 ml-16 text-base text-gray-500">
                        Hệ thống flashcard thông minh với Spaced Repetition System giúp bạn nhớ từ vựng lâu dài.
                    </p>
                </div>

                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <i class="fas fa-robot text-xl"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">AI Chat & Hỗ trợ</p>
                    <p class="mt-2 ml-16 text-base text-gray-500">
                        Chatbot AI thông minh giúp giải thích từ vựng, tạo bài tập và đưa ra lời khuyên học tập.
                    </p>
                </div>

                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <i class="fas fa-gamepad text-xl"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Quiz & Minigame</p>
                    <p class="mt-2 ml-16 text-base text-gray-500">
                        Nhiều dạng bài tập và trò chơi thú vị giúp việc học từ vựng không còn nhàm chán.
                    </p>
                </div>

                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Theo dõi tiến trình</p>
                    <p class="mt-2 ml-16 text-base text-gray-500">
                        Dashboard chi tiết giúp bạn theo dõi tiến trình học tập và đưa ra kế hoạch học phù hợp.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-blue-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">10,000+</div>
                <div class="text-gray-600">Từ vựng</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">5,000+</div>
                <div class="text-gray-600">Deck học tập</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">1,000+</div>
                <div class="text-gray-600">Người dùng</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">95%</div>
                <div class="text-gray-600">Hài lòng</div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-600">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            <span class="block">Sẵn sàng bắt đầu?</span>
            <span class="block">Tạo tài khoản miễn phí ngay hôm nay.</span>
        </h2>
        <p class="mt-4 text-lg leading-6 text-blue-200">
            Tham gia cùng hàng nghìn người đang học từ vựng hiệu quả với HocTuVung.
        </p>
        <a href="/auth/register" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 sm:w-auto transition-colors">
            <i class="fas fa-user-plus mr-2"></i>
            Đăng ký miễn phí
        </a>
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
