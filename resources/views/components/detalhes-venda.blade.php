@props([
    'vendedor',
    'entregaTexto' => null,
    'entregaDestaque' => null,
    'pickupTexto' => null,
    'pickupDestaque' => null,
    'opcoes' => 0,
])

<div class="mt-auto pt-2 flex flex-col gap-1">
    <!-- Vendedor -->
    <div class="text-xs text-base-content/60">
        Vendido por <span class="font-semibold text-base-content">{{ $vendedor }}</span>
    </div>

    <!-- Entrega -->
    <div class="text-[11px] text-base-content/70">
        <div>
            {{ $entregaTexto }}
            <span class="text-success font-semibold">{{ $entregaDestaque }}</span>
        </div>
        <div class="mt-0.5">
            {{ $pickupTexto }}
            <span class="text-success font-semibold">{{ $pickupDestaque }}</span>
        </div>
    </div>

    <div class="text-[11px] text-base-content/50 mt-1">
        +{{ $opcoes }} opções disponíveis
    </div>
</div>
