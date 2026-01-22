<?= get_header() ?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="banner" style="background: url('<?= get_field("banner") ?>') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="como-comprar" class="termo-uso first section-back-impar">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6 texto-1" data-aos="fade-right" data-aos-delay="100">
                    <div>
                        <h2>Como Comprar?</h2><br />
                        <?= get_field('texto') ?>
                    </div>
                </div>
                <div class="col-lg-5 pt-3 pt-lg-0 content " data-aos="fade-left" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_1') ?>" class="img-fluid imagem-1" alt="" style="min-height: 400px;">
                </div>
            </div>
        </div>
    </section>
    <section id="politica-privacidade" class="termo-uso">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center justify-content-between flex-direction-column-reverse">
                <div class="col-lg-5 " data-aos="fade-right" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_2') ?>" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <h2>
                        Política <br />
                        de Privacidade
                    </h2><br />
                    <div class="padding-bottom-30"> <?= get_field('texto_session_2') ?></div>
                </div>
            </div>
        </div>
    </section>
    <section class="termo-uso section-back-impar">
        <div class="container" data-aos="fade-up">
            <div class="row  justify-content-between">
                <div class="col-lg-6  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <?= get_field('texto_session_3') ?>
                </div>
                <div class="col-lg-6  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <?= get_field('texto_session_3_2') ?>
                </div>
            </div>
        </div>
    </section>
    <section id="politica-entrega" class="termo-uso">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center justify-content-between flex-direction-column-reverse">
                <div class="col-lg-5 padding-bottom-30" data-aos="fade-right" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_4') ?>" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <h2>
                        Política <br />
                        de Entregas
                    </h2><br />
                    <div class="padding-bottom-30"><?= get_field('texto_session_4') ?></div>
                </div>
            </div>
        </div>
    </section>
    <section id="entrega-mundo section-back-impar" class="termo-uso">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6 " data-aos="fade-right" data-aos-delay="100">
                    <h2>Entregas ao redor <br /> do mundo</h2><br />
                    <?= get_field('texto_session_5') ?>
                </div>
                <div class="col-lg-5  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_5') ?>" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->
</main>
<!-- End #main -->
<?= get_footer() ?>