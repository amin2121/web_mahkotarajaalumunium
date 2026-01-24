<!--============================================
    START SINGLE PRODUCT DESCRIPTION AREA
==============================================-->
<section class="single-product-desc single-product-desc2">
    <div class="container">
        <div class="row">

          <div class="col-lg-8">
             <div class="item-preview">
                 <div class="item__preview-slider">
                        <div class="prev-slide">
                            <div class="container-prev-slide">
                                <?php if($data_produk['foto_barang'] != null) : ?>
                                    <img src="<?php echo base_url('assets/foto_barang/' . $data_produk['foto_barang']); ?>" alt="Gambar Default">
                                <?php else : ?>
                                    <img src="images/itprv.jpg" alt="Gambar Default">
                                <?php endif ?>
                            </div>
                        </div>
                 </div>
                 <!-- end /.item-preview-slider -->
                 <div class="item__preview-thumb">
                     <div class="prev-thumb">
                         <div class="thumb-slider">
                             <div class="item-thumb">
                                <?php if($data_produk['foto_barang'] != null) : ?>
                                    <img src="<?php echo base_url('assets/foto_barang/' . $data_produk['foto_barang']); ?>" alt="Gambar Default">
                                <?php else : ?>
                                    <img src="images/thumb1.jpg" alt="Gambar Default">
                                <?php endif ?>
                             </div>                             
                         </div>
                         <div class="prev-nav thumb-nav">
                             <span class="lnr nav-left lnr-arrow-left"></span>
                             <span class="lnr nav-right lnr-arrow-right"></span>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="item-preview item-preview2">
                 <div class="tab tab2">
                     <div class="item-navigation">
                         <ul class="nav nav-tabs ">
                             <li>
                                 <a href="#product-details" class="active" aria-controls="product-details" role="tab" data-toggle="tab">Deskripsi Produk</a>
                             </li>
                         </ul>
                     </div>
                     <div class="tab-content">
                         <div class="tab-pane product-tab fade show active" id="product-details">
                             <h1 style="padding-bottom: 20px;"><?php echo $data_produk['nama_jenis_barang']; ?></h1>
                             <p id="text_deskripsi_produk">Pilih Varian Terlebih Dahulu.</p>
                         </div>
                     </div>
                 </div>
             </div>
           </div>

           <div class="col-lg-4">
                <aside class="sidebar sidebar--single-product">
                    <div class="sidebar-card card--metadata">
                        <div class="alert alert-warning mb-1 border-warning" role="alert">
                            <strong style="text-transform: capitalize;">pilih varian terlebih dahulu</strong>
                        </div>
                        <ul class="data">
                            <li style="padding: 12px 0px 12px;">
                                <p class="mb-2">
                                    <span class="lnr lnr-diamond pcolor"></span>Kualitas Barang
                                </p>
                                <select name="pilih_kualitas" class="form-control" id="pilih_kualitas" onchange="pilih_kualitas();">
                                <option value="0">-- Pilih --</option>
                                <?php foreach ($data_kualitas as $dk): ?>
                                    <option value="<?php echo $dk['id']; ?>"><?php echo $dk['kualitas_barang']; ?></option>
                                <?php endforeach; ?>
                                </select>
                            </li>
                            <li style="padding: 12px 0px 12px;">
                                <p class="mb-2">
                                    <span class="lnr lnr-frame-expand scolor"></span>Ukuran
                                </p>
                                <select name="pilih_ukuran" class="form-control" id="pilih_ukuran" onchange="cek_barang();"></select>
                            </li>
                            <li style="padding: 12px 0px 12px;">
                                <p>
                                    <span class="lnr lnr-inbox scolor"></span>Stok
                                </p>
                                <span id="text_stok">0</span>
                            </li>
                        </ul>
                 </div>
                 <div class="sidebar-card card-pricing">
                     <div class="price">
                         <h1 class="text-bold">
                             <span id="text_harga_jual">Rp. 0</span>
                         </h1>
                     </div>
                     <div class="purchase-button">
                         <button onclick="add_to_cart()" class="btn btn--round btn--bordered btn-lg" id="btn_tambah_ke_keranjang" disabled> <span class="lnr lnr-cart"></span> Tambah ke Keranjang</button>
                         <button onclick="show_pengiriman_wa()" class="btn btn--lg btn--round btn-success" id="btn_order_wa" disabled><span class="fa fa-whatsapp mr-2"></span> Order Via Whatsapp</button>
                     </div>
                 </div>
             </aside>
           </div>

        </div>
        <!-- end /.row -->
    </div>
    <!-- end /.container -->
</section>
<!--===========================================
    END SINGLE PRODUCT DESCRIPTION AREA
===============================================-->

<div class="modal fade rating_modal item_remove_modal" id="modal-keranjang" tabindex="-1" role="dialog" aria-labelledby="modal-keranjang">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" id="form-keranjang">
                <div class="modal-header">
                    <h3 class="modal-title">Apakah Anda Yakin?</h3>
                    <p class="ml-0">Menambahkan Barang ini ke Keranjang?</p>
                    <input type="hidden" id="id_barang" name="id_barang">
                    <input type="hidden" id="harga_jual" name="harga_jual">
                    <input type="hidden" id="nama_barang" name="nama_barang">
                    <input type="hidden" id="kualitas_barang" name="kualitas_barang">
                    <input type="hidden" id="ukuran" name="ukuran">
                    <input type="hidden" id="nama_jenis_barang" name="nama_jenis_barang">
                    <input type="hidden" id="foto_barang" name="foto_barang">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <button class="btn btn--icon btn-sm btn--round btn-primary mr-2" id="btn-tambah-ke-keranjang" type="submit">Tambahkan ke Keranjang</button>
                    <button class="btn btn--icon btn-sm btn--round btn-light" data-dismiss="modal">Keluar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade rating_modal item_remove_modal" id="modal-pengiriman-wa" tabindex="-1" role="dialog" aria-labelledby="modal-pengiriman-wa">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" id="form-kirim-pesan-wa">
                <div class="modal-header">
                    <h3 class="modal-title">Input Berapa QTY yang di Order</h3>
                    <input type="hidden" id="nama_barang_wa" name="nama_barang_wa">
                    <input type="hidden" id="harga_jual_wa" name="harga_jual_wa">
                    <input type="hidden" id="kualitas_barang_wa" name="kualitas_barang_wa">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="text" onkeyup="FormatCurrency(this)" class="form-control" id="qty_wa" name="qty_wa" placeholder="Masukkan QTY" required value="1">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="price">
                            <h5 class="text-bold">
                                <span class="text-price-modal" id="harga_jual_wa_text"></span`X Rp.${`} >
                            </h5>
                        </div>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <button class="btn btn--icon btn-sm btn--round btn-primary mr-2" id="btn-kirim-pesan" type="submit">Kirim Pesan</button>
                    <button class="btn btn--icon btn-sm btn--round btn-light" data-dismiss="modal">Keluar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let timer = 0
    let a = 0
    $(document).ready(function() {
        // preview image
    //     a = new ImgPreviewer('#app', {
		// 		scrollbar: true,
		// 		ratio: 0.7,
		// 		imageZoom: {
		// 			step: 1
		// 		},
		// 		style: {
		// 			modalOpacity: 0.8
		// 		},
		// 		bubblingLevel: 1,
		// 		i18n: {
		// 			RESET: 'reset',
		// 			ROTATE_LEFT: 'rotate left',
		// 			ROTATE_RIGHT: 'rotate right',
		// 			CLOSE: 'close',
		// 			NEXT: 'next',
		// 			PREV: 'prev'
		// 		},
		// 		onHide() {
		// 			clearInterval(timer)
    //                 $(`#img-barang`).css('max-height', '400px');
		// 		}
		// })
    //
    //     document.getElementById('play').onclick = play
        // initSlick()
        $(`#pilih_kualitas, #pilih_ukuran`).on('change', function() {
            let pilih_kualitas = $(`#pilih_kualitas`).val()
            let pilih_ukuran = $(`#pilih_ukuran`).val()

            if(pilih_kualitas !== '' && pilih_kualitas !== null && pilih_ukuran !== '' && pilih_ukuran !== null) {
                $(`#btn_tambah_ke_keranjang, #btn_order_wa`).prop('disabled', false);
            } else {
                $(`#btn_tambah_ke_keranjang, #btn_order_wa`).prop('disabled', true);
            }
        })

        $(`#form-keranjang`).on('submit', function(e) {
            e.preventDefault();
            $(`#btn-tambah-ke-keranjang`).prop('disabled', true);

            let id_barang = $(`#id_barang`).val();
            let nama_barang = $(`#nama_barang`).val();
            let harga_jual = $(`#harga_jual`).val();
            let kualitas_barang = $(`#kualitas_barang`).val();
            let ukuran = $(`#ukuran`).val();
            let nama_jenis_barang = $(`#nama_jenis_barang`).val();
            let foto_barang = $(`#foto_barang`).val();

            let localStorageCart = localStorage.getItem('cart');
            let cart = localStorageCart ? JSON.parse(localStorageCart) : [];
            let data_cart = {
                id_barang: id_barang,
                nama_barang: nama_barang,
                harga_jual: harga_jual,
                kualitas_barang: kualitas_barang,
                ukuran: ukuran,
                nama_jenis_barang: nama_jenis_barang,
                foto_barang: foto_barang,
                qty: 1
            }

            if(cart.length > 0) {
                let foundIndex = cart.findIndex(item => item.id_barang === id_barang);
                if(foundIndex !== -1) {
                    cart[foundIndex].qty += 1;
                } else {
                    cart.push(data_cart);
                }
            } else {
                cart.push(data_cart);
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            setTimeout(() => {
                $(`#modal-keranjang`).modal('hide');
                $(`#btn-tambah-ke-keranjang`).prop('disabled', false);
                cek_cart()
            }, 1200);
        })

        $(`#form-kirim-pesan-wa`).on('submit', function(e) {
            e.preventDefault();
            $(`#btn-kirim-pesan`).prop('disabled', true);

            setTimeout(() => {
                kirim_manual()
                $(`#modal-pengiriman-wa`).modal('hide');
                $(`#btn-kirim-pesan`).prop('disabled', false);
            }, 800);
        })
    })

    function show_pengiriman_wa() {
        // let val_qty = $(`#qty_wa`).val()
        // $(`#qty_wa`).val(val_qty).trigger('input').focus();
        // setTimeout(() => {
        //     $(`#modal-pengiriman-wa`).modal('show');
        // }, 800);

        $('#modal-pengiriman-wa').modal('show');

        $('#modal-pengiriman-wa').one('shown.bs.modal', function () {
            const $qty = $('#qty_wa');
            const val_qty = $qty.val();

            $qty.val(val_qty).focus();

            const el = $qty[0];
            const len = el.value.length;
            if (el.setSelectionRange) el.setSelectionRange(len, len); // taruh caret di akhir
        });
    }

    function play() {
        $(`#img-barang`).css('max-height', '100%');

        timer && clearInterval(timer)
        let index = 0
        a.show(index)
        timer = setInterval(() => {
            if (index < a.getTotalIndex()) {
                index++
            } else {
                index = 0
            }
            a.show(index)
        }, 2000)
    }

    function kirim_manual() {
        let no_telepon = '<?php echo $nomor_telepon ?>';
        let qty_wa = $(`#qty_wa`).val()
        let harga_jual_wa = $(`#harga_jual_wa`).val()
        let nama_barang_wa = $(`#nama_barang_wa`).val()
        let kualitas_barang_wa = $(`#kualitas_barang_wa`).val()

        let total_harga_barang = parseInt(harga_jual_wa) * parseInt(qty_wa)
        let barang = `1. ${nama_barang_wa} (${qty_wa} pcs GRADE ${kualitas_barang_wa}) - Rp. ${formatIDR(total_harga_barang)} \n`;

        let template_message = "*Halo, saya ingin order :*\n"+
        `${barang}`+
        `Total Harga: Rp. ${formatIDR(total_harga_barang)}\n\n`+
        "Nama : \n"+
        "Alamat : \n"

        template_message = encodeURIComponent(template_message)
        window.open(`https://api.whatsapp.com/send?phone=${no_telepon.replace('+', '')}&text=${template_message}`, "_blank");
    }

    function add_to_cart() {
        $(`#modal-keranjang`).modal('show');
    }

    function pilih_kualitas(){
      let id_jenis_barang = '<?php echo $id_jenis_barang ?>';
      let pilih_kualitas = $('#pilih_kualitas').val();

  		$.ajax({
        url: '<?= base_url('produk/data_ukuran_result'); ?>',
  			data: { id_jenis_barang, pilih_kualitas },
  			type: 'POST',
  			dataType: 'JSON',
  			success: function (data) {
  				let option = '<option value="">-- Pilih --</option>';
  				data.forEach(function (item) {
  					option += `
  						<option value="${item.ukuran}">${item.ukuran}</option>
  					`;
  				});

                $('#pilih_ukuran').html(option);
  			}
  		});

      cek_barang()
    }

    function cek_barang(){
      let pilih_kualitas = $('#pilih_kualitas').val();
      let pilih_ukuran = $('#pilih_ukuran').val();
      let id_jenis_barang = '<?php echo $id_jenis_barang ?>';

      $.ajax({
  			url: '<?= base_url('produk/cek_barang'); ?>',
  			type: 'POST',
            data: {pilih_kualitas, pilih_ukuran, jenis_barang : id_jenis_barang},
  			dataType: 'JSON',
  			success: function (data) {
                if (data) {
                    let text = `Nama Barang : ${data.nama_barang}<br>
                                Kode Barang : ${data.kode_barang}<br>
                                Deskripsi Produk : ${data.deskripsi_barang}`
                    $('#text_deskripsi_produk').html(`${text}`);
                    
                    $('#text_harga_jual').html(`Rp. ${NumberToMoney(data.harga_jual)}`);
                    $('#text_stok').html(NumberToMoney(data.stok));

                    $('#id_barang').val(data.id);
                    $('#harga_jual').val(data.harga_jual);
                    $('#nama_barang').val(data.nama_barang);
                    $('#kualitas_barang').val(data.kualitas_barang);
                    $('#ukuran').val(data.ukuran);
                    $('#nama_jenis_barang').val(data.nama_jenis_barang);
                    $('#foto_barang').val(data.foto_barang);

                    $('#nama_barang_wa').val(data.nama_barang);
                    $('#harga_jual_wa').val(data.harga_jual);
                    $('#kualitas_barang_wa').val(data.kualitas_barang);
                    $('#harga_jual_wa_text').html(`X Rp. ${NumberToMoney(data.harga_jual)}`);
                    
                    let img_besar = ''
                    let img_kecil = ''
                    if(data.barang_foto != null && data.barang_foto != '') {
                        let barang_foto_arr = data.barang_foto.split(',')
                        if(data.foto_barang != null) {
                            img_besar = `
                                <div class="prev-slide prev-slide-dinamic">
                                    <div class="container-prev-slide">
                                        <img src="<?php echo base_url('assets/foto_barang/'); ?>${data.foto_barang}" alt="Foto Barang">
                                    </div>
                                </div>
                            `

                            img_kecil = `
                                <div class="item-thumb item-thumb-dinamic">
                                    <img src="<?php echo base_url('assets/foto_barang/'); ?>${data.foto_barang}" class="foto-barang-kecil" alt="Foto Barang Kecil">
                                </div>
                            `
                        }

                        barang_foto_arr.forEach((val) => {
                            let img_val = val.trim()
                            img_besar += `
                                <div class="prev-slide prev-slide-dinamic">
                                    <div class="container-prev-slide">
                                        <img src="<?php echo base_url('assets/foto_barang/'); ?>${img_val}" alt="Foto Barang">
                                    </div>
                                </div>
                            `

                            img_kecil += `
                                <div class="item-thumb item-thumb-dinamic">
                                    <img src="<?php echo base_url('assets/foto_barang/'); ?>${img_val}" class="foto-barang-kecil" alt="Foto Barang Kecil">
                                </div>
                            `
                            
                        })
                        
                        console.log(img_besar)
                        $(`.item-preview .item__preview-slider`).html(img_besar)
                        $(`.item__preview-thumb .prev-thumb .thumb-slider`).html(img_kecil)
                        
                        initSlick()
                    } else {
                        if(data.foto_barang != null) {
                            img_besar = `
                                <div class="prev-slide prev-slide-dinamic">
                                    <div class="container-prev-slide">
                                        <img src="<?php echo base_url('assets/foto_barang/'); ?>${data.foto_barang}" alt="Foto Barang">
                                    </div>
                                </div>
                            `

                            img_kecil = `
                                <div class="item-thumb item-thumb-dinamic">
                                    <img src="<?php echo base_url('assets/foto_barang/'); ?>${data.foto_barang}" class="foto-barang-kecil" alt="Foto Barang Kecil">
                                </div>
                            `

                            $(`.item-preview .item__preview-slider`).html(img_besar)
                            $(`.item__preview-thumb .prev-thumb .thumb-slider`).html(img_kecil)

                            initSlick()
                        }
                    }
                }
  			}
  		});
    }

    slickCustomTrigger($('.thumb-slider'), $('.thumb-nav .nav-left'), $('.thumb-nav .nav-right'))

    function slickCustomTrigger(slider, prev, next) {
        // prev.on('click', function () {
        //     slider.slick('slickNext');
        // });
        // next.on('click', function () {
        //     slider.slick('slickPrev');
        // });

        prev.off('click.slickTrigger').on('click.slickTrigger', function (e) {
            e.preventDefault();
            if (!slider.hasClass('slick-initialized')) return;
            slider.slick('slickPrev'); // kiri = prev
        });

        next.off('click.slickTrigger').on('click.slickTrigger', function (e) {
            e.preventDefault();
            if (!slider.hasClass('slick-initialized')) return;
            slider.slick('slickNext'); // kanan = next
        });
    }
</script>
