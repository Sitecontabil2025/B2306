<?php require_once("dados.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<?php $json = (isset($url_json)) ? get_materias($url_json) : NULL; ?>
    <?php $json_ler = (isset($url_json_ler)) ? get_materias($url_json_ler) : NULL; ?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <?php $titulo_pagina = (isset($pagina_noticias) && !isset($max)) ? $json[0]->titulo : $titulo_pagina; ?>
    <?php $descricao_pagina = (isset($pagina_noticias) && !isset($max)) ? limitar_texto(strip_tags(html_entity_decode($json[0]->texto)), 300) : $descricao_pagina; ?>
    <title> <?= $escritorio; ?> - <?= $titulo_pagina; ?></title>

    <!-- Arquivos CSS -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css">
    <!-- <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <!-- <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">     -->
    <?= "<style>" ?>
        <?= file_get_contents('assets/css/support.min.css'); ?>
        <?= file_get_contents('assets/css/bootstrap-grid.min.css'); ?>
        <?= file_get_contents('assets/css/style.min.css'); ?>
        <?= file_get_contents('assets/css/owl.carousel.min.css'); ?>
        <?= file_get_contents('assets/css/owl.theme.default.min.css'); ?>
    <?= "</style>" ?>    
    
    <!-- Arquivos JS -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/imgs/favicon.png" type="image/x-icon">

    <!-- SEO metaTags -->
    <meta property="og:title" content="<?= $titulo_pagina; ?>" />
    <meta property="og:description" content="<?= $descricao_pagina; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= $escritorio; ?>" />
    <meta property="og:image" content="assets/imgs/og-img.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="600">
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta http-equiv="content-language" content="pt-BR" />
    <meta name="author" content="<?= $escritorio; ?>" />
    <meta name="contact" content="<?= $email; ?>" />
    <meta name="copyright" content="Copyright (c) <?= date("Y"); ?> - <?= $escritorio; ?>." />
    <meta name="description" content="<?= $descricao; ?>" />
    <meta name="keywords" content="<?= $keywords; ?>" />
    <meta name="resource-type" content="website" />

    <script src="assets/js/jquery.min.js"></script>
</head>

<body>

<!-- whatsapp -->
<style>
.fale { position: fixed; z-index: 100000; left: 0; bottom: 0; padding: 10px;}
.fale a { display: inline-block; width: 50px; height: 50px; border-radius: 50%; box-shadow: 2px 2px 6px rgba(0,0,0,.4); margin-top: 5px; text-align: center; transition: all 200ms;}
.fale a:hover { box-shadow: 2px 4px 6px rgba(0,0,0,.5); transition: all 200ms;}
.fale i { line-height: 50px; font-size: 25px; color: white;}
.fale a.whatsapp { background: #45c153;}
.fale .fale-balao { float: right; text-align: center; line-height: 14px; max-width: 180px; box-shadow: 0 0 5px rgba(0,0,0,.3); position: relative; background: #fff; margin: 12px 0 0 5px; border-radius: 4px; padding: 10px; font-family: sans-serif;}
/* .fale .fale-balao:before, .fale .fale-balao:after { content: ""; position: absolute; width: 0; height: 0; top: 50%; right: -8px; margin-top: -4px; border-style: solid; border-width: 4px 0 4px 8px; border-color: transparent transparent transparent #fff;} */
.fale .fale-balao:before { right: -10px; border-color: transparent transparent transparent rgba(0,0,0,.3); filter: blur(2px);}
</style>

<div class="fale">
<a href="<?= $whatsapp_link ?>" target="_blank" class="whatsapp" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
<!-- <div class="fale-balao">Posso te ajudar?</div> -->
</div>

<script>
document.querySelector(".fale-balao").addEventListener("click", () => document.querySelector(".fale-balao").style.display = "none"); 
</script>

<header class="header position-relative">
    <div class="container">
        <div class="topo line sdw">
            <div class="row align-items-center">
                <div class="col-lg-auto d-flex justify-content-center justify-content-lg-start">
                    <nav class="text-align-center">
                        <a class="d-lg-none botao-responsivo"> <i class="fa fa-lg fa-fw fa-bars pull-right"></i> Menu principal </a>
                        <ul class="d-none d-lg-flex flex-wrap align-items-center main-menu">
                            <li><a href="index.php"> Home </a></li>
                            <li><a href="empresa.php"> Empresa </a></li>
                            <li><a href="servicos.php"> Serviços </a></li>
                            <li><a href="lgpd.php"> LGPD </a></li>
                            <li><a href="fale-conosco.php"> Contato </a> </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg">
                    <nav class="text-align-center">
                        <ul class="d-none d-lg-flex flex-wrap align-items-center justify-content-center justify-content-lg-end main-menu">
                            <!-- <li class="abre">
                                <a style="cursor: default;"> serviços dominio <i class="fas fa-angle-down"></i> </a>
                                <ul class="sm">           
                                    <li><a href="#"> nome serviço </a> </li>
                                    <li><a href="#"> nome serviço </a> </li>
                                </ul>
                            </li> -->
                            <a class="sear fa fa-search" href="javascript:janela_modal('#modal_search')"> </a>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10 container text-align-center">
        <img class="logo" src="assets/imgs/logo.png" alt="">
    </div>
    <!-- <div class="zero"></div> -->

    <div class="banner">      
        <div class="banner-foto" style="background-image:url(assets/imgs/b1.jpg);" data-cycle-fx=tileSlide data-cycle-tile-count=8> </div>
        <!-- <div class="banner-foto" style="background:url(assets/imgs/b2.jpg) left top; background-size :cover;" data-cycle-fx=tileSlide data-cycle-tile-count=8> </div> -->
    </div>
    
    <?php if (isset($index)) : ?>
        <div class="altura last d-flex flex-column align-items-center justify-content-center">
            <div class="container">
                <div class="align-items-center text-align-center my-8">     
                <!-- Caso queria carousel: owl-slogan owl-carousel -->
                    <div class="owl-theme owl-slogan owl-carousel cor">
                        <div>
                            <h2 class="mb-0 mt-3" style="word-break: break-word;">Bem-vindo ao nosso site. </h2>
                            <h5 class="font-weight-400 mt-0 mb-6"> Encontre tudo o que precisa em um escritório de contabilidade! <br> No mercado obtendo soluções pontuais. </h5>
                        </div>
                        <div>
                            <h2 class="mb-0 mt-3" style="word-break: break-word;">Impulsionando seu negócio.</h2>
                            <h5 class="font-weight-400 mt-0 mb-6">Descubra soluções contábeis personalizadas para o sucesso da sua empresa.</h5>
                        </div>
                        <div>
                            <h2 class="mb-0 mt-3" style="word-break: break-word;">Contabilidade confiável e estratégica.</h2>
                            <h5 class="font-weight-400 mt-0 mb-6">Focados no crescimento do seu negócio. Conte com nossa expertise financeira e alcance novos patamares.</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div id="modal">
        <div class="janela_modal" id="modal_search">
        <h2 class="display-3 font-weight-600 my-1 cor-c2"> <span class="font-weight-300 cor"> Busca </span> Google </h2>
            <form class="search" name="busca" action="https://www.google.com.br/search" method="get" target="_blank">
                <div class="d-flex flex-wrap">
                    <input type="search" name="q" placeholder="Faça sua pesquisa" required="" size="40">
                        <button> Buscar </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!isset($index)) : ?>
    <style>
        .rectangle{ display: none !important; }
        .altura{ min-height: auto !important; }
        .last{ display: none !important; }
        .logo{ display: none !important; }
        /* .line{ margin-bottom: 100px !important; } */
        .banner-foto{background: linear-gradient(135deg, #5B2894 0%, #5B2894 45%, #8655be 45%, #8655be 100%) !important; }
        .banner:before{ display: none !important; }
    </style>
    <?php endif; ?>

</header>