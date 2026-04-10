<footer class="bkg">

    <!-- ebook -->
    <!-- <div class="container py-5 mb-2">
        <div class="row align-items-center">
            <div class="col-lg">
                <img src="assets/imgs/h4.png" alt="" width="100%" height="350px" style="object-fit: contain;">
            </div>
            <div class="col-lg-7">
                <h3 class="mb-1 font-weight-400"> Baixe <strong> gratuitamente </strong> nossos materiais exclusivos! </h3>
                <h2 class="cor-c2 mb-4"> Cadastre-se e receba nossos materiais</h2>
                
                <h5 class="font-weight-400 mb-1 mt-2"> Em nossa empresa, sempre nos preocupamos em atender todas suas <span class="cor-c2 font-weight-700">necessidades</span> </h5>
                <a href="ebook" target="_blank" class="bt bt-b2 my-1 text-transform-uppercase">Acesse nossos materiais</a>
            </div>
        </div>
    </div> -->

    <div class="rodape rodape-r2 py-8 mt-3">
        <div class="container py-10">
            <div class="row">
                <div class="col-lg">

                </div>
                <div class="col-lg cor text-align-center">
                    <h4> Você pode trocar de contabilidade quando quiser. Não é necessário finalizar o ano fiscal, e não tem nenhum custo. </h4>
                    <p> Tem alguma dúvida sobre por que você deve nos contratar? <strong> Fale com um dos nossos contadores experts:</strong> </p>
                    <p class="mb-0"> <a href="fale-conosco.php" class="bt bt-bw text-transform-uppercase mb-0" style="font-variant: small-caps;"> <i class="mr-1 fas fa-fw fa-phone-volume"></i> <small> <strong> Ligamos</strong> para você </small> </a> </p>
                </div>
            </div>
        </div>
    </div>

    <div class="position-relative bkg-b1">
        <!-- newsletter -->
        <!-- <div class="container rectangle p-4">
            <div class="row">
                <div class="col-lg d-flex flex-column justify-content-center">
                    <h3 class="mb-1 font-weight-400"> Cadastre  <strong>  seu email  </strong> e receba</h3>
                    <h2 class="mb-0"> Nossas <strong>Newsletters</strong></h2>
                </div>
                <div class="col-lg-7 d-flex flex-column justify-content-center">
                    <h5 class="font-weight-400 mb-1 mt-2"> Fique atento as novidades do mundo empresarial! </h5>
                    <form class="ebook width-100" name="" action="/newsletter/cadastro/index.php" method="post" target="_blank">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="d-flex flex-grow-1 ebook-borda">
                                <i class="ebook-icone fas fa-user-check"></i>
                                <input type="text" name="nome_user" placeholder="Digite seu nome" required="">
                            </div>
                            <div class="d-flex flex-grow-1 ebook-borda">
                                <i class="ebook-icone fas fa-envelope-open"></i>
                                <input type="email" name="email_user" placeholder="Digite seu email" required="">
                            </div>
                        </div>
                        <div>
                            <button class="bt bt-b1 my-1 text-transform-uppercase" name="send" type="submit"> <i class="fas fa-check"></i> Cadastrar </button>
                            <button class="bt bt-b1 my-1 text-transform-uppercase" name="reset" type="reset"> <i class="fas fa-times"></i> Limpar </button>
                        </div>
                    </form>
                    <p class="m-0"> <small> <em> *Suas informações não serão utilizadas para envio de qualquer tipo de mensagem de SPAM. </em> </small></p>
                </div>
            </div>
        </div> -->

        <div class="container py-6">
            <div class="row cor justify-content-center">
                <div class="col-lg-3 d-flex align-items-center">
                    <div class="logo2">
                        <a href="index.php" target="_self"> <img src="assets/imgs/logo.png" alt=""> </a>
                        <div class="d-flex mt-3 justify-content-center">
                            <?php if(isset($facebook) && !empty($facebook)): ?><a href="<?= $facebook; ?>" target="_blank" class="p-2 p-lg-0 social mx-1 social-fb fab fa-fw fa-facebook-f"> </a><?php endif; ?>
                            <?php if(isset($twitter) && !empty($twitter)): ?><a href="<?= $twitter; ?>" target="_blank" class="p-2 p-lg-0 social mx-1 social-tw fab fa-fw fa-twitter"> </a><?php endif; ?>
                            <?php if(isset($instagram) && !empty($instagram)): ?><a href="<?= $instagram; ?>" target="_blank" class="p-2 p-lg-0 social mx-1 social-ig fab fa-fw fa-instagram"> </a><?php endif; ?>
                            <?php if(isset($linkedin) && !empty($linkedin)): ?><a href="<?= $linkedin; ?>" target="_blank" class="p-2 p-lg-0 social mx-1 social-in fab fa-fw fa-linkedin-in"> </a><?php endif; ?>
                        </div>
                    </div>
                    <!-- <h4 class="my-2 text-align-center"> Caro empreendedor! <span class="d-block h6 font-weight-400 mt-1"> Temos soluções pontuais para o seu negócio! </span> <span class="cor-c0 text-transform-uppercase font-weight-500 h2 d-block mt-2"> Qual a sua necessidade? </span></h4> -->
                </div>
                <div class="col-lg-3 offset-lg-1 mt-lg-0 mt-4 text-align-justify">
                    <h3 class="font-weight-400 mb-0 cor-c3">Endereço</h3>
                    <p class="d-flex align-items-baseline"> <?= $endereco ?> – <?= $bairro ?> <br> <?= $cidade ?> – <?= $cep ?> </p>
                </div>
                <div class="col-lg-2 mt-lg-0 mt-4">
                    <h3 class="font-weight-400 mb-0 cor-c3">Contato</h3>
                    <p class="mb-0 d-flex align-items-center"> <i class="mr-1 fas fa-fw fa-phone"></i> <a href="tel:55<?= str_replace(array('(',')',' ','-','.'), "", $telefone) ?>"> <span> <?= $telefone ?>  </span></a> </p>
                    <p class="d-flex align-items-center"> <i class="mr-1 fab fa-fw fa-whatsapp"></i> <a href="<?= $whatsapp_link ?>" target="_blank"> <span> <?= $whatsapp ?> </span> </a> </p>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <h3 class="font-weight-400 mb-0 cor-c3">E-mail</h3>
                    <p class="mb-0 d-flex align-items-center"> <i class="mr-1 fas fa-fw fa-envelope"></i> <a href="mailto:<?= $email ?>"> <?= $email ?> </a> </p>
                    <p class="d-flex align-items-center"> <i class="mr-1 fas fa-fw fa-file"></i> <?= $crc ?> </p>
                </div>
            </div>
        </div>
    </div>
    <div class="bkg-b2">
        <div class="container py-1 position-relative align-items-center ">
            <p class="m-0 text-align-center cor" style="vertical-align: text-bottom;"> Copyright <i class="far fa-copyright"></i> <?= date('Y'); ?> <a href="https://sitecontabil.com.br/modelos" target="_blank" rel="noopener noreferrer"> <img src="https://sitecontabil.com.br/imgs/logo-sc-b.png" width="20px" alt="" class="position-relative" style="top: 4px;"> Design e desenvolvimento </a> | <strong> <?= $escritorio ?> </strong></p>
        </div>
    </div>

</footer>

<!-- Arquivos JS -->
<script src="assets/js/jquery.mask.js"></script>
<script src="assets/js/cycle2.js"></script>
<script src="assets/js/cycle2.tile.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/scripts.js"></script>
<script src="assets/js/cookie.min.js" data-cor="#000" data-position="right"></script>

<script>
//AOS
AOS.init();
</script>

</body>
</html>

