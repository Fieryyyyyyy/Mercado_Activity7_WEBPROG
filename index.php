<?php
$pageTitle = 'Coffee Shop Menu Catalog';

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
        'name' => 'Spanish Latte',
        'category' => 'Espresso',
        'price' => 165.00,
        'stock' => 14,
    ],
    [
        'name' => 'Cold Brew Bottle',
        'category' => 'Cold Drinks',
        'price' => 180.00,
        'stock' => 4,
    ],
    [
        'name' => 'Matcha Cloud Latte',
        'category' => 'Specialty',
        'price' => 195.00,
        'stock' => 0,
    ],
    [
        'name' => 'Butter Croissant',
        'category' => 'Bakery',
        'price' => 125.00,
        'stock' => 8,
    ],
    [
        'name' => 'Caramel Macchiato',
        'category' => 'Espresso',
        'price' => 175.00,
        'stock' => 2,
    ],
    [
        'name' => 'Dark Choco Chip Cookie',
        'category' => 'Bakery',
        'price' => 95.00,
        'stock' => 10,
    ],
];

$inventoryValue = getTotalInventoryValue($catalogItems);
require 'header.php';
?>

<div class="bg-white rounded-xl shadow p-5 mb-8 flex flex-wrap items-center justify-between gap-4 border border-stone-200">
  <div>
    <h1 class="text-2xl font-bold text-stone-900">Today's Menu Catalog</h1>
    <p class="text-sm text-stone-600">Dynamically rendered from a PHP associative array</p>
  </div>
  <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-2 text-right">
    <div class="text-xs uppercase tracking-wider text-amber-800 font-semibold">Total Inventory Value</div>
    <div class="text-lg font-bold text-amber-950"><?= formatPrice($inventoryValue) ?></div>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php foreach ($catalogItems as $item): ?>
    <?php
    if ($item['stock'] === 0) {
        $badgeText = 'Out of Stock';
        $badgeClass = 'bg-red-100 text-red-800 border-red-200';
    } elseif ($item['stock'] <= 5) {
        $badgeText = 'Low Stock (' . $item['stock'] . ' left)';
        $badgeClass = 'bg-amber-100 text-amber-800 border-amber-200';
    } else {
        $badgeText = 'In Stock (' . $item['stock'] . ' left)';
        $badgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-200';
    }
    ?>
    <article class="bg-white rounded-xl shadow-sm border border-stone-200 p-5 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between gap-2 mb-3">
          <span class="text-xs font-medium uppercase tracking-wider text-stone-500">
            <?= htmlspecialchars($item['category']) ?>
          </span>
          <span class="text-xs font-semibold px-2.5 py-1 rounded-full border <?= $badgeClass ?>">
            <?= htmlspecialchars($badgeText) ?>
          </span>
        </div>
        <h2 class="text-lg font-semibold text-stone-900 mb-2">
          <?= htmlspecialchars($item['name']) ?>
        </h2>
      </div>
      <p class="text-xl font-bold text-amber-900 mt-4">
        <?= formatPrice($item['price']) ?>
      </p>
    </article>
  <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>