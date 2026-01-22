<?= get_header() ?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="">
    <div class="banner" style="background: url('<?= get_field("banner") ?>') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="autores" class="autor-obra">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Acervo</h2>
            </div>
            <div class="desktop">
                <a href="#" class="limpa-pesquisa">limpar filtro</a>
            </div>
            <div class="mobile">
                <a href="#" class="flip"><img src="<?= get_template_directory_uri() ?>/assets/img/filter.png" /> filtro</a>
            </div>
            <div class="select row justify-content-center pt-3 toggle_container">
                <div class="mobile pb-2">
                    <a href="#" class="limpa-pesquisa">limpar filtro</a>
                </div>
                <div class="col">
                    <select class="acervo-pesquisa" data-name="autor">
                        <option value="">artista</option>
                        <?php
                        $artistas = get_terms('autor', array('hide_empty' => true));
                        foreach ($artistas as $artista) {
                        ?>
                            <option value="<?= $artista->name ?>"><?= $artista->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="acervo-pesquisa" data-name="tema">
                        <option value="">temas</option>
                        <?php
                        $temas = get_terms('tema', array('hide_empty' => true));
                        foreach ($temas as $tema) {
                        ?>
                            <option value="<?= $tema->name ?>"><?= $tema->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="acervo-pesquisa" data-name="tecnica">
                        <option value="">técnicas</option>
                        <?php
                        $tecnicas = get_terms('tecnica', array('hide_empty' => true));
                        foreach ($tecnicas as $tecnica) {
                        ?>
                            <option value="<?= $tecnica->name ?>"><?= $tecnica->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="acervo-pesquisa" data-name="tamanho">
                        <option value="">tamanhos</option>
                        <?php
                        $tamanhos = get_terms('tamanho', array('hide_empty' => true));
                        foreach ($tamanhos as $tamanho) {
                        ?>
                            <option value="<?= $tamanho->name ?>"><?= $tamanho->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col">
                    <select class="acervo-pesquisa" data-name="estilo">
                        <option value="">estilos</option>
                        <?php
                        $estilos = get_terms('estilo', array('hide_empty' => true));
                        foreach ($estilos as $estilo) {
                        ?>
                            <option value="<?= $estilo->name ?>"><?= $estilo->name ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col-lg-2">
                    <select class="acervo-pesquisa" data-name="status">
                        <option value="">status</option>
                        <option value="disponivel">disponível</option>
                        <option value="novidade">novidade</option>
                        <option value="vendido">vendido</option>
                    </select>
                </div>
            </div>
            <div class="row align-items-center galeria-acervo pt-5">
                <?php $obra =  acervoObra();
                echo $obra['obra'];
                $mais = $obra['mais'];
                ?>
            </div>
            <?php
            if ($mais > 0) {
            ?>
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-4">
                        <a href="javascript:void(0)" class="carrega-obra btn btn-black">Ver mais</a>
                    </div>
                </div>
            <?php  } ?>
        </div>
    </section>
    <!-- End About Section -->
</main>
<!-- End #main -->
<?= get_footer() ?>