<?php
$titulo_pagina = "Conheça nossa Empresa";
$descricao_pagina = "Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.";
?>

<?php include_once('header.php'); ?>

<article class="background-white">

<div class="container"> <a id="form"></a>
    <div class="row">
        <div class="col-lg-5 mt-5 mb-4 mb-lg-0">
            <div class="bkg-bs2 cor p-2 p-lg-6 text-align-justify text-align-lg-left d-flex flex-column align-items-start" style="border-radius: 5px;">
                <h4 class="font-weight-300"> Tem alguma dúvida? </h4>
                <h2 class="display-4 font-weight-500"> Fale <span class="font-weight-800">conosco agora </span></h2>
                <p class="m-0"> Mande uma mensagem diretamente para nosso WhatsApp e vamos conversar sobre o seu caso. Você também pode nos enviar um e-mail direto usando o formulário. </p>
                <p class="mb-0"> <a href="<?= $whatsapp_link ?>" target="_blank" class="bt bt-bwv text-transform-uppercase mb-0 cor-c2" style="font-variant: small-caps;"> <i class="mr-1 fab fa-fw fa-whatsapp"></i> <small> WhatsApp </small> </a> </p>
                <p class="mb-0"> <a href="tel:55<?= str_replace(array('(',')',' ','-','.'), "", $telefone) ?>" target="_blank" class="bt bt-bwv text-transform-uppercase mb-0 cor-c2" style="font-variant: small-caps;"> <i class="mr-1 fas fa-fw fa-phone-volume"></i> <small> Ligar </small> </a> </p>
            </div>
        </div>
        <div class="col-lg-7 mt-5">
            <div class="offset-lg-1">
                <h4 class="font-weight-300 mb-1"> Entre em <span class="font-weight-700">contato </span> e faça uma <span class="font-weight-700">parceria </span>de sucesso! </h4>
                <h2 class="font-weight-300"> Interessado em nossos <span class="font-weight-700"> serviços</span>?</h2> 
                <?php require_once("contato.php"); ?>
            </div>
        </div>
    </div>
</div>

</article>

<?php include_once('footer.php'); ?>