<?= get_header() ?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="banner">
        <img title="<?= get_the_title() ?>" alt="<?= get_the_title() ?>" src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" />
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-12 " data-aos="fade-right" data-aos-delay="100">
                    <div class="blog-image-destack" style="background: url(<?= wp_get_attachment_image_src(get_post_thumbnail_id(), 'full')[0] ?>) no-repeat center; "></div>
                    <img src="" alt="">
                    <div class="blog-page">
                        <h3><?= get_the_title() ?></h3>
                        <p>
                            <?= get_field('descricao', get_the_ID()) ?>
                        </p>
                        <div class="row justify-content-between align-items-center">
                            <div class="col-lg-3 autor">
                                <div><?= get_avatar(get_the_author_meta(get_the_ID()), 150) ?></div>
                                <div class="dados">
                                    <?= get_the_author_meta('display_name', $post->post_author) ?><br />
                                    <span>Publicado em <?= the_time('j \d\e F \d\e Y') ?></span>
                                </div>
                            </div>
                            <div class="col-lg-3 social-links">
                                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?= get_permalink() ?>%2F&amp;src=sdkpreparse" class="facebook"><i class="bx bxl-facebook"></i></a>
                                <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                            </div>
                        </div>
                        <div class="description pt-4">
                            <?= the_content() ?>
                        </div>
                    </div>
                    <?= paginacaoSingleBlog() ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->
</main>
<!-- End #main -->
<?= get_footer() ?>