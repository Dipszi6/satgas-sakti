@props(['title' => 'Dashboard', 'active' => 'dashboard'])

<x-dashboard-layout :title="$title" :active="$active">{{ $slot }}</x-dashboard-layout>