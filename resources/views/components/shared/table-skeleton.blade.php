@props(['rows' => 4, 'columns' => 4])

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="border-b border-gray-100 bg-gray-50/80 px-5 py-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
        <div class="grid gap-4" style="grid-template-columns: repeat({{ $columns }}, minmax(0, 1fr))">
            @for ($c = 0; $c < $columns; $c++)
                <x-base.skeleton height="14px" width="70%" />
            @endfor
        </div>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-800">
        @for ($r = 0; $r < $rows; $r++)
            <div class="px-5 py-4">
                <div class="grid items-center gap-4" style="grid-template-columns: repeat({{ $columns }}, minmax(0, 1fr))">
                    @for ($c = 0; $c < $columns; $c++)
                        <x-base.skeleton height="14px" :width="$c === 0 ? '85%' : '60%'" />
                    @endfor
                </div>
            </div>
        @endfor
    </div>
</div>
