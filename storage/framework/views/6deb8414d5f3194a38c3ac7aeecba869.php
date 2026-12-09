<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'description' => 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.',
    'keywords' => 'donasi indonesia, MPS Indonesia, Masyarakat Peduli Sesama, charity indonesia, donasi online, kemanusiaan, relawan, zakat, infaq, sedekah, keanggotaan',
    'image' => null,
    'url' => null,
    'type' => 'website',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => null,
    'description' => 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.',
    'keywords' => 'donasi indonesia, MPS Indonesia, Masyarakat Peduli Sesama, charity indonesia, donasi online, kemanusiaan, relawan, zakat, infaq, sedekah, keanggotaan',
    'image' => null,
    'url' => null,
    'type' => 'website',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $appName = 'MPS Indonesia';
    $fullTitle = $title ? $title . ' — ' . $appName : $appName . ' — Masyarakat Peduli Sesama Indonesia';
    $ogImage = $image ? asset('uploads/' . $image) : asset('frontend/img/logo.webp');
    $ogUrl = $url ?? url()->full();
?>

<title><?php echo e($fullTitle); ?></title>
<meta name="description" content="<?php echo e($description); ?>">
<meta name="keywords" content="<?php echo e($keywords); ?>">

<meta property="og:type" content="<?php echo e($type); ?>">
<meta property="og:title" content="<?php echo e($fullTitle); ?>">
<meta property="og:description" content="<?php echo e($description); ?>">
<meta property="og:image" content="<?php echo e($ogImage); ?>">
<meta property="og:url" content="<?php echo e($ogUrl); ?>">
<meta property="og:site_name" content="<?php echo e($appName); ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($fullTitle); ?>">
<meta name="twitter:description" content="<?php echo e($description); ?>">
<meta name="twitter:image" content="<?php echo e($ogImage); ?>">

<link rel="canonical" href="<?php echo e($ogUrl); ?>">
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/components/seo.blade.php ENDPATH**/ ?>