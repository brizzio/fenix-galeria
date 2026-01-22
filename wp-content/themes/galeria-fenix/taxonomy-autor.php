<?= get_header();

$autor = get_term(get_queried_object_id());
?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="banner" style="background: url('<?= home_url() ?>/wp-content/uploads/2023/06/apaginadoartista2-scaled.jpg') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="autores" class="autor-obra">
        <div class="container" data-aos="fade-up">
            <div class="breadcrumbs">
                <div>
                    <a href="<?= home_url() ?>">Página Inicial</a> >
                    <a href="<?= home_url() ?>/autores/">artistas</a> >
                    <span><?= $autor->name ?></span>
                </div>
                <div>
                    <a href="" class="voltar">voltar</a>
                </div>
            </div>
            <div class="section-title">
                <h2><?= $autor->name ?></h2>
                <img title="Currículo" alt="Currículo" style="height:auto;" src="<?= get_template_directory_uri() ?>/assets/img/curriculo-icon.png" />
                <a href="javascript:void(0)" onclick="document.getElementById('id04').style.display='block'">ver currículo</a>
            </div>
            <div class="desktop">
                <a href="#" class="limpa-pesquisa-autor-produto">limpar filtro</a>
            </div>
            <div class="mobile">
                <a href="#" class="flip"><img src="<?= get_template_directory_uri() ?>/assets/img/filter.png" /> filtro</a>
            </div>
            <div class="select row justify-content-center pt-3 toggle_container">
                <div class="mobile pb-2">
                    <a href="#" class="limpa-pesquisa-autor-produto">limpar filtro</a>
                </div>
                <div class="col">
                    <input type="hidden" value="<?= get_queried_object_id() ?>" id="id_autor" /> 
                    <select class="autor-produto-pesquisa" data-name="tema">
                        <option value="">temas</option>
                        <?php
                        $temas = get_terms(
                            array(
                                'taxonomy'   => 'tema',
                                'hide_empty' => true,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'autor',
                                        'field'    => 'term_id',
                                        'terms'    =>  array(get_the_ID()),
                                    ),
                                )
                            )
                        );
                        foreach ($temas as $tema) {
                        ?>
                            <option value="<?= $tema->slug ?>"><?= $tema->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="autor-produto-pesquisa" data-name="tecnica">
                        <option value="">técnicas</option>
                        <?php
                        $tecnicas = get_terms('tecnica', array('hide_empty' => true));
                        foreach ($tecnicas as $tecnica) {
                        ?>
                            <option value="<?= $tecnica->slug ?>"><?= $tecnica->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="autor-produto-pesquisa" data-name="tamanho">
                        <option value="">tamanhos</option>
                        <?php
                        $tamanhos = get_terms('tamanho', array('hide_empty' => true));
                        foreach ($tamanhos as $tamanho) {
                        ?>
                            <option value="<?= $tamanho->slug ?>"><?= $tamanho->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="autor-produto-pesquisa" data-name="estilo">
                        <option value="">estilos</option>
                        <?php
                        $estilos = get_terms('estilo', array('hide_empty' => true));
                        foreach ($estilos as $estilo) {
                        ?>
                            <option value="<?= $estilo->slug ?>"><?= $estilo->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="autor-produto-pesquisa" data-name="status">
                        <option value="">status</option>
                        <option value="disponivel">disponível</option>
                        <option value="novidade">novidade</option>
                        <option value="vendido">vendido</option>
                    </select>
                </div>
            </div>
            <div class="row align-items-center galeria-autor pt-5">
                <?= autorObra($autor->term_id) ?>
            </div>           
        </div>
    </section>
    <!-- End About Section -->
</main>

<div id="id04" class="modal">
    <!-- Modal content -->
    <div class="modal-content">
        <div class="modal-header">
            <span class="close close-modal">&times;</span>
        </div>
        <div class="modal-body">
            <div>
                <h2><?= $autor->name ?></h2>
            </div>
            <div>
                <?= term_description() ?>
            </div>
        </div>
    </div>
</div>

<?= get_footer() ?>