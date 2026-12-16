<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Catalog') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex flex-col">
  <header class="bg-amber-900 text-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
      <span class="text-xl font-bold tracking-wide">Roast &amp; Co. Menu</span>
      <span class="text-sm text-amber-200">PHP Server Catalog</span>
    </div>
  </header>
  <main class="flex-1 max-w-5xl w-full mx-auto px-4 py-8">