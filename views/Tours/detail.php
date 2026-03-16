<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Tour - Thông tin tour</title>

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

<body
    class="min-h-screen bg-gradient-to-br from-slate-100 via-primary-50/40 to-slate-100 antialiased">

    <div class="min-h-screen flex items-start justify-center px-4 py-8">
        <div class="w-full max-w-5xl space-y-6">

            <!-- HEADER -->
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-semibold text-slate-900">
                        Thông tin chi tiết tour
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Xem nhanh toàn bộ thông tin cấu hình của tour trong hệ thống quản trị.
                    </p>
                </div>

                <a href="<?= BASE_URL . '?c=tour' ?>"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white/95
                          px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm
                          hover:bg-slate-50 hover:border-slate-400 transition">
                    <span class="text-base -ml-1">←</span>
                    <span>Quay lại danh sách</span>
                </a>
            </div>

            <!-- CARD CHÍNH -->
            <div
                class="bg-white/95 border border-primary-100 rounded-3xl shadow-xl shadow-primary-100/70 overflow-hidden">

                <!-- TOP BAR -->
                <div
                    class="px-5 md:px-6 py-4 border-b border-primary-100 bg-gradient-to-r from-primary-50 via-sky-50 to-primary-50 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-primary-600 text-white text-sm font-semibold shadow-sm">
                            T
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.18em] text-slate-500">
                                Mã tour
                            </p>
                            <p class="mt-1 font-mono text-sm font-semibold text-slate-900">
                                #<?= $tour['id'] ?>
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-medium border
                            <?= $tour['status'] === 'draft'
                                ? 'bg-slate-50 text-slate-700 border-slate-200'
                                : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                            <?= $tour['status'] ?>
                        </span>
                        <p class="mt-1 text-[11px] text-slate-500">
                            Tạo lúc: <?= $tour['created_at'] ?>
                        </p>
                    </div>
                </div>

                <!-- NỘI DUNG: 2 CỘT -->
                <div class="px-5 md:px-6 py-5 md:py-6">
                    <div class="grid gap-6 lg:grid-cols-3">

                        <!-- CỘT TRÁI: THÔNG TIN TEXT -->
                        <div class="lg:col-span-2 space-y-5 text-sm text-slate-800">

                            <!-- THÔNG TIN TOUR -->
                            <section class="space-y-2">
                                <p class="text-[12px] font-semibold text-slate-600 uppercase tracking-wide">
                                    Thông tin tour
                                </p>

                                <div class="space-y-1.5">
                                    <p class="text-[12px] text-slate-500">Tên tour</p>
                                    <p class="text-[15px] leading-snug font-semibold text-slate-900">
                                        <?= $tour['name'] ?>
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                                    <div class="space-y-1">
                                        <p class="text-[12px] text-slate-500">Loại tour</p>
                                        <span
                                            class="inline-flex px-3 py-1.5 rounded-full text-[12px] font-medium bg-primary-50 text-primary-700 border border-primary-100">
                                            <?= $tour['category_type'] ?>
                                        </span>
                                    </div>

                                    <div class="space-y-1">
                                        <p class="text-[12px] text-slate-500">Mã / ký hiệu tour</p>
                                        <p class="font-mono text-sm text-slate-800">
                                            <?= $tour['code'] ?>
                                        </p>
                                    </div>
                                </div>
                            </section>

                            <!-- THỜI LƯỢNG -->
                            <section class="pt-4 border-t border-dashed border-slate-200 space-y-2">
                                <p class="text-[12px] font-semibold text-slate-600 uppercase tracking-wide">
                                    Thời lượng
                                </p>
                                <div class="grid grid-cols-2 gap-4 text-[13px]">
                                    <div
                                        class="rounded-2xl border border-slate-200 bg-slate-50/70 px-3 py-2 flex items-center justify-between">
                                        <span class="text-slate-500">Số ngày</span>
                                        <span class="font-semibold text-slate-900">
                                            <?= $tour['duration_days'] ?>
                                        </span>
                                    </div>
                                    <div
                                        class="rounded-2xl border border-slate-200 bg-slate-50/70 px-3 py-2 flex items-center justify-between">
                                        <span class="text-slate-500">Số đêm</span>
                                        <span class="font-semibold text-slate-900">
                                            <?= $tour['duration_nights'] ?>
                                        </span>
                                    </div>
                                </div>
                            </section>

                            <!-- GIÁ -->
                            <section class="pt-4 border-t border-dashed border-slate-200 space-y-2">
                                <p class="text-[12px] font-semibold text-slate-600 uppercase tracking-wide">
                                    Giá tham khảo
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px]">
                                    <div class="space-y-1.5">
                                        <p class="text-slate-500">Giá người lớn</p>
                                        <p class="text-[15px] font-semibold text-emerald-600">
                                            <?= $tour['base_price_adult'] ?>
                                        </p>
                                    </div>
                                    <div class="space-y-1.5">
                                        <p class="text-slate-500">Giá trẻ em</p>
                                        <p class="text-[14px] font-semibold text-emerald-600">
                                            <?= $tour['base_price_child'] ?>
                                        </p>
                                    </div>
                                </div>
                            </section>

                            <!-- CHÍNH SÁCH -->
                            <section class="pt-4 border-t border-dashed border-slate-200 space-y-2">
                                <p class="text-[12px] font-semibold text-slate-600 uppercase tracking-wide">
                                    Chính sách / ghi chú
                                </p>
                                <p class="text-[14px] leading-relaxed text-slate-700 whitespace-pre-line">
                                    <?= $tour['policy'] ?>
                                </p>
                            </section>

                            <!-- MÔ TẢ -->
                            <section class="pt-4 border-t border-dashed border-slate-200 space-y-2">
                                <p class="text-[12px] font-semibold text-slate-600 uppercase tracking-wide">
                                    Mô tả chi tiết
                                </p>
                                <p class="text-[14px] leading-relaxed text-slate-700 whitespace-pre-line">
                                    <?= $tour['description'] ?>
                                </p>
                            </section>
                        </div>

                        <!-- CỘT PHẢI: ẢNH + INFO NHANH -->
                        <div class="space-y-4">

                            <!-- ẢNH TOUR -->
                            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                                <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/80">
                                    <p class="text-[12px] font-semibold text-slate-700 uppercase tracking-wide">
                                        Ảnh tour
                                    </p>
                                </div>
                                <div class="p-3">
                                    <?php if (!empty($tour['images'])): ?>
                                        <div
                                            class="rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-center px-2 py-2">
                                            <!-- DÙNG object-contain + max-h để ảnh hiện hết -->
                                            <img src="<?= PATH_IMAGE_URL . $tour['images'] ?>"
                                                alt="Ảnh tour"
                                                class="w-full max-h-[260px] object-contain">
                                        </div>
                                    <?php else: ?>
                                        <p class="text-[12px] text-slate-400 italic">
                                            Chưa có ảnh cho tour này.
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- THÔNG TIN KỸ THUẬT -->
                            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
                                <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/80">
                                    <p class="text-[12px] font-semibold text-slate-700 uppercase tracking-wide">
                                        Thông tin kỹ thuật
                                    </p>
                                </div>
                                <div class="px-4 py-3 space-y-2 text-[13px] text-slate-700">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Trạng thái</span>
                                        <span class="font-medium text-slate-900">
                                            <?= $tour['status'] ?>
                                        </span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Ngày tạo</span>
                                        <span class="text-[12px] text-slate-900 text-right">
                                            <?= $tour['created_at'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- NOTE -->
                            <div
                                class="bg-white/80 border border-dashed border-slate-200 rounded-2xl px-4 py-3 text-[11px] text-slate-500">
                                Thông tin nâng cao (lịch trình, nhà cung cấp, cấu hình phụ thu…) có thể được quản lý
                                tại các màn hình khác trong hệ thống.
                            </div>
                        </div>

                    </div>
                </div>

                <!-- FOOTER -->
                <div class="px-5 md:px-6 py-3 border-t border-slate-100 bg-slate-50 text-[11px] text-slate-500">
                    Đây là trang xem nhanh thông tin tour. Để chỉnh sửa, hãy quay lại danh sách và chọn “Sửa”.
                </div>
            </div>

        </div>
    </div>

</body>

</html>