<?php
// server_status.php - Simula um recurso interno sensível
// Este arquivo é para ser acessado APENAS internamente (ex: por localhost)

header('Content-Type: text/plain; charset=utf-8');

$remote_ip = $_SERVER['REMOTE_ADDR'];

if ($remote_ip == '127.0.0.1' || $remote_ip == '::1') {
    echo "### Relatório de Status do Servidor Interno ###\n\n";
    echo "Servidor OK.\n";
    echo "Uso de CPU: 15%\n";
    echo "Memória Livre: 800MB\n";
    echo "Usuários Logados (Admin): JohnDoe, JaneSmith\n";
    echo "Conexões Ativas ao DB: 5\n";
    echo "\n----------------------------------------\n";
    echo "Aviso: Este relatório só deve ser acessado de IPs internos.\n";
    echo "IP de Origem da Requisição: " . $remote_ip;
} else {
    http_response_code(403); 
    echo "Erro 403: Acesso Proibido. Este recurso é apenas para uso interno.";
    echo "\nIP de Origem: " . $remote_ip;
}

?>