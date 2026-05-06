@props([
    'titulo',
    'resenhas',
    'avaliacao' => 0,
])

<div class="flex items-center gap-1 mt-1">
            <div class="rating rating-sm pointer-events-none">
                @for ($i = 1; $i <= $avaliacao; $i++)
                    <input type="radio" name="rating-{{ md5($titulo) }}" class="mask mask-star-2 bg-warning" @if ($i == $avaliacao) checked @endif />
                @endfor
                @for ($i = $avaliacao + 1; $i <= 5; $i++)
                    <input type="radio" name="rating-{{ md5($titulo) }}" class="mask mask-star-2 bg-gray-500" />
                @endfor
            </div>
            <span class="text-base-content/50 text-xs ml-1">({{ $resenhas }})</span>
        </div>