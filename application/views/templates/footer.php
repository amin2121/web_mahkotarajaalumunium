
    <!--================================
        START FOOTER AREA
    =================================-->
    <footer class="footer-area">
        <div class="footer-big section--padding">
            <!-- start .container -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="info-footer">
                            <div class="info__logo">
                                <img src="<?= base_url(); ?>assets/images/logo_utama.png" alt="logo image" style="width: 50%;" class="img-fluid">
                            </div>
                            <p class="info--text text-justify">Mahkota Raja Alumunium adalah usaha yang bergerak di bidang pembuatan dan pemasangan produk aluminium untuk kebutuhan rumah, toko, maupun bangunan usaha.</p>
                        </div>
                        <!-- end /.info-footer -->
                    </div>
                    <!-- end /.col-md-3 -->

                    <div class="col-lg-5 col-md-6">
                        <div class="footer-menu">
                            <h4 class="footer-widget-title text--white">Menu</h4>
                            <ul>
                                <li>
                                    <a href="<?= base_url('home') ?>">Home</a>
                                </li>
                                <li>
                                    <a href="<?= base_url('produk') ?>">Katalog Produk</a>
                                </li>
                                <li>
                                    <a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a>
                                </li>
                                <li>
                                    <a href="<?= base_url('kontak') ?>">Kontak</a>
                                </li>
                            </ul>
                        </div>
                        <!-- end /.footer-menu -->
                    </div>
                    <!-- end /.col-md-5 -->

                    <div class="col-lg-4 col-md-12">
                        <div class="newsletter">
                            <h4 class="footer-widget-title text--white">Sosial Media</h4>
                            <!-- start .social -->
                            <div class="social social--color--filled">
                                <ul>
                                    <li>
                                        <a href="<?= $sosial_media['link_facebook'] ?>" target="_blank">
                                            <span class="fa fa-facebook"></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $sosial_media['link_instagram'] ?>" target="_blank">
                                            <span class="fa fa-instagram"></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $sosial_media['link_tiktok'] ?>" target="_blank">
                                            <span class="tiktok">
                                                <img src="<?= base_url('assets/images/tiktok-24.png') ?>" alt="tiktok" class="tiktok">
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <ul class="info-contact">
                                    <li>
                                        <span class="lnr lnr-phone info-icon"></span>
                                        <span class="info">Nomor Whatsapp: <?= $nomor_telepon ?></span>
                                    </li>
                                    <li>
                                        <span class="lnr lnr-map-marker info-icon"></span>
                                        <span class="info">RT / RW : 015 / 005, Losan, Uranggantung, Kec. Sukodono, Kabupaten Lumajang, Jawa Timur 67352</span>
                                    </li>
                                </ul>
                            </div>
                            <!-- end /.social -->
                        </div>
                        <!-- end /.newsletter -->
                    </div>
                    <!-- end /.col-md-4 -->
                </div>
                <!-- end /.row -->
            </div>
            <!-- end /.container -->
        </div>
        <!-- end /.footer-big -->

        <div class="mini-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="copyright-text">
                            <p>Copyright &copy; 2025
                                <a href="#">Mahkota Raja Alumunium</a>. - Dibuat oleh
                                <a href="https://ptpsig.com/">PT PYRAMIDSOFT INDONESIA GROUP</a>
                            </p>
                        </div>

                        <div class="go_top">
                            <span class="lnr lnr-chevron-up"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--================================
        END FOOTER AREA
    =================================-->
    <!-- inject:js -->
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery/uikit.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/chart.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/grid.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery-ui.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery.barrating.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery.countdown.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery.counterup.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/jquery.easing1.3.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/owl.carousel.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/slick.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/tether.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/trumbowyg.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/waypoints.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/img-previewer/dist/img-previewer.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/vendor/aos/dist/aos.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/dashboard.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/main.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/js-form.js"></script>
    <script>
        AOS.init();
    </script>
    <!-- endinject -->
</body>

</html>
