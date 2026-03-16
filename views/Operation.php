<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Quản lý & Điều hành tour</title>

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
        $activePage = 'operation';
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
                            Quản lý &amp; Điều hành tour
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Quản lý HDV, lập lịch khởi hành, phân bổ nhân sự &amp; dịch vụ, theo dõi chi tiết đoàn khách.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm HDV, chuyến đi, đoàn khách..."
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
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng số HDV</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800"><?= $totalGuides ?? '0' ?></p> 
                        <p class="mt-1 text-xs text-slate-500">Nội địa + quốc tế</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Chuyến sắp khởi hành</p>
                        <p class="mt-2 text-2xl font-semibold text-amber-600">7</p>
                        <p class="mt-1 text-xs text-amber-600">Trong 7 ngày tới</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Dịch vụ đã xác nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-emerald-600">48</p>
                        <p class="mt-1 text-xs text-emerald-600">Xe, KS, vé máy bay...</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Khách trong đoàn tháng này</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">412</p>
                        <p class="mt-1 text-xs text-slate-500">Tổng khách đã / sắp đi</p>
                    </div>
                </section>

                <!-- HỒ SƠ HƯỚNG DẪN VIÊN (HDV) -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                        <!-- Danh sách HDV -->
                        <div class="lg:w-2/3 space-y-4">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                        Hồ sơ hướng dẫn viên
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Lưu trữ thông tin chi tiết từng HDV, phân loại nhóm &amp; theo dõi lịch sử dẫn tour.
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mb-4">
    <!-- Dropdown lọc nhóm HDV -->
    <select id="filter-group"
        class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 
               focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
        <option value="">Tất cả nhóm HDV</option>
        <option value="domestic">Nội địa</option>
        <option value="international">Quốc tế</option>
        <option value="north-route">Chuyên tuyến miền Bắc</option>
        <option value="mice">Chuyên khách đoàn / MICE</option>
    </select>

    <!-- Nút thêm HDV -->
    <button id="btn-add-guide"
        class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
        + Thêm HDV
    </button>
</div>

<script>
// JS lọc bảng HDV theo nhóm
document.getElementById('filter-group').addEventListener('change', function() {
    const filter = this.value;
    const rows = document.querySelectorAll('table tbody tr');

    rows.forEach(row => {
        const group = row.querySelector('td:nth-child(6)').textContent.trim();
        if (!filter || group.toLowerCase() === filter.toLowerCase()) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// JS cho nút Thêm HDV (ví dụ mở form hoặc chuyển trang)
document.getElementById('btn-add-guide').addEventListener('click', function() {
    window.location.href = '<?= BASE_URL . "?c=operation-add" ?>'; // thay đường dẫn nếu cần
});
</script>
                            </div>


                            <!-- TABLE: OPERATION -->
                    <div class="overflow-x-auto">
                        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <?php include_once "Operations/list.php" ?>
                        </div>

                    </div>
                            <!-- PHP: đổ dữ liệu HDV từ CSDL ra bảng này -->
                            

                            <!-- Form nhanh thêm/sửa HDV (gợi ý chỗ gắn PHP) -->
                            <div class="border-t border-slate-100 pt-4">
                                <p class="text-xs font-medium text-slate-700 mb-2">
                                    Thêm / chỉnh sửa nhanh hồ sơ HDV
                                </p>
                                <!-- PHP: đổi thành <form method="post" action="operations.php"> và xử lý INSERT/UPDATE -->
                                <form method="post" class="grid gap-3 md:grid-cols-3 text-xs" 
      action="<?= BASE_URL . "?c=operation-add" ?>" 
      enctype="multipart/form-data">
    
    <div class="space-y-1">
        <label class="font-medium text-slate-600">Họ tên</label>
        <input name="full_name" type="text"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Ví dụ: Nguyễn Văn Hùng" />
    </div>

    <div class="space-y-1">
        <label class="font-medium text-slate-600">Ngày sinh</label>
        <input name="birth_date" type="date"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
    </div>

    <div class="space-y-1">
        <label class="font-medium text-slate-600">Ảnh đại diện</label>
        <input type="file" name="avatar"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" />
    </div>

    <div class="space-y-1">
        <label class="font-medium text-slate-600">Điện thoại</label>
        <input type="text" name="phone"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="SĐT liên hệ" />
    </div>
    
    <div class="space-y-1">
        <label class="font-medium text-slate-600">Email</label>
        <input type="email" name="email"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Địa chỉ email" />
    </div>
    
    <div class="space-y-1">
        <label class="font-medium text-slate-600">Nhóm HDV</label>
        <select name="group_type"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            <option value="domestic">Nội địa</option>
            <option value="international">Quốc tế</option>
            <option value="special_route">Chuyên tuyến</option>
            <option value="group">Khách đoàn / MICE</option>
        </select>
    </div>

    <div class="space-y-1">
        <label class="font-medium text-slate-600">Tình trạng sức khỏe</label>
        <input type="text" name="health_status"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="VD: Tốt, Có bệnh nền,..." />
    </div>
    
    <div class="space-y-1">
        <label class="font-medium text-slate-600">Chuyên môn</label>
        <input type="text" name="specialty"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="VD: Ẩm thực, Lịch sử, Trekking" />
    </div>

    <div class="space-y-1">
        <label class="font-medium text-slate-600">Chứng chỉ</label>
        <input type="text" name="certificates"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="VD: Thẻ HDV nội địa, quốc tế..." />
    </div>
    
    <div class="space-y-1 md:col-span-3">
        <label class="font-medium text-slate-600">Ngôn ngữ</label>
        <input type="text" name="languages"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Ví dụ: Tiếng Việt, Tiếng Anh, Tiếng Hàn (Ngăn cách bằng dấu phẩy)" />
    </div>

    <div class="space-y-1 md:col-span-3">
        <label class="font-medium text-slate-600">Kinh nghiệm / Đánh giá</label>
        <textarea rows="2" name="experience"
            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Thông tin sức khoẻ, điểm mạnh/yếu, kinh nghiệm làm việc..."></textarea>
    </div>

    <div class="md:col-span-3 flex justify-end gap-2">
        <button type="reset"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
            Hủy
        </button>
        <button type="submit"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
            Lưu HDV
        </button>
    </div>
</form>
                            </div>
                        </div>

                        <!-- Thông tin chi tiết một HDV (demo) -->
                        <div id="detail-panel" class="lg:w-1/3 bg-slate-50 rounded-2xl border border-slate-100 p-4 space-y-3 " aria-hidden="true">
    <p class="text-xs font-medium text-slate-700 uppercase">Chi tiết HDV</p>
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-slate-200 flex items-center justify-center text-sm font-semibold text-slate-700 overflow-hidden">
            <img src="" alt="photo" class="detail-photo w-full h-full object-cover hidden">
            <span class="detail-initials">NV</span>
        </div>
        <div>
            <p class="font-semibold text-slate-800 detail-full-name"></p>
            <p class="text-[11px] text-slate-500 detail-subtitle">HDV nội địa • Chuyên tuyến miền Bắc</p>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-600">
        <div>
            <p class="font-medium text-slate-700">Ngày sinh</p>
            <p class="detail-birthdate">12/04/1988</p>
        </div>
        <div>
            <p class="font-medium text-slate-700">Liên hệ</p>
            <p><span class="detail-contact">09xx xxx 111</span> • <span class="detail-email">mail@example.com</span></p>
        </div>
        <div class="col-span-2">
            <p class="font-medium text-slate-700">Ngôn ngữ</p>
            <p class="detail-languages">Tiếng Việt, Tiếng Anh cơ bản</p>
        </div>
        <div class="col-span-2">
            <p class="font-medium text-slate-700">Chứng chỉ</p>
            <p class="detail-certifications">Thẻ HDV nội địa, chứng chỉ sơ cứu y tế</p>
        </div>
        <div>
            <p class="font-medium text-slate-700">Kinh nghiệm</p>
            <p class="detail-experience">8 năm • 120+ tour</p>
        </div>
        <div>
            <p class="font-medium text-slate-700">Đánh giá năng lực</p>
            <p class="detail-rating">⭐ 4.7 / 5 • Khách khen nhiệt tình, dễ hiểu</p>
        </div>
        <div class="col-span-2">
            <p class="font-medium text-slate-700">Lịch sử dẫn tour gần đây</p>
            <ul class="list-disc list-inside detail-history">
                <li>HN - Sapa 3N2Đ (10/11/2025) • Đoàn 25 khách</li>
            </ul>
        </div>
        <div class="col-span-2">
            <p class="font-medium text-slate-700">Tình trạng sức khoẻ</p>
            <p class="detail-health">Đủ sức khoẻ, không bệnh lý đặc biệt • Khuyến nghị không xếp tour liên tục &gt; 5 ngày.</p>
        </div>
    </div>
                    </div>
                </section>

                <!-- KẾ HOẠCH KHỞI HÀNH & PHÂN BỔ NHÂN SỰ -->
                 <div class="overflow-x-auto">
                        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <?php include_once "Assignments/list.php" ?>
                        </div>

                    </div>
                

                <!-- PHÂN BỔ DỊCH VỤ CHO CHUYẾN -->
                <!-- <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Phân bổ dịch vụ cho chuyến
                            </h2>
                            <p class="text-xs text-slate-500">
                                Đặt xe, khách sạn, vé máy bay, nhà hàng, điểm tham quan đúng lịch trình &amp; đủ số lượng.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option>DEP-20251122-DN01 • HN - Đà Nẵng - Hội An 4N3Đ</option>
                                <option>DEP-20251120-SP01 • HN - Sapa 3N2Đ</option>
                            </select>
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Thêm dịch vụ
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-xs uppercase">
                                    <th class="text-left px-4 py-2 font-medium">Loại dịch vụ</th>
                                    <th class="text-left px-4 py-2 font-medium">Đối tác / Nhà cung cấp</th>
                                    <th class="text-left px-4 py-2 font-medium">Lịch trình</th>
                                    <th class="text-left px-4 py-2 font-medium">Số lượng</th>
                                    <th class="text-left px-4 py-2 font-medium">Trạng thái</th>
                                    <th class="text-left px-4 py-2 font-medium">Ghi chú</th>
                                    <th class="text-right px-4 py-2 font-medium">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-4 py-3 text-slate-700">
                                        Xe du lịch
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        Nhà xe Minh Anh
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 text-xs">
                                        Đón: 22/11 • 05:30 - Nội Bài<br>
                                        Tiễn: 25/11 • 21:30 - Nội Bài
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        45 chỗ • 1 xe
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đã đặt / Đã cọc
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-700">
                                        Tài xế quen tuyến, yêu cầu có micro, nước uống trên xe.
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Sửa
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-4 py-3 text-slate-700">
                                        Khách sạn
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        KS Biển Xanh Đà Nẵng 4*
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 text-xs">
                                        Nhận phòng: 22/11 • 14:00<br>
                                        Trả phòng: 24/11 • 12:00
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        15 phòng đôi + 5 phòng đơn
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                            Chờ xác nhận cuối
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-700">
                                        Ưu tiên tầng thấp cho khách lớn tuổi, 2 phòng gần thang máy.
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Sửa
                                        </button>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-4 py-3 text-slate-700">
                                        Vé máy bay
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        Vietnam Airlines
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 text-xs">
                                        HN → Đà Nẵng: VN1xx • 22/11 • 07:30<br>
                                        Đà Nẵng → HN: VN1yy • 25/11 • 18:30
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        30 vé • Ký gửi 20kg
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đã xuất vé
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-700">
                                        Check-in nhóm trước 24h, gửi code vé cho khách qua email/Zalo.
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                            Sửa
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section> -->


                
                <!-- DANH SÁCH KHÁCH & YÊU CẦU CÁ NHÂN -->
                <!-- <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Danh sách khách trong đoàn &amp; yêu cầu cá nhân
                            </h2>
                            <p class="text-xs text-slate-500">
                                Quản lý thông tin chi tiết từng khách, tình trạng thanh toán, yêu cầu ăn uống/sức khoẻ...
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <select
                                class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option>BK-202511-012 • Công ty ABC • DEP-20251122-DN01</option>
                                <option>BK-202511-001 • Nguyễn Văn A • DEP-20251120-SP01</option>
                            </select>
                            <button id="printPassengerBtn"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                In danh sách đoàn
                            </button>
                        </div>
                    </div>

                    
                    <div id="passengerList" class="overflow-x-auto">
                        <table class="min-w-full text-xs md:text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-[11px] uppercase">
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">STT</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Họ tên</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Giới tính</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Năm sinh</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Liên hệ</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Giấy tờ tuỳ thân</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Thanh toán</th>
                                    <th class="text-left px-3 md:px-4 py-2 font-medium">Yêu cầu cá nhân</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">1</td>
                                    <td class="px-3 md:px-4 py-2">
                                        Nguyễn Văn Bình<br>
                                        <span class="text-[11px] text-slate-500">Trưởng đoàn</span>
                                    </td>
                                    <td class="px-3 md:px-4 py-2">Nam</td>
                                    <td class="px-3 md:px-4 py-2">1985</td>
                                    <td class="px-3 md:px-4 py-2">
                                        09xx xxx 111<br>
                                        binh@abc.com
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        CCCD 0120xxxxxxx<br>
                                        Hết hạn: 2030
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">
                                        Đã thanh toán đủ
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Không yêu cầu đặc biệt.
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">2</td>
                                    <td class="px-3 md:px-4 py-2">
                                        Trần Thị Lan
                                    </td>
                                    <td class="px-3 md:px-4 py-2">Nữ</td>
                                    <td class="px-3 md:px-4 py-2">1990</td>
                                    <td class="px-3 md:px-4 py-2">
                                        09xx xxx 222
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        CCCD 0121xxxxxxx
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">
                                        Đã thanh toán đủ
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Ăn chay (không trứng sữa), ưu tiên phòng yên tĩnh.
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">3</td>
                                    <td class="px-3 md:px-4 py-2">
                                        Lê Hoàng Nam
                                    </td>
                                    <td class="px-3 md:px-4 py-2">Nam</td>
                                    <td class="px-3 md:px-4 py-2">1992</td>
                                    <td class="px-3 md:px-4 py-2">
                                        09xx xxx 333
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        Hộ chiếu N1234567<br>
                                        Hết hạn: 2029
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-amber-600">
                                        Đã cọc, còn thiếu 30%
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Dị ứng hải sản, không leo núi độ cao > 1500m, cần chuẩn bị thuốc huyết áp.
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50 align-top">
                                    <td class="px-3 md:px-4 py-2">4</td>
                                    <td class="px-3 md:px-4 py-2">
                                        Phạm Thu Hà
                                    </td>
                                    <td class="px-3 md:px-4 py-2">Nữ</td>
                                    <td class="px-3 md:px-4 py-2">2000</td>
                                    <td class="px-3 md:px-4 py-2">
                                        09xx xxx 444
                                    </td>
                                    <td class="px-3 md:px-4 py-2">
                                        CCCD 0122xxxxxxx
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-emerald-600">
                                        Đã thanh toán đủ
                                    </td>
                                    <td class="px-3 md:px-4 py-2 text-[11px] md:text-xs">
                                        Say xe, cần chỗ ngồi đầu xe, chuẩn bị túi nôn và thuốc chống say.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    
                    <p class="mt-3 text-[11px] text-slate-500">
                        *Gợi ý: bạn có thể dùng PHP để xuất danh sách này ra PDF/Excel theo mẫu chuẩn rồi in.
                        Nút "In danh sách đoàn" hiện tại chỉ gọi <code>window.print()</code>.
                    </p>
                </section> -->

            </main>
        </div>
    </div>


</body>

</html>