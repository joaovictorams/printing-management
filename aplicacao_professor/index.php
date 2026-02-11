<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" media="all" type="text/css" href="./styles/style.css"/>
   <link rel="stylesheet" media="all" type="text/css" href="./styles/conteudo_style.css"/>
   <title>Home</title>
   <script src="./js/menu.js" defer></script>
</head>
<body>
   <header>
      <nav>
         <div class="menu_container">
            <a href="./index.php"><img src="./image/icon-home.svg" alt="Botão home" id="btnHome"></a>

            <div id="divBusca">
               <label for="txtBusca" class="sr-only">Pesquisar arquivo</label>
               <input type="text" id="txtBusca" placeholder="Pesquisar..." aria-label="Pesquisar por título ou assunto"/>
               <img src="./image/icon-lupa.svg" id="btnBusca" alt="Buscar"/>
             </div>

            <ul>
               <li>
                  <a href="./index.php"> Impressos
                  </a>
               </li>
               <li>
                  <a href="./src/page_meus_envios.html"> Meus envios
                  </a>
               </li>
               <li>
                  <a href="./src/enviar_arquivo.html"> Novo envio
                  </a>
               </li>

            </ul>
            <div class="notificacion_profile">
               <a href="./src/notificacoes.html"><img src="./image/icon-notification.svg" alt="Icone de notificação">
               </a>
               <button type="button" class="profile-trigger" onclick="menuDropDown()" aria-label="Abrir menu do perfil">
                  <img src="./image/icon-profile.svg" alt="Icone do perfil">
               </button>
            </div>

         </div>

      </nav>
   </header>
   <!-- menu Drop-Down com informações de login do usuário -->
   <div class="action">
      <div class="profile" onclick="menuDropDown()">
         <img src="./image/icon-profile.svg" alt="Foto do perfil">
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
        $rows = [];
        $errorMessage = null;

        try {
          include "./src/config.php";

          //realiza query de consulta
          $result = $conn->query("SELECT * FROM Arquivo;");
          //guarda essa query na variavel $rows
          $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        } catch (Throwable $exception) {
          $errorMessage = "Não foi possível carregar os impressos agora.";
        }

        $totalCards = 0;

        //array para gerar cards de notificações
        foreach ($rows as $item) {
          //Caso a situação do Documento for 0 (pendente), ele será exibido na home.
          if ($item["situacao"] == "0") {
            $totalCards++;
            ?>
            <article class="container_arquivoRece" data-search="<?= strtolower(trim($item['titulo'] . ' ' . $item['assunto'])) ?>">
              <div class="status_arquivo"></div>
              <div class="identificacao_envio">
                  <div class="ideti_remetente">
                    <img class="icon_person" src = "./image/icons8-pessoa-do-sexo-masculino-90.png" alt="icon do avatar de perfil">
                  </div>
              </div>
              <div class="info_arquivo">
                <div>
                  <h4 class="text_title"><?= htmlspecialchars($item["titulo"]) ?></h4>
                  <h5 class="text_subject"><?= htmlspecialchars($item["assunto"]) ?></h5>
                  <h5 class="text_number_of_pages">N° de cópias: <?= htmlspecialchars($item["qtd_impressao"]) ?></h5>
                </div>
                <h5>Até <?= htmlspecialchars($item["data_entrega"]) ?></h5>
              </div>
            </article>

        <?php }
        }

        if ($errorMessage) { ?>
         <p class="empty_state"><?= htmlspecialchars($errorMessage) ?></p>
      <?php } elseif ($totalCards === 0) { ?>
         <p class="empty_state">Nenhum impresso pendente no momento.</p>
      <?php }
      ?>
   </main>

</body>
</html>
