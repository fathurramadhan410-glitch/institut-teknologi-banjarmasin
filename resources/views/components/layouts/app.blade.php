@props(['title' => null, 'metaDescription' => null])

@include('layouts.app', [
    'title' => $title,
    'metaDescription' => $metaDescription,
    'slot' => $slot,
])
