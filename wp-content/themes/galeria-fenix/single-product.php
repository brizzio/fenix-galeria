<?php
get_header();

$dados = getbyTerm($post->ID);
$produto = getInfoProduct($post->ID);

$nome = $produto->name ? $produto->name : 'Sem Título';
getTerms($post->ID, 'estilo');

$preco = $produto->get_sale_price() ? "<span class='oferta'> R$ " . number_format($produto->get_regular_price(), 2, ',', '.') . "</span> R$" . number_format($produto->get_sale_price(), 2, ',', '.') : ($produto->get_regular_price() ? "R$ " . number_format($produto->get_regular_price(), 2, ',', '.') : null);

$display_add_cart = verificaIdCart($post->ID) ? "display:none" : "display:block";
$display_add = verificaIdCart($post->ID) ? "display:block" : "display:none";

$vendido = get_field('vendido', get_the_ID());
$produto_no_estoque = $produto->get_stock_quantity() > 0;

if ($preco == null) {
    $display_stock = "display:none";
    $display_sob_consulta = "display:block";
    $preco = "Sob Consulta";
} else {
    $display_sob_consulta = "display:none";
}

if ($vendido == '1' || !$produto_no_estoque) {
    $display_stock = "display:none";
    $display_no_stock = "display:block";
    $display_sob_consulta = "display:none";
} else {
    $display_stock = "display:block";
    $display_no_stock = "display:none";
}

$artista[] = getTerms($post->ID, 'autor');

$slug = $artista[0][0]->slug;
$term_id = $artista[0][0]->term_id;
?>
<!-- ======= Hero Section 
<section id="hero" class="">
    <div class="banner" style="background: url('<?= home_url() ?>/wp-content/uploads/2023/06/paginadaobra-scaled.jpg') no-repeat center center; background-size:cover; height:550px;">
        <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> 
    </div>
</section>
End Hero -->
<main id="main">
    <section id="autores" class="obra">
        <div class="container" data-aos="fade-up">
            <div class="breadcrumbs">
                <div>
                    <a href="<?= home_url() ?>">Página Inicial</a> >
                    <a href="<?= home_url() ?>/autores/">artistas</a> >
                    <a href="<?= home_url() ?>/autor/<?= $slug ?>/"><?= $dados['nome_artista'] ?></a>
                    > <span><?= $nome ?></span>
                </div>
                <div>
                    <a href="<?= home_url() ?>/autor/<?= $slug ?>/" class="voltar">voltar</a>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7 pb-4" data-aos="fade-right" data-aos-delay="100">
                    <div id="small-img-roll" class="carousel carousel-main" data-flickity='{"pageDots": false }'>
                        <?= galleryProduct($post->ID, 'full')['image_link'] ?>
                    </div>
                    <div class="carousel carousel-nav" data-flickity='{ "asNavFor": ".carousel-main", "contain": true, "pageDots": false }'>
                        <?= galleryProduct($post->ID, 'thumbnail')['image_link'] ?>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                    <div class="box-compra">
                        <h2><?= $nome ?></h2>
                        <p><b>Artista:</b> <?= $dados['nome_artista'] ?></p>
                        <p><b>Técnica:</b> <?= $dados['nome_tecnica'] ?></p>
                        <p><b>Estilo:</b> <?= $dados['nome_estilo'] ?></p>
                        <p><b>Tamanho:</b> <?= $dados['nome_tamanho'] ?></p>
                        <p><b>Valor:</b> <?= $preco ?></p>
                        <div class="">
                            <div style="<?= $display_stock ?>">
                                <a href="javascript:void(0)" class="btn btn-black btn-compra buttom-add-<?= get_the_ID() ?>" data-product_id="<?= get_the_ID() ?>" style="<?= $display_add_cart ?>">Comprar</a>
                            </div>
                            <div style="<?= $display_sob_consulta ?>">
                                <a href="https://api.whatsapp.com/send?phone=5511991008873&text=Olá, gostaria de informações da obra de número <?= $post->ID ?>." target="_blank" class="btn-sob-consulta">Consultar vendedor</a>
                            </div>
                            <div class="produto-no-stock" style="<?= $display_no_stock ?>">
                                <span>Produto fora de estoque</span>
                            </div>
                            <div style="<?= $display_stock ?>">
                                <span class="loading"><img title="Carregando" alt="Carregando" src="<?= get_template_directory_uri() ?>/assets/img/loading.gif" /></span>
                                <span class="produto-inserido-cart" style="<?= $display_add ?>">Produto adicionado</span>
                            </div>
                        </div>
                        <div class="prazo-entrega">
                            <b>Prazo de entrega:</b> <span>aproximadamente 10 dias úteis a partir do pagamento aprovado.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center pt-4 ">
                <div class="col-lg-12" data-aos="fade-right" data-aos-delay="100">
                    <?= the_content() ?>
                </div>
            </div>
        </div>
    </section>
    <?= galleryProduct($post->ID, 'thumbnail')['image_Zoom'] ?>
    <?php if (galeriaObra($post->ID, $term_id)) { ?>
        <section class="section-back-impar">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="section-title">
                    <h2>Mais obras do mesmo artista</h2>
                </div>
            </div>
            <div class="acervo" data-aos="fade-up" data-aos-delay="100">
                <?= galeriaObra($post->ID, $term_id) ?>
            </div>
        </section>
    <?php } ?>
    <section id="autores" class="autor-obra">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="section-title">
                <h2>Você também pode gostar</h2>
            </div>
        </div>
        <div class="acervo" data-aos="fade-up" data-aos-delay="100">
            <?= maisObra(getTerms($post->ID, 'estilo')[0]->term_id, get_the_ID()) ?>
        </div>
    </section>
</main>
<?= get_footer() ?>
