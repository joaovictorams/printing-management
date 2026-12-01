<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" media="all" type="text/css" href="./styles/style.css"/>
   <link rel="stylesheet" media="all" type="text/css" href="./styles/conteudo_style.css"/>
   <title>Aguardando impressão</title>
   <script src="./js/menu.js" defer></script>
</head>
<body>
   <header>
      <nav>
         <div class="menu_container">
            <a href="./index.php"><img src="./image/icon-home.svg" alt="Botão home" id="btnHome"></a>

            <div id="divBusca">
               <input type="text" id="txtBusca" placeholder="Pesquisar..."/>
               <img src="./image/icon-lupa.svg" id="btnBusca" alt="Buscar"/>
             </div>

            <ul>
               <li> 
                  <a href="./src/page_impressos.php"> Impressos
                  </a>   
               </li>
               <li> 
                  <a href="./src/page_meus_envios.php"> Meus envios 
                  </a>   
               </li>
               <li> 
                  <a href="./src/enviar_arquivo.html"> Novo envio 
                  </a>   
               </li>

            </ul>
            <div class="notificacion_profile">
               <a href="./src/notificacoes.php"><img src="./image/icon-notification.svg" alt="Icone de notificação">
               </a>
               <img src="./image/icon-profile.svg" alt="Icone do perfil" onclick="menuDropDown()">
            </div>
            
         </div>
         
      </nav>
   </header>
   <!-- menu Drop-Down com informações de login do usuário -->
   <div class="action">
      <div class="profile" onclick="menuDropDown()">
         <img src="./image/icon-profile.svg" alt="">
      </div>
      <div class="menu">
         <h3>Nome do usuário<br><span>Gerenciar conta</span></h3>
         <ul>
            <li><img src="https://img.icons8.com/external-inkubators-detailed-outline-inkubators/344/external-profile-ecommerce-user-interface-inkubators-detailed-outline-inkubators.png" alt=""><a href="#">Criar conta</a></li>
            <li><img src="https://img.icons8.com/ios/344/exit.png" alt="Sair da Conta"><a href="#">Sair da conta</a></li>
         </ul>
      </div>
   </div>

   <main>
      <?php
        include "./src/funcoes.php";

        //arquivos que ainda não foram impressos
        listarArquivos("situacao = '0'", [], "./", "Nenhum arquivo aguardando impressão.");
      ?>
   </main>

</body>
</html>