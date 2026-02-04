<?php

namespace App\Views\Client\Layouts;

use App\Helpers\AuthHelper;
use App\Views\BaseView;

class Header extends BaseView
{
    public static function render($data = null)
    {

?>


        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>SmartBlinds</title>
            <!-- Bootstrap 5 CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
            <!-- Bootstrap Icons -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
            <!-- Custom CSS -->
            <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/client/css/style.css">
            <style>
                .navbar-brand img {
                    max-height: 69px;
                }

                .dropdown-toggle::after {
                    margin-left: 0.5rem;
                }

                .btn-social {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                }
            </style>
        </head>


        <body>


            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
                <div class="container">
                    <a class="navbar-brand fw-bold" href="/"><img src="<?= APP_URL ?>/public/uploads/LUMI.png" alt="Logo"></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="/product">Sản phẩm</a></li>
                            <li class="nav-item"><a class="nav-link" href="/blog">Bài viết</a></li>
                            <li class="nav-item"><a class="nav-link" href="/contact">Liên hệ</a></li>
                            <li class="nav-item"><a class="nav-link" href="/about">Về chúng tôi</a></li>
                        </ul>

                        <!-- Search -->
                        <form class="d-flex me-3" role="search" action="/search/products" method="GET">
                            <input
                                class="form-control me-2 rounded-pill"
                                type="search"
                                name="q"
                                placeholder="Tìm kiếm sản phẩm, bài viết..."
                                aria-label="Search"
                                style="width: 410px;">
                            <button class="btn btn-outline-dark" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>


                        <!-- Account Dropdown -->
                        <div class="dropdown me-3">
                            <a class="btn btn-outline-dark dropdown-toggle" href="#" role="button" id="accountDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person"></i>
                                    <span class="ms-1 text-truncate" style="max-width: 120px;">Hi
                                        <?= $_SESSION['user']['full_name'] ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                    <li><a class="dropdown-item" href="/info">Trang cá nhân</a></li>
                                    <?php if ($_SESSION['user']['role'] == 1): ?>
                                        <li><a class="dropdown-item" href="/admin">Trang quản trị</a></li>
                                    <?php endif; ?>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-danger" href="/logout">Đăng xuất</a></li>

                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#loginModal">Đăng
                                            nhập</button></li>
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#registerModal">Đăng
                                            ký</button></li>
                            </ul>
                        </div>

                        <!-- Cart -->
                        <a href="/cart" class="btn btn-outline-dark position-relative" aria-label="Giỏ hàng">
                            <i class="bi bi-cart3"></i>
                            <span id="cart-count"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>

                        </a>
                    </div>
                </div>
            </nav>

            <!-- 🔸 Modal Đăng nhập -->
            <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content p-3 rounded-4 shadow">

                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">Đăng nhập</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form action="/login" method="POST">
                                <input type="hidden" name="method" value="POST">

                                <!-- Tên đăng nhập -->
                                <div class="mb-3">
                                    <label class="form-label">Tên đăng nhập*</label>
                                    <input type="text" class="form-control rounded-3" name="full_name" required>
                                </div>

                                <!-- Mật khẩu -->
                                <div class="mb-2">
                                    <label class="form-label">Mật khẩu*</label>
                                    <input type="password" class="form-control rounded-3" name="password_hash" required>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" checked>
                                        <label class="form-check-label">Ghi nhớ đăng nhập</label>
                                    </div>

                                    <a href="/forgot-password" class="btn btn-link p-0 small">
                                        Quên mật khẩu?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-dark w-100 rounded-3 py-2">
                                    Đăng nhập
                                </button>
                            </form>
                            <!-- Divider -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-grow-1 border-bottom"></div>
                                <span class="px-2 text-muted small">OR</span>
                                <div class="flex-grow-1 border-bottom"></div>
                            </div>

                            <!-- Social login buttons -->
                            <button class="btn btn-outline-secondary w-100 mb-2 rounded-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/768px-Google_%22G%22_logo.svg.png"
                                    width="18" class="me-2">
                                Tiếp tục với Google
                            </button>

                            <button class="btn btn-outline-secondary w-100 mb-2 rounded-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b8/2021_Facebook_icon.svg/2048px-2021_Facebook_icon.svg.png"
                                    width="18" class="me-2">
                                Tiếp tục với Facebook
                            </button>
                        </div>

                    </div>
                </div>
            </div>


            <!-- 🔹 Modal Đăng ký -->
            <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content p-3 rounded-4 shadow">

                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">Đăng ký</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form action="/register/action" method="POST">
                                <input type="hidden" name="method" value="POST">

                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" for="full_name">Tên đăng nhập</label>
                                    <input type="text" class="form-control rounded-3" placeholder="Nhập tên đăng nhập"
                                        name="full_name" id="full_name" required />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control rounded-3" placeholder="Nhập email" name="email"
                                        id="email" required />
                                </div>
                                <!-- Password -->
                                <div class="mb-2">
                                    <label class="form-label" for="password_hash">Mật khẩu</label>
                                    <input type="password" class="form-control rounded-3" name="password_hash"
                                        id="password_hash" placeholder="Nhập mật khẩu" required />
                                </div>


                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <button type="button" class="btn btn-link p-0 small" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">Bạn đã có tài khoản?</button>
                                </div>

                                <button type="submit" class="btn btn-dark w-100 rounded-3 py-2">Đăng ký</button>
                            </form>
                            <!-- Divider -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-grow-1 border-bottom"></div>
                                <span class="px-2 text-muted small">OR</span>
                                <div class="flex-grow-1 border-bottom"></div>
                            </div>

                            <!-- Social login buttons -->
                            <button class="btn btn-outline-secondary w-100 mb-2 rounded-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/768px-Google_%22G%22_logo.svg.png"
                                    width="18" class="me-2">
                                Tiếp tục với Google
                            </button>

                            <button class="btn btn-outline-secondary w-100 mb-2 rounded-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b8/2021_Facebook_icon.svg/2048px-2021_Facebook_icon.svg.png"
                                    width="18" class="me-2">
                                Tiếp tục với Facebook
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- 🔹 Modal Quên mật khẩu -->
            <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content p-3 rounded-4 shadow">

                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">Quên mật khẩu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <p class="text-muted small mb-3">
                                Nhập email đã đăng ký và chúng tôi sẽ gửi mã xác nhận đặt lại mật khẩu.
                            </p>

                            <form id="forgotPasswordForm">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control rounded-3" id="forgotEmail"
                                        placeholder="example@gmail.com" required />
                                </div>

                                <button type="submit" class="btn btn-dark w-100 rounded-3 py-2">
                                    Gửi
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <button class="btn btn-link p-0 small" id="backToLoginFromForgot" data-bs-toggle="modal"
                                    data-bs-target="#loginModal">
                                    Quay lại đăng nhập
                                </button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

    <?php

    }
}

    ?>