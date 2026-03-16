<div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto text-xs md:text-[13px]">
            <thead>
                <tr
                    class="border-b border-slate-200 bg-slate-50/80 text-slate-500 text-[11px] md:text-[12px] uppercase tracking-wide">
                    <th class="w-[55px]  px-3 py-2 text-left  font-semibold">Mã</th>
                    <th class="w-[100px] px-3 py-2 text-left  font-semibold">Loại</th>
                    <th class="px-3 py-2 text-left  font-semibold">Tên tour</th>
                    <th class="hidden lg:table-cell px-3 py-2 text-left font-semibold">Mã tour</th>
                    <th class="px-3 py-2 text-left  font-semibold">Mô tả</th>
                    <th class="w-[70px]  px-3 py-2 text-center font-semibold">Ngày</th>
                    <th class="w-[70px]  px-3 py-2 text-center font-semibold">Đêm</th>
                    <th class="w-[90px]  px-3 py-2 text-right font-semibold">Giá NL</th>
                    <th class="w-[90px]  px-3 py-2 text-right font-semibold">Giá TE</th>
                    <th class="hidden xl:table-cell w-[160px] px-3 py-2 text-left font-semibold">Ảnh</th>
                    <th class="px-3 py-2 text-left  font-semibold">Chính sách</th>
                    <th class="hidden xl:table-cell w-[140px] px-3 py-2 text-left font-semibold">Tạo lúc</th>
                    <th class="hidden lg:table-cell w-[120px] px-3 py-2 text-left font-semibold">Trạng thái</th>
                    <th class="w-[130px] px-3 py-2 text-right font-semibold">Thao tác</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php foreach ($tours as $tour): ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <!-- Mã -->
                        <td class="px-3 py-2 whitespace-nowrap font-semibold text-slate-800">
                            #<?= $tour['id'] ?>
                        </td>

                        <!-- Loại -->
                        <td class="px-3 py-2 whitespace-nowrap text-slate-600 text-[12px]">
                            <?= $tour['category_type'] ?>
                        </td>

                        <!-- Tên tour -->
                        <td class="px-3 py-2 align-top text-slate-800 font-medium">
                            <div class="whitespace-normal break-words leading-snug">
                                <?= $tour['name'] ?>
                            </div>
                        </td>

                        <!-- Mã tour -->
                        <td class="hidden lg:table-cell px-3 py-2 align-top text-slate-500">
                            <div class="whitespace-normal break-words leading-snug text-[12px]">
                                <?= $tour['code'] ?>
                            </div>
                        </td>

                        <!-- Mô tả -->
                        <td class="px-3 py-2 align-top text-slate-600">
                            <div class="whitespace-normal break-words leading-snug text-[12px]">
                                <?= $tour['description'] ?>
                            </div>
                        </td>

                        <!-- Ngày -->
                        <td class="px-3 py-2 text-center whitespace-nowrap text-slate-600">
                            <?= $tour['duration_days'] ?>
                        </td>

                        <!-- Đêm -->
                        <td class="px-3 py-2 text-center whitespace-nowrap text-slate-600">
                            <?= $tour['duration_nights'] ?>
                        </td>

                        <!-- Giá NL -->
                        <td class="px-3 py-2 text-right whitespace-nowrap font-semibold text-emerald-600">
                            <?= number_format($tour['base_price_adult'], 0, ',', '.') ?>
                        </td>

                        <!-- Giá TE -->
                        <td class="px-3 py-2 text-right whitespace-nowrap text-emerald-600/90">
                            <?= number_format($tour['base_price_child'], 0, ',', '.') ?>
                        </td>

                        <!-- Ảnh -->
                        <td class="hidden xl:table-cell px-3 py-2 align-middle">
                            <?php if (!empty($tour['images'])): ?>
                                <div class="w-[150px] h-[80px] rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shadow-sm">
                                    <img src="<?= PATH_IMAGE_URL . $tour['images'] ?>"
                                        class="w-full h-full object-cover" alt="">
                                </div>
                            <?php else: ?>
                                <span class="text-slate-400 text-[11px]">Không có ảnh</span>
                            <?php endif; ?>
                        </td>

                        <!-- Chính sách -->
                        <td class="px-3 py-2 align-top text-slate-600">
                            <div class="whitespace-normal break-words leading-snug text-[12px]">
                                <?= $tour['policy'] ?>
                            </div>
                        </td>

                        <!-- Tạo lúc -->
                        <td class="hidden xl:table-cell px-3 py-2 whitespace-nowrap text-[11px] text-slate-500">
                            <?= $tour['created_at'] ?>
                        </td>

                        <!-- Trạng thái -->
                        <td class="hidden lg:table-cell px-3 py-2 whitespace-nowrap">
                            <span
                                class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium
                                <?= $tour['status'] === 'draft'
                                    ? 'bg-slate-50 text-slate-600 border border-slate-200'
                                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                <?= $tour['status'] ?>
                            </span>
                        </td>

                        <!-- Thao tác -->
                        <td class="px-3 py-2">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= BASE_URL . '?c=tour-edit&id=' . $tour['id'] ?>"
                                    class="inline-flex items-center px-3 py-1.5 rounded-full border border-sky-200 bg-sky-50 
                                           text-[12px] font-medium text-sky-700 shadow-sm
                                           hover:bg-sky-100 hover:border-sky-300
                                           focus:outline-none focus:ring-2 focus:ring-sky-200 focus:ring-offset-1 focus:ring-offset-white
                                           transition-colors">
                                    Sửa
                                </a>

                                <a href="<?= BASE_URL . '?c=tour-delete&id=' . $tour['id'] ?>"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa tour này không?')"
                                    class="inline-flex items-center px-3 py-1.5 rounded-full border border-rose-200 bg-rose-50 
                                           text-[12px] font-medium text-rose-700 shadow-sm
                                           hover:bg-rose-100 hover:border-rose-300
                                           focus:outline-none focus:ring-2 focus:ring-rose-200 focus:ring-offset-1 focus:ring-offset-white
                                           transition-colors">
                                    Xóa
                                </a>

                                <a href="<?= BASE_URL . '?c=tour-detail&id=' . $tour['id'] ?>"
                                    class="inline-flex items-center px-3 py-1.5 rounded-full border border-indigo-200 bg-indigo-50 
                                           text-[12px] font-medium text-indigo-700 shadow-sm
                                           hover:bg-indigo-100 hover:border-indigo-300
                                           focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:ring-offset-1 focus:ring-offset-white
                                           transition-colors">
                                    Chi tiết
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>