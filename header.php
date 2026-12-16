<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? "Jah's Gamestop") ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
  <header class="bg-indigo-950 border-b border-indigo-800 text-white shadow-lg">
    <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
      <span class="text-xl font-bold tracking-wide text-indigo-300">Jah's Gamestop</span>
      <span class="text-sm text-slate-300">PHP Server Catalog</span>
    </div>
  </header>
  <main class="flex-1 max-w-5xl w-full mx-auto px-4 py-8">