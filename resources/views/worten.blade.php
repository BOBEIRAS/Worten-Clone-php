<!DOCTYPE html>
<html lang="pt" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worten Clone - DaisyUI</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="antialiased min-h-screen bg-base-100">

    <!-- Cabeçalho Componente -->
    <x-worten-cabecalho />

    <main class="container mx-auto px-4 py-6 flex gap-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

            <!-- Produto 1 -->
            <x-worten-produto-card
                imagem="https://www.worten.pt/i/b0ea0b0efb9e75274706124643aa0d6cb35be77c"
                preco="929" 
                precoCentimos="99" 
                energia="A"
                titulo="iPhone 17 APPLE (6.3&quot; - 256 GB - Preto)" 
                avaliacao="5" 
                resenhas="59" 
                vendedor="WORTEN"
                entregaTexto="Entrega em 2 a 3 dias úteis" 
                entregaDestaque="Grátis" 
                pickupTexto="Levanta na loja"
                pickupDestaque="Grátis" 
                opcoes="9"
                textobadge="NOVO"
                corbadge="success"
                iconbadge=""/>

            <!-- Product 2 -->
            <x-worten-produto-card
                imagem="https://www.worten.pt/i/96b8f0ba54aa3f6d46a17321a82730b54edf4a57"
                preco="685" 
                precoCentimos="00"
                titulo="iPhone 15 Pro Max APPLE (Recondicionado Como Novo - 256 GB - Azul)"
                energia="B"
                avaliacao="4"
                resenhas="11" 
                vendedor="MOBILE VIEW" 
                entregaTexto="Entrega em 6 a 8 dias úteis"
                entregaDestaque="Grátis" 
                opcoes="8"
                textobadge="RECONDICIONADO"
                corbadge="warning"
                iconbadge=""/>

            <!-- Product 3 -->
            <x-worten-produto-card
                imagem="https://www.worten.pt/i/165aa769ec352a5a7df92694c8c00aa63c2a683d"
                preco="1.671" 
                precoCentimos="00" 
                energia="A"
                titulo="iPhone 17 Pro Max APPLE (6.9&quot; - 512 GB - Prateado)" 
                avaliacao="3" 
                resenhas="17"
                vendedor="FAST HUB" 
                entregaTexto="Entrega em 8 a 10 dias úteis" 
                entregaDestaque="Grátis"
                opcoes="11"
                textobadge="NOVO"
                corbadge="success"
                iconbadge=""/>

            <!-- Product 4 -->
            <x-worten-produto-card
                imagem="https://www.worten.pt/i/ed00f8d8567ef798c952c1d8433f393051777ed5"
                preco="649" 
                precoCentimos="99" 
                energia="B" 
                titulo="iPhone 15 APPLE (6.1&quot; - 128 GB - Preto)"
                avaliacao="1" 
                resenhas="143" 
                vendedor="WORTEN" 
                entregaTexto="Entrega em 2 a 3 dias úteis"
                entregaDestaque="Grátis" 
                pickupTexto="Levanta na loja" 
                pickupDestaque="Grátis" 
                opcoes="15"
                textobadge="PROMOÇÃO"
                corbadge="error"
                iconbadge=""/>
        </div>
    </main>
