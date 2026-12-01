<?php
    include "funcoes.php";

    // mostra um aviso e volta para a página indicada
    function avisar($mensagem, $destino) {
        echo "<script>
              alert(" . json_encode($mensagem) . ");
              window.location.href = " . json_encode($destino) . ";
              </script>";
        exit;
    }

    // verificação de arquivo existente no input de upload de arquivos PDF
    if (!isset($_POST['submit'])) {
        avisar("Nenhum arquivo foi enviado.", "enviar_arquivo.html");
    }

    // Capitura dos dados informados
    $titulo = trim($_POST["titulo"] ?? "");
    $assunto = trim($_POST["assunto"] ?? "");
    $categoria = $_POST["categoria"] ?? "";
    $cor = ($_POST["cor"] ?? "") === "Colorido" ? "Colorido" : "Preto e Branco";
    $nCopias = (int) ($_POST["nCopias"] ?? 0);
    $dataEntrega = $_POST["data_entrega"] ?? "";
    $dataEnvio = date("Y-m-d");

    // confere os campos antes de salvar qualquer coisa
    if ($titulo === "" || $assunto === "") {
        avisar("Preencha o título e o assunto.", "enviar_arquivo.html");
    }
    if (!in_array($categoria, ["prova", "atividade", "apostila"])) {
        avisar("Escolha o tipo do documento.", "enviar_arquivo.html");
    }
    if ($nCopias < 1) {
        avisar("Informe pelo menos uma cópia.", "enviar_arquivo.html");
    }
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $dataEntrega) || $dataEntrega < $dataEnvio) {
        avisar("Escolha uma data de entrega a partir de hoje.", "enviar_arquivo.html");
    }

    $fileName = $_FILES['file']['name'] ?? "";
    $fileTmpName = $_FILES['file']['tmp_name'] ?? "";
    $fileSize = $_FILES['file']['size'] ?? 0;
    $fileError = $_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($fileError !== UPLOAD_ERR_OK) {
        avisar("Não foi possível receber o arquivo. Tente enviar novamente.", "enviar_arquivo.html");
    }

    // só aceita PDF, conferindo a extensão e o começo do arquivo
    $fileActualExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $inicio = file_get_contents($fileTmpName, false, null, 0, 5);
    if ($fileActualExt !== "pdf" || $inicio !== "%PDF-") {
        avisar("O arquivo precisa estar em PDF.", "enviar_arquivo.html");
    }

    // pasta uploads na raiz do projeto
    $pastaUploads = __DIR__ . "/../../uploads/";
    if (!is_dir($pastaUploads)) {
        mkdir($pastaUploads, 0775, true);
    }

    $fileNameNew = uniqid('', true) . ".pdf";
    if (!move_uploaded_file($fileTmpName, $pastaUploads . $fileNameNew)) {
        avisar("Não foi possível salvar o arquivo. Tente enviar novamente.", "enviar_arquivo.html");
    }

    try {
        $stmt = conexao()->prepare("INSERT INTO arquivo (tipo, nome, tamanho_arquivo, qtd_impressao, data_entrega, data_envio, cor, titulo, assunto, categoria) VALUES (?,?,?,?,?,?,?,?,?,?);");
        $stmt->bind_param("ssiissssss", $fileActualExt, $fileNameNew, $fileSize, $nCopias, $dataEntrega, $dataEnvio, $cor, $titulo, $assunto, $categoria);
        $stmt->execute();
    } catch (Throwable $ex) {
        // sem registro no banco o arquivo fica perdido na pasta, então apaga
        unlink($pastaUploads . $fileNameNew);
        avisar("Não foi possível registrar o envio agora. Tente novamente em alguns instantes.", "enviar_arquivo.html");
    }

    avisar("Inserido com sucesso!", "../index.php");
?>
