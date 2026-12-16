<?php
$pageTitle = "Jah's Gamestop - Catalog";

function formatPrice(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function getTotalInventoryValue(array $items): float
{
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['stock'];
    }
    return $total;
}

$catalogItems = [
    [
        'name' => 'Custom Mechanical Keyboard (75%)',
        'category' => 'Peripherals',
        'price' => 3450.00,
        'stock' => 9,
    ],
    [
        'name' => 'Wireless Gaming Mouse Pro',
        'category' => 'Peripherals',
        'price' => 2295.00,
        'stock' => 3,
    ],
    [
        'name' => 'PlayStation 5 DualSense Controller',
        'category' => 'Consoles & Gear',
        'price' => 4290.00,
        'stock' => 0,
    ],
    [
        'name' => '7.1 Surround Gaming Headset',
        'category' => 'Audio',
        'price' => 1850.00,
        'stock' => 12,
    ],
    [
        'name' => 'Handheld Retro Emulator Console',
        'category' => 'Consoles & Gear',
        'price' => 3150.00,
        'stock' => 2,
    ],
    [
        'name' => 'XXL Extended Desk Mat',
        'category' => 'Accessories',
        'price' => 650.00,
        'stock' => 15,
    ],
];

$inventoryValue = getTotalInventoryValue($catalogItems);
require 'header.php';
?>

<div class="bg-slate-900 rounded-xl shadow-lg p-5 mb-8 flex flex-wrap items-center justify-between gap-4 border border-slate-800">
  <div>
    <h1 class="text-2xl font-bold text-white">Jah's Gamestop Catalog</h1>
    <p class="text-sm text-slate-400">Dynamically rendered from a PHP associative array</p>
  </div>
  <div class="bg-indigo-950/80 border border-indigo-700/60 rounded-lg px-4 py-2 text-right">
    <div class="text-xs uppercase tracking-wider text-indigo-300 font-semibold">Total Inventory Value</div>
    <div class="text-lg font-bold text-white"><?= formatPrice($inventoryValue) ?></div>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php foreach ($catalogItems as $item): ?>
    <?php
    if ($item['stock'] === 0) {
        $badgeText = 'Out of Stock';
        $badgeClass = 'bg-red-950/80 text-red-300 border-red-700/70';
    } elseif ($item['stock'] <= 5) {
        $badgeText = 'Low Stock (' . $item['stock'] . ' left)';
        $badgeClass = 'bg-amber-950/80 text-amber-300 border-amber-700/70';
    } else {
        $badgeText = 'In Stock (' . $item['stock'] . ' left)';
        $badgeClass = 'bg-emerald-950/80 text-emerald-300 border-emerald-700/70';
    }
    ?>
    <article class="bg-slate-900 rounded-xl shadow-md border border-slate-800 p-5 flex flex-col justify-between hover:border-indigo-600/60 transition">
      <div>
        <div class="flex items-center justify-between gap-2 mb-3">
          <span class="text-xs font-medium uppercase tracking-wider text-indigo-400">
            <?= htmlspecialchars($item['category']) ?>
          </span>
          <span class="text-xs font-semibold px-2.5 py-1 rounded-full border <?= $badgeClass ?>">
            <?= htmlspecialchars($badgeText) ?>
          </span>
        </div>
        <h2 class="text-lg font-semibold text-white mb-2">
          <?= htmlspecialchars($item['name']) ?>
        </h2>
      </div>
      <p class="text-xl font-bold text-indigo-300 mt-4">
        <?= formatPrice($item['price']) ?>
      </p>
    </article>
  <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>s