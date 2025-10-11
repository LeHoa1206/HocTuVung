<?php
$title = 'Tạo Deck Mới - HocTuVung';

ob_start();
?>

<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white py-8 px-4 shadow-2xl rounded-2xl sm:px-10">
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-extrabold text-gray-900">
                    <i class="fas fa-plus-circle text-blue-600"></i>
                    Tạo Deck Học Mới
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Điền thông tin dưới đây để tạo một bộ từ vựng của riêng bạn.
                </p>
            </div>

            <form action="/decks" method="POST" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">
                        Tên Deck <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input id="title" name="title" type="text" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="Ví dụ: 600 từ vựng TOEIC, Từ vựng giao tiếp hàng ngày...">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">
                        Mô tả
                    </label>
                    <div class="mt-1">
                        <textarea id="description" name="description" rows="4"
                                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                  placeholder="Mô tả ngắn gọn về nội dung và mục tiêu của deck này..."></textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Chế độ hiển thị <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center">
                            <input id="visibility_public" name="visibility" type="radio" value="public" checked class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                            <label for="visibility_public" class="ml-3 block text-sm font-medium text-gray-700">Công khai (Mọi người đều thấy)</label>
                        </div>
                        <div class="flex items-center">
                            <input id="visibility_private" name="visibility" type="radio" value="private" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                            <label for="visibility_private" class="ml-3 block text-sm font-medium text-gray-700">Riêng tư (Chỉ mình bạn thấy)</label>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 pt-4">
                    <a href="/decks" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition-colors">Hủy</a>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>Tạo Deck
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include ROOT_PATH . '/app/Views/layouts/app.php';
?>