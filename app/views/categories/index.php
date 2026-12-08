<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>Categories</h1>

            <p>Manage product categories.</p>

        </div>

        <a
            href="<?= BASE_URL ?>index.php?action=create_category"
            class="primary-btn"
        >

            <i class="fa-solid fa-plus"></i>

            New Category

        </a>

    </div>


    <div class="panel">

        <div class="panel-header">

            <input
                type="text"
                id="categorySearch"
                class="search-input"
                placeholder="Search category..."
                autocomplete="off"
            >

        </div>


        <div class="panel-body">

            <table
                class="custom-table"
                id="categoryTable"
            >

                <thead>

                    <tr>

                        <th class="ui-row-no">No.</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th width="250">Action</th>

                    </tr>

                </thead>


                <tbody>

                <?php $rowNumber = 1; ?>

                <?php foreach ($categories as $category): ?>

                    <tr>

                        <td class="ui-row-no">
                            <?= $rowNumber++; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $category['category_name']
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $category['description']
                            ); ?>
                        </td>


                        <td>

                            <div class="action-buttons">

                                <!-- EDIT -->

                                <a
                                    href="<?= BASE_URL ?>index.php?action=edit_category&id=<?= $category['id']; ?>"
                                    class="edit-btn"
                                >

                                    <i class="fa-solid fa-pen"></i>

                                    Edit

                                </a>


                                <!-- DELETE - ADMIN ONLY -->

                                <?php if (
                                    isset($_SESSION['user']['role']) &&
                                    $_SESSION['user']['role'] === 'Admin'
                                ): ?>

                                    <form method="POST" action="<?= BASE_URL ?>index.php?action=delete_category" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
<input type="hidden" name="id" value="<?= (int)$category['id']; ?>">
<?= csrf_field(); ?>
<button type="submit" class="delete-btn" style="border:0;">
<i class="fa-solid fa-trash"></i> Delete
</button>
</form>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- NO RESULTS -->

                <tr
                    id="noCategoryResults"
                    style="display: none;"
                >

                    <td
                        colspan="4"
                        style="text-align: center; padding: 30px;"
                    >

                        <i
                            class="fa-solid fa-magnifying-glass"
                            style="font-size: 22px; margin-bottom: 10px;"
                        ></i>

                        <br>

                        No categories found.

                    </td>

                </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =========================
     CATEGORY SEARCH
========================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const categorySearch =
            document.getElementById(
                'categorySearch'
            );

        const categoryTable =
            document.getElementById(
                'categoryTable'
            );

        const noCategoryResults =
            document.getElementById(
                'noCategoryResults'
            );


        if (
            !categorySearch ||
            !categoryTable
        ) {

            return;

        }


        categorySearch.addEventListener(
            'input',
            function () {

                const searchTerm =
                    this.value
                        .toLowerCase()
                        .trim();


                const rows =
                    categoryTable.querySelectorAll(
                        'tbody tr:not(#noCategoryResults)'
                    );


                let visibleRows = 0;


                rows.forEach(
                    function (row) {

                        const rowText =
                            row.textContent
                                .toLowerCase();


                        if (
                            rowText.includes(
                                searchTerm
                            )
                        ) {

                            row.style.display = '';

                            visibleRows++;

                        } else {

                            row.style.display = 'none';

                        }

                    }
                );


                if (
                    visibleRows === 0 &&
                    searchTerm !== ''
                ) {

                    noCategoryResults.style.display =
                        'table-row';

                } else {

                    noCategoryResults.style.display =
                        'none';

                }

            }
        );

    }
);

</script>


<?php require APP_PATH . "views/layouts/footer.php"; ?>