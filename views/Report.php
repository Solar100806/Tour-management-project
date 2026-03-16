<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Báo cáo vận hành tour</title>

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
        $activePage = 'report';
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
                            Báo cáo vận hành tour
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Tổng hợp doanh thu, chi phí, lợi nhuận theo tour &amp; so sánh theo giai đoạn (tháng/quý/năm).
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm tour, mã chuyến, mã booking..."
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
                    <!-- PHP: các số liệu dưới đây bạn lấy từ query tổng hợp -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng doanh thu (kỳ đang xem)</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">₫2.450.000.000</p>
                        <p class="mt-1 text-xs text-slate-500">Từ tất cả tour</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng chi phí</p>
                        <p class="mt-2 text-2xl font-semibold text-rose-600">₫1.720.000.000</p>
                        <p class="mt-1 text-xs text-rose-600">Chi xe, khách sạn, vé, HDV... </p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Lợi nhuận thực tế</p>
                        <p class="mt-2 text-2xl font-semibold text-emerald-600">₫730.000.000</p>
                        <p class="mt-1 text-xs text-emerald-600">Sau khi trừ toàn bộ chi phí</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Biên lợi nhuận</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">29,8%</p>
                        <p class="mt-1 text-xs text-slate-500">Lợi nhuận / Doanh thu</p>
                    </div>
                </section>

                <!-- FILTER + CHARTS -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-6">
                    <!-- Bộ lọc -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Báo cáo theo tour &amp; giai đoạn
                            </h2>
                            <p class="text-xs text-slate-500">
                                Lọc theo khoảng thời gian, so sánh doanh thu - chi phí - lợi nhuận giữa các tour.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <select id="periodType"
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="month">Theo tháng</option>
                                <option value="quarter">Theo quý</option>
                                <option value="year">Theo năm</option>
                            </select>
                            <input id="periodValue"
                                type="month"
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                value="2025-11" />
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả tour</option>
                                <option>HN - Sapa 3N2Đ</option>
                                <option>HN - Đà Nẵng - Hội An 4N3Đ</option>
                                <option>HN - Phú Quốc 3N2Đ</option>
                            </select>
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Áp dụng
                            </button>
                        </div>
                    </div>

                    <!-- CHARTS GRID -->
                    <div class="grid gap-6 md:grid-cols-2">
                        <!-- Bar chart: Doanh thu & Chi phí theo tour -->
                        <div class="border border-slate-100 rounded-2xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="text-xs font-medium text-slate-500 uppercase">So sánh theo tour</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        Doanh thu &amp; chi phí từng tour
                                    </p>
                                </div>
                                <span class="text-[11px] text-slate-400">
                                    *Data demo – thay bằng dữ liệu PHP
                                </span>
                            </div>
                            <div class="h-64">
                                <canvas id="tourRevenueChart"></canvas>
                            </div>
                        </div>

                        <!-- Line chart: Lợi nhuận theo thời gian -->
                        <div class="border border-slate-100 rounded-2xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="text-xs font-medium text-slate-500 uppercase">Theo thời gian</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        Lợi nhuận từng tháng
                                    </p>
                                </div>
                                <span class="text-[11px] text-slate-400">
                                    *Có thể chuyển sang theo quý / năm
                                </span>
                            </div>
                            <div class="h-64">
                                <canvas id="profitOverTimeChart"></canvas>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- BẢNG: HIỆU QUẢ TỪNG TOUR -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Báo cáo hiệu quả theo tour
                            </h2>
                            <p class="text-xs text-slate-500">
                                Tổng hợp doanh thu, chi phí, lợi nhuận, biên lợi nhuận theo từng tour trong giai đoạn đã chọn.
                            </p>
                        </div>
                        <div class="text-xs text-slate-500">
                            <!-- Gợi ý: thêm nút xuất Excel/PDF nếu cần -->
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
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Số booking</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Tổng khách</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Doanh thu</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Chi phí</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Lợi nhuận</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Biên LN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <!-- PHP: foreach $tourReports as $tour -->
                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2 text-slate-800">
                                        HN - Sapa 3N2Đ
                                    </td>
                                    <td class="px-3 md:px-4 py-2">32</td>
                                    <td class="px-3 md:px-4 py-2">118</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫410.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫290.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫120.000.000</td>
                                    <td class="px-3 md:px-4 py-2">29,3%</td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2 text-slate-800">
                                        HN - Đà Nẵng - Hội An 4N3Đ
                                    </td>
                                    <td class="px-3 md:px-4 py-2">21</td>
                                    <td class="px-3 md:px-4 py-2">162</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫780.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫520.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫260.000.000</td>
                                    <td class="px-3 md:px-4 py-2">33,3%</td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2 text-slate-800">
                                        HN - Phú Quốc 3N2Đ (Free &amp; Easy)
                                    </td>
                                    <td class="px-3 md:px-4 py-2">15</td>
                                    <td class="px-3 md:px-4 py-2">60</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫540.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫380.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫160.000.000</td>
                                    <td class="px-3 md:px-4 py-2">29,6%</td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2 text-slate-800">
                                        HN - Ninh Bình 1N
                                    </td>
                                    <td class="px-3 md:px-4 py-2">18</td>
                                    <td class="px-3 md:px-4 py-2">210</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫720.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫530.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫190.000.000</td>
                                    <td class="px-3 md:px-4 py-2">26,4%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- BẢNG: SO SÁNH THEO GIAI ĐOẠN -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                So sánh theo giai đoạn (tháng / quý / năm)
                            </h2>
                            <p class="text-xs text-slate-500">
                                Dùng để xem xu hướng doanh thu, chi phí, lợi nhuận theo thời gian.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs md:text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-[11px] uppercase">
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Kỳ</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Doanh thu</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Chi phí</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Lợi nhuận</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Biên LN</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 md:px-4 py-2">Tháng 09/2025</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫1.850.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫1.260.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫590.000.000</td>
                                    <td class="px-3 md:px-4 py-2">31,9%</td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Mùa cao điểm nội địa, nhiều đoàn MICE.
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 md:px-4 py-2">Tháng 10/2025</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫2.020.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫1.460.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫560.000.000</td>
                                    <td class="px-3 md:px-4 py-2">27,7%</td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Chi phí vé máy bay tăng, biên lợi nhuận giảm nhẹ.
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 md:px-4 py-2">Tháng 11/2025</td>
                                    <td class="px-3 md:px-4 py-2 text-slate-800">₫2.450.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-rose-600">₫1.720.000.000</td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">₫730.000.000</td>
                                    <td class="px-3 md:px-4 py-2">29,8%</td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Tập trung tour combo, tối ưu chi phí dịch vụ.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>