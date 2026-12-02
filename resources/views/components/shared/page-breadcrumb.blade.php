@props(['pageTitle'])

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $pageTitle }}</h2>
    <x-base.breadcrumb :items="[['label' => 'Home', 'to' => '/'], ['label' => $pageTitle]]" separator="›" />
</div>
