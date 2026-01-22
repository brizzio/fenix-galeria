<?= get_header() ?>
<section id="hero" class="">
    <div class="banner">
        <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" />
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Blog</h2>
            </div>
            <div class="row justify-content-center pb-5">
                <div class="col-lg-7">
                    <div class="search-container">
                        <form action="" method="post">
                            <input type="text" placeholder="Pesquisar.." name="search_blog">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <?= blogPost() ?>
            </div>
            <div class="row justify-content-center">
                <div class="pagination">
                    <?= paginacaoBlog() ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->
</main>
<!-- End #main -->
<?= get_footer() ?>