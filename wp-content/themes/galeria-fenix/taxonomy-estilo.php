<?= get_header();

$estilo = get_term(get_queried_object_id());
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
                    <a href="<?= home_url() ?>/estilos/">estilos</a> >
                    <span><?= $estilo->name ?></span>
                </div>
                <div>
                    <a href="" class="voltar">voltar</a>
                </div>
            </div>
            <div class="section-title">
                <h2><?= $estilo->name ?></h2>                
            </div>
            <!-- <div class="select row justify-content-center pt-5 pb-5">
                <div class="col">
                    <input type="hidden" value="<?= get_queried_object_id() ?>" id="id_autor" /> <select class="autor-produto-pesquisa" data-name="tema">
                        <option value="">temas</option>
                        <?php
                        $temas = get_terms('tema', array('hide_empty' => true));
                        foreach ($temas as $tema) {
                        ?>
                            <option value="<?= $tema->term_id ?>"><?= $tema->name ?></option>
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
                            <option value="<?= $tecnica->term_id ?>"><?= $tecnica->name ?></option>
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
                            <option value="<?= $tamanho->term_id ?>"><?= $tamanho->name ?></option>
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
                            <option value="<?= $estilo->term_id ?>"><?= $estilo->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div> -->
            <div class="row align-items-center galeria-autor">
                <?= estiloObra() ?>
            </div>
        </div>
    </section>
    <!-- End About Section -->
</main>

<?= get_footer() ?>