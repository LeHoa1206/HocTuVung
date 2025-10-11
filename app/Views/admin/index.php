<?php
$title = 'Admin Panel - HocTuVung';
$content = '
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Admin Panel</h1>
            <p class="mt-1 text-sm text-gray-600">Quản lý hệ thống HocTuVung</p>
        </div>
        <div class="flex space-x-3">
            <a href="/admin/users" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-users mr-1"></i>Quản lý người dùng
            </a>
            <a href="/admin/words" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-book mr-1"></i>Quản lý từ vựng
            </a>
            <a href="/admin/decks" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-layer-group mr-1"></i>Quản lý deck
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng người dùng</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['total_users']) . '</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng từ vựng</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['total_words']) . '</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng deck</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['total_decks']) . '</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-question-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng quiz</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['total_quizzes']) . '</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                    <i class="fas fa-user-check text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Người dùng hoạt động hôm nay</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['active_users_today']) . '</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Từ đã học hôm nay</p>
                    <p class="text-2xl font-semibold text-gray-900">' . number_format($stats['words_learned_today']) . '</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Hoạt động gần đây</h2>
            
            ' . (empty($recentActivity) ? '
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-history text-gray-400 text-2xl"></i>
                </div>
                <p class="text-gray-600">Chưa có hoạt động nào</p>
            </div>
            ' : '
            <div class="space-y-4">
                ' . implode('', array_map(function($activity) {
                    return '
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">' . htmlspecialchars($activity['user_name'] ?? 'Unknown') . '</p>
                                <p class="text-sm text-gray-600">' . htmlspecialchars($activity['action']) . '</p>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">
                            ' . date('d/m/Y H:i', strtotime($activity['created_at'])) . '
                        </div>
                    </div>
                    ';
                }, $recentActivity)) . '
            </div>
            ') . '
        </div>
    </div>
</div>
';

include ROOT_PATH . '/app/Views/layouts/app.php';
