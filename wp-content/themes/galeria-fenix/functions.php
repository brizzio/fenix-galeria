<?php
ob_start();
session_start();

add_theme_support('title-tag');

if (!function_exists('_wp_render_title_tag')) {
    function theme_slug_render_title()
    {
        echo "<title>" . wp_title('|', true, 'right') . "</title>";
    }

    add_action('wp_head', 'theme_slug_render_title');
}

add_theme_support('woocommerce');

function remove_anchor($content)
{
    // the code for removing the anchor here
    $content =
        preg_replace(
            array('{<a(.*?)(wp-att|wp-content\/uploads)[^>]*><img}', '{</a>}'),
            array('<img', ''),
            $content
        );
    return $content;
}

// then use WP's filter/hook system like this:
add_filter('the_content', 'remove_anchor');

add_action('', 'cartProduct', 11);

function cartProduct()
{
    echo do_shortcode('[woocommerce_cart]');
}

function feedInstagram()
{
    echo do_shortcode("[instagram-feed feed=1]");
}
add_action('', 'feedInstagram', 11);

add_action('Init', 'cartSideProduct', 11);

function myAccount()
{
    echo do_shortcode('[woocommerce_my_account]');
}

add_action('Init', 'myAccount', 11);

function bannerHome()
{
    $banner = "";
    if (have_rows('banner')) :
        // Loop through rows.

        while (have_rows('banner')) : the_row();
            $imagem = get_sub_field('imagem');
            $titulo = get_sub_field('titulo');
            $subtitulo = get_sub_field('subtitulo');
            $link = get_sub_field('link');
            if ($imagem) {
                $banner .= '<div style="background-image: url(' . $imagem . ');" class="banner">
                    <div class="container position-relative d-flex align-items-flex-end" data-aos="fade-up" data-aos-delay="100">
                        <div class="row justify-content-start">
                            <div class="col-xl-7 col-lg-9">
                                <div class="content-banner">
                                    <h1>' . $titulo . '</h1>
                                    <h2>' . $subtitulo . '</h2>
                                    <div class="">
                                        <a href="' . $link . '" class="btn btn-black border-white">Veja mais obras</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
            }
        // Load sub field value.
        // Do something...

        // End loop.
        endwhile;
        return $banner;
    // No value.
    else :
        return false;
    endif;
}

add_action('', 'bannerHome', 11);

function blogPost()
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'paged' => $paged,
    );

    if ($_POST['search_blog']) {
        $args['s'] = $_POST['search_blog'];
    }

    $query = new WP_Query($args);
    $blog = '';
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
            $imagem = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_id()));
            $blog .= ' <div class="col-lg-4 pb-5" data-aos="fade-right" data-aos-delay="100">
                        <img title="" alt=" ." src="' . $imagem[0] . '" alt="">
                        <div class="back-blog">
                            <h3>' . get_the_title() . '</h3>                           
                            <div>' . get_field('descricao', get_the_ID()) . '</div>                           
                            <div class="">
                                <a href="' . get_permalink() . '" class="btn btn-black ">Leia mais</a>
                            </div>
                        </div>
                    </div>';
        endwhile;
        return $blog;
    }
}

add_action('', 'blogPost', 11);

function paginacaoBlog()
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'paged' => $paged,
    );

    if ($_POST['search_blog']) {
        $args['s'] = $_POST['search_blog'];
    }

    $prev_arrow = is_rtl() ? '<i class="fa fa-chevron-right">' : '<i class="fa fa-chevron-left"></i>';
    $next_arrow = is_rtl() ? '<i class="fa fa-chevron-left"></i>' : '<i class="fa fa-chevron-right"></i>
';
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        $total = $query->max_num_pages;
        $big = 999999999; // need an unlikely integer
        if ($total > 1) {
            if (!$current_page = get_query_var('paged'))
                $current_page = 1;
            if (get_option('permalink_structure')) {
                $format = 'page/%#%/';
            } else {
                $format = '&paged=%#%';
            }
            $paginacao = paginate_links(array(
                'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                'format' => $format,
                'current' => max(1, get_query_var('paged')),
                'total' => $total,
                'mid_size' => 3,
                'type' => 'list',
                'prev_text' => $prev_arrow,
                'next_text' => $next_arrow,
            ));
        }

        return $paginacao;
    }
}

add_action('', 'paginacaoBlog', 11);

function paginacaoSingleBlog()
{
    the_post_navigation(array(
        'prev_text'  => __('<i class="fa fa-chevron-left"></i> Anterior'),
        'next_text'  => __('Próximo <i class="fa fa-chevron-right"></i>'),
    ));
}

add_action('', 'paginacaoSingleBlog', 11);

function cartSideProduct()
{
    global $woocommerce;
    $items = $woocommerce->cart->get_cart();
    if (count($items) > 0) {
        $html = "<ul class='cd-cart-items'>";
        foreach ($items as $item => $values) {
            $_product =  wc_get_product($values['data']->get_id());
            if ($_product->name) {
                $nome = $_product->name;
            } else {
                $nome = 'Sem Título';
            }
            if ($_product->stock_status == 'instock') {
                $remove = apply_filters('woocommerce_cart_item_remove_link', sprintf(
                    '<a href="%s" class="cd-item-remove cd-img-replace" aria-label="%s" data-product_id="%s" data-product_sku="%s" data-cart_item_key="%s">Remove</a>',
                    esc_url(WC()->cart->get_remove_url($values['key'])),
                    esc_html__('Remove this item', 'deepsoul'),
                    esc_attr($values['product_id']),
                    esc_attr($_product->get_sku()),
                    esc_attr($values['key'])
                ), $values['key']);
                $price = "R$ " . number_format(get_post_meta($values['product_id'], '_price', true), 2, ',', '.');;

                $html .= "<li class='product-" . $values['product_id'] . "'>
                    <div class='imagem-carrinho'>
                        <div >
                            <img title='" . $values['name'] . "' alt='" . $values['name'] . "'  src='" . wp_get_attachment_image_src(get_post_thumbnail_id($values['product_id']), 'single-post-thumbnail')[0] . "'/>
                        </div>
                        <div><b>" . $nome . "</b></div>
                        <div class='cd-price'>" . $price . "</div>
                        <div class='remove'>" . $remove . "</div>
                    </div>
                </li>";
            } else {
                WC()->cart->remove_cart_item($values['key']);
            }
        }
        $html .=  "</ul>
        <a href='" . home_url() . "/carrinho/' class='checkout-btn'>Finalizar Compra</a>";
    } else {
        $html = "<div class='cart-empty'>Carrinho vazio</div>";
    }

    return $html;
}

add_action('', 'verificaIdCart', 11);
function verificaIdCart($id)
{
    global $woocommerce;
    $items = $woocommerce->cart->get_cart();
    if (count($items) > 0) {
        $html = "<ul class='cd-cart-items'>";
        foreach ($items as $item => $values) {
            if ($id == $values['product_id'])
                return true;
        }
    }

    return false;
}

function misha_recalc_price()
{
    global $woocommerce;
    $_SESSION['desconto'] = 1;

    $woocommerce->cart->add_discount('10% em pagamento à vista');
}

function wp_ajax_valuePay()
{
    if ($_POST['desconto'][0]['valor'] == 1) {
        // Will get you cart object;

        global $woocommerce;
        $_SESSION['desconto'] = 1;

        $cart_total = $woocommerce->cart->total;

        $desconto = (($cart_total / 100) * 10);
        $_SESSION['descontoTotal'] = $desconto;
        $desconto = number_format($desconto, 2, ",", ".");

        $cart_total = $cart_total - (($cart_total / 100) * 10);
        $cart_total = number_format($cart_total, 2, ",", ".");

        misha_recalc_price('-');

        echo json_encode(['status' => 'success', 'data' => __($cart_total), 'dataDesconto' => __($desconto)], true);

        wp_die();
    } else {
        if ($_POST['desconto'][0]['valor'] > 1 && $_SESSION['desconto']  == 1) {
            $_SESSION['valorTotal'] = '';
            $_SESSION['desconto'] = '';

            $_SESSION['valor'] = $_POST['desconto'][0]['valor'];

            $cart_total = WC()->cart->total + $_SESSION['descontoTotal'];
            $cart_total = number_format($cart_total, 2, ",", ".");
            $_SESSION['descontoTotal'] == '';

            echo json_encode(['status' => false, 'data' => __($cart_total)], true);
            wp_die();
        }
    }
}

add_action('wp_ajax_nopriv_wp_ajax_valuePay', 'wp_ajax_valuePay', 999);

// Remove product in the cart using ajax
function warp_ajax_product_remove()
{
    // Get mini cart
    ob_start();

    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        if ($cart_item['product_id'] == $_POST['product_id'] && $cart_item_key == $_POST['cart_item_key']) {
            WC()->cart->remove_cart_item($cart_item_key);
        }
    }

    WC()->cart->calculate_totals();
    WC()->cart->maybe_set_cart_cookies();

    woocommerce_mini_cart();

    $mini_cart = ob_get_clean();

    // Fragments and mini cart are returned
    $data = array(
        'fragments' => apply_filters(
            'woocommerce_add_to_cart_fragments',
            array(
                'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>'
            )
        ),
        'cart_hash' => apply_filters('woocommerce_add_to_cart_hash', WC()->cart->get_cart_for_session() ? md5(json_encode(WC()->cart->get_cart_for_session())) : '', WC()->cart->get_cart_for_session())
    );

    wp_send_json($data);

    die();
}

add_action('wp_ajax_product_remove', 'warp_ajax_product_remove');
add_action('wp_ajax_nopriv_product_remove', 'warp_ajax_product_remove');

add_action('', 'checkoutProduct', 11);

function checkoutProduct()
{
    echo do_shortcode('[woocommerce_checkout]');
}

function load_scripts()
{
    //CSS
    // wp_enqueue_style('style-css', get_stylesheet_uri(), array(), 1.4, 'all');
    // wp_enqueue_style('style', get_template_directory_uri() . '/assets/css/style.css');
    // wp_enqueue_style('aos', get_template_directory_uri() . '/assets/vendor/aos/aos.css');
    // wp_enqueue_style('bootstrap.min', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css');
    // wp_enqueue_style('bootstrap-icons', get_template_directory_uri() . '/assets/vendor/bootstrap-icons/bootstrap-icons.css');
    // wp_enqueue_style('boxicons', get_template_directory_uri() . '/assets/vendor/boxicons/css/boxicons.min.css');
    // wp_enqueue_style('glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/css/glightbox.min.css');
    // wp_enqueue_style('remixicon', get_template_directory_uri() . '/assets/vendor/remixicon/remixicon.css');
    // wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/slick.css');
    // wp_enqueue_style('slick-theme', get_template_directory_uri() . '/assets/css/slick-theme.css');
    // wp_enqueue_style('accordion-slider', get_template_directory_uri() . '/assets/css/accordion-slider.min.css');
    // wp_enqueue_style('phosphor-icons', 'https://unpkg.com/@phosphor-icons/web');
    // wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.css');
    // wp_enqueue_style('swiper-bundle', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/6.8.4/swiper-bundle.min.css');

    //Js
    // wp_enqueue_script('jquery-min', get_template_directory_uri() . '/assets/js/jquery-3.7.0.min.js');
    // wp_enqueue_script('purecounter', get_template_directory_uri() . '/assets/vendor/purecounter/purecounter_vanilla.js');
    // wp_enqueue_script('aos', get_template_directory_uri() . '/assets/vendor/aos/aos.js');
    // wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js');
    // wp_enqueue_script('glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/js/glightbox.min.js');
    // wp_enqueue_script('isotope', get_template_directory_uri() . '/assets/vendor/isotope-layout/isotope.pkgd.min.js');
    // wp_enqueue_script('swiper-bundle', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.js');
    // wp_enqueue_script('jquery-ui', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js');
    // wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js');
    // wp_enqueue_script('slick.min', get_template_directory_uri() . '/assets/js/slick.min.js');
    // wp_enqueue_script('custom', get_template_directory_uri() . '/assets/js/custom.js');
    // wp_enqueue_script('custom2', get_template_directory_uri() . '/assets/js/custom2.js');
    // wp_enqueue_script('accordionSlider', get_template_directory_uri() . '/assets/js/jquery.accordionSlider.min.js');
    // wp_enqueue_script('flickity', 'https://npmcdn.com/flickity@2/dist/flickity.pkgd.js');
}
add_action('wp_enqueue_scripts', 'load_scripts');

add_action('init', 'my_remove_post_type_support', 999);
function my_remove_post_type_support()
{
    remove_post_type_support('page', 'editor');
}

function add_sold_banner_to_products() {
    global $product;
    $is_sold = get_field('vendido', $product->get_id());

    if ($is_sold) {
        echo '<div class="sold-banner">Vendido</div>';
    }
}

function galleryAcervo()
{
    $argsProduto = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        'orderby' =>  'rand',
    );

    $query = new WP_Query($argsProduto);
    //print_r($query);
    $obra = "";
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
            $tamanho = get_the_terms(get_the_ID(), 'tamanho');
            $obra .= '<div class="box-obra">
                            <div class="conteudo banner-estilo">
                            <div class="overlay" data-link="' . get_permalink() . '">
                                    <div class="text">
                                        ' . get_the_title() . '<br>  
                                        <span>' . $tamanho[0]->name . '</span>
                                        <div class="leia-mais">
                                            <a href="' . get_permalink() . '" class="btn btn-black">Saiba mais</a>
                                        </div>
                                    </div>
                                </div>
                                ' . get_the_post_thumbnail(get_the_ID(), 'medium') . '
                            </div>            
                        </div>';

        endwhile;
        wp_reset_query();
    }
    return $obra;
}
add_action('', 'galleryAcervo', 999);

function destaquegalleryProduct()
{
    $argsProduto = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'meta_query'    => array(
            'relation'      => 'AND',
            array(
                'key'       => 'destaque',
                'value'     => 1,
                'compare'   => 'LIKE'
            )
        )
    );

    $query = new WP_Query($argsProduto);
    $obra = "";

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $id_not[] = get_the_ID();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $selo = '';
            $novidade = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= "         
                <div class='box-obra'>
                    " . $selo . "
                    <div class='conteudo banner-estilo'>
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                                
                                    <div class='leia-mais'>
                                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                                </div>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "
                    </div>                    
                </div>";
        endwhile;
        wp_reset_query();
    }

    return $obra;
}
add_action('', 'destaquegalleryProduct', 999);

function sobregalleryProduct()
{
    $obra = '';

    if (have_rows('imagens')) :

        // Loop through rows.
        while (have_rows('imagens')) : the_row();

            // Load sub field value.
            $imagem = get_sub_field('imagem');

            $obra .= '
                <div class="as-panel">
                    <img title="' . get_the_title() . '" alt="' . get_the_title() . '" 
                        class="as-background"
                        src="' . get_template_directory_uri() . '/assets/dist/css/images/blank.gif"
                        data-src="' . $imagem . '"                                
                        data-retina="' . $imagem . '"
                    />                     
                </div>';
        // Do something...

        // End loop.
        endwhile;
    endif;
    // $argsProduto = array(
    //     'post_type' => 'product',
    //     'post_status' => 'publish',
    //     'posts_per_page' => -1,
    //     'orderby' =>  'ID',
    //     'order' => 'DESC',
    // );

    // $query = new WP_Query($argsProduto);
    // //print_r($query);
    // $obra = "";
    // if ($query->have_posts()) {
    //     while ($query->have_posts()) : $query->the_post();
    //         $obra .= '
    //             <div class="as-panel">
    //                 <img
    //                     class="as-background"
    //                     src="' . get_template_directory_uri() . '/assets/dist/css/images/blank.gif"
    //                     data-src="' . wp_get_attachment_url(get_post_thumbnail_id(get_the_ID())) . '"                                
    //                     data-retina="' . wp_get_attachment_url(get_post_thumbnail_id(get_the_ID())) . '"
    //                 />                     
    //             </div>';

    //     endwhile;
    //     wp_reset_query();
    // }
    return $obra;
}
add_action('', 'sobregalleryProduct', 999);

function galleryEstilo()
{
    $estilos = get_terms('estilo', array('hide_empty' => true));

    $obra = "";
    foreach ($estilos as $estilo) :
        $term_image = get_field('imagem', 'estilo_' . $estilo->term_id);
        $obra .= '<div>
                    <div style="background-image: url(' . $term_image . ')" class="banner">
                        <div class="position-relative d-flex align-items-flex-end" >
                            <div class="row justify-content-start">
                                <div class="pb-3 col-xl-9 col-lg-9">
                                    <h2>' . $estilo->name . '</h2>
                                </div>
                            </div>
                        </div>
                        <a href="' . home_url() . '/estilo/' . $estilo->slug . '/"></a>
                    </div>           
                </div>';


    endforeach;
    return $obra;
}

add_action('', 'galleryEstilo', 999);

function galleryProduct($id = 0, $tamanho = "")
{
    $product = new WC_Product($id);
    $attachment_ids = $product->get_gallery_image_ids();

    $image_link = '';
    $image_Zoom = '';

    $cont = 0;

    if ($tamanho == 'thumbnail') {
        $pixel = "";
        $href = "";
        $id_class = "";
    } else {
        $id_class = "id='show-small-img'";
        $href = "href='" . wp_get_attachment_url($attachment_ids[$cont]) . "'";
    }

    foreach ($attachment_ids as $attachment_id) {
        $image_link .= ' 
        <div class="carousel-cell" ' . $id_class . " " . $href . '>';
        if ($tamanho == 'thumbnail') {
            $image_link .= '<img title="' . get_the_title() . '" alt="' . get_the_title() . '" ' . $pixel . ' src="' . wp_get_attachment_url($attachment_id,  $tamanho) . '"/>';
        } else {
            $image_link .= '<a class="imagem-produto" href="javascript:void(0)" data-id="img' . $attachment_id . '"  style="margin: auto;">
                <img ' . $pixel . ' src="' . wp_get_attachment_url($attachment_id,  $tamanho) . '"/> <img title="Zoom da imagem" alt="Zoom da imagem" class="ver_obra" src="' . get_template_directory_uri() . '/assets/img/zoom.png" />
            </a>';
        }
        $image_link .= '</div>';
        $image_Zoom .= '<a href="javascript:void(0)" class="lightbox" id="img' . $attachment_id . '">
        <span style="background-image: url(' . wp_get_attachment_url($attachment_id,  $tamanho) . ')"></span>
        </a>';
        $cont++;
    }
    $data = array(
        'image_link' => $image_link,
        'image_Zoom' => $image_Zoom
    );

    return $data;
}

add_action('', 'galleryProdcut', 999);

function getInfoProduct($id)
{
    $product = new WC_Product($id);

    return $product;
}

add_action('', 'getInfoProduct', 999);

function getTerms($id, $term)
{
    $terms = get_the_terms($id, $term);
    if (count($terms) > 0) {
        return $terms;
    } else {
        return false;
    }
}

function getbyTerm($id)
{
    $produto = array();
    if (getTerms($id, 'autor')) {
        $nome_artista[] = getTerms($id, 'autor');
        $produto['nome_artista'] = $nome_artista[0][0]->name;
    }

    if (getTerms($id, 'tamanho')) {
        $nome_tamanho[] = getTerms($id, 'tamanho');
        $produto['nome_tamanho'] = $nome_tamanho[0][0]->name;
    }

    if (getTerms($id, 'estilo')) {
        $nome_estilo[] = getTerms($id, 'estilo');
        $produto['nome_estilo'] = $nome_estilo[0][0]->name;
    }

    if (getTerms($id, 'tecnica')) {
        $nome_tecnica[] = getTerms($id, 'tecnica');
        $produto['nome_tecnica'] = $nome_tecnica[0][0]->name;
    }

    if (getTerms($id, 'tema')) {
        $nome_tema[] = getTerms($id, 'tema');
        $produto['nome_tema'] = $nome_tema[0][0]->name;
    }

    return $produto;
}

add_action('', 'getbyTerm', 999);

function galeriaObra($id, $id_autor)
{
    $argsProduto = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'DESC',
        'post__not_in' => array($id),
        'tax_query' => array(
            array(
                'taxonomy' => 'autor',
                'field' => 'term_id',
                'terms' => '' . $id_autor . '',
                'operator' => 'in'
            ),
        ),
    );

    $query = new WP_Query($argsProduto);
    $obra = "";
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $selo = '';
            $novidade = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= "         
                <div class='box-obra'>
                    " . $selo . "
                    <div class='conteudo banner-estilo'>
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                                
                                    <div class='leia-mais'>
                                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                                </div>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "
                    </div>                    
                </div>";
        endwhile;
        wp_reset_query();
    }

    return $obra;
}
add_action('', 'galeriaObra', 999);

function ajax_autorAcervoObra()
{
    $card_autor = "";

    if ($_POST['campos']) {
        $argsProduto = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' =>  'rand',
            'order' => 'DESC',
            'tax_query' => array('relation' => 'AND',),
        );

        foreach ($_POST['campos'] as $campo) {
            if ($campo['taxonomy'] == "tema") {
                array_push(
                    $argsProduto['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'term_id',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    )
                );
            }

            if ($campo['taxonomy'] == "tecnica") {
                array_push(
                    $argsProduto['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "estilo") {
                array_push(
                    $argsProduto['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "tamanho") {
                array_push(
                    $argsProduto['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "status") {
                array_push(
                    $argsProduto['meta_query'] = array('relation'      => 'AND')
                );

                array_push(
                    $argsProduto['meta_query'],
                    array(
                        'key'       => '' . $campo['terms'] . '',
                        'value'     => 1,
                        'compare'   => 'like',
                    )
                );
            }
        }
    } else {
        if ($_POST['terms'] == "todos") {
            $argsProduto = array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' =>  'rand',
            );
        }
    }

    $query = new WP_Query($argsProduto);
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
            $autor = get_the_terms(get_the_ID(), 'autor');
            $term_ids[] = $autor[0]->term_id;
        endwhile;
        wp_reset_query();

        $card_autor = '';
        $term_ids = array_unique($term_ids);
        foreach ($term_ids as $term_id) {
            $autor = get_term($term_id);
            $imagem = get_field('imagem_autor', 'autor_' . $autor->term_id);
            $card_autor .= ' 
            <div class="col-lg-4 pb-5" data-aos="fade-right" data-aos-delay="100">
                <div class="obra-img relative">                            
                    <div>
                        <img title="' . $autor->name . '" alt="' . $autor->name . '" src="' . $imagem . '"  alt="">
                    </div>
                    <div class="nome-autor">	
                    <a href="' . home_url() . '/autor/' . $autor->slug . '">
                        <h3>' . $autor->name . '</h3> </a>           
                    </div>
                </div>
            </div>';
        }
    }

    if ($card_autor) {
        header("Content-Type: application/json");
        echo json_encode(['success' => true, 'data' => __($card_autor)], true);
    } else {;
        echo json_encode(array('error' => false));
    }

    die();
}

add_action('wp_ajax_nopriv_ajax_autorAcervoObra', 'ajax_autorAcervoObra', 999);


function autorAcervoObra()
{
    $args = array(
        'taxonomy' => 'autor',
        // 'order' => 'ASC',
        'hide_empty' => false,
        'hierarchical' => true,
        // 'parent' => 0,
    );

    $autores = get_terms($args);

    $card_autor = '';
    foreach ($autores as $autor) {
        $imagem = get_field('imagem_autor', 'autor_' . $autor->term_id);
        $card_autor .= ' 
        <div class="col-lg-4 pb-5" data-aos="fade-right" data-aos-delay="100">
            <div class="obra-img relative">                            
                <div>
                    <img title="' . $autor->name . '" alt="' . $autor->name . '" src="' . $imagem . '"  alt="">
                </div>
                <div class="nome-autor">	
                <a href="' . home_url() . '/autor/' . $autor->slug . '">
                    <h3>' . $autor->name . '</h3> </a>           
                </div>
            </div>
        </div>';
    }

    return $card_autor;
}
add_action('', 'autorAcervoObra', 999);

function acervoObra()
{
    $_SESSION['id_not'] = "";
    $_SESSION['id_not_acervo'] = "";
    $total = 12;
    if ($_SESSION['s']) {
        $total = -1;
    }

    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $total,
        'orderby' => 'rand',
        'tax_query' => array('relation' => 'or',)
    );

    if ($_SESSION['s']) {
        if ($_SESSION['sProduct'] == 1) {
            array_push(
                $args['s'] = $_SESSION['s']
            );
        }

        if ($_SESSION['sProduct'] == 2) {

            $termIds = get_terms([
                'name__like' => $_SESSION['s'],
                'fields' => 'ids'
            ]);

            array_push(
                $args['tax_query'],
                array(
                    'taxonomy' => 'tema',
                    'field' => 'id',
                    'terms' => $termIds,
                )
            );

            array_push(
                $args['tax_query'],
                array(
                    'taxonomy' => 'autor',
                    'field' => 'id',
                    'terms' => $termIds,
                    'compare' => 'like',
                )
            );

            array_push(
                $args['tax_query'],
                array(
                    'taxonomy' => 'tecnica',
                    'field' => 'id',
                    'terms' => $termIds,
                ),
            );

            array_push(
                $args['tax_query'],
                array(
                    'taxonomy' => 'estilo',
                    'field' => 'id',
                    'terms' => $termIds,
                ),
            );

            array_push(
                $args['tax_query'],
                array(
                    'taxonomy' => 'tamanho',
                    'field' => 'id',
                    'terms' => $termIds,
                ),
            );
        }

        unset($_SESSION['s']);
        unset($_SESSION['sProduct']);

        $cont = 0;
    } else {
        $cont  = 1;
    }

    $query = new WP_Query($args);

    $obra = "";
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $id_not[] = get_the_ID();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = "";
            $novidade = '';
            $novidade = get_field('novo', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
                <div class='box-obra'>
                    <div class='conteudo'>
                        <div class='overlay' data-link='" . get_permalink() . "'>
                                <div class='text'>
                                    " . get_the_title() . "<br>  
                                    <span>" . $tamanho[0]->name . "</span>
                                </div>
                            </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
        endwhile;
        wp_reset_query();

        $_SESSION['id_not'] = $id_not;

        $acervo = array(
            'obra' => $obra,
            'mais' => $cont
        );

        return $acervo;
    }

    return false;
}
add_action('', 'acervoObra', 999);

function ajax_searchObra()
{
    if ($_POST['s']) {
        unset($_SESSION['s']);
        unset($_SESSION['sProduct']);
        $termIds = get_terms([
            'name__like' => $_POST['s'],
            'fields' => 'ids'
        ]);

        $args = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            's' => $_POST['s']
        );

        $argsTax = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'tax_query' => array('relation' => 'or',)
        );

        array_push(
            $argsTax['tax_query'],
            array(
                'taxonomy' => 'tema',
                'field'    => 'id',
                'terms'    =>  $termIds,
            )
        );

        array_push(
            $argsTax['tax_query'],
            array(
                'taxonomy' => 'autor',
                'field'    => 'id',
                'terms'    =>  $termIds,
            )
        );

        array_push(
            $argsTax['tax_query'],
            array(
                'taxonomy' => 'tecnica',
                'field'    => 'id',
                'terms'    =>  $termIds,
            ),

        );

        array_push(
            $argsTax['tax_query'],
            array(
                'taxonomy' => 'estilo',
                'field'    => 'id',
                'terms'    => $termIds,
            ),

        );

        array_push(
            $argsTax['tax_query'],
            array(
                'taxonomy' => 'tamanho',
                'field'    => 'id',
                'terms'    =>  $termIds,
            ),
        );
    }

    $query = new WP_Query($args);

    $queryTax = new WP_Query($argsTax);

    if ($query->have_posts() || $queryTax->have_posts()) {
        if ($query->have_posts()) {
            $_SESSION['sProduct'] = 1;
        }

        if ($queryTax->have_posts()) {
            $_SESSION['sProduct'] = 2;
        }

        $_SESSION['s'] = $_POST['s'];
        header("Content-Type: application/json");
        print_r(json_encode(['success' => true], true));
    } else {
        //unset($_SESSION['s']);
        echo json_encode(array('error' => false));
    }
    die();
}

add_action('wp_ajax_nopriv_ajax_searchObra', 'ajax_searchObra');

function ajax_acervoObra()
{
    if ($_POST['campos'][0]['taxonomy']) {

        $args = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 12,
            'orderby' =>  'ID',
            'order' => 'DESC',
            'post__not_in'   => $_SESSION['id_not_acervo'],
            'meta_query'    => array('relation'      => 'AND',),
            'tax_query'    => array('relation'      => 'AND',),
        );

        foreach ($_POST['campos'] as $campo) {
            if ($campo['taxonomy'] != "status") {
                array_push(
                    $args['tax_query'],
                    array(
                        'relation' => 'AND'
                    )
                );
            }

            if ($campo['taxonomy'] == "tema") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'name',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    )
                );
            }

            if ($campo['taxonomy'] == "autor") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'name',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    )
                );
            }

            if ($campo['taxonomy'] == "tecnica") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'name',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "estilo") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'name',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "tamanho") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'name',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "status") {
                array_push(
                    $args['meta_query'],
                    array(
                        'key'       => '' . $campo['terms'] . '',
                        'value'     => 1,
                        'compare'   => 'like',
                    )
                );
            }
        }
    } else {

        if ($_POST['terms'] == "todos") {
            $args = array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page' => 12,
                'orderby' =>  'rand',
            );
            unset($_SESSION['id_not_acervo']);
        }
    }

    $query = new WP_Query($args);

    $obra = "";
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $id_not_acervo[] = get_the_ID();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }
            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
                <div class='box-obra'>
                    <div class='conteudo'>
                        <div class='overlay' data-link='" . get_permalink() . "'>
                                <div class='text'>
                                    " . get_the_title() . "<br>  
                                    <span>" . $tamanho[0]->name . "</span>
                                </div>
                            </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
        endwhile;
        wp_reset_query();

        $_SESSION['id_not_acervo'] = $id_not_acervo;

        $cont = $query->found_posts;

        header("Content-Type: application/json");
        print_r(json_encode(['success' => true, 'data' => __($obra), 'cont' => $cont], true));
    } else {
        echo json_encode(array('error' => false));
    }
    die();
}

add_action('wp_ajax_nopriv_ajax_acervoObra', 'ajax_acervoObra');

add_action('wp_ajax_ajax_carregaAcervo', 'ajax_carregaAcervo');
add_action('wp_ajax_nopriv_ajax_carregaAcervo', 'ajax_carregaAcervo');

function ajax_carregaAcervo()
{
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' =>  'rand',
        'order' => 'DESC',
        'post__not_in'   => $_SESSION['id_not'],
        'tax_query' => array()
    );

    if ($_SESSION['s']) {
        array_push(
            $args['tax_query']
                = array('relation' => 'OR',)
        );

        array_push(
            $args['tax_query'],
            array(
                'taxonomy' => 'tema',
                'field'    => 'name',
                'terms'    =>  array('' . $_SESSION['s'] . ''),
                'operator' => 'like',
            )
        );

        array_push(
            $args['tax_query'],
            array(
                'taxonomy' => 'autor',
                'field'    => 'name',
                'terms'    =>  array('' . $_SESSION['s'] . ''),
                'operator' => 'like',
            )
        );

        array_push(
            $args['tax_query'],
            array(
                'taxonomy' => 'tecnica',
                'field'    => 'name',
                'terms'    =>  array('' . $_SESSION['s'] . ''),
                'operator' => 'like',
            ),
        );

        array_push(
            $args['tax_query'],
            array(
                'taxonomy' => 'estilo',
                'field'    => 'name',
                'terms'    =>  array('' . $_SESSION['s'] . ''),
                'operator' => 'like',
            ),
        );

        array_push(
            $args['tax_query'],
            array(
                'taxonomy' => 'tamanho',
                'field'    => 'name',
                'terms'    =>  array('' . $_SESSION['s'] . ''),
                'operator' => 'like',
            ),
        );
    }

    $query = new WP_Query($args);

    // print_r($args);

    $obra = "";

    $count = 1;

    $count_posts = wp_count_posts('product')->publish;

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $id_not[] = get_the_ID();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
               <div class='box-obra'>
                    <div class='conteudo'>                        
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "                         
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
            $count++;
        endwhile;
        wp_reset_query();

        $_SESSION['id_not'] = $id_not;

        $value = 12;

        $value += $count;

        if ($value < $count_posts) {
            $contador = 0;
        } else {
            $contador = 1;
        }

        header("Content-Type: application/json");
        echo json_encode(['success' => true, 'data' => __($obra), 'count' => __($contador)], true);
    } else {
        echo json_encode(array('error' => false));
    }
    die();
}

add_action('wp_ajax_ajax_carregaAcervo', 'ajax_carregaAcervo');
add_action('wp_ajax_nopriv_ajax_carregaAcervo', 'ajax_carregaAcervo');

function ajax_autorObra()
{
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'tax_query' => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'autor',
                'field'    => 'term_id',
                'terms'    =>  array($_POST['id_autor']),
                'operator' => 'IN'
            ),
        ),
    );

    if ($_POST['campos']) {
        foreach ($_POST['campos'] as $campo) {
            if ($campo['taxonomy'] == "tema") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    )
                );
            }

            if ($campo['taxonomy'] == "tecnica") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }
            if ($campo['taxonomy'] == "estilo") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "tamanho") {
                array_push(
                    $args['tax_query'],
                    array(
                        'taxonomy' => '' . $campo['taxonomy'] . '',
                        'field'    => 'slug',
                        'terms'    =>  array('' . $campo['terms'] . ''),
                    ),
                );
            }

            if ($campo['taxonomy'] == "status") {
                array_push(
                    $args['meta_query'] = array('relation'      => 'AND')
                );

                array_push(
                    $args['meta_query'],
                    array(
                        'key'       => '' . $campo['terms'] . '',
                        'value'     => 1,
                        'compare'   => 'like',
                    )
                );
            }
        }
    }

    $query = new WP_Query($args);
    $obra = "";
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }
            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
                <div class='box-obra'>
                    <div class='conteudo'>                        
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "                       
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
        endwhile;
        wp_reset_query();

        header("Content-Type: application/json");
        print_r(json_encode(['success' => true, 'data' => __($obra)], true));
    } else {
        echo json_encode(array('error' => false));
    }
    die();
}

add_action('wp_ajax_nopriv_ajax_autorObra', 'ajax_autorObra');
add_action('wp_ajax_ajax_autorObra', 'ajax_autorObra');


function autorObra($id_autor)
{
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'tax_query' =>  array(
            array(
                'taxonomy' => 'autor',
                'field'    => 'term_id',
                'terms'    =>  $id_autor,
            )
        ),
    );

    $query = new WP_Query($args);

    $obra = "";

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
                <div class='box-obra'>
                    <div class='conteudo'>                        
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "                        
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
        endwhile;
        wp_reset_query();

        return $obra;
    }
    return false;
}
add_action('', 'autorObra', 999);

function estiloAcervoObra()
{
    $estilos = get_terms('estilo', array('hide_empty' => true));

    $obra = "";
    foreach ($estilos as $estilo) :
        $term_image = get_field('imagem', 'estilo_' . $estilo->term_id);

        $obra .= ' 
                <div class="col-lg-4 pb-5" data-aos="fade-right" data-aos-delay="100">
                    <div class="obra-img relative">                            
                        <div>
                            <img src="' . $term_image  . '"/>
                        </div>
                        <div class="nome-autor">	
                        <a href="' . home_url() . '/estilo/' . $estilo->slug . '">
                            <h3>' . $estilo->name . '</h3> </a>           
                        </div>
                    </div>
                </div>';
    endforeach;
    return $obra;
}

add_action('', 'estiloAcervoObra', 999);

function paginacaoEstilo()
{
    $args = array(
        'taxonomy' => 'estilo',
        // 'order' => 'ASC',
        'hide_empty' => false,
        'hierarchical' => true,
        // 'parent' => 0,
    );

    if ($_SESSION['pagination_meta']) $args['meta_query'] = $_SESSION['pagination_meta'];

    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $per_page = 12;
    $total = count(get_terms($args));
    $total = ceil($total / $per_page);

    // if ($_SESSION['args_tax']) $args['tax_query'] = $_SESSION['args_tax'];

    // if ($_SESSION['args_meta']) $args['meta_query'] = $_SESSION['args_meta'];


    if ($paged > 1) {
        $anteriorCalc = $paged - 1;
        if ($paged == 1) {
            $anteriorPage = "page/" . $anteriorCalc . "/";
        } else {
            $anteriorPage = "";
        }

        $anterior = "<a class='next page-numbers' href='" . home_url() . "/estilos/" . $anteriorPage . "'><i class='fa fa-chevron-left'></i> Anterior</a>";
    }

    if ($paged < $total) {
        $paged_proximo = $paged + 1;
        $proximo = "<a class='next page-numbers' href='" . home_url() . "/estilos/page/" . $paged_proximo . "/'>Próximo <i class='fa fa-chevron-right'></i></a>";
    }

    $paginacao = '<div class="row justify-content-center pt-3">
                    <div class="pagination">
                        ' . $anterior . " " . $proximo . '                        
                    </div>
                </div>';
    return $paginacao;
}

function estiloObra()
{
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'estilo',
                'field' => 'term_id',
                'terms' => get_queried_object_id(),
            )
        ),
    );

    $query = new WP_Query($args);

    $obra = "";

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');

            $novidade = '';
            $selo = '';
            $novidade = get_field('novidade', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= " 
            <div class='col-lg-4 pb-5' data-aos='fade-right' data-aos-delay='100'>
               " . $selo . "
                <div class='box-obra'>
                    <div class='conteudo'>                        
                        <div class='overlay' data-link='" . get_permalink() . "'>
                            <div class='text'>
                                " . get_the_title() . "<br>  
                                <span>" . $tamanho[0]->name . "</span>
                            </div>
                        </div>
                        " . get_the_post_thumbnail(get_the_ID(), 'medium') . "                        
                    </div>
                    <div class='leia-mais'>
                        <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                    </div>
                </div>
            </div>";
        endwhile;
        wp_reset_query();
    }

    return $obra;
}
add_action('', 'estiloObra', 999);

function paginacao()
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'paged' => $paged,
    );

    if ($_SESSION['s']) $args['s'] = $_SESSION['s'];

    if ($_SESSION['args_tax']) $args['tax_query'] = $_SESSION['args_tax'];

    if ($_SESSION['args_meta']) $args['meta_query'] = $_SESSION['args_meta'];

    $query = new WP_Query($args);

    if ($paged > 1) {
        $paged_anterior = $paged - 1;
        $anterior = "<a class='next page-numbers' href='" . home_url() . "/acervo/page/" . $paged_anterior . "'><i class='fa fa-chevron-left'></i> Anterior</a>";
    }

    if ($paged < $query->max_num_pages) {
        $paged_proximo = $paged + 1;
        $proximo = "<a class='next page-numbers' href='" . home_url() . "/acervo/page/" . $paged_proximo . "'>Próximo <i class='fa fa-chevron-right'></i></a>";
    }

    $paginacao = '<div class="row justify-content-center pt-3">
                    <div class="pagination">
                        ' . $anterior . " " . $proximo . '                        
                    </div>
                </div>';
    return $paginacao;
}

function paginacaoAutorObra($nome_autor)
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' =>  'ID',
        'order' => 'DESC',
        'paged' => $paged,
        'tax_query' =>  array(
            array(
                'taxonomy' => 'autor',
                'field'    => 'term_id',
                'terms'    =>  get_queried_object_id(),
            )
        ),
    );

    if ($_SESSION['args_tax_autor']) $args['tax_query'] = $_SESSION['args_tax'];

    $query = new WP_Query($args);

    if ($paged > 1) {
        $paged_anterior = $paged - 1;
        $anterior = "<a class='next page-numbers' href='" . home_url() . "/autor/" . $nome_autor . "/page/" . $paged_anterior . "'><i class='fa fa-chevron-left'></i> Anterior</a>";
    }

    if ($paged < $query->max_num_pages) {
        $paged_proximo = $paged + 1;
        $proximo = "<a class='next page-numbers' href='" . home_url() . "/autor/" . $nome_autor . "/page/" . $paged_proximo . "'>Próximo <i class='fa fa-chevron-right'></i></a>";
    }

    $paginacao = '<div class="row justify-content-center pt-3">
                    <div class="pagination">
                        ' . $anterior . " " . $proximo . '                        
                    </div>
                </div>';
    return $paginacao;
}

function paginacaoAutor()
{
    $args = array(
        'taxonomy' => 'autor',
        // 'order' => 'ASC',
        'hide_empty' => false,
        'hierarchical' => true,
        // 'parent' => 0,
    );

    if ($_SESSION['pagination_meta']) $args['meta_query'] = $_SESSION['pagination_meta'];

    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $per_page = 12;
    $total = count(get_terms($args));
    $total = ceil($total / $per_page);

    // if ($_SESSION['args_tax']) $args['tax_query'] = $_SESSION['args_tax'];

    // if ($_SESSION['args_meta']) $args['meta_query'] = $_SESSION['args_meta'];


    if ($paged > 1) {
        $anteriorCalc = $paged - 1;
        if ($paged == 1) {
            $anteriorPage = "page/" . $anteriorCalc . "/";
        } else {
            $anteriorPage = "";
        }

        $anterior = "<a class='next page-numbers' href='" . home_url() . "/autores/" . $anteriorPage . "'><i class='fa fa-chevron-left'></i> Anterior</a>";
    }

    if ($paged < $total) {
        $paged_proximo = $paged + 1;
        $proximo = "<a class='next page-numbers' href='" . home_url() . "/autores/page/" . $paged_proximo . "/'>Próximo <i class='fa fa-chevron-right'></i></a>";
    }

    $paginacao = '<div class="row justify-content-center pt-3">
                    <div class="pagination">
                        ' . $anterior . " " . $proximo . '                        
                    </div>
                </div>';
    return $paginacao;
}

function maisObra($term_id, $id)
{
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'rand',
        'post__not_in' => array($id),
        'tax_query' => array(
            array(
                'taxonomy' => 'estilo',
                'field' => 'term_id',
                'terms' => array($term_id),
            )
        ),
    );

    $query = new WP_Query($args);

    $obra = "";

    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();

            $tamanho = get_the_terms(get_the_ID(), 'tamanho');
            $novidade = '';
            $selo = '';
            $novidade = get_field('novo', get_the_ID());

            $product = wc_get_product(get_the_ID());

            if ($product && !$product->is_in_stock()) {
                $selo = "<div class='selo'>
                     <img title='Selo de vendido' alt='Selo de vendido' src='" . get_template_directory_uri() . "/assets/img/selo-vendido.png' />
                </div>";
            } else {
                if (!empty($novidade) && $novidade == '1') {
                    $selo = "<div class='selo'>
                       <img title='Selo de novidade' alt='Selo de novidade' src='" . get_template_directory_uri() . "/assets/img/selo-novidade.png' />
                    </div>";
                }
            }

            $obra .= "         
            <div class='box-obra bg-white'>
                " . $selo . "
                <div class='conteudo banner-estilo'>
                    <div class='overlay' data-link='" . get_permalink() . "'>
                        <div class='text'>
                            " . get_the_title() . "<br>  
                            <span>" . $tamanho[0]->name . "</span>
                            
                                <div class='leia-mais'>
                                    <a href='" . get_permalink() . "' class='btn btn-black'>Saiba mais</a>
                            </div>
                        </div>
                    </div>
                    " . get_the_post_thumbnail(get_the_ID(), 'medium') . "
                </div>                    
            </div>";
        endwhile;
        wp_reset_query();
    }

    return $obra;
}
add_action('', 'maisObra', 999);

function is_logged()
{
    if (is_user_logged_in()) {
        return true;
    }
    return false;
}
add_action('', 'is_logged', 999);

// Enable the user with no privileges to run ajax_forgotPassword() in AJAX
add_action('wp_ajax_nopriv_ajaxforgotpassword', 'ajaxforgotpassword');

function ajaxforgotpassword()
{
    // First check the nonce, if it fails the function will break
    check_ajax_referer('ajax-forgot-nonce', 'security');

    global $wpdb;

    $account = $_POST['user_login'];

    if (empty($account)) {
        $error = 'Digite um nome de usuário ou endereço de e-mail.';
    } else {
        if (is_email($account)) {
            if (email_exists($account))
                $get_by = 'email';
            else
                $error = 'Não há nenhum usuário registrado com esse endereço de e-mail.';
        } else if (validate_username($account)) {
            if (username_exists($account))
                $get_by = 'login';
            else
                $error = 'Não há nenhum usuário registrado com esse nome de usuário.';
        } else
            $error = 'Nome de usuário ou endereço de e-mail inválido.';
    }

    if (empty($error)) {
        // lets generate our new password
        //$random_password = wp_generate_password( 12, false );
        $random_password = wp_generate_password();

        // Get user data by field and data, fields are id, slug, email and login
        $user = get_user_by($get_by, $account);

        $update_user = wp_update_user(array('ID' => $user->ID, 'user_pass' => $random_password));

        // if  update user return true then lets send user an email containing the new password
        if ($update_user) {

            $from = 'WRITE SENDER EMAIL ADDRESS HERE'; // Set whatever you want like mail@yourdomain.com

            if (!(isset($from) && is_email($from))) {
                $sitename = strtolower($_SERVER['SERVER_NAME']);
                if (substr($sitename, 0, 4) == 'www.') {
                    $sitename = substr($sitename, 4);
                }
                $from = 'admin@' . $sitename;
            }

            $to = $user->user_email;
            $subject = 'Your new password';
            $sender = 'From: ' . get_option('name') . ' <' . $from . '>' . "\r\n";

            $message = 'Your new password is: ' . $random_password;

            $headers[] = 'MIME-Version: 1.0' . "\r\n";
            $headers[] = 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers[] = "X-Mailer: PHP \r\n";
            $headers[] = $sender;

            $mail = wp_mail($to, $subject, $message, $headers);
            if ($mail)
                $success = 'Verifique seu endereço de e-mail para obter sua nova senha.';
            else
                $error = 'O sistema não pode enviar um e-mail contendo sua nova senha.';
        } else {
            $error = 'Ops! Algo deu errado ao atualizar sua conta.';
        }
    }

    if (!empty($error))
        echo json_encode(array('error_loggedin' => false, 'message' => __($error)));

    if (!empty($success))
        echo json_encode(array('loggedin' => true, 'message' => __($success)));

    die();
}

/**
 * Add required JavaScript.
 */

add_action('init', 'ace_shop_page_quantity_add_to_cart_handler');
function ace_shop_page_quantity_add_to_cart_handler()
{
    wc_enqueue_js("		     
        (function ($) {                
            $(document).on('click', '.box-compra .btn-black', function (e) { 
                var thisbutton = $(this),
                    product_qty =  1,
                    product_id = thisbutton.attr('data-product_id'),
                    variation_id = 0;
                var data = {
                    action: 'woocommerce_ajax_add_to_cart',
                    product_id: product_id,
                    product_sku: '',
                    quantity: product_qty,
                    variation_id: variation_id,
                };
        
                $(document.body).trigger('adding_to_cart', [thisbutton, data]);
        
                $.ajax({
                    type: 'post',
                    url: wc_add_to_cart_params.ajax_url,
                    data: data,
                    
                    success: function (response) { 
                        $('.box-compra .btn-black').hide();
                        $('.box-compra .loading').css('display','block');

                        setTimeout(function() {
                            $('.box-compra .loading').hide();
                            $('.box-compra .produto-inserido-cart').css('display','block');
                        }, 1500);
                        
                        $('.card-cart').html(response.fragments['div.widget_shopping_cart_content']);                                      $('.cart-empty').css('display','none');
                        let mini_cart_item = $('.mini_cart_item').length;
                        $('.qty').text(mini_cart_item);
                    },
                });
        
                return false;
            });
        })(jQuery);			
	");
}

add_action('wp_ajax_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');

function woocommerce_ajax_add_to_cart()
{
    $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
    $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
    $variation_id = absint($_POST['variation_id']);
    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
    $product_status = get_post_status($product_id);

    if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id) && 'publish' === $product_status) {

        do_action('woocommerce_ajax_added_to_cart', $product_id);

        if ('yes' === get_option('woocommerce_cart_redirect_after_add')) {
            wc_add_to_cart_message(array($product_id => $quantity), true);
        }

        WC_AJAX::get_refreshed_fragments();
    } else {

        $data = array(
            'error' => true,
            'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id)
        );

        echo wp_send_json($data);
    }

    wp_die();
}

add_action('init', 'disable_heartbeat', 1);

function disable_heartbeat()
{
    wp_deregister_script('heartbeat');
}

function enqueue_ajax_auth_scripts()
{
    wp_enqueue_script('ajax-auth-script', get_template_directory_uri() . '/assets/js/ajax-login-script.js', array('jquery'), null, true);
    wp_localize_script('ajax-auth-script', 'ajax_auth_object', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'minha_conta' => home_url() . "/minha-conta",
        'nonce' => wp_create_nonce('ajax-auth-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_auth_scripts');

// AJAX Handlers
add_action('wp_ajax_nopriv_ajax_login', 'ajax_login');
add_action('wp_ajax_nopriv_ajax_register', 'ajax_register');

// Login Function
function ajax_login()
{
    check_ajax_referer('ajax-auth-nonce', 'security');
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = wp_authenticate($username, $password);

    if (is_wp_error($user)) {
        echo json_encode(array('loggedin' => false, 'message' => 'Invalid username or password.'));
    } else {
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID);
        echo json_encode(array('loggedin' => true, 'message' => 'Login successful.'));
    }
    die();
}

// Registration Function
function ajax_register()
{
    check_ajax_referer('ajax-auth-nonce', 'security');
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user_data = array(
        'user_login' => $username,
        'user_email' => $email,
        'user_pass' => $password,
    );

    $user_id = wp_insert_user($user_data);

    if (is_wp_error($user_id)) {
        echo json_encode(array('registered' => false, 'message' => $user_id->get_error_message()));
    } else {
        echo json_encode(array('registered' => true, 'message' => 'Cadastrado com sucesso.'));
    }
    die();
}

function enter_config()
{
    register_nav_menus(
        array(
            'my_main_menu' => 'Main Menu',
            'my_footer_menu' => 'Footer Menu',
        )
    );
}
add_action('after_setup_theme', 'enter_config', 0);

function wpb_custom_new_menu()
{
    register_nav_menu('custom-menu', __('Custom Menu'));
}
add_action('init', 'wpb_custom_new_menu');

function Taxonomia()
{

    $labels = array(
        "name" => __("Técnicas", ""),
        "singular_name" => __("Técnicas", ""),
        "menu_name" => __("Técnicas", ""),
        "all_items" => __("Todas as Técnicas", ""),
        "edit_item" => __("Editar Técnicas", ""),
        "view_item" => __("Ver Técnicas", ""),
        "add_new_item" => __("Nova Técnica", ""),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'tecnica')
    );
    register_taxonomy("tecnica", array("product"), $args);

    $labels = array(
        "name" => __("Autor", ""),
        "singular_name" => __("Autor", ""),
        "menu_name" => __("Autor", ""),
        "all_items" => __("Todos os Autores", ""),
        "edit_item" => __("Editar Autor", ""),
        "view_item" => __("Ver Autor", ""),
        "add_new_item" => __("Novo Autor", ""),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'autor')
    );
    register_taxonomy("autor", array("product"), $args);

    $labels = array(
        "name" => __("Temas", ""),
        "singular_name" => __("Temas", ""),
        "menu_name" => __("Temas", ""),
        "all_items" => __("Todos os Temas", ""),
        "edit_item" => __("Editar Tema", ""),
        "view_item" => __("Ver Temas", ""),
        "add_new_item" => __("Novo Tema", ""),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'tema')
    );
    register_taxonomy("tema", array("product"), $args);

    $labels = array(
        "name" => __("Estilos", ""),
        "singular_name" => __("Estilos", ""),
        "menu_name" => __("Estilos", ""),
        "all_items" => __("Todos os Estilos", ""),
        "edit_item" => __("Editar Estilo", ""),
        "view_item" => __("Ver Estilos", ""),
        "add_new_item" => __("Novo Estilo", ""),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'estilo')
    );
    register_taxonomy("estilo", array("product"), $args);

    $labels = array(
        "name" => __("Tamanhos", ""),
        "singular_name" => __("Tamanhos", ""),
        "menu_name" => __("Tamanhos", ""),
        "all_items" => __("Todos os Tamanhos", ""),
        "edit_item" => __("Editar Tamanho", ""),
        "view_item" => __("Ver Tamanhos", ""),
        "add_new_item" => __("Novo Tamanho", ""),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'tamanho')
    );
    register_taxonomy("tamanho", array("product"), $args);
}
add_action('init', 'Taxonomia');

add_action('woocommerce_order_status_processing', 'custom_reduce_stock_on_processing_order');
function custom_reduce_stock_on_processing_order($order_id) {
    if (!$order_id) return;

    $order = wc_get_order($order_id);
    
    foreach ($order->get_items() as $item_id => $item) {
        $product = wc_get_product($item->get_product_id());
        wc_reduce_stock_levels($product->get_id(), $item->get_quantity());
    }
}

add_action('woocommerce_order_status_cancelled', 'custom_restore_stock_on_cancelled_order');
function custom_restore_stock_on_cancelled_order($order_id) {
    if (!$order_id) return;

    $order = wc_get_order($order_id);
    
    foreach ($order->get_items() as $item_id => $item) {
        $product = wc_get_product($item->get_product_id());
        wc_increase_stock_levels($product->get_id(), $item->get_quantity());
    }
}

if (!function_exists('wc_increase_stock_levels')) {
    function wc_increase_stock_levels($product_id, $quantity) {
        $product = wc_get_product($product_id);
        $new_stock = $product->get_stock_quantity() + $quantity;
        $product->set_stock_quantity($new_stock);
        $product->save();
    }
}

//=========================================

// Função para verificar e atualizar o estoque dos produtos
function check_and_update_acf_stock_status($product_id) {
    $product = wc_get_product($product_id);
    if ($product) {
        $stock_quantity = $product->get_stock_quantity();

        if ($stock_quantity <= 0) {
            update_field('vendido', '1', $product_id);
            update_field('disponivel', '0', $product_id);
        } else {
            update_field('vendido', '0', $product_id);
            update_field('disponivel', '1', $product_id);
        }
    }
}

// Hook para atualizar o estoque quando um produto é alterado
add_action('woocommerce_product_set_stock', 'check_and_update_acf_stock_status', 10, 1);
add_action('woocommerce_update_product', 'check_and_update_acf_stock_status', 10, 1);
add_action('woocommerce_reduce_order_stock', 'check_and_update_acf_stock_status', 10, 1);
add_action('woocommerce_restore_order_stock', 'check_and_update_acf_stock_status', 10, 1);

// Função para checagem inicial de todos os produtos
function initial_stock_status_check() {
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1
    );
    $products = new WP_Query($args);

    if ($products->have_posts()) {
        while ($products->have_posts()) {
            $products->the_post();
            $product_id = get_the_ID();
            check_and_update_acf_stock_status($product_id);
        }
        wp_reset_postdata();
    }
}

// Rodar a checagem inicial ao ativar o tema
add_action('after_switch_theme', 'initial_stock_status_check');

// Rodar a checagem inicial ao ativar o plugin de snippets
add_action('init', 'initial_stock_status_check');