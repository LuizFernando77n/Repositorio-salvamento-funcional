<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Envio de Documentação</title>

  <link rel="stylesheet" href="style/style.css">
</head>

<body>

<?php

// =========================
// CONEXÃO COM O BANCO
// =========================

require_once "conexao.php";


// =========================
// PROCESSAMENTO DO FORMULÁRIO
// =========================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $instrutor = $_POST['instrutor'] ?? '';
    $curso = $_POST['curso'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    $urlArquivo = '';


    // =========================
    // UPLOAD PARA CLOUDINARY
    // =========================

    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === 0) {

        $caminhoTemp = $_FILES['arquivo']['tmp_name'];

        $cloudName = "di7zptwfx";
        $uploadPreset = "infinity_project";

        $url = "https://api.cloudinary.com/v1_1/$cloudName/upload";

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $postData = [
            "file" => new CURLFile($caminhoTemp),
            "upload_preset" => $uploadPreset
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

        $response = curl_exec($ch);

        curl_close($ch);

        $data = json_decode($response, true);

        $urlArquivo = $data['secure_url'] ?? '';
    }


    // =========================
    // SALVAR DADOS NO MYSQL
    // =========================

    $sql = "INSERT INTO projetos
            (titulo, descricao, instrutor, curso, tipo, url_arquivo)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $titulo,
        $descricao,
        $instrutor,
        $curso,
        $tipo,
        $urlArquivo
    );


    // =========================
    // EXECUTAR
    // =========================

    if ($stmt->execute()) {

        echo '<div style="
            max-width: 700px;
            margin: 20px auto;
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 8px;
            font-family: Arial, sans-serif;
        ">
            Projeto salvo com sucesso!
        </div>';

        if ($urlArquivo) {

            echo '<div style="
                max-width: 700px;
                margin: 10px auto;
                font-family: Arial, sans-serif;
            ">
                <a 
                    href="' . htmlspecialchars($urlArquivo) . '" 
                    target="_blank"
                >
                    Abrir arquivo enviado
                </a>
            </div>';
        }

    } else {

        echo '<div style="
            max-width: 700px;
            margin: 20px auto;
            padding: 15px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 8px;
            font-family: Arial, sans-serif;
        ">
            Erro ao salvar o projeto no banco de dados.
        </div>';
    }

    $stmt->close();
}

?>


<div class="container">

  <h1>Envio de Documentação do Projeto</h1>

  <p>
    Preencha as informações abaixo e envie os arquivos do projeto.
  </p>


  <form
    class="formulario"
    method="POST"
    enctype="multipart/form-data"
  >


    <!-- TÍTULO -->

    <div class="campo">

      <label for="titulo">
        Título do Projeto
      </label>

      <input
        type="text"
        id="titulo"
        name="titulo"
        required
      >

    </div>


    <!-- DESCRIÇÃO -->

    <div class="campo">

      <label for="descricao">
        Descrição do Projeto
      </label>

      <textarea
        id="descricao"
        name="descricao"
        required
      ></textarea>

    </div>


    <!-- INSTRUTOR -->

    <div class="campo">

      <label for="instrutor">
        Nome do Instrutor
      </label>

      <input
        type="text"
        id="instrutor"
        name="instrutor"
        placeholder="Nome"
      >

    </div>


    <!-- CURSO -->

    <div class="campo">

      <label for="curso">
        Nome do Curso
      </label>

      <input
        type="text"
        id="curso"
        name="curso"
        required
      >

    </div>


    <!-- TIPO -->

    <div class="campo">

      <label>
        Tipo de Projeto
      </label>


      <div
        class="select-box"
        onclick="toggleOpcoes()"
      >

        <span id="valorSelecionado">
          Selecione uma opção
        </span>

      </div>


      <div
        class="opcoes-dropdown"
        id="opcoes"
      >

        <div onclick="selecionarOpcao('Aprendizagem')">
          Aprendizagem
        </div>

        <div onclick="selecionarOpcao('Técnico')">
          Técnico
        </div>

      </div>


      <input
        type="hidden"
        name="tipo"
        id="tipo"
        required
      >

    </div>


    <!-- ARQUIVO -->

    <div class="campo">

      <label>
        Arquivos do Projeto
      </label>


      <div class="upload">

        <p>
          ⬆ Enviar arquivo
        </p>

        <input
          type="file"
          name="arquivo"
          required
        >

      </div>

    </div>


    <!-- BOTÃO -->

    <button
      type="submit"
      class="btn"
    >
      Enviar
    </button>


  </form>

</div>


<script>

// =========================
// ABRIR / FECHAR DROPDOWN
// =========================

function toggleOpcoes() {

  const opcoes = document.getElementById("opcoes");

  if (opcoes.style.display === "block") {

    opcoes.style.display = "none";

  } else {

    opcoes.style.display = "block";

  }

}


// =========================
// SELECIONAR TIPO
// =========================

function selecionarOpcao(valor) {

  document.getElementById("valorSelecionado").innerText = valor;

  document.getElementById("tipo").value = valor;

  document.getElementById("opcoes").style.display = "none";

}

</script>


</body>
</html>