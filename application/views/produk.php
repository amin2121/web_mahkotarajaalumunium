<form method="get" id="filter-form" action="<?php echo base_url('produk'); ?>">
<!--================================
    START SEARCH AREA
=================================-->
<section class="search-wrapper">
    <div class="search-area2 bgimage">
        <div class="bg_image_holder">
            <img src="<?php echo base_url(); ?>assets/images/heroimage.png" alt="Heroimage">
        </div>
        <div class="container content_above">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="search">
                        <div class="search__field">
                            <div class="field-wrapper">
                                <input class="relative-field rounded" name="cari" type="text" value="<?php echo $this->input->get('cari'); ?>" placeholder="Cari Produk">
                                <button class="btn btn--round" type="submit">Cari</button>
                            </div>
                        </div>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="#">Beranda</a>
                                </li>
                                <li class="active">
                                    <a href="#">Semua Produk</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end /.row -->
        </div>
        <!-- end /.container -->
    </div>
    <!-- end /.search-area2 -->
</section>
<!--================================
    END SEARCH AREA
=================================-->

<!--================================
    START FILTER AREA
=================================-->
<div class="filter-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="filter-bar">
                    <div class="filter__option filter--select">
                        <div class="select-wrap">
                            <select name="kategori" id="kategori">
                                <option value="">Kategori Semua</option>
                                <?php foreach ($data_jenis_barang as $djb): ?>
                                  <option value="<?php echo $djb['id']; ?>" <?= $kategori == $djb['id'] ? 'selected' : '' ?>><?php echo $djb['nama_jenis_barang']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="lnr lnr-chevron-down"></span>
                        </div>
                    </div>
                    <!-- end /.filter__option -->

                    <div class="filter__option filter--select">
                        <div class="select-wrap">
                            <select name="sort" id="sort">
                                <option value="low" <?= $sort == 'low' ? 'selected' : '' ?>>Harga : Terendah ke Tertinggi</option>
                                <option value="high" <?= $sort == 'high' ? 'selected' : '' ?>>Harga : Tertinggi ke Terendah</option>
                            </select>
                            <span class="lnr lnr-chevron-down"></span>
                        </div>
                    </div>
                    <!-- end /.filter__option -->

                    <div class="filter__option filter--select">
                        <div class="select-wrap">
                            <select name="limit" id="limit">
                              <?php foreach ([6,12,24] as $l): ?>
                                  <option value="<?php echo $l ?>" <?= $limit == $l ? 'selected' : '' ?>>Tampil <?php echo $l ?> Data</option>
                              <?php endforeach; ?>
                            </select>
                            <span class="lnr lnr-chevron-down"></span>
                        </div>
                    </div>
                    <!-- end /.filter__option -->
                </div>
                <!-- end /.filter-bar -->
            </div>
            <!-- end /.col-md-12 -->
        </div>
        <!-- end filter-bar -->
    </div>
</div>
<!-- end /.filter-area -->
<!--================================
    END FILTER AREA
=================================-->
</form>


<!--================================
    START PRODUCTS AREA
=================================-->
<section class="products">
    <!-- start container -->
    <div class="container">

        <!-- start .row -->
        <div class="row">
          <?php foreach ($data_produk as $dp) { ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="product product--card product--card3">
                    <div class="product__thumbnail">
                        <?php if($dp['foto_barang'] != "" || $dp['foto_barang'] != null) : ?>
                            <img src="<?= base_url(); ?>assets/foto_barang/<?= $dp['foto_barang'] ?>" id="img-barang" alt="<?= $dp['nama_jenis_barang'] ?>" style="min-height: 220px; max-height: 220px; width: 100%;object-fit: cover; object-position: top;">
                        <?php else : ?>
                            <img src="<?php echo base_url(); ?>assets/images/noimage.png" alt="Noimage" style="min-height: 220px; max-height: 220px; width: 100%;object-fit: cover; object-position: center;">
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
        <!-- end /.row -->

        <?php
          $query = $_GET;
          unset($query['page']);

          $query_string = !empty($query) ? '&' . http_build_query($query) : '';

          $total_pages  = ceil($pagination['total_rows'] / $pagination['per_page']);
          $current_page = floor($pagination['offset'] / $pagination['per_page']) + 1;
          $base_url     = base_url('produk');
          $per_page     = $pagination['per_page'];
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="pagination-area">
                    <nav class="navigation pagination" role="navigation">
                        <div class="nav-links">
                          <!-- PREV -->
                           <?php if ($current_page > 1): ?>
                             <a class="prev page-numbers"
                                href="<?= $base_url.'?page='.($current_page-1).$query_string ?>">
                               <span class="lnr lnr-arrow-left"></span>
                             </a>
                           <?php endif; ?>

                           <!-- PAGE NUMBERS -->
                           <?php
                           $start = max(1, $current_page - 2);
                           $end   = min($total_pages, $current_page + 2);

                           if ($start > 1):
                               echo '<a class="page-numbers" href="'.$base_url.'?page=1'.$query_string.'">1</a>';
                               if ($start > 2) echo '<span class="page-numbers dots">…</span>';
                           endif;

                           for ($i = $start; $i <= $end; $i++):
                               $class = ($i == $current_page)
                                   ? 'page-numbers current'
                                   : 'page-numbers';
                           ?>
                               <a class="<?= $class ?>"
                                  href="<?= $base_url.'?page='.$i.$query_string ?>">
                                   <?= $i ?>
                               </a>
                           <?php endfor;

                           if ($end < $total_pages):
                               if ($end < $total_pages-1) echo '<span class="page-numbers dots">…</span>';
                               echo '<a class="page-numbers" href="'.$base_url.'?page='.$total_pages.$query_string.'">'.$total_pages.'</a>';
                           endif;
                           ?>

                           <!-- NEXT -->
                           <?php if ($current_page < $total_pages): ?>
                             <a class="next page-numbers"
                                href="<?= $base_url.'?page='.($current_page+1).$query_string ?>">
                               <span class="lnr lnr-arrow-right"></span>
                             </a>
                           <?php endif; ?>
                        </div>
                    </nav>
                </div>
            </div>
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

<script>
    $(document).ready(function() {
        $('#kategori, #sort, #limit').change(function() {
            window.location.href = '<?= base_url('produk?') ?>' + $(`#filter-form`).serialize();
        });
    });
</script>