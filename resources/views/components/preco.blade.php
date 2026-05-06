@props(['pvpr' => null, 'preco', 'centimos' => '00'])

<div>
    <div class="text-base-content/50 text-xs line-through min-h-[16px]">
        {{ $pvpr ? 'PVPr ' . $pvpr : '' }}
    </div>
    <div class="text-base-content font-bold flex items-start leading-none mt-1">
        <span class="text-3xl">€{{ $preco }}</span>
        <span class="text-lg mt-0.5">,{{ $centimos }}</span>
    </div>
</div>
