<?= get_Header() ?>
<section id="hero" class="">
    <div class="banner" style="background: url('<?= get_field("banner") ?>') no-repeat center center; background-size:cover; height:550px;">
        <!-- <img src="<?= get_template_directory_uri() ?>/assets/img/banner-sobre.png" class="img-fluid" /> -->
    </div>
</section>
<!-- End Hero -->
<main id="main">
    <section id="contact" class="contact">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-5 info-contato" data-aos="fade-right" data-aos-delay="100">
                    <p>
                        <img title="Logo" alt="Logo" src="<?= get_template_directory_uri() ?>/assets/img/logo-header.png" class="img-fluid" />
                    </p>
                    <p class="">
                        <i class="fa fa-phone"></i> <a href="tel:(11) 99100-8873">(11) 99100-8873</a>
                        <i class="bx bxl-whatsapp"></i> <a href="https://api.whatsapp.com/send?phone=5511991008873" target="_blank"> (11) 99100-8873</a>
                    </p>
                    <p>
                        <i class="fa fa-envelope"></i> <a href="mailto:fenix@fenixgaleria.com.br">fenix@fenixgaleria.com.br</a>
                    </p>
                    <p>
                        <i class="fa fa-map-marker"></i> Unidade Embu das Artes <br> Travessa Marechal Isidóro Lopes, 10 <br /> Esq. com Largo dos Jesuítas, 241 <br>
						Centro Histórico -Embu das Artes - SP - Brasil<br>
						Horário de Funcionamento:<br>
						Sábados, domingos e feriados das 10h30 às 17h30<br>
						Durante a semana, atendimento apenas com horário marcado. Para agendar um horário, favor nos contatar pelo WhatsApp: (11) 99100-8873.


                    </p>
                    <div class="social-links d-flex justify-content-around">
                        <a href="https://web.facebook.com/fenixgaleriadearte" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a>
                        <a href="https://www.instagram.com/fenixgaleriadearte/" class="instagram" target="_blank"><i class="bx bxl-instagram"></i></a>
                        <a href="https://maps.app.goo.gl/hUv1HouSmu6LPFZ4A" class="mapa-link" target="_blank"><i class="fa fa-map-marker"></i> Ver no mapa</a>
                    </div>
					
					
					   <p>
                        <i class="fa fa-map-marker"></i> Unidade Jardim Paulista <br /> Alameda Joaquim Eugênio de Lima, 1398 - Jardim Paulista - São Paulo - SP - Brasil Horário de funcionamento: <br>
						Horário de funcionamento: Terças às sextas feiras das 10h às 18h <br> Sábados das 10h às 16h
                    </p>
                    <div class="social-links d-flex justify-content-around">
                        <a href="https://web.facebook.com/fenixgaleriadearte" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a>
                        <a href="https://www.instagram.com/fenixgaleriadearte/" class="instagram" target="_blank"><i class="bx bxl-instagram"></i></a>
                        <a href="https://maps.app.goo.gl/SKCieWxRcEJHKhMX7" class="mapa-link" target="_blank"><i class="fa fa-map-marker"></i> Ver no mapa</a>
                    </div>
                </div>
                <div class="col-lg-7  pt-3 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
                    <div class="section-title">
                        <h2>Entre em contato</h2>
                    </div>
                    <div class="form-contato php-email-form">
                        <?= do_shortcode('[contact-form-7 id="12" title="Formulário de contato 1"]') ?>
                        <!-- <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                            <div class="row gy-2 gx-md-3">
                                <div class="col-md-12 form-group">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Nome" required="">
                                </div>
                                <div class="col-md-12 form-group">
                                    <input type="text" class="form-control" name="email" id="email" placeholder="Telefone" required="">
                                </div>
                                <div class="col-md-12 form-group">
                                    <input type="email" class="form-control" name="email" id="email" placeholder="E-mail" required="">
                                </div>
                                <div class="form-group col-12">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Assunto" required="">
                                </div>
                                <div class="form-group col-12">
                                    <textarea class="form-control" name="message" rows="5" placeholder="Mensagem" required=""></textarea>
                                </div>
                                <div class="text-center col-12">
                                    <button type="submit">Enviar</button>
                                </div>
                            </div>
                        </form> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->
</main>
<?= get_footer() ?>