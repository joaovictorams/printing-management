<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../styles/style.css">
   <title>Notificações</title>
   <script src="../js/menu.js" defer></script>
</head>
<body>
   <header>
      <nav>
         <div class="menu_container">
            <a href="../index.php">
               <img src="../image/icon-home.svg" alt="Botão home" id="btnHome">
            </a>

            <div id="divBusca">
               <input type="text" id="txtBusca" placeholder="Pesquisar..."/>
               <img src="../image/icon-lupa.svg" id="btnBusca" alt="Buscar"/>
             </div>

            <ul>
               <li> 
                  <a href="../src/page_impressos.php"> Impressos 
                  </a>   
               </li>
               <li> 
                  <a href="../src/page_meus_envios.php"> Meus envios 
                  </a>   
               </li>
               <li> 
                  <a href="../src/enviar_arquivo.html"> Novo envio 
                  </a>   
               </li>

            </ul>
            <div class="notificacion_profile">
               <a href="../src/notificacoes.php"><img src="../image/icon-notification.svg" alt="Icone de notificação">
               </a>
               <a href="#"><img src="../image/icon-profile.svg" alt="Icone do perfil">
               </a>
            </div>
            
         </div>
         
      </nav>
   </header>
   <!-- Menu Drop-Down para opções de gerenciamento de login (sair e entrar em um login válido) -->
   <div class="action">
      <div class="profile" onclick="menuDropDown()">
         <img src="../image/icon-profile.svg" alt="">
      </div>
      <div class="menu">
         <h3>Nome do usuário<br><span>Gerenciar conta</span></h3>
         <ul>
            <li><img src="https://img.icons8.com/external-inkubators-detailed-outline-inkubators/344/external-profile-ecommerce-user-interface-inkubators-detailed-outline-inkubators.png" alt=""><a href="#">Criar conta</a></li>
            <li><img src="https://img.icons8.com/ios/344/exit.png" alt=""><a href="#">Sair da conta</a></li>
         </ul>
      </div>
   </div>
   <main>
         <!-- Arquivos que já tiveram resposta da reprografia -->
         <div class="container_notificacoes">
            <?php
            include "./funcoes.php";

            try {
               $row = buscarArquivos("situacao IN ('1', '2')");
            } catch (Throwable $ex) {
               $row = null;
            }

            if ($row === null) { ?>
               <p class="aviso_conteudo">Não foi possível carregar as notificações agora. Tente novamente em alguns instantes.</p>
            <?php } elseif (empty($row)) { ?>
               <p class="aviso_conteudo">Nenhuma notificação por enquanto.</p>
            <?php }

            //array para gerar cards de notificações
            foreach ($row ?: [] as $item) { ?>
               <div class="nova_notificacao">
                  <div class="icon_style">
                     <img src="../image/icon-profile.svg" alt="Avatar do perfil "/>
                     <p><?= e(nomeCategoria($item["categoria"])) ?></p>
                  </div>

                  <div class="info_notificacao">
                     <div class="info_arquivo_style">
                        <h3><?= e($item["titulo"]) ?></h3>
                     </div>
                     <div class="info_arquivo_style">
                        <h4><?= e(nomeSituacao($item["situacao"])) ?><?= $item["situacao"] == "2" && $item["observacao"] ? ": " . e($item["observacao"]) : "" ?></h4>
                     </div>
                  </div>
                  <div class="info_add">
                     <p><?= e(formatarData($item["data_envio"])) ?></p>
                  </div>
               </div>
            <?php }
            ?>
         </div>
   </main>
</body>
</html>