@props([
    'title' => null,
    'description' => 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.',
    'keywords' => 'donasi indonesia, MPS Indonesia, Masyarakat Peduli Sesama, charity indonesia, donasi online, kemanusiaan, relawan, zakat, infaq, sedekah, keanggotaan',
    'image' => null,
    'url' => null,
    'type' => 'website',
])

@php
    $appName = 'MPS Indonesia';
    $fullTitle = $title ? $title . ' — ' . $appName : $appName . ' — Masyarakat Peduli Sesama Indonesia';
    $ogImage = $image ? asset('uploads/' . $image) : asset('frontend/img/logo.webp');
    $ogUrl = $url ?? url()->full();
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">

<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:site_name" content="{{ $appName }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<link rel="canonical" href="{{ $ogUrl }}">
