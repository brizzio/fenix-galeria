<?php
header('Expires: Sun, 01 Jan 2014 00:00:00 GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', FALSE);
header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT" />
    <meta http-equiv="pragma" content="no-cache" />
     <!-- Links para pré-carregar imagens -->
     <link rel="preload" as="image" href="https://fenixgaleria.com.br/wp-content/uploads/2024/11/70x140.Estacao-da-Luz.R2.950.BANNER-scaled1080.webp" />
    <link rel="preload" as="image" href="https://fenixgaleria.com.br/wp-content/uploads/2024/11/20241005_161503214_iOS-scaled1080.webp" />
    <link rel="preload" as="image" href="https://fenixgaleria.com.br/wp-content/uploads/2024/11/20241012_152438919_iOS-scaled1080.webp" />
	<link rel="preload" as="image" href="https://fenixgaleria.com.br/wp-content/uploads/2024/11/20241116_144239276_iOS-scaled.jpg" />
    <link rel="preload" as="image" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo-header.png" />
    <?= wp_head() ?>
    <!-- Favicons -->
    <link href="<?= get_template_directory_uri() ?>/assets/img/logo-header-mobile.png" rel="icon" />
    <link href="<?= get_template_directory_uri() ?>/assets/img/logo-header-mobile.png" rel="apple-touch-icon" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet" />
    <!-- Vendor CSS Files -->
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/aos/aos.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/vendor/remixicon/remixicon.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/6.8.4/swiper-bundle.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.css" integrity="sha512-72McA95q/YhjwmWFMGe8RI3aZIMCTJWPBbV8iQY3jy1z9+bi6+jHnERuNrDPo/WGYEzzNs4WdHNyyEr/yXJ9pA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="<?= get_template_directory_uri() ?>/assets/css/style.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/css/slick.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/css/slick-theme.css" rel="stylesheet" />
    <link href="<?= get_template_directory_uri() ?>/assets/css/accordion-slider.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/6.8.4/swiper-bundle.min.css" rel="stylesheet" />
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="col-lg-4 col-menu">
                <nav id="navbar" class="navbar">
                    <i class="bi bi-x"></i>
                    <?= wp_nav_menu(array(
                        'theme_location' => 'custom-menu'
                    ));  ?>
                </nav>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </div>
            <!-- .navbar -->
            <div class="col-lg-4 col-menu">
                <a href="<?= site_url() ?>" class="logo-desk"><img src="<?= get_template_directory_uri() ?>/assets/img/logo-header.png" title="Logo" alt="Logo" width="312px" height="34px" /></a>
                <a href="<?= site_url() ?>" class="logo-mobile"><img src="<?= get_template_directory_uri() ?>/assets/img/logo-header-mobile.png" title="Logo" alt="Logo" width="47px" height="44px" /></a>
            </div>
            <div class="col-lg-4 col-menu">
                <div class="botao-cart">
                    <?php
                    $login = is_logged();
                    if ($login) {
                        $href = "href='" . home_url() . "/minha-conta/'";
                    } else {
                        $href = 'href="javascript:void(0)" onclick=document.getElementById("id01").style.display="block"';
                    }
                    ?>
                    <a <?= $href ?>><i class="fa fa-user"></i></a>
                    <a href="javascript:void(0)" class="search-obra"><i class="fa fa-search"></i></a>
                    <a href="javascript:void(0)"><i class="fa fa-shopping-cart cd-cart-trigger"></i><span class="qty"></span></a>
                </div>
            </div>
        </div>
        <div class="col-lg-5 pesquisa">
            <div class="search-container">
                <form action="" method="post">
                    <div class="col-lg-10">
                        <input class="header-pesquisa" type="text" placeholder="digite aqui para pesquisar" name="s" />
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="seacrh-submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </form>
                <div class="sem-resultado">Não há resultados para essa pesquisa.</div>
            </div>
        </div>
    </header>
    <div id="cd-shadow-layer"></div>
    <div id="cd-cart">
        <h2>Carrinho</h2>
        <div class="card-cart">
            <?= cartSideProduct() ?>
        </div>
        <div class='cart-empty' style="display: none;">Carrinho vazio</div>
    </div>
    <!-- End Header -->
