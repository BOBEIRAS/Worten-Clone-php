@props([
    'imagem',
    'pvpr' => null,
    'preco',
    'precoCentimos' => '00',
    'energia' => null,
    'titulo',
    'avaliacao' => 5,
    'resenhas' => 0,
    'vendedor',
    'entregaTexto' => null,
    'entregaDestaque' => null,
    'pickupTexto' => null,
    'pickupDestaque' => null,
    'opcoes' => 0,
    'textobadge' => '',
    'corbadge' => '',
    'iconbadge' => '<svg class="size-[1em] mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
                <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square"
                    stroke-miterlimit="10" stroke-width="2"></circle>
                <path d="m12,17v-5.5c0-.276-.224-.5-.5-.5h-1.5" fill="none" stroke="currentColor"
                    stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
                <circle cx="12" cy="7.25" r="1.25" fill="currentColor" stroke-width="2"></circle>
            </g>
        </svg>',
])

<div
    class="card bg-base-200 shadow-sm border border-base-300 hover:shadow-xl transition-all duration-300 rounded-lg cursor-pointer h-full">
    <figure class="bg-white relative p-4 aspect-[4/3] w-full rounded-t-lg">
        <x-badges :texto="$textobadge" :cor="$corbadge" :icon="$iconbadge" />
        <img src="{{ $imagem }}" alt="{{ $titulo }}" class="object-contain h-full w-full max-h-[160px]">
    </figure>

    <!-- Detalhes da area -->
    <div class="card-body p-4 flex flex-col gap-2">
        <!-- Preço -->
        <x-preco :pvpr="$pvpr" :preco="$preco" :centimos="$precoCentimos" />

        <!-- Titulo e energia -->
        <h2 class="card-title text-sm font-normal line-clamp-3 text-base-content mt-1 h-[60px] items-start">
            <span class="badge badge-success badge-sm rounded-sm text-white font-bold mr-1">
                {{ $energia }}
            </span>
            {{ $titulo }}
        </h2>

        <x-estrelas titulo="{{ $titulo }}" avaliacao="{{ $avaliacao }}" resenhas="{{ $resenhas }}" />
        
        <x-detalhes-venda 
            :vendedor="$vendedor" 
            :entregaTexto="$entregaTexto" 
            :entregaDestaque="$entregaDestaque" 
            :pickupTexto="$pickupTexto" 
            :pickupDestaque="$pickupDestaque" 
            :opcoes="$opcoes" 
        />
    </div>

    <!-- Rodapé-->
    <x-rodape />
</div>
