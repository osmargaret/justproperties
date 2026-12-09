@php
    $user = auth()->user();
    $isStaff = $user && $user->is_admin;
@endphp
@if ($isStaff && request()->routeIs('admin.*'))
    @include('layouts.admin-sidebar')
@else
    @include('layouts.member-sidebar')
@endif