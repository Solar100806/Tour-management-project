<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Quản lý tour & sản phẩm du lịch</title>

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
        $activePage = 'tour';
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
                            Quản lý tour &amp; sản phẩm du lịch
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Phân loại tour (trong nước / quốc tế / theo yêu cầu) và lưu trữ lịch trình, giá, chính sách, nhà cung cấp.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm tour theo tên, mã, điểm đến..."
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
                    <!-- PHP: tổng số tour từng loại -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tour trong nước</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">38</p>
                        <p class="mt-1 text-xs text-slate-500">Tour miền Bắc, miền Trung, miền Nam...</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tour quốc tế</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">21</p>
                        <p class="mt-1 text-xs text-slate-500">ASEAN, Đông Bắc Á, Châu Âu...</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tour theo yêu cầu</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">12</p>
                        <p class="mt-1 text-xs text-slate-500">Customized tour theo đoàn / khách VIP</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tour đang mở bán</p>
                        <p class="mt-2 text-2xl font-semibold text-emerald-600">57</p>
                        <p class="mt-1 text-xs text-slate-500">Còn hiệu lực &amp; nhận booking</p>
                    </div>
                </section>

                <!-- DANH SÁCH TOUR + BỘ LỌC -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Danh sách tour &amp; sản phẩm du lịch
                            </h2>
                            <p class="text-xs text-slate-500">
                                Quản lý danh mục tour trong nước, quốc tế, tour theo yêu cầu.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả loại tour</option>
                                <option value="domestic">Tour trong nước</option>
                                <option value="international">Tour quốc tế</option>
                                <option value="custom">Tour theo yêu cầu</option>
                            </select>
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Trạng thái</option>
                                <option value="active">Đang mở bán</option>
                                <option value="draft">Nháp</option>
                                <option value="inactive">Ngưng bán</option>
                            </select>
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Bộ lọc nâng cao
                            </button>
                            <a href="<?= BASE_URL . "?c=tour-add" ?>"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                + Thêm tour mới
                            </a>
                        </div>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
                        <div class="overflow-x-auto">
                            <div class="mt-4 overflow-x-auto">
                                <div class="mt-4 overflow-x-auto text-sm">
                                    <?php // include ra table danh sách tour
                                    include_once "Tours/list.php"
                                    ?>
                                </div>
                            </div>

                        </div>
                </section>

                <!-- CHI TIẾT TOUR (BASIC + TAB LỊCH TRÌNH / GIÁ / CHÍNH SÁCH / NHÀ CUNG CẤP / HÌNH ẢNH) -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                        <!-- Thông tin cơ bản tour (cột bên trái nếu có) -->

                        <!-- Tabs chi tiết tour -->
                        <div class="w-full md:w-full space-y-5">

                            <!-- Thanh tabs -->
                            <div class="flex flex-wrap gap-2 text-xs border-b border-slate-100 pb-2">
                                <button
                                    class="tour-tab active inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-primary-50 text-primary-700 border border-primary-100 font-medium"
                                    data-tab="itinerary">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary-500"></span>
                                    Lịch trình
                                </button>
                                <button
                                    class="tour-tab inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100"
                                    data-tab="pricing">
                                    Giá &amp; gói dịch vụ
                                </button>
                                <button
                                    class="tour-tab inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100"
                                    data-tab="policies">
                                    Chính sách
                                </button>
                                <button
                                    class="tour-tab inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100"
                                    data-tab="suppliers">
                                    Nhà cung cấp
                                </button>
                                <button
                                    class="tour-tab inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100"
                                    data-tab="images">
                                    Hình ảnh
                                </button>
                            </div>

                            <!-- TAB: LỊCH TRÌNH -->
                            <div id="tab-itinerary" class="tour-tab-panel space-y-4 text-xs text-slate-600">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            Lịch trình chi tiết theo ngày
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lưu trữ theo dạng bảng liên kết hoặc JSON (tour_itinerary), mỗi ngày gồm nhiều hoạt động/điểm tham quan.
                                        </p>
                                    </div>
                                    <button
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px]">
                                        + Thêm ngày
                                    </button>
                                </div>

                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/40">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-slate-100 text-slate-600 text-[11px] uppercase">
                                            <tr>
                                                <th class="px-3 py-2 border-b border-slate-200 text-center align-middle">Ngày</th>
                                                <th class="px-3 py-2 border-b border-slate-200 text-center align-middle">Thời gian</th>
                                                <th class="px-3 py-2 border-b border-slate-200 text-center align-middle">Điểm tham quan / Hoạt động</th>
                                                <th class="px-3 py-2 border-b border-slate-200 text-center align-middle">Chi tiết</th>
                                                <th class="px-3 py-2 border-b border-slate-200 text-center align-middle">Hành động</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-slate-100 bg-white">
                                            <!-- Ngày 1 -->
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-3 align-middle">
                                                    <p class="font-medium text-slate-800 text-center leading-tight">Ngày 1</p>
                                                    <p class="text-[11px] text-slate-500 text-center">Hà Nội - Sapa</p>
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Tối • 22:00
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Khởi hành từ Hà Nội, đi xe giường nằm lên Sapa
                                                </td>
                                                <td class="px-3 py-3 text-left align-middle text-[11px]">
                                                    Tập trung tại điểm hẹn, lên xe giường nằm chất lượng cao, nghỉ đêm trên xe.
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-300 text-[11px] hover:bg-slate-100">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- Ngày 2 -->
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-3 align-middle">
                                                    <p class="font-medium text-slate-800 text-center leading-tight">Ngày 2</p>
                                                    <p class="text-[11px] text-slate-500 text-center">Sapa - Bản Cát Cát</p>
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Sáng - Chiều
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Tham quan bản Cát Cát, thác nước, trải nghiệm văn hoá H'Mông
                                                </td>
                                                <td class="px-3 py-3 text-left align-middle text-[11px]">
                                                    Ăn sáng tại khách sạn, sau đó HDV dẫn đoàn đi bộ tham quan bản Cát Cát, check-in cảnh núi rừng...
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-300 text-[11px] hover:bg-slate-100">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- Ngày 3 -->
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-3 align-middle">
                                                    <p class="font-medium text-slate-800 text-center leading-tight">Ngày 3</p>
                                                    <p class="text-[11px] text-slate-500 text-center">Fansipan - Hà Nội</p>
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Sáng - Tối
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    Chinh phục Fansipan bằng cáp treo, về lại Hà Nội
                                                </td>
                                                <td class="px-3 py-3 text-left align-middle text-[11px]">
                                                    Ăn sáng, di chuyển ra ga cáp treo, tham quan đỉnh Fansipan, chiều lên xe về Hà Nội, kết thúc chương trình.
                                                </td>
                                                <td class="px-3 py-3 text-center align-middle">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-300 text-[11px] hover:bg-slate-100">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <p class="mt-1 text-[11px] text-slate-500">
                                    *Gợi ý CSDL: bảng <span class="font-mono">tour_itineraries</span> (tour_id, day_index, title, date_offset, activities_json).
                                    <br>Trong PHP: dùng JSON để lưu danh sách hoạt động trong từng ngày.
                                </p>
                            </div>

                            <!-- TAB: GIÁ & GÓI DỊCH VỤ -->
                            <div id="tab-pricing" class="tour-tab-panel hidden space-y-4 text-xs text-slate-600">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            Cấu hình giá tour &amp; gói dịch vụ
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Giá theo đối tượng (người lớn / trẻ em / em bé), theo mùa, kèm các gói dịch vụ bổ sung.
                                        </p>
                                    </div>
                                    <button
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px]">
                                        + Thêm cấu hình giá
                                    </button>
                                </div>

                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/40">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-slate-100 text-slate-500 text-[11px] uppercase border-b border-slate-200">
                                            <tr>
                                                <th class="text-left px-3 py-2">Đối tượng</th>
                                                <th class="text-left px-3 py-2">Thời điểm áp dụng</th>
                                                <th class="text-left px-3 py-2">Giá cơ bản</th>
                                                <th class="text-left px-3 py-2">Phụ thu / Giảm giá</th>
                                                <th class="text-left px-3 py-2">Ghi chú</th>
                                                <th class="text-right px-3 py-2">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 bg-white">
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2 align-top">
                                                    Người lớn (>= 12 tuổi)
                                                </td>
                                                <td class="px-3 py-2 align-top">
                                                    Thấp điểm (01/09 - 31/11)
                                                </td>
                                                <td class="px-3 py-2 align-top text-slate-800">
                                                    ₫3.400.000/người
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Phụ thu cuối tuần: +₫300.000<br>
                                                    Phụ thu phòng đơn: +₫700.000/khách
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Bao gồm xe, khách sạn 3*, ăn 5 bữa chính, vé tham quan cơ bản.
                                                </td>
                                                <td class="px-3 py-2 align-top text-right">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>

                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2 align-top">
                                                    Trẻ em (5-11 tuổi)
                                                </td>
                                                <td class="px-3 py-2 align-top">
                                                    Thấp điểm (01/09 - 31/11)
                                                </td>
                                                <td class="px-3 py-2 align-top text-slate-800">
                                                    75% giá người lớn
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Ngủ cùng bố mẹ, có ghế riêng trên xe, suất ăn riêng.
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Áp dụng tối đa 2 trẻ em/phòng.
                                                </td>
                                                <td class="px-3 py-2 align-top text-right">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Gói dịch vụ kèm theo -->
                                <div class="mt-3 space-y-2">
                                    <p class="text-xs font-medium text-slate-700">Gói dịch vụ kèm theo</p>
                                    <div class="border border-slate-100 rounded-2xl p-3 bg-white shadow-xs space-y-3">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800">
                                                    Gói nâng cấp khách sạn 4*
                                                </p>
                                                <p class="text-[11px] text-slate-500">
                                                    +₫900.000/khách • Áp dụng toàn đoàn hoặc tối thiểu 4 khách.
                                                </p>
                                            </div>
                                            <button
                                                class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                Sửa
                                            </button>
                                        </div>
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800">
                                                    Gói ăn đặc sản (set menu cao cấp)
                                                </p>
                                                <p class="text-[11px] text-slate-500">
                                                    +₫350.000/khách • 1 bữa tối nâng cấp, cần báo trước 3 ngày.
                                                </p>
                                            </div>
                                            <button
                                                class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                Sửa
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-2 text-[11px] text-slate-500">
                                    *Gợi ý CSDL: bảng <span class="font-mono">tour_pricing_rules</span> &amp;
                                    <span class="font-mono">tour_addon_packages</span>, có trường loại khách, season, giá, phụ thu, điều kiện áp dụng.
                                </p>
                            </div>

                            <!-- TAB: CHÍNH SÁCH -->
                            <div id="tab-policies" class="tour-tab-panel hidden space-y-4 text-xs text-slate-600">
                                <p class="text-sm font-semibold text-slate-800">
                                    Chính sách đặt tour, hủy tour, đổi lịch, hoàn tiền
                                </p>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div class="space-y-1">
                                        <p class="font-medium text-slate-700">Chính sách đặt tour</p>
                                        <textarea rows="4"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-[12px]">- Đặt cọc tối thiểu 50% giá trị tour khi xác nhận booking.
                                            - Thanh toán phần còn lại trước ngày khởi hành 5 ngày.</textarea>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="font-medium text-slate-700">Chính sách hủy/đổi lịch &amp; hoàn tiền</p>
                                        <textarea rows="4"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-[12px]">- Hủy trước 7 ngày: mất 10% giá tour.
                                            - Hủy trước 3-6 ngày: mất 30% giá tour.
                                            - Hủy trước 2 ngày: mất 70% giá tour.
                                            - Hủy trong vòng 24h hoặc không tham gia: mất 100%.</textarea>
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <p class="font-medium text-slate-700">Các điều khoản riêng</p>
                                    <textarea rows="3"
                                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-[12px]">- Yêu cầu giấy tờ tùy thân còn hạn.
                                            - Giá không áp dụng dịp Lễ/Tết.
                                            - Công ty có quyền thay đổi lịch trình do thời tiết, nhưng vẫn đảm bảo đầy đủ các điểm tham quan chính.</textarea>
                                </div>

                                <div class="flex justify-end gap-2 pt-1">
                                    <button
                                        class="inline-flex items-center px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-[12px]">
                                        Hủy
                                    </button>
                                    <button
                                        class="inline-flex items-center px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700 text-[12px]">
                                        Lưu chính sách
                                    </button>
                                </div>

                                <p class="mt-2 text-[11px] text-slate-500">
                                    *Gợi ý CSDL: trường <span class="font-mono">policies_json</span> trong bảng
                                    <span class="font-mono">tours</span> hoặc bảng riêng
                                    <span class="font-mono">tour_policies</span>.
                                </p>
                            </div>

                            <!-- TAB: NHÀ CUNG CẤP -->
                            <div id="tab-suppliers" class="tour-tab-panel hidden space-y-4 text-xs text-slate-600">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            Nhà cung cấp &amp; đối tác dịch vụ của tour
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lưu thông tin khách sạn, xe, nhà hàng, điểm tham quan, đối tác địa phương...
                                        </p>
                                    </div>
                                    <button
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px]">
                                        + Thêm nhà cung cấp
                                    </button>
                                </div>

                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/40">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-slate-100 text-slate-500 text-[11px] uppercase border-b border-slate-200">
                                            <tr>
                                                <th class="text-left px-3 py-2">Loại dịch vụ</th>
                                                <th class="text-left px-3 py-2">Nhà cung cấp</th>
                                                <th class="text-left px-3 py-2">Thông tin liên hệ</th>
                                                <th class="text-left px-3 py-2">Ghi chú / Điều khoản</th>
                                                <th class="text-right px-3 py-2">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 bg-white">
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2 align-top">
                                                    Khách sạn
                                                </td>
                                                <td class="px-3 py-2 align-top">
                                                    Khách sạn Sapa View 3*
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    02xx xxx xxx • sales@sapaviewhotel.vn<br>
                                                    Địa chỉ: Trung tâm thị trấn Sapa
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Áp dụng giá đoàn &gt; 15 khách, bao gồm ăn sáng, nhận phòng từ 14:00, trả phòng trước 12:00.
                                                </td>
                                                <td class="px-3 py-2 align-top text-right">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>

                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2 align-top">
                                                    Vận chuyển
                                                </td>
                                                <td class="px-3 py-2 align-top">
                                                    Nhà xe ABC Travel
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    09xx xxx 999 • điều hành: anh Hùng<br>
                                                    Xe giường nằm 40 chỗ
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Bao gồm 2 tài xế/chuyến, nước uống, chăn gối; phụ thu Lễ/Tết +15%.
                                                </td>
                                                <td class="px-3 py-2 align-top text-right">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>

                                            <tr class="hover:bg-slate-50">
                                                <td class="px-3 py-2 align-top">
                                                    Nhà hàng
                                                </td>
                                                <td class="px-3 py-2 align-top">
                                                    Nhà hàng Hương Núi
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    09xx xxx 777 • chị Lan<br>
                                                    Chuyên ẩm thực Tây Bắc
                                                </td>
                                                <td class="px-3 py-2 align-top text-[11px]">
                                                    Set menu 150.000-250.000/khách; có hỗ trợ món chay, dị ứng theo yêu cầu gửi trước 24h.
                                                </td>
                                                <td class="px-3 py-2 align-top text-right">
                                                    <button
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] hover:bg-slate-50">
                                                        Sửa
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <p class="mt-2 text-[11px] text-slate-500">
                                    *Gợi ý CSDL: bảng <span class="font-mono">tour_suppliers</span> (tour_id, type, name, contact, terms, ...),
                                    có thể liên kết với bảng <span class="font-mono">suppliers</span> dùng chung cho nhiều tour.
                                </p>
                            </div>

                            <!-- TAB: HÌNH ẢNH -->
                            <div id="tab-images" class="tour-tab-panel hidden space-y-4 text-xs text-slate-600">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            Bộ ảnh minh họa tour
                                        </p>
                                        <p class="text-[11px] text-slate-500">
                                            Lưu trữ nhiều ảnh cho từng tour, dùng hiển thị trên website/brochure.
                                        </p>
                                    </div>
                                    <button
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px]">
                                        + Thêm ảnh
                                    </button>
                                </div>

                                <!-- Upload -->
                                <div class="border border-dashed border-slate-300 rounded-2xl p-4 bg-slate-50/80">
                                    <p class="text-[11px] text-slate-600 mb-2">
                                        Kéo thả ảnh vào đây hoặc chọn file từ máy (nên dùng ảnh tỷ lệ 4:3 hoặc 16:9).
                                    </p>
                                    <input type="file" multiple
                                        class="w-full text-[11px] file:mr-3 file:px-3 file:py-1.5 file:rounded-xl file:border-0 file:bg-primary-600 file:text-white file:text-xs file:cursor-pointer" />
                                </div>

                                <!-- Gallery -->
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-1">
                                    <div class="relative group">
                                        <img src="https://images.pexels.com/photos/417074/pexels-photo-417074.jpeg?auto=compress&cs=tinysrgb&w=600"
                                            alt="Sapa view" class="w-full h-28 md:h-32 object-cover rounded-xl shadow-sm">
                                        <div
                                            class="absolute inset-0 rounded-xl bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                            <button
                                                class="px-2 py-1 rounded-lg bg-white/90 text-[11px] text-slate-800">
                                                Đặt làm ảnh chính
                                            </button>
                                            <button
                                                class="px-2 py-1 rounded-lg bg-rose-500 text-[11px] text-white">
                                                Xóa
                                            </button>
                                        </div>
                                    </div>
                                    <div class="relative group">
                                        <img src="https://images.pexels.com/photos/755569/pexels-photo-755569.jpeg?auto=compress&cs=tinysrgb&w=600"
                                            alt="Fansipan" class="w-full h-28 md:h-32 object-cover rounded-xl shadow-sm">
                                        <div
                                            class="absolute inset-0 rounded-xl bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                            <button
                                                class="px-2 py-1 rounded-lg bg-white/90 text-[11px] text-slate-800">
                                                Đặt làm ảnh chính
                                            </button>
                                            <button
                                                class="px-2 py-1 rounded-lg bg-rose-500 text-[11px] text-white">
                                                Xóa
                                            </button>
                                        </div>
                                    </div>
                                    <div class="relative group">
                                        <img src="https://images.pexels.com/photos/897717/pexels-photo-897717.jpeg?auto=compress&cs=tinysrgb&w=600"
                                            alt="Ruộng bậc thang" class="w-full h-28 md:h-32 object-cover rounded-xl shadow-sm">
                                        <div
                                            class="absolute inset-0 rounded-xl bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                            <button
                                                class="px-2 py-1 rounded-lg bg-white/90 text-[11px] text-slate-800">
                                                Đặt làm ảnh chính
                                            </button>
                                            <button
                                                class="px-2 py-1 rounded-lg bg-rose-500 text-[11px] text-white">
                                                Xóa
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-2 text-[11px] text-slate-500">
                                    *Gợi ý CSDL: bảng <span class="font-mono">tour_images</span> (tour_id, path, is_cover, sort_order).
                                </p>
                            </div>
                        </div>
                    </div>
                </section>


            </main>
        </div>
    </div>

    <!-- MODAL: Thêm / sửa tour (demo) -->


    <script>
        // Toggle sidebar mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
            });
        }

        // Tabs logic
        const tabButtons = document.querySelectorAll('.tour-tab');
        const tabPanels = document.querySelectorAll('.tour-tab-panel');

        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab');

                tabButtons.forEach(b => b.classList.remove('active', 'bg-primary-50', 'text-primary-700', 'border-primary-100'));
                tabButtons.forEach(b => b.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200'));

                btn.classList.add('active', 'bg-primary-50', 'text-primary-700', 'border-primary-100');
                btn.classList.remove('bg-slate-50', 'text-slate-700', 'border-slate-200');

                tabPanels.forEach(panel => {
                    if (panel.id === 'tab-' + target) {
                        panel.classList.remove('hidden');
                    } else {
                        panel.classList.add('hidden');
                    }
                });
            });
        });

        // Demo: hàm load chi tiết tour (sau này bạn thay bằng AJAX/PHP)
        function loadTourDetail(tourCode) {
            // Ở đây bạn có thể dùng window.location = 'tours.php?code=' + tourCode
            // hoặc ajax fetch để lấy chi tiết tour và đổ vào khu vực chi tiết.
            console.log('Load tour detail for:', tourCode);
        }
    </script>
</body>

</html>