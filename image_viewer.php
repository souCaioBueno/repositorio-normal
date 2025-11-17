<?php
// Esta página é vulnerável a SSRF se a URL da imagem não for validada adequadamente.
$image_url = $_GET['img'] ?? 'https://picsum.photos/800/600'; // URL padrão de imagem aleatória

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizador de Imagens Online</title>
    <style>
        body { font-family: sans-serif; display: flex; flex-direction: column; align-items: center; margin-top: 50px; background-color: #f0f2f5; }
        .container { background-color: white; padding: 20px 40px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; }
        img { max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 4px; margin-top: 20px; }
        input[type="text"] { width: 400px; padding: 10px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .info { margin-top: 20px; padding: 10px; background-color: #e9ecef; border-left: 5px solid #007bff; text-align: left; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Visualizador de Imagens Online</h1>
        <p>Insira a URL de uma imagem para visualizá-la.</p>
        <form action="" method="GET">
            <input type="text" name="img" placeholder="Ex: https://minhaimagem.com/foto.jpg" value="<?php echo htmlspecialchars($image_url); ?>">
            <button type="submit">Visualizar</button>
        </form>

        <?php
        if (!empty($image_url)) {
            //  PONTO DE VULNERABILIDADE SSRF:
            // O servidor faz uma requisição HTTP para a URL fornecida e tenta exibir o conteúdo.
            // Se a URL redirecionar para um recurso interno, o SSRF ocorre.
            
            // Usamos cURL para ter mais controle e simular melhor.
            // CURLOPT_FOLLOWLOCATION é a chave para a exploração de redirecionamento.
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $image_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // <--- ISSO É CRÍTICO PARA O SSRF VIA REDIRECIONAMENTO!
            
            $image_data = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);
            curl_close($ch);

            if ($image_data !== false && $http_code == 200) {

                echo "<h2>Conteúdo da Imagem (ou Alvo de Redirecionamento):</h2>";
                echo "<pre style='background-color:#eee; padding:15px; border:1px solid #ddd; max-height: 300px; overflow-y: scroll;'>";
                echo htmlspecialchars(substr($image_data, 0, 1000)); 
                if (strlen($image_data) > 1000) {
                    echo "\n\n... (conteúdo truncado para exibição)";
                }
                echo "</pre>";
                
            } else {
                echo "<p style='color: red;'>Erro ao carregar a imagem ou recurso. Código HTTP: " . htmlspecialchars($http_code) . ". Erro cURL: " . htmlspecialchars($curl_error) . "</p>";
            }
        }
        ?>
        <div class="info">
            <h3>Como explorar (dica):</h3>
            <p>Tente fazer o servidor carregar uma URL que, por sua vez, redirecione para <code>http://127.0.0.1/server_status.php</code> (um recurso interno que você não deveria acessar diretamente!).</p>
        </div>
    </div>
</body>
</html>