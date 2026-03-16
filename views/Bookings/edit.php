<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm booking mới</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#4f46e5',
                            600: '#4338ca',
                            700: '#3730a3',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200 text-slate-900 antialiased">

    <!-- Thanh trên cùng -->
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div
                    class="h-8 px-3 rounded-2xl bg-brand-600 flex items-center justify-center text-xs font-bold text-white shadow-sm">
                    Solar Admin
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">
                        Booking
                    </p>
                    <p class="text-xs font-medium text-slate-800">
                        Chỉnh sửa Booking
                    </p>
                </div>
            </div>

            <a href="<?= BASE_URL . '?c=booking' ?>"
                class="inline-flex items-center gap-1.5 text-[11px] md:text-xs px-3 py-1.5 rounded-full
                      border border-slate-300 bg-white text-slate-700 shadow-sm
                      hover:bg-slate-50 hover:border-slate-400 transition-colors">
                <span class="text-base -ml-1">←</span>
                <span>Quay lại danh sách</span>
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-6 md:py-8">
        <!-- Tiêu đề chính -->
        <div class="mb-6 md:mb-7 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-xl md:text-2xl font-semibold text-slate-900 flex items-center gap-2">
                    Chỉnh sửa booking
                    <span
                        class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700">
                        Đang tạo
                    </span>
                </h1>
                <p class="mt-1.5 text-xs md:text-sm text-slate-500 max-w-2xl">
                    Ghi nhận thông tin khách hàng, tour, ngày khởi hành và trạng thái thanh toán cho mỗi booking.
                </p>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Dữ liệu sẽ được lưu vào bảng <span class="font-mono text-slate-700">bookings</span></span>
            </div>
        </div>

        <!-- Card form -->
        <div
            class="rounded-3xl border border-slate-200 bg-white shadow-[0_18px_45px_rgba(15,23,42,0.08)] text-slate-900">
            <!-- Header trong card -->
            <div class="px-5 md:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 text-xs font-semibold border border-brand-100">
                        1
                    </span>
                    <div>
                        <p class="text-[11px] font-semibold tracking-wide text-slate-700 uppercase">
                            Thông tin booking
                        </p>
                        <p class="text-[11px] text-slate-500">
                            Khách hàng, tour, ngày khởi hành, số lượng khách và trạng thái.
                        </p>
                    </div>
                </div>
                <span class="hidden md:inline-flex text-[11px] text-slate-500">
                    Trường có <span class="px-0.5 text-rose-500">*</span> là bắt buộc
                </span>
            </div>

            <form action="<?= BASE_URL . '?c=booking-edit&id='  . $booking['id'] ?>"
                method="post"
                class="px-5 py-5 md:px-6 md:py-6 grid gap-6 md:grid-cols-2 text-xs md:text-sm">
                <div class="space-y-5">
                    <!-- Khách hàng -->
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-1.5 font-medium text-slate-800">
                            Khách hàng <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="customer_id" required
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                           pr-8 appearance-none text-[13px] md:text-sm text-slate-800
                                           focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                           placeholder:text-slate-400 transition-all">
                                <?php if (!empty($customer)): ?>
                                    <option value="">-- Chọn khách hàng --</option>
                                    <?php foreach ($customer as $value): ?>
                                        <option value="<?= $value['id'] ?>"
                                            <?= ($value['id'] == $booking['customer_id']) ? 'selected' : '' ?>>
                                            <?= $value['full_name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Chưa có khách hàng</option>
                                <?php endif; ?>
                            </select>
                            <span
                                class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                                ▾
                            </span>
                        </div>
                    </div>

                    <!-- Tour -->
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-1.5 font-medium text-slate-800">
                            Tour <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="tour_id" required
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                           pr-8 appearance-none text-[13px] md:text-sm text-slate-800
                                           focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                           placeholder:text-slate-400 transition-all">
                                <?php if (!empty($tour)): ?>
                                    <option value="">-- Chọn tour --</option>
                                    <?php foreach ($tour as $value): ?>
                                        <option value="<?= $value['id'] ?>"
                                            <?= ($value['id'] == $booking['tour_id']) ? 'selected' : '' ?>>
                                            <?= $value['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Chưa có tour</option>
                                <?php endif; ?>
                            </select>
                            <span
                                class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                                ▾
                            </span>
                        </div>
                    </div>

                    <!-- Mã đợt khởi hành -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Mã đợt khởi hành (departure_id)
                        </label>
                        <input type="number" name="departure_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      placeholder:text-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all"
                            placeholder="VD: 101, 2025-11-25 đợt 1..." value="<?= $booking['departure_id'] ?>">
                    </div>

                    <!-- Ngày khởi hành -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Ngày khởi hành <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="departure_date" required
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all" value="<?= $booking['departure_date'] ?>">
                        <p class="text-[11px] text-slate-500">
                            Cột <span class="font-mono">departure_date</span> (DATE).
                        </p>
                    </div>
                </div>

                <!-- CỘT PHẢI: chi tiết số lượng & trạng thái -->
                <div class="space-y-5">
                    <!-- Ngày đặt -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Thời điểm đặt (booking_date)
                        </label>
                        <input type="datetime" name="booking_date"
                            value="<?= $booking['booking_date'] ?>"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Thời gian tạo (created_at)
                        </label>
                        <input type="text" name="created_at"
                            value="<?= $booking['created_at'] ?>"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all">
                    </div>

                    <!-- Số lượng khách -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-medium text-slate-800">
                                Số người lớn
                            </label>
                            <input type="number" name="num_adults" min="1" value="<?= $booking['num_adults'] ?>"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                          text-[13px] md:text-sm text-slate-800
                                          focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                          transition-all">
                            <p class="text-[11px] text-slate-500">
                                Mặc định là <span class="font-mono">1</span>.
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-medium text-slate-800">
                                Số trẻ em
                            </label>
                            <input type="number" name="num_children" min="0" value="<?= $booking['num_children'] ?>"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                          text-[13px] md:text-sm text-slate-800
                                          focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                          transition-all">
                            <p class="text-[11px] text-slate-500">
                                Mặc định <span class="font-mono">0</span>.
                            </p>
                        </div>
                    </div>

                    <!-- Trạng thái -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Trạng thái (status)
                        </label>
                        <div class="relative">
                            <?php
                            $statuses = [
                                'pending'   => 'Chờ xác nhận',
                                'deposit'   => 'Đã cọc',
                                'completed' => 'Hoàn tất',
                                'cancelled' => 'Hủy',
                            ];
                            ?>

                            <select name="status" class="...">
                                <?php foreach ($statuses as $value => $label): ?>
                                    <option value="<?= $value ?>"
                                        <?= $booking['status'] === $value ? 'selected' : '' ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <span
                                class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                                ▾
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Map đúng enum trong cột <span class="font-mono">status</span>.
                        </p>
                    </div>

                    <!-- Tổng tiền -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">
                            Tổng tiền (VNĐ)
                        </label>
                        <input type="number" name="total_price" min="0" step="1000"
                            value="<?= $booking['total_price'] ?>"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      placeholder:text-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all"
                            placeholder="VD: 12500000">
                        <p class="text-[11px] text-slate-500">
                            Cột <span class="font-mono">total_price</span> (DECIMAL(15,2)).
                        </p>
                    </div>
                </div>

                <!-- Ghi chú -->
                <div class="space-y-1.5 md:col-span-2 border-t border-slate-100 pt-4">
                    <label class="font-medium text-slate-800">
                        Ghi chú đặc biệt (special_notes)
                    </label>
                    <textarea name="special_notes" rows="3"
                        class="w-full px-3 py-2.5 rounded-2xl border border-slate-300 bg-white
                                     text-[13px] md:text-sm text-slate-800
                                     placeholder:text-slate-400
                                     focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                     transition-all resize-y min-h-[90px]"
                        placeholder="Yêu cầu ăn chay, phòng gần nhau, đón tại điểm riêng..."><?= $booking['special_notes'] ?></textarea>
                    <p class="text-[11px] text-slate-500">
                        Lưu vào cột <span class="font-mono">special_notes</span>.
                    </p>
                </div>

                <!-- Nút -->
                <div class="md:col-span-2 flex justify-end gap-2.5 pt-4 border-t border-slate-100 mt-2">
                    <a href="<?= BASE_URL . '?c=booking' ?>"
                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl border border-slate-300
                              text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-400
                              text-xs md:text-sm font-medium transition-colors">
                        Hủy
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-brand-600 text-white
                                   text-xs md:text-sm font-medium shadow-sm
                                   hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/70
                                   focus:ring-offset-1 focus:ring-offset-slate-50 transition-colors">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span>Sửa booking</span>
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>

</html>