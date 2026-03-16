<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Người dùng</title>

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

        <!-- SIDEBAR (giống dashboard để tái sử dụng layout) -->
        <?php
        $activePage = 'user';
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
                            Quản lý người dùng
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Quản lý tài khoản admin, nhân viên và khách hàng.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative hidden sm:block">
                        <input
                            type="text"
                            placeholder="Tìm theo tên, email..."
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
                <section class="grid gap-4 md:grid-cols-3">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Tổng số tài khoản</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">842</p>
                        <p class="mt-1 text-xs text-slate-500">Khách hàng + nhân viên + admin</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Đang hoạt động</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">791</p>
                        <p class="mt-1 text-xs text-emerald-600">≈ 94% tài khoản hoạt động</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase">Bị khóa / chờ xác minh</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-800">51</p>
                        <p class="mt-1 text-xs text-amber-600">Cần kiểm tra thông tin</p>
                    </div>
                </section>

                <!-- FILTER + ADD USER -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-semibold text-slate-800">
                                Danh sách người dùng
                            </h2>
                            <p class="text-xs text-slate-500">
                                Bạn có thể gán quyền, khóa / mở tài khoản, chỉnh sửa thông tin...
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select
                                class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả vai trò</option>
                                <option value="admin">Admin</option>
                                <option value="staff">Nhân viên</option>
                                <option value="customer">Khách hàng</option>
                            </select>

                            <select
                                class="text-xs px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Tất cả trạng thái</option>
                                <option value="active">Đang hoạt động</option>
                                <option value="pending">Chờ kích hoạt</option>
                                <option value="blocked">Đã khóa</option>
                            </select>

                            <button
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                <span>+ Thêm người dùng</span>
                            </button>
                        </div>
                    </div>

                    <!-- USERS TABLE -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-y border-slate-100 bg-slate-50/80 text-slate-500 text-xs uppercase">
                                    <th class="text-left px-4 py-2 font-medium">Người dùng</th>
                                    <th class="text-left px-4 py-2 font-medium">Email</th>
                                    <th class="text-left px-4 py-2 font-medium">Vai trò</th>
                                    <th class="text-left px-4 py-2 font-medium">Trạng thái</th>
                                    <th class="text-left px-4 py-2 font-medium">Ngày tạo</th>
                                    <th class="text-right px-4 py-2 font-medium">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">

                                <!-- Admin -->
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center text-xs font-semibold">
                                                TA
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-800">Tuan Anh</p>
                                                <p class="text-xs text-slate-500">Admin hệ thống</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">admin@touradmin.vn</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-900 text-slate-100">
                                            Admin
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">01/09/2024</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                                Sửa
                                            </button>
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-rose-100 text-rose-600 hover:bg-rose-50">
                                                Khóa
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Staff -->
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold">
                                                HP
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-800">Hoàng Phương</p>
                                                <p class="text-xs text-slate-500">Nhân viên sale</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">phuong.sale@touradmin.vn</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-primary-50 text-primary-700 border border-primary-100">
                                            Nhân viên
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">12/10/2024</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                                Sửa
                                            </button>
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-rose-100 text-rose-600 hover:bg-rose-50">
                                                Khóa
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Staff pending -->
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold">
                                                NT
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-800">Nguyễn Trang</p>
                                                <p class="text-xs text-slate-500">CSKH</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">trang.cs@touradmin.vn</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-primary-50 text-primary-700 border border-primary-100">
                                            Nhân viên
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                            Chờ kích hoạt
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">05/11/2025</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-emerald-100 text-emerald-600 hover:bg-emerald-50">
                                                Kích hoạt
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Customer -->
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold">
                                                LH
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-800">Lê Hoàng</p>
                                                <p class="text-xs text-slate-500">Khách hàng VIP</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">lehoang@example.com</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                            Khách hàng
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">23/08/2025</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                                                Xem lịch sử
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Customer blocked -->
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold">
                                                MN
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-800">Mai Ngọc</p>
                                                <p class="text-xs text-slate-500">Khách hàng</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">maingoc@example.com</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                            Khách hàng
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-rose-50 text-rose-700 border border-rose-100">
                                            Đã khóa
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">09/07/2025</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <button
                                                class="text-xs inline-flex items-center px-2.5 py-1 rounded-lg border border-emerald-100 text-emerald-600 hover:bg-emerald-50">
                                                Mở khóa
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- QUICK FORM (gợi ý chỗ để bạn nhúng PHP xử lý form) -->
                <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6">
                    <h2 class="text-base md:text-lg font-semibold text-slate-800 mb-4">
                        Thêm / chỉnh sửa nhanh người dùng
                    </h2>
                    <form class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-slate-600">Họ và tên</label>
                            <input type="text"
                                class="w-full text-sm px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="Nhập họ tên..." />
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-slate-600">Email</label>
                            <input type="email"
                                class="w-full text-sm px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="example@gmail.com" />
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-slate-600">Vai trò</label>
                            <select
                                class="w-full text-sm px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="customer">Khách hàng</option>
                                <option value="staff">Nhân viên</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-slate-600">Trạng thái</label>
                            <select
                                class="w-full text-sm px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="active">Đang hoạt động</option>
                                <option value="pending">Chờ kích hoạt</option>
                                <option value="blocked">Đã khóa</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                            <button
                                type="reset"
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                Hủy
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-primary-600 text-white shadow-sm hover:bg-primary-700">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                    <!-- Sau này bạn có thể thay form trên bằng form PHP / action để xử lý backend -->
                </section>

            </main>
        </div>
    </div>

</body>

</html>