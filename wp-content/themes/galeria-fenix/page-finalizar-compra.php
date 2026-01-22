<?php
get_header();

// $dados = getbyTerm($post->ID);
// $produto = getInfoProduct($post->ID);
// if ($produto->get_sale_price()) {
//     $preco = "<span class='oferta'> R$ " . number_format($produto->get_regular_price(), 2, ',', '.') . "</span> R$" . number_format($produto->get_sale_price(), 2, ',', '.');
// } else {
//     $preco = "R$ " . number_format($produto->get_regular_price(), 2, ',', '.');
// }

?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="banner" style="background: url('<?= get_field("banner") ?>') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="autores" class="obra">
        <div class="container" data-aos="fade-up">
            <!-- <div class="breadcrumbs">
                <div>
                    <a href="">Página Inicial</a> >
                    <span>carrinho</span>
                </div>
                <div>
                    <a href="" class="voltar">voltar</a>
                </div>
            </div> -->
            <div class="row">
                <div class="col-lg-12 pb-4" data-aos="fade-right" data-aos-delay="100">
                    <?= checkoutProduct() ?>
                </div>

            </div>

        </div>
    </section>
</main>

<?= get_footer() ?>