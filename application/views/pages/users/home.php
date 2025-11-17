<!-- Slide -->
<div id="owl-demo" class="owl-carousel owl-theme">
    
    <?php foreach($slider as $slide): ?>
        <div class="item"><img src="<?=$slide->image ? base_url("images/slider/$slide->image") : base_url("images/slider/default.jpg") ?>" alt=""></div>
    <?php endforeach ?>

</div>
<!-- End Slide -->

<!-- Product -->
 <!-- Section Intro -->
<section class="py-5 bg-dark text-white">
  <div class="container d-flex flex-column flex-lg-row align-items-center">
    
    <!-- Gambar -->
   <div class="col-lg-6 mb-4 mb-lg-0 d-flex justify-content-center">
      <img src="<?= base_url('assets/img/pendaki-illustration.jpg') ?>" alt="Camping Illustration" class="img-fluid rounded shadow">
    </div>

    <!-- Teks -->
    <div class="col-lg-6 ps-lg-5">
      <h2 class="fw-bold mb-3 text-warning">Camptools Siap Menemanimu</h2>
      <hr style="border-top: 3px solid #027361; width: 50px;">
      <p class="mb-4" style="line-height: 1.8;">
        Dari pendaki pemula hingga petualang berpengalaman,<br>
        <strong>Camptools</strong> hadir untuk mendukung setiap langkahmu dengan perlengkapan camping yang siap pakai dan terpercaya.
      </p>
      <p class="mb-4" style="line-height: 1.8;">
        Camptools adalah solusi lengkap dan terpercaya untuk menyewa perlengkapan camping secara mudah dan cepat, agar kamu bisa fokus pada petualangan tanpa repot memikirkan persiapan — jelajahi alam bebas dengan perlengkapan terbaik di setiap langkahmu.
      </p>
    </div>

  </div>
</section>

<!-- Section Video Promosi -->
<!-- Section Video Promosi -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="text-center fw-bold mb-4">Lihat Petualangan Bersama Camptools</h3>

    <div class="d-flex justify-content-center">
      <video 
        autoplay 
        loop 
        muted 
        playsinline 
        poster="<?= base_url('assets/img/video-thumbnail.jpg') ?>" 
        style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 0 15px rgba(0,0,0,0.2);">
        <source src="<?= base_url('assets/video/camptools-promo.mp4') ?>" type="video/mp4">
        Browser Anda tidak mendukung tag video.
      </video>
    </div>
  </div>
</section>



<section id="promo-area">
   <div class="container mt-5">
       <div class="row">
           <div class="col-lg-6 col-md-6 col-sm-12">
               <a href="<?= base_url('shop/paket') ?>">
                   <div class="single_promo">
                       <img src="<?= base_url() ?>assets\img\img-4.jpg" alt="...">
                       <div class="box-content">
                           <h3 class="title">Paket</h3>
                       </div>
                   </div>
               </a>
           </div>
           <div class="col-lg-6 col-md-6 col-sm-12">
               <a href="<?= base_url('shop/alat') ?>">
                   <div class="single_promo">
                       <img src="<?= base_url() ?>assets\img\img-1.jpeg" alt="...">
                       <div class="box-content">
                           <h3 class="title">Alat-alat</h3>
                       </div>
                   </div>
               </a>
           </div>
       </div>
   </div>
</section>

<section id="new-product">
   <div class="container mt-4">
       <div class="row">
           <div class="col-md-12 text-center">
               <h3>NEW <span>PRODUCT</span></h3>
               <div class="divider"></div>
           </div>
       </div>

       <div class="mt-3">
           <h4>Paket</h4>
           <p class="product-description">Paket Sewa Baru</p>
           <div class="row text-center mt-3 mb-4">
                <?php foreach($productL as $rowL): ?>
                <div class="col-6 col-lg-3 col-sm-6">
                    <figure class="figure">
                        <div class="figure-img">
                            <img src="<?=$rowL->image ? base_url("images/product/$rowL->image") : base_url("images/product/default.jpg") ?>" class="figure-img img-fluid" alt="">
                            <a href="<?= base_url("shop/detail/$rowL->slug") ?>" class="d-flex justify-content-center">
                                <img src="<?= base_url() ?>assets/img/detail.png" alt="" class="align-self-center">
                            </a>
                        </div>
                        <figcaption class="figure-caption">
                            <h5><?= $rowL->title ?></h5>
                            <p>IDR <?= number_format($rowL->price, 0, ',', '.') ?></p>
                        </figcaption>
                    </figure>
                </div>
                <?php endforeach ?>
            </div>
            <h4>Alat-alat</h4>
            <p class="product-description">Set Alat-alat Terbaru</p>
            <div class="row text-center mt-3 mb-4">
                <?php foreach($productW as $rowW): ?>
                <div class="col-6 col-lg-3 col-sm-6">
                    <figure class="figure">
                        <div class="figure-img">
                            <img src="<?=$rowW->image ? base_url("images/product/$rowW->image") : base_url("images/product/default.jpg") ?>" class="figure-img img-fluid" alt="">
                            <a href="<?= base_url("shop/detail/$rowW->slug") ?>" class="d-flex justify-content-center">
                                <img src="<?= base_url() ?>assets/img/detail.png" alt="" class="align-self-center">
                            </a>
                        </div>
                        <figcaption class="figure-caption">
                            <h5><?= $rowW->title ?></h5>
                            <p>IDR <?= number_format($rowW->price, 0, ',', '.') ?></p>
                        </figcaption>
                    </figure>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</section>