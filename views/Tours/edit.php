<!-- <?php print_r($tour) ?> -->
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa tour</title>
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

<body class="min-h-screen bg-slate-100 bg-gradient-to-br from-slate-100 via-slate-50 to-slate-200 text-slate-900 antialiased">

    <!-- Thanh trên cùng -->
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="h-8 px-3 rounded-2xl bg-indigo-500 flex items-center justify-center text-xs font-bold text-white shadow-sm">
                    Solar Admin
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.25em] text-slate-400">
                        Dashboard
                    </p>
                    <p class="text-xs font-medium text-slate-800 flex items-center gap-1">
                        Chỉnh sửa tour
                        <span class="text-[11px] text-slate-400">#<?= $tour['id'] ?></span>
                    </p>
                </div>
            </div>
            <a href="<?= BASE_URL . '?c=tour' ?>"
                class="inline-flex items-center gap-1.5 text-[11px] md:text-xs px-3 py-1.5 rounded-full
                      border border-slate-300 bg-white text-slate-700 shadow-sm
                      hover:bg-slate-50 hover:border-slate-400 transition-colors">
                <span class="text-base -ml-1">←</span>
                <span>Quay lại danh sách</span>
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6 md:py-8">
        <!-- Tiêu đề chính -->
        <div class="mb-6 md:mb-7 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-xl md:text-2xl font-semibold text-slate-900 flex items-center gap-2">
                    Chỉnh sửa tour
                    <span
                        class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700">
                        Bản nháp
                    </span>
                </h1>
                <p class="mt-1.5 text-xs md:text-sm text-slate-500 max-w-2xl">
                    Cập nhật thông tin cơ bản của tour: tên, loại tour, thời lượng, giá, mô tả, ảnh và thông tin thời gian.
                </p>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Nhấn “Sửa tour” để lưu thay đổi</span>
            </div>
        </div>

        <!-- Card form -->
        <div class="rounded-3xl border border-slate-200 bg-white shadow-[0_18px_45px_rgba(15,23,42,0.08)]">
            <!-- Header trong card -->
            <div class="px-5 md:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 text-xs font-semibold border border-brand-100">
                        1
                    </span>
                    <div>
                        <p class="text-[11px] font-semibold tracking-wide text-slate-700 uppercase">
                            Thông tin cơ bản
                        </p>
                        <p class="text-[11px] text-slate-500">
                            Tên tour, loại tour, mã / thời lượng, giá, mô tả, ảnh và các mốc thời gian.
                        </p>
                    </div>
                </div>
                <span class="hidden md:inline-flex text-[11px] text-slate-500">
                    Trường có <span class="px-0.5 text-rose-500">*</span> là bắt buộc
                </span>
            </div>

            <form action="<?= BASE_URL . '?c=tour-edit&id=' . $tour['id'] ?>"
                method="post"
                enctype="multipart/form-data"
                class="px-5 py-5 md:px-6 md:py-6 grid gap-5 md:gap-6 md:grid-cols-2 text-xs md:text-sm text-slate-800">

                <!-- Tên tour -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="flex items-center gap-1.5 font-medium text-slate-800">
                        Tên tour <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        name="name"
                        value="<?= $tour['name'] ?>"
                        required
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: Hà Nội - Sapa 3N2Đ">
                    <p class="text-[11px] text-slate-500">
                        Nên ghi rõ điểm đi – điểm đến + số ngày đêm để khách dễ hình dung.
                    </p>
                </div>

                <!-- Loại tour -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 font-medium text-slate-800">
                        Loại tour <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select
                            name="category_id"
                            required
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                   pr-8 appearance-none text-[13px] md:text-sm
                                   focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                   transition-all">
                            <?php if (!empty($tourcategories)): ?>
                                <?php foreach ($tourcategories as $values): ?>
                                    <option value="<?= $values['id'] ?>"
                                        <?= ($values['id'] == $tour['category_id']) ? 'selected' : '' ?>>
                                        <?= $values['type'] ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">Chưa có danh mục tour</option>
                            <?php endif; ?>
                        </select>
                        <!-- icon mũi tên -->
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                            ▾
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500">
                        Ví dụ: Trong nước, Quốc tế, Nghỉ dưỡng, Team building, Free &amp; Easy...
                    </p>
                </div>

                <!-- Mã / Thời lượng (duration) -->
                <div class="space-y-1.5">
                    <label class="font-medium text-slate-800">
                        Mã tour
                    </label>
                    <input type="text"
                        name="code"
                        value="<?= $tour['code'] ?>"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: 3N2Đ, 4 ngày 3 đêm...">
                    <p class="text-[11px] text-slate-500">
                        Tuỳ loại tour: có thể ghi “3N2Đ”, “1 ngày”, “4 giờ”...
                    </p>
                </div>

                <!-- Số ngày -->
                <div class="space-y-1.5">
                    <label class="font-medium text-slate-800">
                        Số ngày
                    </label>
                    <input type="number"
                        name="duration_days"
                        value="<?= $tour['duration_days'] ?>"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: 3">
                    <p class="text-[11px] text-slate-500">
                        Sử dụng nếu bạn có trường số ngày riêng trong CSDL.
                    </p>
                </div>

                <!-- Số đêm -->
                <div class="space-y-1.5">
                    <label class="font-medium text-slate-800">
                        Số đêm
                    </label>
                    <input type="number"
                        name="duration_nights"
                        value="<?= $tour['duration_nights'] ?>"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: 2">
                    <p class="text-[11px] text-slate-500">
                        Sử dụng nếu bạn có trường số đêm riêng trong CSDL.
                    </p>
                </div>

                <!-- Giá người lớn -->
                <div class="space-y-1.5">
                    <label class="font-medium text-slate-800">
                        Giá người lớn
                    </label>
                    <input type="number"
                        name="base_price_adult"
                        value="<?= $tour['base_price_adult'] ?>"
                        min="0"
                        step="1000"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: 3400000">
                    <p class="text-[11px] text-slate-500">
                        Giá tham khảo cho 1 khách người lớn.
                    </p>
                </div>

                <!-- Giá trẻ em -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="font-medium text-slate-800">
                        Giá trẻ em
                    </label>
                    <input type="number"
                        name="base_price_child"
                        value="<?= $tour['base_price_child'] ?>"
                        min="0"
                        step="1000"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                  placeholder:text-slate-400 text-[13px] md:text-sm
                                  focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                  transition-all"
                        placeholder="VD: 2500000">
                    <p class="text-[11px] text-slate-500">
                        Có thể dùng cho giá trẻ em (tuỳ logic backend của bạn).
                    </p>
                </div>

                <!-- Mô tả ngắn -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="font-medium text-slate-800">Mô tả</label>
                    <textarea
                        name="description"
                        rows="3"
                        value="<?= $tour['description'] ?>"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                               placeholder:text-slate-400 text-[13px] md:text-sm
                               focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                               transition-all resize-y min-h-[90px]"
                        placeholder="Mô tả tổng quan tour, điểm nổi bật, đối tượng khách phù hợp, ưu đãi kèm theo..."></textarea>
                </div>

                <!-- Ảnh tour -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="font-medium text-slate-800">Ảnh tour</label>
                    <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                        <div class="w-full md:w-auto">
                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-sm w-[220px] h-[140px]">
                                <img src="<?= PATH_IMAGE_URL . $tour['images'] ?>" alt="" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <input type="file" name="images"
                            class="w-full md:w-auto px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all">
                        <p class="text-[11px] text-slate-500 md:flex-1 leading-relaxed">
                            Ưu tiên ảnh rõ nét về điểm đến, khách sạn, phương tiện di chuyển hoặc hoạt động trải nghiệm
                            nổi bật. Ảnh đẹp giúp tăng tỉ lệ khách bấm xem chi tiết và đặt tour.
                        </p>
                    </div>
                </div>

                <!-- Các trường thời gian / trạng thái -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-slate-100 pt-4 mt-2">
                    <!-- Policy -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">Chính sách</label>
                        <input type="text"
                            name="policy"
                            value="<?= $tour['policy'] ?>"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      placeholder:text-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all">
                        <p class="text-[11px] text-slate-500">
                            Ví dụ: ghi chú chính sách huỷ, đổi lịch, hoàn tiền (hoặc dùng tab riêng nếu có).
                        </p>
                    </div>

                    <!-- Thời gian tạo -->
                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">Thời gian tạo</label>
                        <input type="datetime-local"
                            name="created_at"
                            value="<?= !empty($tour['created_at']) ? date('Y-m-d\TH:i', strtotime($tour['created_at'])) : '' ?>"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                                      text-[13px] md:text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                                      transition-all">
                        <p class="text-[11px] text-slate-500">
                            Có thể giữ mặc định hoặc chỉnh lại cho dữ liệu cũ.
                        </p>
                    </div>

                    <!-- Trạng thái -->
                    <!-- Trạng thái -->
                    <!-- Trạng thái -->
                    <?php
                    $statusOptions = [
                        'draft'   => 'Bản nháp',
                        'active'  => 'Đang mở bán',
                        'inactive' => 'Ngừng bán',
                    ];

                    // Trong form EDIT: $currentStatus = $tour['status'] ?? 'draft';
                    // Trong form ADD:  $currentStatus = $_POST['status'] ?? 'draft';
                    $currentStatus = $tour['status'] ?? 'draft';
                    ?>

                    <div class="space-y-1.5">
                        <label class="font-medium text-slate-800">Trạng thái</label>
                        <div class="relative">
                            <select
                                name="status"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white
                   pr-8 appearance-none text-[13px] md:text-sm text-slate-800
                   focus:outline-none focus:ring-2 focus:ring-brand-500/70 focus:border-brand-500
                   transition-all">
                                <?php foreach ($statusOptions as $value => $label): ?>
                                    <option value="<?= $value ?>"
                                        <?= $currentStatus === $value ? 'selected' : '' ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                                ▾
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Giá trị lưu DB: <span class="font-mono">draft</span>, <span class="font-mono">active</span>, <span class="font-mono">inactive</span>.
                        </p>
                    </div>


                    <span
                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">
                        ▾
                    </span>
                </div>

                <p class="text-[11px] text-slate-500">
                    Giá trị lưu vào DB: <span class="font-mono">pending</span>,
                    <span class="font-mono">deposit</span>, <span class="font-mono">completed</span>,
                    <span class="font-mono">cancelled</span>.
                </p>
        </div>

        </div>

        <!-- Nút -->
        <div class="md:col-span-2 flex justify-end gap-2.5 pt-4 border-t border-slate-100 mt-3">
            <a href="<?= BASE_URL . '?c=tour' ?>"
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
                <span>Sửa tour</span>
            </button>
        </div>
        </form>
        </div>
    </main>

</body>

</html>