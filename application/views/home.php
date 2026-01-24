    <!--================================
        START HERO AREA
    =================================-->
    <section class="hero-area hero--2 bgimage">
        <div class="bg_image_holder">
            <img src="<?php echo base_url(); ?>assets/images/heroimage.png" alt="Heroimage">
        </div>

        <!-- start hero-content -->
        <div class="hero-content">
            <!-- start .contact_wrapper -->
            <div class="content-wrapper">
                <!-- start .container -->
                <div class="container">
                    <!-- start row -->
                    <div class="row">
                        <!-- start col-md-12 -->
                        <div class="col-md-6">
                            <div class="hero__content__title">
                                <h1>Solusi Kusen, Pintu, dan Produk Alumunium Berkualitas</h1>
                                <p class="tagline" style="color: #ddd;">melayani pembuatan dan pemasangan kusen, almari, serta berbagai produk aluminium lainnya.</p>
                            </div>
                            <!-- start .hero__btn-area-->
                            <div class="hero__btn-area">
                                <a href="<?= base_url('produk') ?>" class="btn btn--round btn--lg">Lihat Semua Produk</a>
                            </div>
                            <!-- end .hero__btn-area-->
                        </div>
                        <!-- end /.col-md-12 -->
                    </div>
                    <!-- end /.row -->
                </div>
                <!-- end /.container -->
            </div>
            <!-- end .contact_wrapper -->
        </div>
        <!-- end hero-content -->

        <div class="search-area">
            <!-- start .container -->
            <div class="container">
                <!-- start .container -->
                <div class="row">
                    <!-- start .col-sm-12 -->
                    <div class="col-sm-12">
                        <!-- start .search_box -->
                        <div class="search_box">
                            <form method="get" action="<?php echo base_url('produk'); ?>">
                                <input type="text" class="text_field" placeholder="Cari Produk" name="cari">
                                <button type="submit" class="search-btn btn--lg">Cari Produk</button>
                            </form>
                        </div>
                        <!-- end ./search_box -->
                    </div>
                    <!-- end /.col-sm-12 -->
                </div>
                <!-- end /.row -->
            </div>
            <!-- end /.container -->
        </div>
    </section>
    <!--================================
        END HERO AREA
    =================================-->

    <!--================================
        START FEATURED PRODUCT AREA
    =================================-->
    <section class="featured-products bgcolor2 section--padding">
        <div class="container">
            <div class="row" data-aos="fade-up">
                <!-- start col-md-12 -->
                <div class="col-md-12">
                    <div class="section-title">
                        <h1>Produk
                            <span class="highlighted">Unggulan</span>
                        </h1>
                        <p>Mahkota Raja Alumunium siap bantu kebutuhan rumah & usaha—mulai dari ukur, produksi, sampai pasang.</p>
                    </div>
                </div>
                <!-- end /.col-md-12 -->
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="featured-product-slider prod-slider2" data-aos="fade-up">
                        <?php foreach($produk_highlight as $key => $value) :
                            $foto_barang_kecil = [];
                            if($value['foto_barang_list'] != null) {
                                $foto_barang_kecil = explode(',', $value['foto_barang_list']);
                            }
                         ?>
                            <div class="featured__single-slider">
                                <div class="featured__preview-img">
                                    <!-- <img src="images/featprod.jpg" alt="Featured products"> -->
                                    <?php if($value['foto_barang'] != "" || $value['foto_barang'] != null) : ?>
                                        <img src="<?= base_url(); ?>assets/foto_barang/<?= $value['foto_barang'] ?>" id="img-barang" alt="<?= $value['nama_jenis_barang'] ?>" style="max-height: 450px; width: 100%;object-fit: cover; object-position: top;">
                                    <?php else : ?>
                                        <img src="<?php echo base_url(); ?>assets/images/noimage.png" alt="Noimage" style="max-height: 450px; width: 100%;object-fit: cover; object-position: center;">
                                    <?php endif ?>
                                </div>

                                <div class="featured__product-description">
                                    <?php if($value['foto_barang_list'] != null) : ?>
                                        <div class="product_foto_container">
                                            <?php foreach($foto_barang_kecil as $key_foto => $value_foto) : ?>
                                            <div class="product_foto_thumb">
                                                <img src="<?= base_url('assets/foto_barang/'.$value_foto); ?>" alt="Foto Barang Kecil" style="object-fit: cover; object-position: bottom;">
                                            </div>
                                            <?php endforeach ?>
                                        </div>
                                    <?php endif ?>

                                    <div class="product-desc desc--featured mt-4">
                                        <a href="<?php echo base_url(); ?>produk/detail/<?php echo $value['id_jenis_barang']; ?>" class="product_title">
                                            <h4><?= $value['nama_jenis_barang'] ?></h4>
                                        </a>
                                    </div>

                                    <div>
                                        <?php if($value['kualitas_list'] != "" || $value['kualitas_list'] != null) : ?>
                                        <p><b>Kualitas :</b> <?= $value['kualitas_list'] ?></p>
                                        <?php else : ?>
                                        <p><b>Kualitas :</b> Tidak ada kualitas</p>
                                        <?php endif ?>
                                    </div>

                                    <div class="product_data">
                                        <!-- end /.tags -->
                                        <div class="product-purchase featured--product-purchase">
                                            <div class="price_love">
                                                <span>Rp. <?php echo number_format($value['harga_minimal'], 0, ',', '.'); ?> - Rp. <?php echo number_format($value['harga_maksimal'], 0, ',', '.'); ?></span>
                                            </div>
                                            <div class="sell">
                                                <p>
                                                    <span class="lnr lnr-cart"></span>
                                                    <span><?= $value['jumlah_terjual'] ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <!-- end /.product-purchase -->
                                    </div>
                                </div>
                                <!-- end /.featured__product-description -->
                            </div>
                            <!--end /.featured__single-slider-->
                        <?php endforeach ?>
                    </div>


                    <span class="lnr lnr-chevron-left prod_slide_prev"></span>
                    <span class="lnr lnr-chevron-right prod_slide_next"></span>
                </div>
            </div>
            <!-- end /.featured__preview-img -->
        </div>
        <!-- end /.featured-product-slider -->
    </section>
    <!--================================
        END FEATURED PRODUCT AREA
    =================================-->

    <!--================================
    START WHY CHOOSE US AREA
    =================================-->
    <section class="why_choose section--padding">
        <!-- start container -->
        <div class="container">
            <!-- start row -->
            <div class="row">
                <!-- start col-md-12 -->
                <div class="col-md-12" data-aos="fade-up">
                    <div class="section-title">
                        <h1>
                            Mengapa Memilih
                            <span class="highlighted">Mahkota Raja Alumunium</span>
                        </h1>
                        <p>Mahkota Raja Alumunium melayani pembuatan dan pemasangan kusen, almari, serta berbagai produk aluminium lainnya. Kami mengutamakan hasil rapi, presisi, dan tahan lama, dengan pelayanan yang jelas dan tepat waktu.</p>
                    </div>
                </div>
                <!-- end /.col-md-12 -->
            </div>
            <!-- end /.row -->

            <!-- start row -->
            <div class="row">
                <!-- start .col-md-4 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <!-- start .feature2 -->
                    <div class="feature2">
                        <span class="feature2__count">01</span>
                        <div class="feature2__content" style="height: 300px;">
                            <span class="lnr lnr-license pcolor"></span>
                            <h3 class="feature2-title">Kualitas bahan & pengerjaan</h3>
                            <p>Kami memilih material aluminium dan aksesoris yang layak serta mengerjakannya dengan standar kerja yang jelas.</p>
                        </div>
                        <!-- end /.feature2__content -->
                    </div>
                    <!-- end /.feature2 -->
                </div>
                <!-- end /.col-md-4 -->

                <!-- start .col-md-4 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <!-- start .feature2 -->
                    <div class="feature2">
                        <span class="feature2__count">02</span>
                        <div class="feature2__content" style="height: 300px;">
                            <span class="lnr lnr-magic-wand scolor"></span>
                            <h3 class="feature2-title">Rapi dan presisi</h3>
                            <p>Kami memastikan setiap potongan dan sambungan dilakukan dengan presisi tinggi, sehingga hasil akhir tampak rapi dan profesional.</p>
                        </div>
                        <!-- end /.feature2__content -->
                    </div>
                    <!-- end /.feature2 -->
                </div>
                <!-- end /.col-md-4 -->

                <!-- start .col-md-4 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <!-- start .feature2 -->
                    <div class="feature2">
                        <span class="feature2__count">03</span>
                        <div class="feature2__content" style="height: 300px;">
                            <span class="lnr lnr-diamond mcolor1"></span>
                            <h3 class="feature2-title">Harga yang sepadan dengan hasil</h3>
                            <p>Kami menawarkan harga yang wajar dan transparan sesuai bahan, ukuran, serta tingkat kerumitan pekerjaan.</p>
                        </div>
                        <!-- end /.feature2__content -->
                    </div>
                    <!-- end /.feature2 -->
                </div>
                <!-- end /.col-md-4 -->
            </div>
            <!-- end /.row -->
        </div>
        <!-- end /.container -->
    </section>
    <!--================================
        END WHY CHOOSE US AREA
    =================================-->

    <!--================================
        START PRODUCTS AREA
    =================================-->
    <section class="products section--padding">
        <!-- start container -->
        <div class="container">
            <!-- start row -->
            <div class="row">
                <!-- start col-md-12 -->
                <div class="col-md-12" data-aos="fade-up">
                    <div class="product-title-area">
                        <div class="product__title">
                            <h2>Daftar Produk</h2>
                        </div>
                    </div>
                </div>
                <!-- end /.col-md-12 -->
            </div>
            <!-- end /.row -->

            <!-- start .row -->
            <div class="row data_produk" data-aos="fade-up">
              <?php foreach ($data_produk as $dp) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product product--card product--card3">
                        <div class="product__thumbnail">
                            <?php if($dp['foto_barang'] != "" || $dp['foto_barang'] != null) : ?>
                                <img src="<?= base_url(); ?>assets/foto_barang/<?= $dp['foto_barang'] ?>" id="img-barang" alt="<?= $dp['nama_jenis_barang'] ?>" style="max-height: 220px; width: 100%;object-fit: cover; object-position: top;">
                            <?php else : ?>
                                <img src="<?php echo base_url(); ?>assets/images/noimage.png" alt="Noimage" style="max-height: 220px; width: 100%;object-fit: cover; object-position: center;">
                            <?php endif ?>
                            <div class="prod_btn">
                                <a href="<?php echo base_url(); ?>produk/detail/<?php echo $dp['id_jenis_barang']; ?>" class="transparent btn--sm btn--round">Detail</a>
                            </div>
                        </div>
                        <div class="product-desc">
                            <a href="<?php echo base_url(); ?>produk/detail/<?php echo $dp['id_jenis_barang']; ?>" class="product_title">
                                <h4><?php echo $dp['nama_jenis_barang']; ?></h4>
                            </a>
                        </div>
                        <div class="product-purchase">
                            <div class="price_love">
                                <span>Rp. <?php echo number_format($dp['harga_minimal']); ?> - Rp. <?php echo number_format($dp['harga_maksimal']); ?></span>
                            </div>
                            <div class="sell">
                                <p>
                                  <span class="lnr lnr-cart"></span>
                                  <span><?php echo number_format($dp['jumlah_terjual']); ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
              <?php } ?>
            </div>

            <!-- start .row -->
            <div class="row">
                <div class="col-md-12">
                    <div class="more-product">
                        <a href="<?= base_url('produk') ?>" class="btn btn--lg btn--round">Semua Produk</a>
                    </div>
                </div>
                <!-- end ./col-md-12 -->
            </div>
            <!-- end /.row -->
        </div>
        <!-- end /.container -->
    </section>
    <!--================================
        END PRODUCTS AREA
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
