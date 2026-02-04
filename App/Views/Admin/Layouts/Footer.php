<?php

namespace App\Views\Admin\Layouts;

use App\Views\BaseView;

class Footer extends BaseView
{
        public static function render($data = null)
        {
                ?>

                <!-- FOOTER -->
                <footer class="footer bg-white border-top py-3 mb-1 mt-4 text-center">
                        <div class="mb-1">
                                © <?= date('Y') ?> Smart Blinds Admin — Quản lý rèm cửa thông minh
                        </div>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="#" class="text-secondary text-decoration-none">
                                        <i class="bi bi-shield-check"></i> Bảo mật
                                </a>
                                <a href="#" class="text-secondary text-decoration-none">
                                        <i class="bi bi-file-earmark-code"></i> Phiên bản hệ thống 1.0.0
                                </a>
                                <a href="#" class="text-secondary text-decoration-none">
                                        <i class="bi bi-life-preserver"></i> Hỗ trợ
                                </a>
                        </div>
                </footer>

                <!-- SCRIPTS -->
                <script src="<?= APP_URL ?>/public/assets/admin/libs/jquery/dist/jquery.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/extra-libs/sparkline/sparkline.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/dist/js/waves.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/dist/js/sidebarmenu.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/dist/js/custom.min.js"></script>

                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/excanvas.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/jquery.flot.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/jquery.flot.pie.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/jquery.flot.time.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/jquery.flot.stack.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot/jquery.flot.crosshair.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/dist/js/pages/chart/chart-page-init.js"></script>

                <script src="<?= APP_URL ?>/public/assets/admin/extra-libs/multicheck/datatable-checkbox-init.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/extra-libs/multicheck/jquery.multicheck.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/extra-libs/DataTables/datatables.min.js"></script>
                <script>
                        $('#zero_config').DataTable();
                </script>

                <script src="<?= APP_URL ?>/public/assets/admin/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/dist/js/pages/mask/mask.init.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/select2/dist/js/select2.full.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/select2/dist/js/select2.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/jquery-asColor/dist/jquery-asColor.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/jquery-asGradient/dist/jquery-asGradient.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/jquery-asColorPicker/dist/jquery-asColorPicker.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/jquery-minicolors/jquery.minicolors.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
                <script src="<?= APP_URL ?>/public/assets/admin/libs/quill/dist/quill.min.js"></script>
                <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
                <script type="text/javascript"
                        src="https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js"></script>
                <script>
                        new FroalaEditor("textarea#description");
                </script>
                <script>
                        document.addEventListener("DOMContentLoaded", function () {

                                Dropzone.autoDiscover = false;

                                const form = document.getElementById("product-create-form");
                                if (!form) return;

                                let uploading = 0;

                                const dropzone = new Dropzone("#product-dropzone", {
                                        url: "/admin/products/upload",
                                        maxFilesize: 5,
                                        acceptedFiles: "image/*",
                                        addRemoveLinks: true,
                                        parallelUploads: 5
                                });

                                dropzone.on("sending", function () {
                                        uploading++;
                                });

                                dropzone.on("success", function (file, response) {
                                        uploading--;

                                        if (response.success) {
                                                file.serverFileName = response.file;

                                                const input = document.createElement("input");
                                                input.type = "hidden";
                                                input.name = "dropzone_files[]";
                                                input.value = response.file;

                                                form.appendChild(input);
                                        }
                                });

                                dropzone.on("removedfile", function (file) {
                                        if (!file.serverFileName) return;

                                        const inputs = form.querySelectorAll("input[name='dropzone_files[]']");
                                        inputs.forEach(i => {
                                                if (i.value === file.serverFileName) i.remove();
                                        });
                                });

                                form.addEventListener("submit", function (e) {
                                        if (uploading > 0) {
                                                e.preventDefault();
                                                alert("Vui lòng đợi upload ảnh hoàn tất!");
                                        }
                                });

                        });
                </script>


                <!-- CONTENT END -->
                </div> <!-- Đóng flex-grow-1 -->
                </div> <!-- Đóng main-wrapper -->

                </body>

                </html>
                <?php
        }
}
