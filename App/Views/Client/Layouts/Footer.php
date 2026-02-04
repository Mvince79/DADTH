<?php

namespace App\Views\Client\Layouts;

use App\Views\BaseView;

class Footer extends BaseView
{
    public static function render($data = null)
    {
        ?>
        <footer class="bg-dark text-light pt-5 pb-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <h6 class="fw-bold mb-3">MẪU MÀU</h6>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Giới thiệu về SmartBlinds</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Những câu chuyện</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Dịch vụ</a>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h6 class="fw-bold mb-3">THÔNG TIN</h6>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Dịch vụ khách hàng</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Vận chuyển</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Bảo hành</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Đo lường & Lắp đặt</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Hướng dẫn cài đặt</a>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h6 class="fw-bold mb-3">DỊCH VỤ</h6>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Tư vấn</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Mẫu miễn phí</a>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h6 class="fw-bold mb-3">BỘ SƯU TẬP</h6>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Rèm cuốn thông minh</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Rèm tổ ong thông minh</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Rèm ngày & đêm</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Thanh ray rèm thông minh</a>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h6 class="fw-bold mb-3">TỔNG QUAN</h6>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Kết nối & Kiểm soát</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Khả năng tương thích</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Vấn đề</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Hướng dẫn nhà thông minh</a>
                        <a href="#" class="text-light d-block mb-1 text-decoration-none">Cảm hứng</a>
                    </div>
                </div>

                <hr class="border-secondary">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="d-flex align-items-center mb-2 mb-md-0">
                        <img src="<?= APP_URL ?>/public/uploads/LUMI.png" alt="Logo" style="height:60px;" class="me-3">
                        <p class="mb-0">&copy; 2025 SmartBlinds | Chính sách bảo mật | Điều khoản & Điều kiện</p>
                    </div>
                    <div>
                        <a href="#" class="text-light me-3 fs-5 hover-opacity"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light me-3 fs-5 hover-opacity"><i class="bi bi-pinterest"></i></a>
                        <a href="#" class="text-light me-3 fs-5 hover-opacity"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="text-light me-3 fs-5 hover-opacity"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light fs-5 hover-opacity"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Back to Top -->
        <button type="button" class="btn btn-light btn-floating btn-lg" id="btn-back-to-top">
            <i class="bi bi-chevron-up"></i>
        </button>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Hàm cập nhật icon giỏ hàng
            const updateCartIcon = () => {
                fetch('/cart/count')
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('cart-count').innerText = data.count ?? 0;
                    })
                    .catch(err => console.error(err));
            };

            // Load lần đầu khi trang load
            updateCartIcon();

            // Lắng nghe event khi Cart thay đổi
            document.addEventListener('cartUpdated', updateCartIcon);


            const backToTopBtn = document.getElementById("btn-back-to-top");
            window.addEventListener("scroll", () => {
                backToTopBtn.style.display = (window.scrollY > 100) ? "block" : "none";
            });
            backToTopBtn.addEventListener("click", () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        </script>
        <style>
            .hover-opacity:hover {
                opacity: 0.7;
                transition: 0.2s;
            }

            .btn-floating {
                position: fixed;
                bottom: 20px;
                right: 20px;
                display: none;
            }
        </style>

        <?php
    }
}
?>