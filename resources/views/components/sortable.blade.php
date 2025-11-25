@props(['sortColumn','sortDirection','column'])

{{-- @php
dd($sortColumn,$sortDirection,$column);
@endphp --}}

<button wire:click="sortBy('{{ $column }}')">{{  $slot  }}</button>
@if ($sortColumn === $column ) 
    @if($sortDirection === 'asc')
    U
    @else
    D
    @endif
@endif