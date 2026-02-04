<?php

namespace App\Views\Admin;

use App\Views\BaseView;

class Home extends BaseView
{
    public static function render($data = null)
    {

        ?>

        <!-- MAIN CONTENT WRAPPER -->
        <main class="p-4">

            <!-- PAGE TITLE -->

            <!-- STAT CARDS -->
            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Tổng sản phẩm</h6>
                            <h3 class="fw-bold">
                                <?= isset($data['total_products']) ? $data['total_products'] : 0 ?>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Đơn hàng hôm nay</h6>
                            <h3 class="fw-bold">
                                <?= isset($data['today_orders']) ? $data['today_orders'] : 0 ?>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Doanh thu hôm nay</h6>
                            <h3 class="fw-bold">
                                <?= isset($data['today_revenue']) ? $data['today_revenue'] : '0đ' ?>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Người dùng mới</h6>
                            <h3 class="fw-bold">
                                <?= isset($data['new_users']) ? $data['new_users'] : 0 ?>
                            </h3>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TABLE REAL DATA -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Đơn hàng gần đây</h5>
                </div>

                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Giá trị</th>
                                <th>Ngày tạo</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($data['latest_orders'])): ?>
                                <?php foreach ($data['latest_orders'] as $order): ?>
                                    <tr>
                                        <!-- Mã đơn -->
                                        <td>#<?= $order['order_code'] ?? $order['id'] ?></td>

                                        <!-- User ID (vì chưa join users) -->
                                        <td>
                                            <?= $order['customer_name'] ?? 'User #' . $order['user_id'] ?>
                                        </td>


                                        <!-- Tổng tiền -->
                                        <td><?= number_format($order['total_amount']) ?>đ</td>

                                        <!-- Ngày tạo -->
                                        <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>

                                        <!-- Trạng thái đơn -->
                                        <td>
                                            <?php
                                            $statusMap = [
                                                0 => ['Chờ xác nhận', 'warning'],
                                                1 => ['Đang xử lý', 'info'],
                                                2 => ['Đang giao', 'primary'],
                                                3 => ['Hoàn thành', 'success'],
                                                4 => ['Đã huỷ', 'danger'],
                                            ];

                                            $stKey = (int) ($order['order_status'] ?? -1);
                                            $statusText = $statusMap[$stKey][0] ?? 'Không xác định';
                                            $statusColor = $statusMap[$stKey][1] ?? 'secondary';
                                            ?>

                                            <span class="badge bg-<?= $statusColor ?>">
                                                <?= $statusText ?>
                                            </span>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        Chưa có đơn hàng nào
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>


                    </table>
                </div>
            </div>

        </main>


        <br>
        <?php

    }
}

?>