<?php
   include "./funcoes.php";

   $id = (int) ($_GET["id"] ?? 0);
   $arquivo = null;
   $erroBanco = false;

   try {
      $arquivo = $id ? buscarArquivo($id) : null;
   } catch (Throwable $ex) {
      $erroBanco = true;
   }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Arquivo impresso</title>
   <link rel="stylesheet" href="../styles/style.css">
   <script>if (localStorage.getItem('menuLateral') === 'fechado') document.documentElement.classList.add('menu-fechado');</script>
   <link rel="stylesheet" href="../styles/style_page_impressos.css">
   <script src="../js/menu.js" defer></script>
   <script src="../js/profile.js" defer></script>
   <script src="../js/popup_page_impresso.js" defer></script>
</head>
<body>
   <header>
      <nav>
         <div class="menu_container">
            <img src="../image/icon-menu-hamburguer.svg" alt="Menu lateral - hamburguer" id="btnMenu"/>

            <div id="menu" class="menu effect">
               <nav>
                  <ul>
                     <li>
                        <a href="../index.php"> <img src="../image/icon-recebidos.svg" alt="Icone de recebidos">
                           Recebidos
                        </a>
                     </li>
                     <li>
                        <a href="../src/prova.php">
                           <img src="../image/icon-prova.svg" alt="Icone de prova"/>
                           Prova
                        </a>
                     </li>
                     <li>
                        <a href="../src/atividade.php">
                           <img src="../image/icon-atividade.svg" alt="Icone de atividades"/>
                           Atividade
                        </a>
                     </li>
                     <li>
                        <a href="../src/apostila.php">
                           <img src="../image/icon-apostila.svg" alt="Icone de apostilas"/>
                           Apostila
                        </a>
                     </li>
                     <li>
                        <a href="../src/impressos.php">
                           <img src="../image/icon-impressos.svg" alt="Icone de impressos"/>
                           Impresso
                        </a>
                     </li>
                     <li>
                        <a href="../src/nao_impresso.php">
                           <img src="../image/icon-naoImpresso.svg" alt="Icone de não impressos"/>
                           Não impresso
                        </a>
                     </li>
                  </ul>
                   
                  <div>
                     <img src="../image/buuton-close.svg" alt="butão voltar" id="btnClose"/>
                  </div>
               </nav>
           </div>

            <div id="divBusca">
               <input type="text" id="txtBusca" placeholder="Pesquisar..."/>
               <img src="../image/icon-lupa.svg" id="btnBusca" alt="Buscar"/>
             </div>

            <ul>
               <li> 
                  <a href="../index.php"> <img src="../image/icon-home.svg" alt="Icone da home-page"> 
                  </a>   
               </li>
               <li> 
                  <a href="../src/notificacoes.html"><img src="../image/icon-notification.svg" alt="Icone de notificação">
                  </a>
               </li>
               <li>
                  <a href="#"><img src="../image/icon-profile.svg" alt="Icone do perfil">
                  </a>
               </li>
            </ul>
         </div>
         
      </nav>
   </header>

   <!-- menu Drop-Down com informações de login do usuário -->
   <div class="action">
      <div class="profile" onclick="menuDropDown()">
         <img src="../image/icon-profile.svg" alt="">
      </div>
      <div class="menu_perfil">
         <h3>Nome do usuário<br><span>Gerenciar conta</span></h3>
         <ul>
            <li><img src="https://img.icons8.com/external-inkubators-detailed-outline-inkubators/344/external-profile-ecommerce-user-interface-inkubators-detailed-outline-inkubators.png" alt=""><a href="#">Criar conta</a></li>
            <li><img src="https://img.icons8.com/ios/344/exit.png" alt=""><a href="#">Sair da conta</a></li>
         </ul>
      </div>
   </div>
   <main>
      <div class="content_container">
         <?php if ($erroBanco) { ?>
            <p class="aviso_conteudo">Não foi possível carregar o arquivo agora. Tente novamente em alguns instantes.</p>
         <?php } elseif (!$arquivo) { ?>
            <p class="aviso_conteudo">Arquivo não encontrado.</p>
         <?php } else { ?>
         <div class="info_arquivo">
            <h2>Título: <?= e($arquivo["titulo"]) ?></h2>
            <div class="div_info">
               <div class="info_remetente">
                  <img src="../image/icons8-pessoa-do-sexo-masculino-90.png" alt="Ícone de avatar do perfil">
                  <div>
                     <h3>Nome do Professor remetente</h3>
                     <h4>example@ifba.edu.br</h4>
                  </div>
                  
               </div>
               <div class="info_limites">
                  <h4>Prazo estipulado: <?= e(formatarData($arquivo["data_entrega"])) ?></h4>
                  <h4>Número de cópias: <?= e($arquivo["qtd_impressao"]) ?> (<?= e($arquivo["cor"]) ?>)</h4>
               </div>
            </div>
            
            <h3>Assunto: <?= e($arquivo["assunto"]) ?></h3>
            <div class="style_icon_arquivo">
               <a href="../../uploads/<?= rawurlencode($arquivo["nome"]) ?>" target="_blank" title="Abrir o PDF">
                  <img src="../image/icon_pdf.png" alt="Abrir o PDF do arquivo impresso" class="img_arquivo_recebido">
               </a>
            </div>

            <button class="btn_confirme" value="btn_confirme" name="btn_confirme" id="btn_confirme">Confirmar entrega</button>
         </div>
         <?php } ?>
      </div>
   </main>

   <!-- Popup para negação de impressão -->
   <div class="div_popup">
      <div class="popup">
         <div class="popup_close"> X </div>
         <div class="popup_container">
            <h3>Para confirmar a entrega informe a senha de usuário</h3>
            <h4>Usuário: Nome do usuário</h4>
            <h4>SIAP: 0000000</h4>
            <form method="POST">
               <input type="password" placeholder="Insira sua senha aqui" name="mensagem_esclarecimento" id="senha_usuario"/>

               <button type="submit" name="Confirmar" value="Confirmar" class="popup_button" id="confirmar">Confirmar</button>
            </form>
         </div>
      </div>
   </div>
</body>
</html>