<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Dashboard</title>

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

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-50">
    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <?php
        $activePage = 'dashboard';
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
                            Dashboard
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Tổng quan hệ thống tour du lịch, doanh thu và đặt chỗ.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm kiếm tour, khách hàng..."
                            class="pl-9 pr-3 py-1.5 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
                        <span class="absolute left-2 top-1.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.25 5.25a7.5 7.5 0 0011.4 11.4z" />
                            </svg>
                        </span>
                    </div>

                    <!-- Notification -->
                    <button
                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.25 18.75a2.25 2.25 0 01-4.5 0m9-6c0 3.728-2.086 6.75-6.75 6.75S5.25 16.478 5.25 12.75A6.75 6.75 0 1118.75 12.75z" />
                        </svg>
                        <span
                            class="absolute -top-0.5 -right-0.5 inline-flex h-3 w-3 rounded-full bg-red-500 border-2 border-white"></span>
                    </button>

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

                <!-- CARDS -->
                <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase">Tổng số tour</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-800">128</p>
                                <p class="mt-1 text-xs text-emerald-600">+12 tour mới tuần này</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center">
                                <!-- Globe icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 12h19.5M12 2.25c2.485 2.643 3.75 5.485 3.75 9.75S14.485 18.107 12 21.75C9.515 18.107 8.25 15.265 8.25 11.999 8.25 7.735 9.515 4.893 12 2.25z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase">Tour đang mở bán</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-800">54</p>
                                <p class="mt-1 text-xs text-emerald-600">+5 so với tháng trước</p>
                            </div>
                            <div
                                class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <!-- Ticket icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 9l6 6m1.5-10.5h-9A2.25 2.25 0 005.25 6v3a1.5 1.5 0 010 3v3A2.25 2.25 0 007.5 17.25h9A2.25 2.25 0 0018.75 15v-3a1.5 1.5 0 010-3V6A2.25 2.25 0 0016.5 3.75z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase">Doanh thu tháng này</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-800">₫1.245.000.000</p>
                                <p class="mt-1 text-xs text-emerald-600">+18.4% so với tháng trước</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                <!-- Currency icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v12m-4.5-7.5h9M5.25 6h13.5A2.25 2.25 0 0121 8.25v7.5A2.25 2.25 0 0118.75 18H5.25A2.25 2.25 0 013 15.75v-7.5A2.25 2.25 0 015.25 6z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase">Đơn chờ xác nhận</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-800">23</p>
                                <p class="mt-1 text-xs text-amber-600">Xử lý sớm trong hôm nay</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                                <!-- Clock icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6.25l3.25 1.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- CHARTS -->
                <section class="grid gap-4 lg:grid-cols-3">
                    <!-- Line chart -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                    Thống kê lượt đặt tour
                                </h2>
                                <p class="text-xs text-slate-500">Theo tháng trong năm hiện tại.</p>
                            </div>
                            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-0.5 text-xs">
                                <button
                                    class="px-3 py-1 rounded-lg bg-white text-slate-800 border border-slate-200 shadow-sm">
                                    Năm nay
                                </button>
                                <button class="px-3 py-1 rounded-lg text-slate-500 hover:text-slate-800">
                                    Năm trước
                                </button>
                            </div>
                        </div>
                        <div class="h-64">
                            <canvas id="bookingsChart"></canvas>
                        </div>
                    </div>

                    <!-- Doughnut chart -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                    Kênh đặt tour
                                </h2>
                                <p class="text-xs text-slate-500">Tỷ lệ theo từng kênh bán.</p>
                            </div>
                        </div>
                        <div class="h-64">
                            <canvas id="sourcesChart"></canvas>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 rounded-full bg-primary-500"></span>
                                <span>Website</span>
                                <span class="ml-auto font-semibold text-slate-800">45%</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 rounded-full bg-emerald-500"></span>
                                <span>Đại lý</span>
                                <span class="ml-auto font-semibold text-slate-800">30%</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 rounded-full bg-amber-500"></span>
                                <span>Fanpage</span>
                                <span class="ml-auto font-semibold text-slate-800">15%</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 rounded-full bg-rose-500"></span>
                                <span>Khác</span>
                                <span class="ml-auto font-semibold text-slate-800">10%</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- TABLE: UPCOMING TOURS -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Tour sắp khởi hành
                            </h2>
                            <p class="text-xs text-slate-500">
                                Danh sách một số tour khởi hành trong 7 ngày tới.
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
                                Lọc
                            </button>
                            <button
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                <span>+ Thêm tour</span>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-xs uppercase">
                                    <th class="text-left px-4 py-2 font-medium">Tour</th>
                                    <th class="text-left px-4 py-2 font-medium">Điểm đến</th>
                                    <th class="text-left px-4 py-2 font-medium">Ngày khởi hành</th>
                                    <th class="text-left px-4 py-2 font-medium">Số khách</th>
                                    <th class="text-left px-4 py-2 font-medium">Giá / khách</th>
                                    <th class="text-left px-4 py-2 font-medium">Trạng thái</th>
                                    <th class="text-right px-4 py-2 font-medium">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-800">Hà Nội - Sapa 3N2Đ</p>
                                        <p class="text-xs text-slate-500">Xe giường nằm, khách sạn 4*</p>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">Lào Cai</td>
                                    <td class="px-4 py-3 text-slate-700">20/11/2025</td>
                                    <td class="px-4 py-3 text-slate-700">32/40</td>
                                    <td class="px-4 py-3 text-slate-700">₫3.450.000</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đã đủ khách
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Chi tiết
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-800">Hà Nội - Đà Nẵng - Hội An 4N3Đ</p>
                                        <p class="text-xs text-slate-500">Vé máy bay khứ hồi, resort 4*</p>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">Đà Nẵng</td>
                                    <td class="px-4 py-3 text-slate-700">22/11/2025</td>
                                    <td class="px-4 py-3 text-slate-700">18/25</td>
                                    <td class="px-4 py-3 text-slate-700">₫5.900.000</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                            Còn chỗ
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Chi tiết
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-800">Hà Nội - Phú Quốc 3N2Đ</p>
                                        <p class="text-xs text-slate-500">Combo vé + resort 5*</p>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">Phú Quốc</td>
                                    <td class="px-4 py-3 text-slate-700">23/11/2025</td>
                                    <td class="px-4 py-3 text-slate-700">9/20</td>
                                    <td class="px-4 py-3 text-slate-700">₫7.200.000</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-100">
                                            Đang quảng bá
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Chi tiết
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-800">Hà Nội - Ninh Bình 1N</p>
                                        <p class="text-xs text-slate-500">Tràng An - Bái Đính</p>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">Ninh Bình</td>
                                    <td class="px-4 py-3 text-slate-700">19/11/2025</td>
                                    <td class="px-4 py-3 text-slate-700">25/30</td>
                                    <td class="px-4 py-3 text-slate-700">₫950.000</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Gần đủ khách
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Chi tiết
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- JS -->
    <script>
        // Toggle sidebar on mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
            });
        }

        // Charts
        const bookingsCtx = document.getElementById('bookingsChart');
        if (bookingsCtx) {
            new Chart(bookingsCtx, {
                type: 'line',
                data: {
                    labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [{
                        label: 'Lượt đặt tour',
                        data: [120, 145, 160, 180, 210, 240, 260, 300, 310, 330, 360, 390],
                        borderWidth: 2,
                        tension: 0.4,
                        borderColor: 'rgb(37, 99, 235)',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        pointRadius: 3,
                        pointBackgroundColor: 'rgb(37, 99, 235)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#64748b'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#e2e8f0'
                            },
                            ticks: {
                                color: '#64748b'
                            }
                        }
                    }
                }
            });
        }

        const sourcesCtx = document.getElementById('sourcesChart');
        if (sourcesCtx) {
            new Chart(sourcesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Website', 'Đại lý', 'Fanpage', 'Khác'],
                    datasets: [{
                        data: [45, 30, 15, 10],
                        backgroundColor: [
                            'rgb(37, 99, 235)',
                            'rgb(16, 185, 129)',
                            'rgb(245, 158, 11)',
                            'rgb(239, 68, 68)'
                        ],
                        borderWidth: 1,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '65%'
                }
            });
        }
    </script>
</body>

</html>