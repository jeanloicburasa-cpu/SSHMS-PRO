<?php require APP_PATH . "views/layouts/header.php"; ?>
<?php
$currentSort = $sort ?? 'product_name';
$currentOrder = strtoupper($order ?? 'ASC');
function productSortUrl($column, $currentSort, $currentOrder) {
    $nextOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    return BASE_URL . 'index.php?action=products&sort=' . rawurlencode($column) . '&order=' . $nextOrder;
}
function productSortArrow($column, $currentSort, $currentOrder) {
    if ($currentSort !== $column) return '';
    return $currentOrder === 'ASC' ? ' ↑' : ' ↓';
}
?>

<div class="page">

    <div class="page-header">
        <div>
            <h1>Products</h1>
            <p>Manage all products in your inventory.</p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=create_product" class="primary-btn">
            <i class="fa-solid fa-plus"></i>
            New Product
        </a>
    </div>

    <div class="panel">

        <div class="panel-header">
            <input
                type="text"
                id="productSearch"
                class="search-input"
                placeholder="Search product..."
                autocomplete="off">
        </div>

        <div class="panel-body">
            <div class="table-wrapper">
                <table class="custom-table" id="productTable">
                    <thead>
                        <tr>
                            <th class="ui-row-no">No.</th>
                            <th class="product-image-column">Image</th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('product_name',$currentSort,$currentOrder); ?>">Product<?= productSortArrow('product_name',$currentSort,$currentOrder); ?></a></th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('category',$currentSort,$currentOrder); ?>">Category<?= productSortArrow('category',$currentSort,$currentOrder); ?></a></th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('buying',$currentSort,$currentOrder); ?>">Buying<?= productSortArrow('buying',$currentSort,$currentOrder); ?></a></th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('selling',$currentSort,$currentOrder); ?>">Selling<?= productSortArrow('selling',$currentSort,$currentOrder); ?></a></th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('stock',$currentSort,$currentOrder); ?>">Stock<?= productSortArrow('stock',$currentSort,$currentOrder); ?></a></th>
                            <th><a class="product-sort-link" href="<?= productSortUrl('status',$currentSort,$currentOrder); ?>">Status<?= productSortArrow('status',$currentSort,$currentOrder); ?></a></th>
                            <th width="250">Action</th>
                        </tr>
                    </thead>

                    <tbody id="productTableBody">
                        <?php $rowNumber = 1; ?>

                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="ui-row-no">
                                    <?= $rowNumber++; ?>
                                </td>

                                <td class="product-image-cell">
                                    <?php if (!empty($product['image'])): ?>
                                        <img
                                            src="<?= BASE_URL ?>public/uploads/products/<?= rawurlencode($product['image']); ?>"
                                            alt="<?= htmlspecialchars($product['product_name']); ?>"
                                            class="product-image"
                                            loading="lazy">
                                    <?php else: ?>
                                        <div class="product-image-placeholder" title="No image">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <strong><?= htmlspecialchars($product['product_name']); ?></strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['category_name'] ?? ''); ?>
                                </td>

                                <td>
                                    <?= number_format((float)$product['buying_price']); ?>
                                </td>

                                <td>
                                    <?= number_format((float)$product['selling_price']); ?>
                                </td>

                                <td>
                                    <?= (int)$product['stock']; ?>
                                </td>

                                <td>
                                    <?php if ($product['status'] === 'Active'): ?>
                                        <span class="badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a
                                            href="<?= BASE_URL ?>index.php?action=edit_product&id=<?= (int)$product['id']; ?>"
                                            class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                            Edit
                                        </a>

                                        <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'Admin'): ?>
                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>index.php?action=delete_product"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                <input type="hidden" name="id" value="<?= (int)$product['id']; ?>">
                                                <?= csrf_field(); ?>
                                                <button type="submit" class="delete-btn" style="border:0;">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr id="noProductResults" style="display:none;">
                            <td colspan="9" class="empty-state">
                                <i class="fa-solid fa-box-open"></i>
                                <strong>No products found</strong>
                                <span>Try a different search term.</span>
                            </td>
                        </tr>

                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <i class="fa-solid fa-box-open"></i>
                                    <strong>No products yet</strong>
                                    <span>Add your first product using the button above.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSearch = document.getElementById('productSearch');
    const productTableBody = document.getElementById('productTableBody');
    const noProductResults = document.getElementById('noProductResults');

    if (!productSearch || !productTableBody || !noProductResults) {
        return;
    }

    productSearch.addEventListener('input', function () {
        const query = this.value.trim().toLowerCase();
        const rows = productTableBody.querySelectorAll('tr');
        let visibleProducts = 0;

        rows.forEach(function (row) {
            if (row.id === 'noProductResults' || row.querySelector('.empty-state')) {
                return;
            }

            const text = row.textContent.toLowerCase();
            const matches = text.includes(query);
            row.style.display = matches ? '' : 'none';

            if (matches) {
                visibleProducts++;
            }
        });

        noProductResults.style.display = query !== '' && visibleProducts === 0 ? '' : 'none';
    });
});
</script>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
