<?php

namespace App\Views\Admin\Layouts;

use App\Views\BaseView;

class Header extends BaseView
{
    public static function render($data = null)
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">

            <title>Admin Panel</title>

            <!-- Bootstrap 5.3.8 -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
                crossorigin="anonymous">
            <link href="https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css" rel="stylesheet"
                type="text/css" />
            <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

            <!-- Bootstrap Icons -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        </head>

        <body class="bg-light">

            <div id="main-wrapper" class="d-flex">

                <!-- SIDEBAR -->
                <aside class="bg-dark text-white p-3" style="width: 250px; min-height:100vh;">
                    <!-- Sidebar header -->
                    <div class="text-center mb-4 border-bottom pb-3">
                        <a href="/admin" class="d-block mb-2">
                            <img src="<?= APP_URL ?>/public/uploads/LUMI.png" alt="Smart Blinds Logo"
                                class="img-fluid rounded-circle shadow-sm" style="max-height:60px;">
                        </a>
                        <h5 class="fw-bold text-white">Trang quản trị</h5>
                    </div>

                    <!-- Menu -->
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <a href="/admin" class="nav-link text-white d-flex align-items-center">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuCategories">
                                <i class="bi bi-tags me-2"></i> Danh mục sản phẩm
                            </a>
                            <div class="collapse ps-3" id="menuCategories">
                                <a href="/admin/categories" class="nav-link text-white-50">Danh sách danh mục</a>
                                <a href="/admin/categories/create" class="nav-link text-white-50">Thêm danh mục</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuProducts">
                                <i class="bi bi-box-seam me-2"></i> Sản phẩm
                            </a>
                            <div class="collapse ps-3" id="menuProducts">
                                <a href="/admin/products" class="nav-link text-white-50">Danh sách sản phẩm</a>
                                <a href="/admin/products/create" class="nav-link text-white-50">Thêm sản phẩm</a>
                            </div>
                        </li>



                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuOrders">
                                <i class="bi bi-receipt me-2"></i> Đơn hàng
                            </a>
                            <div class="collapse ps-3" id="menuOrders">
                                <a href="/admin/orders" class="nav-link text-white-50">Danh sách đơn hàng</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuUsers">
                                <i class="bi bi-people me-2"></i> Khách hàng
                            </a>
                            <div class="collapse ps-3" id="menuUsers">
                                <a href="/admin/users" class="nav-link text-white-50">Danh sách khách hàng</a>
                                <a href="/admin/users/create" class="nav-link text-white-50">Thêm khách hàng</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuPosts">
                                <i class="bi bi-journal-text me-2"></i> Bài viết
                            </a>
                            <div class="collapse ps-3" id="menuPosts">
                                <a href="/admin/posts" class="nav-link text-white-50">Danh sách bài viết</a>
                                <a href="/admin/posts/create" class="nav-link text-white-50">Thêm bài viết</a>
                                <a href="/admin/comments" class="nav-link text-white-50">Quản lý bình luận</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuReports">
                                <i class="bi bi-bar-chart-line me-2"></i> Báo cáo
                            </a>
                            <div class="collapse ps-3" id="menuReports">
                                <a href="/admin/reports/sales" class="nav-link text-white-50">Doanh thu</a>
                                <a href="/admin/reports/products" class="nav-link text-white-50">Sản phẩm bán chạy</a>
                                <a href="/admin/reports/customers" class="nav-link text-white-50">Khách hàng nổi bật</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse"
                                href="#menuSettings">
                                <i class="bi bi-gear me-2"></i> Cài đặt
                            </a>
                            <div class="collapse ps-3" id="menuSettings">
                                <a href="/admin/settings/general" class="nav-link text-white-50">Cấu hình website</a>
                                <a href="/admin/settings/admins" class="nav-link text-white-50">Quản lý admin</a>
                                <a href="/admin/settings/payment" class="nav-link text-white-50">Thanh toán & Vận chuyển</a>
                            </div>
                        </li>

                        <li class="nav-item mb-1">
                            <a href="/admin/logs" class="nav-link text-white d-flex align-items-center">
                                <i class="bi bi-clipboard-data me-2"></i> Nhật ký hệ thống
                            </a>
                        </li>


                    </ul>
                </aside>

                <!-- MAIN AREA -->
                <div class="flex-grow-1">
                    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3" style="height: 64px;">
                        <div class="container-fluid">
                            <a class="navbar-brand fw-bold text-dark" href="/admin" style="font-size: 1.25rem;">Admin Panel</a>

                            <div class="ms-auto dropdown">
                                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                    data-bs-toggle="dropdown" style="gap: 10px;">
                                    <img src="<?= APP_URL ?>/public/assets/admin/images/users/1.jpg"
                                        class="rounded-circle shadow-sm" width="40" height="40">
                                    <span class="d-none d-sm-inline fw-semibold text-dark"> Xin chào
                                        <?= $_SESSION['user']['full_name'] ?>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm border-0 rounded-3">
                                    <li><a class="dropdown-item py-2" href="/logout"><i
                                                class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                                </ul>
                            </div>
                        </div>
                    </nav>

                    <!-- CONTENT START -->
                    <?php
    }
}
