<?php
// Chaves que você pega no painel "Developers" do Mercado Pago
// No Localhost, use as "Credenciais de Teste". Na Locaweb, as de "Produção".
define('MP_ACCESS_TOKEN', 'APP_USR-seu-token-aqui'); 
define('MP_PUBLIC_KEY', 'APP_USR-sua-chave-publica-aqui');

// URL do seu site para o Mercado Pago te avisar quando o dinheiro cair
// Na Locaweb mude para: https://seusite.com.br/notificacao.php
define('URL_NOTIFICACAO', 'https://seusite.com.br/includes/notificacao.php');