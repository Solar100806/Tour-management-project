<?php
// Trang đang active: 'dashboard', 'tours', 'bookings', 'reviews', 'operations', 'reports', 'users', 'settings'
if (!isset($activePage)) {
    $activePage = '';
}
?>

<aside id="sidebar"
    class="hidden md:flex md:flex-col w-64 shrink-0 bg-slate-900 text-slate-100 shadow-xl z-20"">
    <div class=" flex items-center px-6 h-16 border-b border-slate-800">
    <div class="flex items-center gap-2">
        <div class="w-10 h-8 rounded-xl bg-primary-600 flex items-center justify-center">
            <span class="text-sm font-bold">Solar</span>
        </div>
        <span class="text-xl font-semibold tracking-tight">Admin</span>
    </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
        <!-- Dashboard -->
        <a href="<?= BASE_URL . '?c=dashboard' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'dashboard'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'dashboard' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Home icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 9.75 12 3l9 6.75M4.5 10.5V21h15V10.5" />
                </svg>
            </span>
            <span>Dashboard</span>
        </a>

        <!-- Quản lý tour & sản phẩm -->
        <a href="<?= BASE_URL . '?c=tour' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'tours'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'tours' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Map icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 4.5 3.75 6.75v12l5.25-2.25m0-12 6 2.25m-6-2.25v12m6-9.75L20.25 6.75v12L15 16.5m0-9.75v12" />
                </svg>
            </span>
            <span>Quản lý tour &amp; sản phẩm</span>
        </a>

        <!-- Bán tour & Đặt chỗ -->
        <a href="<?= BASE_URL . '?c=booking' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'bookings'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'bookings' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Ticket icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 9l6 6m1.5-10.5h-9A2.25 2.25 0 005.25 6v3a1.5 1.5 0 010 3v3A2.25 2.25 0 007.5 17.25h9A2.25 2.25 0 0018.75 15v-3a1.5 1.5 0 010-3V6A2.25 2.25 0 0016.5 3.75z" />
                </svg>
            </span>
            <span>Bán tour &amp; Đặt chỗ</span>
        </a>

        <!-- Đánh giá & bình luận -->
        <a href="<?= BASE_URL . '?c=review' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'reviews'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'reviews' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Chat / review icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M7.5 8.25h9m-9 3h5.25M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <span>Đánh giá &amp; bình luận</span>
        </a>

        <!-- Quản lý & Điều hành tour -->
        <a href="<?= BASE_URL . '?c=operation' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'operations'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'operations' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Clipboard icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 4.5h6M9.75 3h4.5A1.75 1.75 0 0116 4.75V6h1.25A2.75 2.75 0 0120 8.75v10.5A2.75 2.75 0 0117.25 22H6.75A2.75 2.75 0 014 19.25V8.75A2.75 2.75 0 016.75 6H8V4.75A1.75 1.75 0 019.75 3z" />
                </svg>
            </span>
            <span>Quản lý &amp; Điều hành tour</span>
        </a>
        <!-- danh sách khách trong đoàn; 'dsk'          => (new dskController)->index(), -->
        <a href="<?= BASE_URL . '?c=dsk' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'dsk'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'dsk' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- List icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </span>
            <span>Danh sách khách trong đoàn</span>
        </a>
        <!-- Báo cáo tour -->
        <a href="<?= BASE_URL . '?c=report' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'reports'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'reports' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Chart icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 19.5h16.5M6.75 17V9.75m4.5 7.25V6.75m4.5 10.25v-5.5" />
                </svg>
            </span>
            <span>Báo cáo tour</span>
        </a>

        <!-- Người dùng -->
        <a href="<?= BASE_URL . '?c=user' ?>"
            class="flex items-center gap-3 px-3 py-2 rounded-xl transition
           <?php echo $activePage === 'users'
                ? 'bg-slate-800 text-white font-medium'
                : 'text-slate-200 hover:bg-slate-800'; ?>">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
            <?php echo $activePage === 'users' ? 'bg-slate-700' : 'bg-slate-800'; ?>">
                <!-- Users icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118A6.75 6.75 0 0112 15.75a6.75 6.75 0 017.499 4.368" />
                </svg>
            </span>
            <span>Người dùng</span>
        </a>
        
    </nav>

    <div class="px-4 py-4 border-t border-slate-800 text-xs text-slate-400">
        © 2025 TourAdmin
    </div>
</aside>