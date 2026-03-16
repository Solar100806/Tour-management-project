<div class="mt-4 rounded-2xl border border-slate-200 bg-white shadow-[0_18px_45px_rgba(15,23,42,0.06)]">
    <div class="overflow-x-auto">
        <!-- TĂNG SIZE CHỮ & CHIỀU CAO HÀNG -->
        <table class="min-w-full table-fixed text-[13px] md:text-[14px] whitespace-nowrap">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/90 text-slate-500 uppercase tracking-[0.16em] text-[12px] md:text-[13px]">
                    <th class="text-left px-5 py-3.5 font-semibold">Mã booking</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Mã KH</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Tên KH</th>
                    <th class="hidden lg:table-cell text-left px-5 py-3.5 font-semibold">Loại tour</th>
                    <th class="hidden lg:table-cell text-left px-5 py-3.5 font-semibold">Tên tour</th>
                    <th class="hidden md:table-cell text-left px-5 py-3.5 font-semibold">Mã đợt KH</th>
                    <th class="hidden md:table-cell text-left px-5 py-3.5 font-semibold">Ngày đặt</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Ngày KH</th>
                    <th class="text-right px-5 py-3.5 font-semibold">NL</th>
                    <th class="hidden md:table-cell text-right px-5 py-3.5 font-semibold">TE</th>
                    <th class="text-center px-5 py-3.5 font-semibold">Trạng thái</th>
                    <th class="text-right px-5 py-3.5 font-semibold">Tổng tiền</th>
                    <th class="hidden xl:table-cell text-left px-5 py-3.5 font-semibold">Ghi chú</th>
                    <th class="hidden xl:table-cell text-right px-5 py-3.5 font-semibold">Tạo lúc</th>
                    <th class="text-right px-5 py-3.5 font-semibold">Hành động</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php foreach ($bookings as $booking): ?>
                    <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-[12px] text-slate-700">
                            #<?= $booking['booking_id'] ?>
                        </td>

                        <td class="px-5 py-3.5 text-slate-800">
                            <?= $booking['customer_id'] ?>
                        </td>

                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            <?= $booking['customer_name'] ?>
                        </td>

                        <td class="hidden lg:table-cell px-5 py-3.5 text-slate-700">
                            <?= $booking['category_type'] ?>
                        </td>

                        <td class="hidden lg:table-cell px-5 py-3.5 text-slate-700">
                            <?= $booking['tour_name'] ?>
                        </td>

                        <td class="hidden md:table-cell px-5 py-3.5 font-mono text-[12px] text-slate-700">
                            <?= $booking['departure_code'] ?>
                        </td>

                        <td class="hidden md:table-cell px-5 py-3.5 text-slate-700">
                            <?= $booking['booking_date'] ?>
                        </td>

                        <td class="px-5 py-3.5 text-slate-700">
                            <?= $booking['departure_date'] ?>
                        </td>

                        <td class="px-5 py-3.5 text-right text-slate-900">
                            <?= $booking['num_adults'] ?>
                        </td>

                        <td class="hidden md:table-cell px-5 py-3.5 text-right text-slate-900">
                            <?= $booking['num_children'] ?>
                        </td>

                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center justify-center rounded-full border px-3.5 py-1.5 text-[12px]
                                <?php
                                switch ($booking['status']) {
                                    case 'completed':
                                        echo 'border-emerald-200 bg-emerald-50 text-emerald-700';
                                        break;
                                    case 'deposit':
                                        echo 'border-amber-200 bg-amber-50 text-amber-700';
                                        break;
                                    case 'cancelled':
                                        echo 'border-rose-200 bg-rose-50 text-rose-700';
                                        break;
                                    default:
                                        echo 'border-slate-200 bg-slate-50 text-slate-700';
                                }
                                ?>">
                                <?= $booking['status'] ?>
                            </span>
                        </td>

                        <td class="px-5 py-3.5 text-right font-semibold text-slate-900">
                            <?= number_format($booking['total_price'], 0, ',', '.') ?>
                        </td>

                        <td class="hidden xl:table-cell px-5 py-3.5 text-left text-slate-600">
                            <div class="max-w-[260px] whitespace-normal break-words leading-snug text-[13px] max-h-[48px] overflow-hidden">
                                <?= $booking['special_notes'] ?>
                            </div>
                        </td>

                        <td class="hidden xl:table-cell px-5 py-3.5 text-right text-[12px] text-slate-500 font-mono">
                            <?= $booking['created_at'] ?>
                        </td>

                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="<?= BASE_URL . '?c=booking-edit&id=' . $booking['booking_id'] ?>"
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-sky-200 bg-sky-50
                                           text-[12px] font-medium text-sky-700 shadow-sm
                                           hover:bg-sky-100 hover:border-sky-300
                                           focus:outline-none focus:ring-2 focus:ring-sky-200 focus:ring-offset-1 focus:ring-offset-white
                                           transition-colors">
                                    Sửa
                                </a>

                                <a href="<?= BASE_URL . '?c=booking-delete&id=' . $booking['booking_id'] ?>"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa booking này không?')"
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-rose-200 bg-rose-50
                                           text-[12px] font-medium text-rose-700 shadow-sm
                                           hover:bg-rose-100 hover:border-rose-300
                                           focus:outline-none focus:ring-2 focus:ring-rose-200 focus:ring-offset-1 focus:ring-offset-white
                                           transition-colors">
                                    Xóa
                                </a>

                                <a href="<?= BASE_URL . '?c=booking-detail&id=' . $booking['booking_id'] ?>"
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-slate-200 bg-white
                                           text-[12px] font-medium text-slate-700 shadow-sm
                                           hover:bg-slate-50 hover:border-sky-300 hover:text-sky-800
                                           focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-1 focus:ring-offset-white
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