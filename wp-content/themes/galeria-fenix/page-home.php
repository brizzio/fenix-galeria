<?= get_header() ?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="single-item">
        <?= bannerHome() ?>
    </div>
</section>
<section class="section-back-impar">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title">
            <h2>Obras em destaque</h2>
        </div>
    </div>
    <div class="desktop d-flex align-items-center justify-content-between" data-aos="fade-up" data-aos-delay="100">
        <?= destaquegalleryProduct() ?>
    </div>
    <div class="acervo mobile" data-aos="fade-up" data-aos-delay="100">
        <?= destaquegalleryProduct() ?>
    </div>
</section>
<section id="estilo">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title">
            <h2>estilos</h2>
        </div>
    </div>
    <div class="estilo" data-aos="fade-up" data-aos-delay="100">
        <?= galleryEstilo() ?>
    </div>
    <div class="pt-4 text-center" data-aos="fade-up">
        <a href="<?= home_url() ?>/estilos/" class="btn btn-black">veja mais estilos</a>
    </div>
</section>
<section class="section-back-impar">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title">
            <h2>Acervo</h2>
        </div>
    </div>
    <div class="acervo" data-aos="fade-up" data-aos-delay="100">
        <?= galleryAcervo() ?>
    </div>
    <div class="pt-4 text-center" data-aos="fade-up">
        <a href="<?= home_url() ?>/acervo/" class="btn btn-black">Veja mais obras</a>
    </div>
</section>
<section id="sobre" class="sobre">
    <div class="container" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-lg-6 video-box" data-aos="fade-right" data-aos-delay="100">
                <img title="Galeria" alt="Galeria" src="<?= get_field('imagem_session_1', 74) ?>" class="img-fluid" alt="">

            </div>
            <div class="col-lg-6 px-5 pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                <h2 class="pb-3">A GALERIA</h2>
                <div class="descricao pb-4">
                    <?= get_field('texto', 74) ?>
                </div>
                <div class="" data-aos="fade-up">
                    <a href="<?= home_url() ?>/galeria/" class="btn btn-black center">Saiba mais </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ======= Footer ======= -->
<?= get_footer() ?>