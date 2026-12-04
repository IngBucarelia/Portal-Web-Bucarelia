@props(['name', 'alt', 'class' => ''])

@php
    $baseName = pathinfo($name, PATHINFO_FILENAME);
    $pngPath = 'storage/img/' . $baseName . '.png';
    $jpgPath = 'storage/img/' . $baseName . '.jpg';
    $relativePath = is_file(public_path($pngPath)) ? $pngPath : $jpgPath;
    $absolutePath = public_path($relativePath);
    $version = is_file($absolutePath) ? filemtime($absolutePath) : 0;
@endphp

<img src="{{ asset($relativePath) }}?v={{ $version }}" alt="{{ $alt }}" class="{{ $class }}">
