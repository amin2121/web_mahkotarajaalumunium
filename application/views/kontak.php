<!--================================
        START BREADCRUMB AREA
    =================================-->
    <section class="breadcrumb-area breadcrumb--center breadcrumb--smsbtl">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page_title">
                        <h3>Kontak Kami</h3>
                    </div>
                </div>
                <!-- end /.col-md-12 -->
            </div>
            <!-- end /.row -->
        </div>
        <!-- end /.container -->
    </section>
    <!--================================
        END BREADCRUMB AREA
    =================================-->

    <!--================================
        START AFFILIATE AREA
    =================================-->
    <section class="contact-area section--padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <!-- start col-md-12 -->
                        <div class="col-md-12" data-aos="fade-up">
                            <div class="section-title">
                                <h1>Silahkan Hubungi Kami
                                </h1>
                                <p>Berikut untuk kontak kami yang bisa anda hubungi untuk order dan konsultasi</p>
                            </div>
                        </div>
                        <!-- end /.col-md-12 -->
                    </div>
                    <!-- end /.row -->

                    <div class="row">
                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="contact_tile">
                                <span class="tiles__icon lnr lnr-map-marker"></span>
                                <h4 class="tiles__title">Alamat</h4>
                                <div class="tiles__content">
                                    <p>RT / RW : 015 / 005, Losan, Uranggantung, Kec. Sukodono, Kabupaten Lumajang, Jawa Timur 67352</p>
                                </div>
                            </div>
                        </div>
                        <!-- end /.col-lg-4 col-md-6 -->

                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="contact_tile">
                                <span class="tiles__icon lnr lnr-phone"></span>
                                <h4 class="tiles__title">Nomor Whatsapp</h4>
                                <div class="tiles__content">
                                    <p><i class="fa fa-phone mr-2"></i> <a href="https://api.whatsapp.com/send?phone=<?= $nomor_telepon ?>&text=Halo Saya Mau Order" target="_blank"><?= $nomor_telepon ?></a></p>
                                </div>
                            </div>
                            <!-- end /.contact_tile -->
                        </div>
                        <!-- end /.col-lg-4 col-md-6 -->

                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="contact_tile">
                                <span class="tiles__icon lnr lnr-inbox"></span>
                                <h4 class="tiles__title">Sosial Media</h4>
                                <div class="tiles__content">
                                    <div class="modules__content text-center">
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
                                    </div>
                                </div>
                            </div>
                            <!-- end /.contact_tile -->
                        </div>
                        <!-- end /.col-lg-4 col-md-6 -->
                    </div>
                    <!-- end /.row -->
                </div>
                <!-- end /.col-md-12 -->
            </div>
            <!-- end /.row -->
        </div>
        <!-- end /.container -->
    </section>
    <!--================================
        END BREADCRUMB AREA
    =================================-->

    <!--================================
            START
    =================================-->
    <div style="width:100%; aspect-ratio: 16 / 9; margin-bottom: -7px;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.7633307040464!2d113.2694746!3d-8.1255616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd65d5ea6709031%3A0x80b64df3998189de!2sMahkota%20Raja%20Aluminium!5e0!3m2!1sid!2sid!4v1767344214674!5m2!1sid!2sid"
            style="border:0; width:100%; height:100%;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

    <!-- end /.map -->
    <!--================================
            END FAQ AREA
    =================================-->

<!--================================
    START CALL TO ACTION AREA
=================================-->
<section class="call-to-action bgimage" data-aos="fade-up">
    <div class="bg_image_holder">
        <img src="<?= base_url() ?>assets/images/heroimage.png" alt="Heroimage">
    </div>
    <div class="container content_above">
        <div class="row">
            <div class="col-md-12">
                <div class="call-to-wrap">
                    <h1 class="text--white">Mau kusen/almari aluminium yang rapi, presisi, dan awet?</h1>
                    <h4 class="text--white">Mahkota Raja Alumunium siap bantu kebutuhan rumah & usaha—mulai dari ukur, produksi, sampai pasang.</h4>
                    <a href="https://api.whatsapp.com/send?phone=<?= $nomor_telepon ?>&text=Halo Saya Mau Order" target="_blank"class="btn btn--lg btn--round btn--white callto-action-btn">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--================================
    END CALL TO ACTION AREA
=================================-->