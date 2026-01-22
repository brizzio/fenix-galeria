<?= get_header() ?>
<section id="hero" class="">
    <div class="banner" style="background: url('<?= get_field("banner") ?>') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<main id="main">
    <section id="sobre" class="sobre section-back-impar">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-6 px-5 video-box" data-aos="fade-right" data-aos-delay="100">
                    <h2>A GALERIA</h2>
                    <div class="fst-italic">
                        <?= get_field('texto') ?>
                    </div>
                </div>
                <div class="col-lg-6 pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_1') ?>" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-6 video-box" data-aos="fade-right" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_2') ?>" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 px-5 pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <div class="fst-italic">
                        <?= get_field('texto_session_2') ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="position-relative" data-aos="fade-up" data-aos-delay="100">
            <div id="galeriaSlider" class="accordion-slider">
                <div class="as-panels">
                    <?= sobregalleryProduct() ?>
                </div>
            </div>
            <!-- End of Accordion Slider -->
        </div>
    </section>
    <section id="sobre" class="sobre section-back-impar">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-6 px-5 video-box" data-aos="fade-right" data-aos-delay="100">
                    <div class="fst-italic">
                        <?= get_field('texto_session_3') ?>
                    </div>
                </div>
                <div class="col-lg-6 pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_3') ?>" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </section>
	
	    <section id="sobre" class="sobre section-back-impar">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">
			<div class="col-lg-6 pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_field('imagem_session_4') ?>" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 px-5 video-box" data-aos="fade-right" data-aos-delay="100">
                    <div class="fst-italic">
                        <?= get_field('texto_session_4') ?>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
	
    <?php
    // Check rows existexists.
    if (have_rows('depoimentos')) { ?>
        <section id="testimonials" class="testimonials">
            <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
                <div class="section-title">
                    <h2>Depoimentos</h2>
                </div>
            </div>
            <div class="container aos-init aos-animate" data-aos="fade-up">
                <div class="row justify-content-center pt-4">
                    <div class="col-lg-8">
                        <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
                            <div class="swiper-wrapper">
                                <?php while (have_rows('depoimentos')) : the_row(); ?>
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <h3><?= get_sub_field('nome') ?></h3>
                                            <p>
                                                <?= get_sub_field('texto') ?>
                                            </p>
                                            <h4><?= get_sub_field('cargo') ?></h4>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                                <!-- End testimonial item -->
                            </div>
                            <div class="swiper-pagination"></div>
                            <!-- Add Arrows -->
                            <div class="swiper-button-prev">
                                <img title="Left" alt="Left" src="<?= get_template_directory_uri() ?>/assets/img/arrow-left.png" />
                            </div>
                            <div class="swiper-button-next">
                                <img title="Right" alt="Right" src="<?= get_template_directory_uri() ?>/assets/img/arrow-right.png" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>
    <!-- End About Section -->
</main>
<!-- End #main -->
<?= get_footer() ?>