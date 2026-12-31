<?php $pageTitle='ShopSphere | Online Store'; require dirname(__DIR__).'/layout/header.php'; ?>
<section class="hero"><div><p class="eyebrow">DISCOVER • SHOP • ENJOY</p><h1>Find your next favourite thing.</h1><p>Explore everyday essentials, fashion, electronics and more.</p><a class="btn" href="#products">Shop now</a></div></section>
<form class="search" method="get" action="<?= url() ?>"><input name="q" placeholder="Search products..." value="<?= e($_GET['q'] ?? '') ?>"><button>Search</button></form>
<h2 id="products">Featured products</h2>
<div class="product-grid"><?php foreach($products as $p): ?><article class="product-card">
<?php if($p['image']): ?><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><div class="placeholder">ShopSphere</div><?php endif; ?>
<div class="product-info"><small><?= e($p['category_name'] ?? 'General') ?></small><h3><?= e($p['name']) ?></h3><p><?= e($p['description']) ?></p><strong><?= money($p['price']) ?></strong><p class="muted">Stock: <?= (int)$p['stock'] ?></p>
<form method="post" action="<?= url('cart/add') ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button <?= $p['stock']<1?'disabled':'' ?>>Add to cart</button></form></div></article><?php endforeach; ?></div>
<?php if(!$products): ?><p>No products found. Admin can add products after logging in.</p><?php endif; ?>
<?php require dirname(__DIR__).'/layout/footer.php'; ?>