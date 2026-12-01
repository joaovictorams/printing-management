<?php
   include "./funcoes.php";

   $id = (int) ($_GET["id"] ?? 0);
   $arquivo = null;
   $erroBanco = false;

   try {
      // botões "Impressão concluída" e "Negar impressão"
      if ($_SERVER["REQUEST_METHOD"] === "POST" && $id) {
         $acao = $_POST["acao"] ?? "";

         if ($acao === "concluir") {
            $stmt = conexao()->prepare("UPDATE arquivo SET situacao = '1' WHERE id_arquivo = ? AND situacao = '0';");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: arquivo_impresso.php?id=" . $id);
            exit;
         }

         if ($acao === "negar") {
            $motivo = trim($_POST["mensagem_esclarecimento"] ?? "");
            $motivo = function_exists("mb_substr") ? mb_substr($motivo, 0, 255) : substr($motivo, 0, 255);
            $stmt = conexao()->prepare("UPDATE arquivo SET situacao = '2', observacao = ? WHERE id_arquivo = ? AND situacao = '0';");
            $stmt->bind_param("si", $motivo, $id);
            $stmt->execute();
            header("Location: nao_impresso.php");
            exit;
         }
      }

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
   <title>Arquivo recebido</title>
   <link rel="stylesheet" href="../styles/style.css">
   <script>if (localStorage.getItem('menuLateral') === 'fechado') document.documentElement.classList.add('menu-fechado');</script>
   <link rel="stylesheet" href="../styles/style_page_recebido.css">
   <script src="../js/menu.js" defer></script>
   <script src="../js/profile.js" defer></script>
   <script src="../js/popup_page_recebido.js" defer></script>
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
         <div calss="arquivo_recebido">
            <a href="../../uploads/<?= rawurlencode($arquivo["nome"]) ?>" target="_blank" title="Abrir o PDF">
               <img src="../image/icon_pdf.png" alt="Abrir o PDF do arquivo recebido para impressão">
            </a>
         </div>
   
         <div class="info_arquivo">
            <h2>Título: <?= e($arquivo["titulo"]) ?></h2>
            <h3>Assunto: <?= e($arquivo["assunto"]) ?></h3>
            
            <div class="info_limites">
               <h4>Prazo estipulado: <?= e(formatarData($arquivo["data_entrega"])) ?></h4>
               <h4>Número de cópias: <?= e($arquivo["qtd_impressao"]) ?> (<?= e($arquivo["cor"]) ?>)</h4>
            </div>
            
            <div class="info_remetente">
               <h4>Nome do Professor remetente</h4>
               <h4>example@ifba.edu.br</h4>
            </div>

            <?php if ($arquivo["situacao"] == "0") { ?>
               <button class="btn_negar" name="btn_negar" id="btn_negar">Negar impressão</button>
               <form method="POST" class="form_concluir">
                  <input type="hidden" name="acao" value="concluir">
                  <button type="submit" class="btn_concluido" name="btn_concluido" id="btn_concluido">Impressão concluída</button>
               </form>
            <?php } elseif ($arquivo["situacao"] == "2") { ?>
               <h4 class="aviso_negado">Impressão negada<?= $arquivo["observacao"] ? ": " . e($arquivo["observacao"]) : "" ?></h4>
            <?php } ?>
         </div>
         <?php } ?>
      </div>
   </main>

   <!-- Popup para negação de impressão -->
   <div class="div_popup">
      <div class="popup">
         <div class="popup_close"> X </div>
         <div class="popup_container">
            <h3>Qual o motivo da sua rejeição a essa impressão?</h3>
            <form method="POST">
               <input type="hidden" name="acao" value="negar">
               <textarea name="mensagem_esclarecimento" id="mensagem_esclarecimento" cols="30" rows="10" maxlength="255" required></textarea>

               <button type="submit" name="enviar" value="Enviar" class="popup_button" id="enviar">Enviar</button>
            </form>
         </div>
      </div>
   </div>
</body>
</html>