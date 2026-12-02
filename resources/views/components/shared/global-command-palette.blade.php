@php $commandItems = \App\Data\MenuConfig::commandItems(); @endphp

<x-base.command-palette :items="$commandItems" />
