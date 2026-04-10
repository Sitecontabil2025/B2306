<?php
$titulo_pagina = "Bem-vindo ao nosso website";
$descricao_pagina = "Somos uma empresa de terceirização de serviços de contabilidade, constituída por profissionais com larga experiência nas áreas em que atuamos: Contábil - Tributária - Fiscal e Trabalhista.";
$index = true;
?>
<?php include_once('header.php'); ?>

<section class="bkg">

    <div class="container pt-5">
        <div class="text-align-center mb-5">
            <h5 class="mb-0 font-weight-400"> Nossos </h5>
            <h2 class="desk"> Utilitários</h2> 
        </div>

        <div class="my-5 owl-cliente owl-carousel">
            <div class="position-relative text-align-center">
                <i class="fas fa-table fa-fw utilitarios m-auto"></i></p>
                <p style="font-size:22px" class="px-2"><a href="tabelas.php" target="_self"><strong>Tabelas</strong><br> Práticas</a></p>
            </div>
            <div class="position-relative text-align-center">
                <i class="far fa-calendar-alt fa-fw utilitarios m-auto"></i></p>
                <p style="font-size:22px" class="px-2"><a href="agendas.php" target="_self"><strong>Agendas</strong><br> de Obrigações</a></p>
            </div>
            <div class="position-relative text-align-center">
                <i class="fas fa-folder-open fa-fw utilitarios m-auto"></i></p>
                <p style="font-size:22px" class="px-2"><a href="modelos-documentos.php" target="_self"><strong>Modelos</strong><br> de Documentos</a></p>
            </div>
            <div class="position-relative text-align-center">
                <i class="fas fa-file fa-fw utilitarios m-auto"></i>
                <p style="font-size:22px" class="px-2"><a href="formularios.php" target="_self"><strong>Formulários</strong><br> Diversos</a></p>
            </div>
        </div>
    </div>
    <div class="bkg-b1">
        <div class="container py-5 text-align-center cor">
            <h2 class="linha mb-7"> Nossa Empresa </h2>
            <p>Contratando nossa contabilidade suas obrigações ficam garantidas e você pode economizar mais do que imagina com custos contábeis. Invista em você e no seu negócio e deixe a contabilidade com a gente.</p>
            <p>Em nosso escritório, abrimos sua empresa analisando as informações cedidas por você para sabermos em qual tributação que melhor se encaixa ao seu futuro negócio (e não tem problema se você não souber, nossos consultores são capacitados e estarão ao seu auxílio).</p>
            <p>Para abrir sua empresa, o processo é bem simples: Preencha nossos formulários e depois disso é só aguardar o contato da nossa equipe e enviar os documentos necessários para a conclusão da abertura.</p>
        </div>
    </div>

    <div class="position-relative faixa" style="background-image:url('assets/imgs/b2.jpg'); background-size:cover; background-position: center;">
        <div class="container py-6">
            <div class="row cor justify-content-center py-4">
                <div class="col-lg-6">
                    <h1>Entre em contato <br> conosco:</h1>
                </div>
                <div class="col-lg-6">
                    <h1> <?= $whatsapp ?> <br> <?= $telefone ?> </h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container text-align-center">
        <h2 class="cor-c2 pt-4">Nossas <span class="borda-baixo2">Notícias Empresariais</span></h2>

        <p class="font-weight-600 py-2">Acompanhe em nosso site as últimas e principais notícias sobre contabilidade e negócios. <br> Entrevistas, análises, destaques, opiniões e muito mais.</p>
    </div>

    <div class="container">
        <div class="row">
            <?php $dados = get_materias('https://sitecontabil.com.br/json/?db=sc_noticias&limite=4'); ?>
            <?php foreach($dados as $item): ?>
            <div class="col-lg col-md-6 d-flex my-1">
                <div class="box d-flex flex-column justify-content-between p-2">
                    <div class="">
                        <h5 class="mb-2 cor-c2"> <?= limitar_texto($item->titulo, 100)?> </h5>
                        <p class="m-0"> <i class="far fa-clock fa-fw"></i> [<strong><?= mostra_data($item->pubdate, '%d de %B de %Y'); ?></strong>] </p>
                    </div>
                    <p class="text-align-left"> <?= limitar_texto(strip_tags(html_entity_decode($item->texto)), 100); ?> </p>
                    <a class="bt bt-b2v mx-2 text-align-center" href="noticias-ler.php?id=<?= $item->id ?>">Acessar</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <div class="text-align-center">
            <a class="bt bt-b2 my-6" href="noticias.php" target="_self"> Confira nossas notícias </a>
        </div>
    </div>

    <div class="container bkg-b2 cor" style="border-radius:60px">
        <div class="p-5">
            <h4 class="mb-0">Atuações</h4>
            <h2 class="mt-0">Estamos sempre atentos e estruturados, para oferecer aos nossos clientes, toda segurança necessária.</h2>
            <p>Nossa equipe está pronta para auxiliar sua empresa em seu crescimento e fortalecimento tributário e financeiro com o objetivo de buscar maior qualidade.</p>
            <p>Auxílio técnico dentro de nossa área de conhecimentos especializados, principalmente em questões contábeis, fiscais (pessoa física e jurídica), para atendimento das necessidades da empresa.</p>
            <p>Sabemos que agilidade aliada ao bom assessoramento é o que faz a diferença nos dias de hoje.</p>
            <a class="bt bt-bwv" href="empresa.php">Saiba Mais</a>
        </div>
    </div>

    <div class="container pt-10 pb-5 text-align-center">
        <h2 class="maintitle mt-0 cor-c2">
            Venha para o <?= "$escritorio"; ?>
            <small class="d-block font-weight-300" style="font-size: 20px;">Escolha o <?= "$escritorio"; ?> e dê adeus às preocupações com contabilidade.</small>
        </h2>
        <div class="row my-8">
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola position-relative"><p class="bola m-auto font-weight-800">1</p></div>
                <p class="px-2">Inicie o cadastro enviando seus documentos</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-2 position-relative"><p class="bola m-auto font-weight-800">2</p></div>
                <p class="px-2">Entraremos em contato e analisaremos qual a sua necessidade</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-2 position-relative"><p class="bola m-auto font-weight-800">3</p></div>
                <p class="px-2">Nós fazemos a transferência contábil com o seu contador para você!</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-3 position-relative"><i class="fas fa-check fa-fw bola-2 m-auto"></i></div>
                <p class="px-2">Pronto! Sua empresa sempre em dia e com uma contabilidade completa.</p>
            </div>
        </div>
        <a href="<?= $whatsapp_link ?>" class="bt bt-b2v mt-0 font-weight-800" target="_blank">Fale Conosco</a>
    </div>

</section>

<?php include_once('footer.php'); ?>

