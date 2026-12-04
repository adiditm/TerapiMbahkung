<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', ($labels['brand_name'] ?? 'Terapi Mbahkung').' — Portal Kemitraan'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 antialiased">
    <?php echo $__env->yieldContent('body'); ?>
</body>
</html>
<?php /**PATH /Volumes/DataMac/ProjectsX/Adis/TerapiMbahkung/Websystem/resources/views/layouts/app.blade.php ENDPATH**/ ?>