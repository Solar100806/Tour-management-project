<?php if (!isset($booking)): ?>
    <p>Không tìm thấy booking.</p>
    <a href="<?= BASE_URL ?>?c=booking">Quay lại</a>
    <?php exit; ?>
<?php endif; ?>

<h1>Chi tiết đặt chỗ #<?= htmlspecialchars($booking['id']) ?></h1>
<ul>
    <li>Khách hàng: <?= htmlspecialchars($booking['customer_id']) ?></li>
    <li>Tour: <?= htmlspecialchars($booking['tour_id']) ?></li>
    <li>Ngày khởi hành: <?= htmlspecialchars($booking['departure_date']) ?></li>
    <li>Người lớn: <?= htmlspecialchars($booking['num_adults']) ?>, Trẻ em: <?= htmlspecialchars($booking['num_children']) ?></li>
    <li>Trạng thái: <?= htmlspecialchars($booking['status']) ?></li>
    <li>Tổng tiền: <?= htmlspecialchars($booking['total_price']) ?></li>
</ul>

<?php if (!empty($participants)): ?>
    <h3>Người tham gia</h3>
    <ul>
        <?php foreach ($participants as $p): ?>
            <li><?= htmlspecialchars($p['full_name']) ?> (<?= htmlspecialchars($p['gender']) ?>)</li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="<?= BASE_URL ?>?c=booking">Quay lại danh sách</a></p>