<section class="section-back-impar">
    <div class="container">
        <?= feedInstagram() ?>
    </div>
</section>

<!--Login-->
<div id="id01" class="modal">
    <form id="login" class="modal-content form-modal animate" action="" method="post">
        <div class="imgcontainer">
            <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
        </div>

        <div class="container login">
            <div>
                <h3>Login</h3>
                <p>
                    Informe email e senha.
                </p>
            </div>
            <p class="status danger"></p>
            <p class="status success"></p>
            <div>
                <label for="uname">E-mail</label>
                <input type="text" id="username" placeholder="digite seu e-mail cadastrado" name="username" required />

                <label for="psw">Senha</label>
                <input type="password" placeholder="digite sua senha" name="password" id="password" required />
            </div>

            <div class="rec-senha">
                <span class="psw"><a href="#" onclick="document.getElementById('id02').style.display='block',document.getElementById('id01').style.display='none'">Esqueci minha senha</a></span>
                <span class="">
                    <a href="#" onclick="document.getElementById('id03').style.display='block',document.getElementById('id01').style.display='none'">Cadastre-se</a></span>
            </div>

            <button type="submit" class="acessar">Acessar</button>
        </div>
    </form>
</div>

<!--Recuperar senha-->
<div id="id02" class="modal">
    <form class="modal-content form-modal animate" id="forgot_password" method="post">
        <div class="imgcontainer">
            <span onclick="document.getElementById('id02').style.display='none'" class="close" title="Close Modal">&times;</span>
        </div>

        <div class="container recuperar-senha">
            <div>
                <h3>Recuperação de senha</h3>
                <p>
                    Confirme o e-mail cadastrado e receba instruções
                    para o cadastro de uma nova senha.
                </p>
            </div>
            <p class="status danger reset-error"></p>
            <p class="status success reset-success"></p>
            <div>
                <label for="uname">E-mail</label>
                <input type="text" id="user_login" placeholder="digite seu e-mail cadastrado" name="uname" required />
            </div>
            <?php wp_nonce_field('ajax-forgot-nonce', 'forgotsecurity'); ?>
            <button type="submit" class="reset-senha">Enviar</button>
        </div>
    </form>
</div>

<!--Cadastro-->
<div id="id03" class="modal">
    <form class="modal-content form-modal animate" action="" method="post">
        <div class="imgcontainer">
            <span onclick="document.getElementById('id03').style.display='none'" class="close" title="Close Modal">&times;</span>
        </div>

        <div class="container cadastro">
            <div>
                <h3>Cadastro</h3>
            </div>
            <p class="status danger cad-error"></p>
            <p class="status success cad-success"></p>
            <div>
                <label for="uname">Nome</label>
                <input type="text" id="register-username" placeholder="digite seu nome" name="uname" required />

                <!-- <label for="uname">Telefone</label>
                 <input type="text" id="register-telefone" placeholder="digite seu telefone" name="uname" required /> -->

                <label for="uname">E-mail</label>
                <input type="email" id="register-email" placeholder="digite seu e-mail cadastrado" name="uname" required />

                <!-- <label for="uname">Endereço</label>
                 <input type="text" id="register-billing-address-1" placeholder="digite seu endereço" name="uname" required />

                 <label for="uname">Endereço de entrega</label>
                 <input type="text" id="register-shipping-address-1" placeholder="digite seu endereço de entrega" name="uname" required />

                 <label for="uname">CPF</label>
                 <input type="text" id="register-cpf" placeholder="digite seu cpf" name="uname" required /> -->

                <label for="uname">Senha</label>
                <div class="d-flex align-items-center">
                    <input type="password" placeholder="digite sua senha" name="uname" required id="senha" />
                    <div class="olho-senha">
                        <img title="Olho Fechado" alt="Olho Fechado" class="olho-fechado" src="<?= get_template_directory_uri() ?>/assets/img/olho-fechado.png" />
                        <img title="Olho Aberto" alt="Olho Aberto" class="olho-aberto" src="<?= get_template_directory_uri() ?>/assets/img/olho-aberto.png" />
                    </div>
                </div>
                <label for="uname">Confirmar senha</label>
                <div class="d-flex align-items-center">
                    <input type="password" placeholder="confirma a senha" name="uname" required id="confirmar-senha" />
                    <div class="olho-senha conferir">
                        <img title="Olho Fechado" alt="Olho Fechado" class="confirmarSenhaolho-fechado" src="<?= get_template_directory_uri() ?>/assets/img/olho-fechado.png" />
                        <img title="Olho Aberto" alt="Olho Aberto" class="confirmarSenhaolho-aberto" src="<?= get_template_directory_uri() ?>/assets/img/olho-aberto.png" />
                    </div>
                </div>
                <div class="senha-nao-confere">
                    Senhas não são iguais.
                </div>
            </div>
            <div class="aceite-termo-uso">
                <input type="checkbox" name="uname" required class="check-termo-uso" />
                <span class="psw">Eu aceito os
                    <a href="#" onclick="document.getElementById('id02').style.display='block',document.getElementById('id01').style.display='none'">Termos de uso</a>
                </span>
            </div>
            <?php wp_nonce_field('ajax-forgot-nonce', 'forgotsecurity'); ?>
            <button type="submit" class="cadastrar disabled" disabled>
                Cadastrar
            </button>
        </div>
    </form>
</div>

<!-- ======= Footer ======= -->
<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-6 footer-links">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="<?= home_url() ?>/">Home</a></li>
                        <li><a href="<?= home_url() ?>/galeria/">A galeria</a></li>
                        <li><a href="<?= home_url() ?>/acervo/">Acervo</a></li>
                        <li><a href="<?= home_url() ?>/autore/">Autores</a></li>
                        <li><a href="<?= home_url() ?>/contato/">Contato</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Saiba mais</h4>
                    <ul>
                        <li><a href="<?= home_url() ?>/politica-de-privacidade/#como-comprar">Como comprar?</a></li>
                        <li><a href="<?= home_url() ?>/politica-de-privacidade/#politica-privacidade">Política de privacidade</a></li>
                        <li><a href="<?= home_url() ?>/politica-de-privacidade/#politica-entrega">Políticas de entrega</a></li>
                        <li><a href="<?= home_url() ?>/politica-de-privacidade/#entrega-mundo">Entregas ao redor do mundo</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 footer-newsletter">
                    <h4>Inscreva-se</h4>
                    <div class="col-lg-8">
                        <p>
                            deixe seu email e receba a nossa newsletter mensal!
                        </p>
                        <!-- <form action="" method="post">
                             <input type="email" name="email" />
                             <button type="submit" value="">
                                 <i class="ph ph-caret-right"></i>
                             </button>
                         </form> -->
                        <?= do_shortcode('[contact-form-7 id="158" title="Newsletter"]') ?>

                        <div class="social-links pt-3">
                            <a href="https://web.facebook.com/fenixgaleriadearte" target="_blank" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="https://www.instagram.com/fenixgaleriadearte/" target="_blank" class="instagram"><i class="bx bxl-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 footer-contact text-center">
                    <img title="Logo" alt="Logo" src="<?= get_template_directory_uri() ?>/assets/img/logo-footer.png" />
                    <p>
                        <i class="fa fa-map-marker"></i> Unidade Embu das Artes<br />
														 Travessa Marechal Isidoro Lopes, 10 -<br />
														 Esq. com Largo dos Jesuítas, 241<br />
														 Centro Histórico -Embu das Artes - SP - Brasil<br />
														 <b>Horário de Funcionamento:</b><br />
Sábados, domingos e feriados <br />das 10h30 às 17h30 <br />
Durante a semana, atendimento apenas com horário marcado. <br />
Para agendar um horário, favor nos contatar pelo WhatsApp: <i class="bx bxl-whatsapp"></i> +55 (11)
                        99100-8873


                    </p>
					
					<p>
                        <i class="fa fa-map-marker"></i> Unidade Jardim Paulista <br />
							Alameda Joaquim Eugênio de Lima, 1398 - Jardim Paulista - São Paulo - SP - Brasil<br />
							
                        
                    </p>
					<p>
                        <b>Horário de funcionamento: </b> <br />
                        Terças as sextas feiras das 10h às 18h<br />
                        Sábados das 10h às 16h
                    </p>
                   
				   
                    
                   
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copy">
        <div class="container d-flex align-items-center py-4">
            <div class="me-md-auto text-center text-md-start">
                <div class="copyright">
                    Copyright Ⓒ <?= date('Y') ?> - GALERIA FENIX • Todos os
                    direitos reservados
                </div>
            </div>
            <div class="right">
                <a href="#" target="_blak">
                    <img title="GALERIA FENIX" alt="GALERIA FENIX"
                    src="<?= get_template_directory_uri() ?>/assets/img/logo-header.png"
                    style="width:200px; height:auto;" />
            </div>
        </div>
    </div>
</footer>
<!-- End Footer -->
<!-- <div id="preloader">
    <div>
        <img title="Logo" alt="Logo" src="<?= get_template_directory_uri() ?>/assets/img/logo-header-mobile.png" />
    </div>
    <div></div>
</div> -->
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
<!-- JS Files -->

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/aos/aos.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/vendor/php-email-form/validate.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/js/main.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/js/slick.min.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/js/custom.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/js/custom2.js"></script>
<script src="<?= get_template_directory_uri() ?>/assets/js/jquery.accordionSlider.min.js"></script>
<script src="https://npmcdn.com/flickity@2/dist/flickity.pkgd.js"></script>

<?= wp_footer() ?>
</body>

</html>