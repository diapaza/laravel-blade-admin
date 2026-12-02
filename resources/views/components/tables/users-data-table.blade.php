@props([
    'rows' => [],
    'searchable' => false,
    'pageSize' => null,
])

@php
    //
@endphp

<div
    x-data="{
        search: '',
        page: 1,
        perPage: {{ (int) ($pageSize ?? 0) }},
        rows: @js(array_values($rows)),
        sortKey: '',
        sortDir: 'asc',
        get filtered() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.rows;
            return this.rows.filter((row) =>
                [row.name, row.email, row.role, row.status, row.registered]
                    .join(' ')
                    .toLowerCase()
                    .includes(q)
            );
        },
        get sorted() {
            if (!this.sortKey) return this.filtered;
            const direction = this.sortDir === 'asc' ? 1 : -1;
            return [...this.filtered].sort((a, b) => {
                const result = String(a[this.sortKey]).localeCompare(String(b[this.sortKey]), undefined, { numeric: true });
                return result * direction;
            });
        },
        get totalPages() {
            return this.perPage > 0 ? Math.max(1, Math.ceil(this.sorted.length / this.perPage)) : 1;
        },
        get paged() {
            if (this.perPage <= 0) return this.sorted;
            const start = (this.page - 1) * this.perPage;
            return this.sorted.slice(start, start + this.perPage);
        },
        get pages() {
            const total = this.totalPages;
            const current = Math.min(this.page, total);
            const list = [];
            const start = Math.max(1, current - 2);
            const end = Math.min(total, start + 4);
            for (let i = start; i <= end; i++) list.push(i);
            return list;
        },
        sortBy(key) {
            if (this.sortKey === key) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortKey = key;
                this.sortDir = 'asc';
            }
            this.page = 1;
        },
        go(page) {
            this.page = Math.min(Math.max(1, page), this.totalPages);
        },
    }"
    x-init="$watch('search', () => page = 1); $watch('perPage', () => page = 1)"
>
    @if ($searchable)
        <div class="mb-4 flex items-center gap-3">
            <x-base.label label-for="data-table-search" class="!mb-0">Search</x-base.label>
            <div class="w-full max-w-sm">
                <x-base.input id="data-table-search" type="text" placeholder="Search..." x-model="search" />
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="custom-scrollbar max-w-full overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        @foreach ([
                            ['key' => 'name', 'label' => 'Name'],
                            ['key' => 'role', 'label' => 'Role'],
                            ['key' => 'status', 'label' => 'Status'],
                            ['key' => 'registered', 'label' => 'Registered'],
                        ] as $column)
                            <th class="px-5 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400 sm:px-6" :aria-sort="sortKey === '{{ $column['key'] }}' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
                                <button type="button" class="inline-flex select-none items-center gap-1" @click="sortBy('{{ $column['key'] }}')">
                                    {{ $column['label'] }}
                                    <span class="text-gray-400" x-show="sortKey === '{{ $column['key'] }}'" x-cloak x-text="sortDir === 'asc' ? '▲' : '▼'"></span>
                                </button>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <template x-for="(row, index) in paged" :key="index">
                        <tr class="border-t border-gray-100 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02]">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <img class="h-10 w-10 rounded-full" :src="row.avatar" :alt="row.name" />
                                    <div>
                                        <span class="block text-theme-sm font-medium text-gray-800 dark:text-white/90" x-text="row.name"></span>
                                        <span class="block text-theme-xs text-gray-500 dark:text-gray-400" x-text="row.email"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6" x-text="row.role"></td>
                            <td class="px-5 py-4 sm:px-6">
                                <span
                                    class="rounded-full px-2 py-0.5 text-theme-xs font-medium"
                                    :class="{
                                        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': row.status === 'Active',
                                        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400': row.status === 'Pending',
                                        'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500': row.status === 'Cancel',
                                    }"
                                    x-text="row.status"
                                ></span>
                            </td>
                            <td class="px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6" x-text="row.registered"></td>
                        </tr>
                    </template>
                    <tr x-show="paged.length === 0">
                        <td colspan="4" class="px-5 py-8 text-center text-theme-sm text-gray-400 dark:text-gray-500">No results found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($pageSize)
            <div
                x-show="totalPages > 1"
                x-cloak
                class="flex flex-col gap-3 border-t border-gray-200 px-5 py-3 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <span>Show</span>
                    <select
                        x-model.number="perPage"
                        class="h-8 rounded-md border border-gray-300 bg-transparent px-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90"
                    >
                        @foreach ([5, 10, 20] as $size)
                            <option value="{{ $size }}">{{ $size }}</option>
                        @endforeach
                    </select>
                    <span>entries</span>
                </div>

                <div class="flex items-center gap-1">
                    <button
                        type="button"
                        class="rounded-md px-3 py-1 text-sm text-gray-500 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300 dark:text-gray-400 dark:hover:bg-white/[0.05] dark:disabled:text-gray-600"
                        :disabled="page <= 1"
                        @click="go(page - 1)"
                    >
                        ‹ Prev
                    </button>

                    <template x-for="num in pages" :key="num">
                        <button
                            type="button"
                            class="min-w-[32px] rounded-md px-3 py-1 text-sm"
                            :class="num === page ? 'bg-brand-500 text-white' : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/[0.05]'"
                            @click="go(num)"
                            x-text="num"
                        ></button>
                    </template>

                    <button
                        type="button"
                        class="rounded-md px-3 py-1 text-sm text-gray-500 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300 dark:text-gray-400 dark:hover:bg-white/[0.05] dark:disabled:text-gray-600"
                        :disabled="page >= totalPages"
                        @click="go(page + 1)"
                    >
                        Next ›
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
