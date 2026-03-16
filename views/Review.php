<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Đánh giá & bình luận khách hàng</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                    },
                },
            },
        };
    </script>
</head>

<body class="bg-slate-50">
    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <?php
        $activePage = 'review';
        include 'sidebar.php';
        ?>

        <!-- MAIN AREA -->
        <div class="flex-1 flex flex-col">
            <!-- HEADER -->
            <header
                class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <!-- Mobile toggle -->
                    <button id="sidebarToggle"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 text-slate-700 bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg md:text-xl font-semibold text-slate-800">
                            Đánh giá &amp; bình luận khách hàng
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Quản lý đánh giá theo từng tour, duyệt bình luận, xử lý phản hồi tiêu cực, theo dõi điểm rating.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm theo tên khách, tour, nội dung..."
                            class="pl-9 pr-3 py-1.5 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
                        <span class="absolute left-2 top-1.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.25 5.25a7.5 7.5 0 0011.4 11.4z" />
                            </svg>
                        </span>
                    </div>

                    <!-- User -->
                    <div class="flex items-center gap-2">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-semibold text-slate-800">Tuan Anh</p>
                            <p class="text-[11px] text-slate-500">Admin</p>
                        </div>
                        <div
                            class="w-9 h-9 rounded-full bg-primary-600 text-white flex items-center justify-center text-xs font-semibold">
                            TA
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT -->
            <main class="flex-1 p-4 md:p-8 space-y-6">

                <!-- SUMMARY CARDS -->
                <section class="grid gap-4 md:grid-cols-4">
                    <!-- PHP: các số liệu này bạn lấy từ DB -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Điểm trung bình toàn hệ thống</p>
                        <div class="mt-2 flex items-end justify-between">
                            <p class="text-2xl font-semibold text-slate-800">4.6<span class="text-base text-slate-500">/5</span></p>
                            <div class="flex items-center gap-1 text-amber-400">
                                <?php // demo 5 sao 
                                ?>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.802 2.036a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.802-2.036a1 1 0 00-1.175 0L6.615 16.28c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81H7.03a1 1 0 00.95-.69l1.07-3.292z" />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Dựa trên 324 đánh giá đã duyệt</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng số đánh giá</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">412</p>
                        <p class="mt-1 text-xs text-slate-500">Bao gồm đã duyệt, chờ duyệt &amp; từ chối</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Đánh giá đang chờ duyệt</p>
                        <p class="mt-2 text-2xl font-semibold text-amber-600">15</p>
                        <p class="mt-1 text-xs text-amber-600">Ưu tiên xử lý sớm để giữ uy tín</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Đánh giá 1–2 sao (cần chú ý)</p>
                        <p class="mt-2 text-2xl font-semibold text-rose-600">8</p>
                        <p class="mt-1 text-xs text-slate-500">Nên liên hệ khách &amp; xử lý khiếu nại</p>
                    </div>
                </section>

                <!-- FILTER + DISTRIBUTION -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Lọc &amp; thống kê đánh giá
                            </h2>
                            <p class="text-xs text-slate-500">
                                Lọc theo tour, điểm số, trạng thái duyệt; xem phân bố số lượng theo mức sao.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả tour</option>
                                <option>Hà Nội - Sapa 3N2Đ</option>
                                <option>HN - Đà Nẵng - Hội An 4N3Đ</option>
                                <option>HN - Phú Quốc 3N2Đ</option>
                            </select>
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả trạng thái</option>
                                <option value="pending">Chờ duyệt</option>
                                <option value="approved">Đã duyệt</option>
                                <option value="rejected">Từ chối</option>
                            </select>
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả điểm</option>
                                <option>5 sao</option>
                                <option>4 sao</option>
                                <option>3 sao</option>
                                <option>1–2 sao</option>
                            </select>
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Lọc
                            </button>
                        </div>
                    </div>

                    <!-- Distribution -->
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2 text-xs text-slate-600">
                            <p class="text-xs font-medium text-slate-700 uppercase">Phân bố điểm đánh giá</p>

                            <!-- Mỗi dòng một mức sao -->
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="text-[11px] font-medium">5 sao</span>
                                    <span class="flex text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-emerald-500" style="width: 55%"></div>
                                </div>
                                <span class="w-10 text-right text-[11px] text-slate-500">55%</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="text-[11px] font-medium">4 sao</span>
                                    <span class="flex text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-emerald-400" style="width: 28%"></div>
                                </div>
                                <span class="w-10 text-right text-[11px] text-slate-500">28%</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="text-[11px] font-medium">3 sao</span>
                                    <span class="flex text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-amber-400" style="width: 10%"></div>
                                </div>
                                <span class="w-10 text-right text-[11px] text-slate-500">10%</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="text-[11px] font-medium">1–2 sao</span>
                                    <span class="flex text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-rose-400" style="width: 7%"></div>
                                </div>
                                <span class="w-10 text-right text-[11px] text-slate-500">7%</span>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-slate-600">
                            <p class="text-xs font-medium text-slate-700 uppercase">Top tour được đánh giá cao</p>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">
                                            Hà Nội - Sapa 3N2Đ
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            4.8/5 • 96 đánh giá
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <span class="text-[11px] text-slate-700">4.8</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">
                                            HN - Đà Nẵng - Hội An 4N3Đ
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            4.7/5 • 72 đánh giá
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <span class="text-[11px] text-slate-700">4.7</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">
                                            HN - Phú Quốc 3N2Đ (Free &amp; Easy)
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            4.5/5 • 54 đánh giá
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c..." />
                                        </svg>
                                        <span class="text-[11px] text-slate-700">4.5</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- TABLE: DANH SÁCH ĐÁNH GIÁ -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Danh sách đánh giá &amp; bình luận
                            </h2>
                            <p class="text-xs text-slate-500">
                                Xem chi tiết từng phản hồi, duyệt/từ chối, trả lời khách, gắn cờ các đánh giá nhạy cảm.
                            </p>
                        </div>
                        <div class="text-xs text-slate-500">
                            <!-- Gợi ý: thêm export nếu muốn -->
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Xuất Excel
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs md:text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-[11px] uppercase">
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Tour</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Khách hàng</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Đánh giá</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Bình luận</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Trạng thái</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Ngày</th>
                                    <th class="text-right px-3 md:px-4 py-2 font-medium">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <!-- PHP: foreach $reviews as $review -->
                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-slate-800 font-medium text-xs md:text-sm">
                                            Hà Nội - Sapa 3N2Đ
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Mã booking: BK20251101-023
                                        </p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-xs font-medium text-slate-800">Nguyễn Văn A</p>
                                        <p class="text-[11px] text-slate-500">an***@gmail.com • 09xx xxx 123</p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <div class="flex items-center gap-1">
                                            <span class="text-xs font-semibold text-slate-800">5.0</span>
                                            <div class="flex text-amber-400">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-xs text-slate-700 line-clamp-3">
                                            Tour rất tuyệt vời, HDV nhiệt tình, khách sạn sạch sẽ, đồ ăn ngon. Chắc chắn sẽ giới thiệu cho bạn bè.
                                        </p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đã duyệt
                                        </span>
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] text-slate-500">
                                        15/11/2025 • 21:34
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-right">
                                        <button
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px]"
                                            onclick="openReviewModal('BK20251101-023')">
                                            Xem / trả lời
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-slate-800 font-medium text-xs md:text-sm">
                                            HN - Đà Nẵng - Hội An 4N3Đ
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Mã booking: BK20251028-011
                                        </p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-xs font-medium text-slate-800">Trần Thị B</p>
                                        <p class="text-[11px] text-slate-500">bb***@gmail.com • 09xx xxx 456</p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <div class="flex items-center gap-1">
                                            <span class="text-xs font-semibold text-slate-800">2.0</span>
                                            <div class="flex text-amber-400">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                                <svg class="w-3.5 h-3.5 text-slate-300" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c..." />
                                                </svg>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <p class="text-xs text-slate-700 line-clamp-3">
                                            Chuyến bay bị delay nhiều giờ, lịch trình thay đổi, ăn uống chưa được như kỳ vọng. Mong công ty cải thiện dịch vụ.
                                        </p>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                            Chờ duyệt
                                        </span>
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] text-slate-500">
                                        10/11/2025 • 09:15
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-right space-y-1">
                                        <button
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px] w-full md:w-auto mb-1"
                                            onclick="openReviewModal('BK20251028-011')">
                                            Xem / xử lý
                                        </button>
                                        <div class="hidden md:flex justify-end gap-1">
                                            <button
                                                class="px-2 py-1 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50 text-[11px]">
                                                Duyệt
                                            </button>
                                            <button
                                                class="px-2 py-1 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 text-[11px]">
                                                Từ chối
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- MODAL XEM / TRẢ LỜI ĐÁNH GIÁ -->
    <div id="reviewModal" class="fixed inset-0 z-30 hidden">
        <div class="absolute inset-0 bg-slate-900/40" id="reviewModalOverlay"></div>
        <div class="relative max-w-3xl mx-auto mt-10 mb-6 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 md:p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase">Chi tiết đánh giá</p>
                    <h2 class="text-base md:text-lg font-semibold text-slate-800">
                        Hà Nội - Sapa 3N2Đ • Mã booking: <span id="reviewBookingCode" class="font-mono text-xs">BK20251101-023</span>
                    </h2>
                </div>
                <button id="closeReviewModal"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="grid gap-4 md:grid-cols-3 text-xs text-slate-700">
                <!-- Thông tin khách + điểm -->
                <div class="md:col-span-1 space-y-3 border-r border-slate-100 pr-0 md:pr-4">
                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Khách hàng</p>
                        <p class="mt-1 text-xs font-semibold text-slate-800">Nguyễn Văn A</p>
                        <p class="text-[11px] text-slate-500">an***@gmail.com</p>
                        <p class="text-[11px] text-slate-500">09xx xxx 123</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Điểm đánh giá</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="text-lg font-semibold text-slate-800">5.0</span>
                            <div class="flex text-amber-400">
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c..." />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Thời gian</p>
                        <p class="mt-1 text-xs text-slate-700">15/11/2025 • 21:34</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Trạng thái</p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <span
                                class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Đã duyệt
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Nội dung review + trả lời -->
                <div class="md:col-span-2 space-y-3">
                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Nội dung đánh giá</p>
                        <p class="mt-1 text-xs text-slate-800">
                            Tour rất tuyệt vời, HDV nhiệt tình, khách sạn sạch sẽ, đồ ăn ngon. Gia đình mình rất hài lòng, hy vọng sẽ có thêm nhiều chương trình mới.
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Ghi chú nội bộ (chỉ admin thấy)</p>
                        <textarea rows="2"
                            class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="Ghi chú xử lý, ví dụ: khách quen, đã tặng voucher 5% cho lần sau..."></textarea>
                    </div>

                    <div>
                        <p class="text-[11px] font-medium text-slate-500 uppercase">Trả lời khách hàng</p>
                        <textarea rows="3"
                            class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="Nội dung phản hồi sẽ hiển thị cho khách (ví dụ: cảm ơn, xin lỗi, giải thích lý do, cam kết cải thiện...)."></textarea>
                        <p class="mt-1 text-[11px] text-slate-400">
                            *Nếu bạn lưu phản hồi, nội dung có thể được hiển thị trên website/app kèm đánh giá của khách.
                        </p>
                    </div>

                    <div class="flex flex-wrap justify-between items-center gap-2 pt-2 border-t border-slate-100">
                        <div class="flex flex-wrap gap-2 text-[11px]">
                            <button
                                class="px-2.5 py-1.5 rounded-xl border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                                Duyệt đánh giá
                            </button>
                            <button
                                class="px-2.5 py-1.5 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50">
                                Từ chối / Ẩn
                            </button>
                            <button
                                class="px-2.5 py-1.5 rounded-xl border border-amber-200 text-amber-700 hover:bg-amber-50">
                                Gắn cờ cần chú ý
                            </button>
                        </div>
                        <div class="flex gap-2 text-[11px]">
                            <button
                                class="px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Đóng
                            </button>
                            <button
                                class="px-3 py-1.5 rounded-xl bg-primary-600 text-white hover:bg-primary-700">
                                Lưu phản hồi
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


</body>

</html>