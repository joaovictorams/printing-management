<?php
// Funções usadas pelas páginas do funcionário que listam e mostram arquivos.
// Situação do arquivo no banco: "0" aguardando impressão, "1" impresso, "2" impressão negada.

//faz o mysqli lançar exceções, assim uma falha no banco não derruba a página inteira
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

//escapa o texto vindo do banco antes de colocar no HTML
function e($valor) {
   return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

//abre a conexão uma vez só por página (o config.php usa define, que não pode rodar duas vezes)
function conexao() {
   static $conn = null;
   if ($conn === null) {
      include __DIR__ . "/config.php";
   }
   return $conn;
}

//busca os arquivos; $condicao é um trecho fixo de SQL e os valores entram por parâmetro
function buscarArquivos($condicao = "", $valores = []) {
   $sql = "SELECT * FROM arquivo" . ($condicao ? " WHERE $condicao" : "") . " ORDER BY id_arquivo DESC;";
   $consulta = conexao()->prepare($sql);
   if ($valores) {
      $consulta->bind_param(str_repeat("s", count($valores)), ...$valores);
   }
   $consulta->execute();

   return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
}

//busca um arquivo pelo id; devolve null se não existir
function buscarArquivo($id) {
   $row = buscarArquivos("id_arquivo = ?", [(string) (int) $id]);
   return $row ? $row[0] : null;
}

//data do banco (aaaa-mm-dd) no formato dd/mm/aaaa
function formatarData($data) {
   $partes = explode("-", (string) $data);
   if (count($partes) != 3) {
      return $data ? $data : "sem data";
   }
   return $partes[2] . "/" . $partes[1] . "/" . $partes[0];
}

function nomeCategoria($categoria) {
   $nomes = ["prova" => "Prova", "atividade" => "Atividade", "apostila" => "Apostila"];
   return isset($nomes[$categoria]) ? $nomes[$categoria] : "Arquivo";
}

//classe que muda a cor da faixa do card conforme a situação ou o prazo
function classeStatus($item) {
   if ($item["situacao"] == "1") return "status_impresso";
   if ($item["situacao"] == "2") return "status_nao_impresso";

   $prazo = strtotime((string) $item["data_entrega"]);
   if ($prazo && $prazo - strtotime("today") <= 2 * 24 * 60 * 60) return "status_prazo_proximo";

   return "";
}

//monta a lista de cards; $base é o caminho até a raiz da aplicação ("./" ou "../")
function listarArquivos($condicao, $valores, $base, $mensagemVazia) {
   try {
      $row = buscarArquivos($condicao, $valores);
   } catch (Throwable $ex) { ?>
      <p class="aviso_conteudo">Não foi possível carregar os arquivos agora. Tente novamente em alguns instantes.</p>
      <?php return;
   }

   if (empty($row)) { ?>
      <p class="aviso_conteudo"><?= e($mensagemVazia) ?></p>
      <?php return;
   }

   //array para gerar cards dos arquivos
   foreach ($row as $item) {
      //arquivo impresso abre a página de entrega; os outros, a página do arquivo recebido
      $pagina = $item["situacao"] == "1" ? "arquivo_impresso.php" : "arquivo_recebido.php"; ?>

      <div class="container_arquivoRece">
         <div class="status_arquivo <?= classeStatus($item) ?>">

         </div>

         <a href="<?= $base ?>src/<?= $pagina ?>?id=<?= (int) $item["id_arquivo"] ?>">
            <div class="identificacao_envio">
               <div class="ideti_remetente">
                  <img class="icon_person" src = "<?= $base ?>image/icons8-pessoa-do-sexo-masculino-90.png" alt="icon do avatar de perfil">

                  <span>
                     <h5 class="nonme_usuario">Nome do professor</h5>
                     <h5 class="email_remetenye"> email@ifba.edu.br </h5>
                  </span>
               </div>

               <span><?= e(nomeCategoria($item["categoria"])) ?></span>
            </div>

            <div class="info_arquivo">
               <div>
                  <h4 class="text_title"><?= e($item["titulo"]) ?></h4>
                  <h5 class="text_subject">Assunto: <?= e($item["assunto"]) ?></h5>
                  <h5 class="text_number_of_pages">N° de copias: <?= e($item["qtd_impressao"]) ?> (<?= e($item["cor"]) ?>)</h5>
                  <h5>Até <?= e(formatarData($item["data_entrega"])) ?></h5>
               </div>
            </div>
         </a>
      </div>
   <?php }
}
