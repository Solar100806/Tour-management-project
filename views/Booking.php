<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Bán tour & Đặt chỗ</title>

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
        $activePage = 'booking';
        include_once 'sidebar.php';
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
                            Bán tour &amp; Đặt chỗ
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Tạo booking cho khách lẻ / đoàn, kiểm tra chỗ trống và cập nhật trạng thái.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm theo mã booking, tên khách, tour..."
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
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng booking tháng này</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">192</p>
                        <p class="mt-1 text-xs text-slate-500">Khách lẻ + đoàn</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Chờ xác nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-amber-600">23</p>
                        <p class="mt-1 text-xs text-amber-600">Cần xử lý sớm</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Đã cọc</p>
                        <p class="mt-2 text-2xl font-semibold text-emerald-600">64</p>
                        <p class="mt-1 text-xs text-emerald-600">Theo dõi thanh toán tiếp</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Hoàn tất / Hủy</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">105</p>
                        <p class="mt-1 text-xs text-slate-500">Đã hoàn thành xử lý</p>
                    </div>
                </section>

                <!-- FILTER + ACTIONS -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Danh sách booking
                            </h2>
                            <p class="text-xs text-slate-500">
                                Lọc theo trạng thái, loại tour, kiểu khách (lẻ / đoàn) và ngày khởi hành.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select
                                class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả trạng thái</option>
                                <option value="pending">Chờ xác nhận</option>
                                <option value="deposit">Đã cọc</option>
                                <option value="completed">Hoàn tất</option>
                                <option value="cancelled">Hủy</option>
                            </select>

                            <select
                                class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả loại booking</option>
                                <option value="retail">Khách lẻ (1–2 người)</option>
                                <option value="group">Đoàn / công ty</option>
                            </select>

                            <select
                                class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Nguồn</option>
                                <option value="staff">Nhân viên tạo</option>
                                <option value="customer">Khách tự đặt (online)</option>
                            </select>

                            <button
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Bộ lọc nâng cao
                            </button>

                            <a href="<?= BASE_URL . '?c=booking-add' ?>"
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                <span>+ Tạo booking mới</span>
                            </a>
                        </div>
                    </div>

                    <!-- TABLE: BOOKINGS -->
                    <div class="overflow-x-auto">
                        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <?php include_once "Bookings/list.php" ?>
                        </div>

                    </div>

                    <!-- PAGINATION -->
                    <div class="flex items-center justify-between pt-4 text-xs text-slate-500">
                        <div>Hiển thị 1–10 / 192 booking</div>
                        <div class="inline-flex rounded-xl border border-slate-200 bg-white overflow-hidden">
                            <button class="px-3 py-1.5 hover:bg-slate-50 border-r border-slate-200">Trước</button>
                            <button class="px-3 py-1.5 bg-primary-600 text-white border-r border-slate-200">1</button>
                            <button class="px-3 py-1.5 hover:bg-slate-50 border-r border-slate-200">2</button>
                            <button class="px-3 py-1.5 hover:bg-slate-50 border-r border-slate-200">3</button>
                            <button class="px-3 py-1.5 hover:bg-slate-50">Sau</button>
                        </div>
                    </div>
                </section>

                <!-- DETAIL & STATUS HISTORY (demo UI) -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <!-- LEFT: summary + status update -->
                        <div class="md:w-1/2 space-y-4">
                            <div>
                                <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                    Chi tiết booking (demo)
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Khi bạn click "Chi tiết" ở bảng trên, có thể load dữ liệu booking vào khu vực này bằng PHP.
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs text-slate-600">
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Mã booking</p>
                                    <p class="font-mono text-[11px]">BK-202511-012</p>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Kiểu khách</p>
                                    <p>Đoàn / Công ty (30 người)</p>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Khách hàng</p>
                                    <p>Công ty ABC - Mr. Bình</p>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Liên hệ</p>
                                    <p>09xx xxx 456 - sales@abc.com</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="font-medium text-slate-700 mb-1">Tour</p>
                                    <p>Hà Nội - Đà Nẵng - Hội An 4N3Đ • Khởi hành: 22/11/2025</p>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Tổng tiền</p>
                                    <p>₫155.000.000</p>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 mb-1">Đã thu cọc</p>
                                    <p>₫30.000.000</p>
                                </div>
                            </div>

                            <!-- Update status + role-based note -->
                            <div class="border-t border-slate-100 pt-4 space-y-3">
                                <p class="text-xs font-medium text-slate-700">
                                    Cập nhật trạng thái booking
                                </p>
                                <div class="flex flex-col md:flex-row md:items-center gap-2">
                                    <select
                                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                        <option value="pending">Chờ xác nhận</option>
                                        <option value="deposit" selected>Đã cọc</option>
                                        <option value="completed">Hoàn tất</option>
                                        <option value="cancelled">Hủy</option>
                                    </select>
                                    <input
                                        type="text"
                                        class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                        placeholder="Ghi chú nội bộ (ví dụ: đã nhận cọc chuyển khoản, check thanh toán...)" />
                                    <button
                                        class="text-xs inline-flex items-center px-3 py-2 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                        Lưu trạng thái
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    *Gợi ý phân quyền: chỉ <span class="font-semibold">Admin / Nhân viên sale</span> được phép sửa trạng thái.
                                    Khách hàng chỉ xem thông tin (xử lý bằng PHP trên server).
                                </p>
                            </div>
                        </div>

                        <!-- RIGHT: history -->
                        <div class="md:w-1/2">
                            <h3 class="text-sm font-semibold text-slate-800 mb-3">
                                Lịch sử thay đổi trạng thái
                            </h3>
                            <div class="space-y-3 text-xs text-slate-600">
                                <div class="flex gap-3">
                                    <div class="pt-0.5">
                                        <span class="block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800">
                                            Đã chuyển trạng thái từ "Đã cọc" → "Hoàn tất"
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lúc 10:15 15/11/2025 • bởi <span class="font-medium">Tuan Anh (Admin)</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-3">
                                    <div class="pt-0.5">
                                        <span class="block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800">
                                            Đã chuyển trạng thái từ "Chờ xác nhận" → "Đã cọc"
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lúc 09:00 10/11/2025 • bởi <span class="font-medium">Hoàng Phương (Sale)</span>
                                        </p>
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Ghi chú: Khách chuyển khoản đặt cọc 30.000.000 VNĐ, đã gửi email xác nhận.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-3">
                                    <div class="pt-0.5">
                                        <span class="block w-2 h-2 rounded-full bg-slate-400"></span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800">
                                            Tạo booking
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lúc 16:42 08/11/2025 • bởi <span class="font-medium">Hoàng Phương (Sale)</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 text-[11px] text-slate-500">
                                *Khi cập nhật trạng thái bằng PHP, mỗi lần update bạn lưu thêm một bản ghi vào bảng
                                <span class="font-mono">booking_status_history</span> để giữ log.
                            </p>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- MODAL: TẠO BOOKING MỚI -->
    <div id="bookingModal"
        class="fixed inset-0 z-30 hidden">
        <!-- overlay -->
        <div class="absolute inset-0 bg-slate-900/40" id="bookingModalOverlay"></div>

        <!-- modal content -->
        <div class="relative max-w-3xl mx-auto mt-10 mb-6 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 md:p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base md:text-lg font-semibold text-slate-800">
                        Tạo booking mới
                    </h2>
                    <p class="text-xs text-slate-500">
                        Nhập thông tin khách, chọn tour, thời gian khởi hành và số lượng khách.
                        <!-- PHP: sau này bạn có thể preload tour / ngày khởi hành từ CSDL -->
                    </p>
                </div>
                <button id="closeBookingModal"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- GỢI Ý PHP:
             - Đổi form thành <form method="post" action="bookings.php">
             - Trước khi INSERT, kiểm tra số chỗ trống của tour/đợt khởi hành:
               + SELECT capacity, booked FROM tour_departures WHERE id = ...
               + Nếu requested_seats <= (capacity - booked) => cho phép, status = "pending" hoặc "deposit".
               + Nếu không đủ chỗ => trả về lỗi message.
        -->
            <form class="grid gap-4 md:grid-cols-3 text-sm">
                <!-- Khối 1: khách + loại booking -->
                <div class="space-y-1 md:col-span-2">
                    <label class="text-xs font-medium text-slate-600">Tên khách / tên đoàn</label>
                    <input type="text"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="Ví dụ: Nguyễn Văn A hoặc Công ty ABC" />
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Loại booking</label>
                    <select
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="retail">Khách lẻ (1–2 người)</option>
                        <option value="group">Đoàn / Công ty (nhiều người)</option>
                    </select>
                </div>

                <!-- Khối 2: số lượng + tour + ngày -->
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Số lượng khách</label>
                    <input type="number" min="1"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="Ví dụ: 2 hoặc 30" />
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Tour</label>
                    <select
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option>Hà Nội - Sapa 3N2Đ</option>
                        <option>Hà Nội - Đà Nẵng - Hội An 4N3Đ</option>
                        <option>Hà Nội - Phú Quốc 3N2Đ (Free &amp; Easy)</option>
                        <option>Hà Nội - Ninh Bình 1N</option>
                        <!-- PHP: SELECT * FROM tours WHERE is_published = 1 -->
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Ngày khởi hành</label>
                    <input type="date"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
                    <!-- PHP: có thể là select ngày khởi hành cố định theo tour_departures -->
                </div>

                <!-- Khối 3: liên hệ -->
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Số điện thoại liên hệ</label>
                    <input type="text"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="Số điện thoại" />
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Email liên hệ</label>
                    <input type="email"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="example@gmail.com" />
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Nguồn booking</label>
                    <select
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="staff">Nhân viên tạo</option>
                        <option value="customer">Khách tự đặt (website)</option>
                        <option value="agent">Đại lý</option>
                    </select>
                </div>

                <!-- Khối 4: yêu cầu đặc biệt + ghi chú -->
                <div class="space-y-1 md:col-span-3">
                    <label class="text-xs font-medium text-slate-600">Yêu cầu đặc biệt</label>
                    <textarea
                        rows="2"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="Ví dụ: ăn chay, phòng đôi / phòng đơn, yêu cầu hóa đơn công ty, xe riêng..."></textarea>
                </div>
                <div class="space-y-1 md:col-span-3">
                    <label class="text-xs font-medium text-slate-600">Ghi chú nội bộ (chỉ nhân viên thấy)</label>
                    <textarea
                        rows="2"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        placeholder="Thông tin ghi chú cho nội bộ, không hiển thị cho khách."></textarea>
                </div>

                <!-- Khối 5: trạng thái ban đầu -->
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Trạng thái ban đầu</label>
                    <select
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="pending">Chờ xác nhận</option>
                        <option value="deposit">Đã cọc</option>
                        <option value="completed">Hoàn tất</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center justify-end gap-2 pt-2">
                    <button type="button"
                        id="cancelBookingForm"
                        class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                        Hủy
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                        Lưu booking
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>