<!--================================
        START DASHBOARD AREA
=================================-->
<section class="cart_area section--padding2 bgcolor">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="product_archive added_to__cart">
                    <div class="title_area">
                        <div class="row">
                            <div class="col-md-5">
                                <h4>Keranjang</h4>
                            </div>
                            <div class="col-md-2">
                                <h4 class="add_info">QTY</h4>
                            </div>
                            <div class="col-md-2 text-right">
                                <h4>Total Harga</h4>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4>Hapus</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="cart-items">
                    </div>
                    <!-- end /.row -->

                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="cart_calculation">
                                <div class="cart--total">
                                    <p>
                                        <span>Total</span>
                                        <b id="total-harga-item">0</b>
                                    </p>
                                </div>

                                <button type="button" class="btn btn--round btn--md checkout_link btn-success" id="btn-order-barang"><span class="fa fa-whatsapp mr-2"></span> Order Via Whatsapp</button>
                            </div>
                        </div>
                        <!-- end .col-md-12 -->
                    </div>
                    <!-- end .row -->
                </div>
                <!-- end /.product_archive2 -->
            </div>
            <!-- end .col-md-12 -->
        </div>
        <!-- end .row -->

    </div>
    <!-- end .container -->
</section>
<!--================================
        END DASHBOARD AREA
=================================-->

<!--================================
    START CALL TO ACTION AREA
=================================-->
<section class="call-to-action bgimage">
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

<div class="modal fade rating_modal item_remove_modal" id="modal-hapus" tabindex="-1" role="dialog" aria-labelledby="modal-hapus">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" id="form-hapus">
                <div class="modal-header">
                    <h3 class="modal-title">Apakah Anda Yakin?</h3>
                    <p class="ml-0">Menghapus Barang ini dari Keranjang?</p>
                    <input type="hidden" id="id_barang" value="0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- end /.modal-header -->

                <div class="modal-body">
                    <button class="btn btn--icon btn-sm btn--round btn-danger mr-2" id="btn-hapus-dari-keranjang" type="submit">Hapus dari Keranjang</button>
                    <button class="btn btn--icon btn-sm btn--round btn-light" data-dismiss="modal">Keluar</button>
                </div>
                <!-- end /.modal-body -->
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        get_keranjang()

        $(`#form-hapus`).on('submit', function(e) {
            e.preventDefault();
            let id_barang = $(`#id_barang`).val();
            delete_cart(id_barang);
        });

        $(`#btn-order-barang`).click(function() {
            kirim_manual()
        })
    })

    function get_keranjang() {
        let localStorageCart = localStorage.getItem('cart');
        let cart = localStorageCart ? JSON.parse(localStorageCart) : [];

        let cartCount = cart.length;
        if(cartCount === 0) { 
            $(`#cart-items`).html(`<div class="col-md-12"><p class="text-center p-3">Keranjang Anda Kosong.</p></div>`);
            $(`#btn-order-barang`).prop('disabled', true);
        } else {
            let item_html = ''
            let total_harga = 0
            cart.forEach(item => {
                let foto_barang = `<img src="<?= base_url(); ?>assets/foto_barang/${item.foto_barang}" alt="${item.nama_barang}" style="max-height: 100px; width: 100%;object-fit: cover; object-position: top;">`;
                if(item.foto_barang != "" || item.foto_barang != null) {
                    // foto_barang = `<img src="<?= base_url(); ?>assets/images/pur1.jpg" alt="${item.nama_barang}">`;
                    foto_barang = `<img src="<?php echo base_url(); ?>assets/images/noimage.png" alt="Noimage" width="30%">`;
                }
                total_harga += item.qty * item.harga_jual;

                item_html += `
                    <div class="col-md-12">
                        <div class="single_product clearfix">
                            <div class="col-lg-5 col-md-7 v_middle">
                                <div class="product__description">
                                    ${foto_barang}
                                    <div class="short_desc">
                                        <h4>${item.nama_barang}</h4>
                                        <p class="mb-0">Kualitas : ${item.kualitas_barang}</p>
                                        <p class="mb-0">Ukuran : ${item.ukuran}</p>
                                        <p>Jenis : ${item.nama_jenis_barang}</p>
                                    </div>
                                </div>
                            </div>
    
                            <div class="col-lg-3 col-md-2 v_middle">
                                <div class="product__additional_info">
                                    <ul>
                                        <li>
                                            <div>
                                                <div class="cart-action">
                                                    <span class="btn-cart" onclick="update_qty(${item.id_barang}, 'minus')"><i class="ri-subtract-line"></i></span>
                                                    <input type="text" readonly onkeyup="FormatCurrency(this);" id="qty-item-${item.id_barang}" value="${item.qty}" style="text-align: center;">
                                                    <span class="btn-cart" onclick="update_qty(${item.id_barang}, 'plus')"><i class="ri-add-line"></i></span>
                                                </div>
                                            </div>
                                            <b class="text-primary">X ${NumberToMoney(item.harga_jual)}</b>
                                        </li>
                                    </ul>
                                </div>
                            </div>
    
                            <div class="col-lg-4 col-md-3 v_middle">
                                <div class="product__price_download">
                                    <div class="item_price v_middle">
                                        <span id="span-total-harga-${item.id_barang}">Rp. ${NumberToMoney(item.qty * item.harga_jual)}</span>
                                    </div>
                                    <div class="item_action v_middle">
                                        <a href="#" onclick="show_delete_cart(${item.id_barang})" class="remove_from_cart">
                                            <span class="lnr lnr-trash"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `
            })

            $(`#cart-items`).html(item_html);
            $(`#total-harga-item`).html(`Rp. ${NumberToMoney(total_harga)}`);
            $(`#btn-order-barang`).prop('disabled', false);
        }
    }

    function update_qty(id, action) {
        let localStorageCart = localStorage.getItem('cart');
        let cart = localStorageCart ? JSON.parse(localStorageCart) : [];
        
        let totalan = 0
        cart = cart.map(item => {
            if(item.id_barang.toString() === id.toString()) {
                if(action === 'plus') {
                    item.qty += 1;
                } else if(action === 'minus' && item.qty > 1) {
                    item.qty -= 1;
                }
                
                $(`#qty-item-${item.id_barang}`).val(item.qty);
                $(`#span-total-harga-${item.id_barang}`).html(`Rp. ${NumberToMoney(item.qty * item.harga_jual)}`);
            }

            totalan += item.qty * item.harga_jual;
            return item;
        });

        $(`#total-harga-item`).html(`Rp. ${NumberToMoney(totalan)}`);
        localStorage.setItem('cart', JSON.stringify(cart));
        cek_cart()
    }

    function kirim_manual(pesan_wa) {
        let no_telepon = '<?= $nomor_telepon ?>';
        let localStorageCart = localStorage.getItem('cart');
        let cart = localStorageCart ? JSON.parse(localStorageCart) : [];
        let barang = ''

        let no = 1
        let total_harga = 0
        for(const item of cart) {
            total_harga_barang = parseInt(item.harga_jual) * parseInt(item.qty)
            total_harga += total_harga_barang

            barang += `${no}. ${item.nama_barang} (${item.qty} pcs GRADE ${item.kualitas_barang}) - Rp. ${formatIDR(total_harga_barang)} \n`;
            no++
        }

        let template_message = "*Halo, saya ingin order :*\n"+
        `${barang}`+
        `Total Harga: Rp. ${formatIDR(total_harga)}\n\n`+
        "Nama : \n"+
        "Alamat : \n"

        template_message = encodeURIComponent(template_message)
        window.open(`https://api.whatsapp.com/send?phone=${no_telepon.replace('+', '')}&text=${template_message}`, "_blank");
        // location.reload()
    }

    function show_delete_cart(id_barang) {
        $(`#modal-hapus`).modal('show');
        $(`#id_barang`).val(id_barang);
    }

    function delete_cart(id_barang) {
        let localStorageCart = localStorage.getItem('cart');
        let cart = localStorageCart ? JSON.parse(localStorageCart) : [];

        cart = cart.filter(item => item.id_barang.toString() !== id_barang.toString());
        localStorage.setItem('cart', JSON.stringify(cart));
        setTimeout(() => {
            get_keranjang()
            $(`#modal-hapus`).modal('hide');
            cek_cart()

            let localStorageCart = localStorage.getItem('cart');
            let cart = localStorageCart ? JSON.parse(localStorageCart) : [];
            if(cart.length === 0) {
                $(`#total-harga-item`).html(`Rp. 0`);
            }

        }, 800);
    }
</script>