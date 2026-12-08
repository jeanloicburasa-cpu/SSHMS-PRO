<?php require APP_PATH . 'views/layouts/header.php'; ?>


<div class="page">

    <!-- =========================
         PAGE HEADER
    ========================== -->

    <div class="page-header">

        <div>

            <h1>Search Results</h1>

            <?php if ($query !== ''): ?>

                <p>
                    Results for:
                    <strong>
                        <?= htmlspecialchars($query); ?>
                    </strong>
                </p>

            <?php else: ?>

                <p>
                    Search across your SSHMS PRO system.
                </p>

            <?php endif; ?>

        </div>

    </div>


    <!-- =========================
         SEARCH RESULTS PANEL
    ========================== -->

    <div class="panel">

        <div class="panel-body search-page-body">


            <?php if ($query === ''): ?>

                <!-- EMPTY SEARCH -->

                <div class="search-page-empty">

                    <div class="search-page-empty-icon">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </div>

                    <h3>Search SSHMS PRO</h3>

                    <p>
                        Enter something in the search box above
                        to search products, categories, suppliers,
                        customers and more.
                    </p>

                </div>


            <?php elseif (empty($results)): ?>

                <!-- NO RESULTS -->

                <div class="search-page-empty">

                    <div class="search-page-empty-icon">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </div>

                    <h3>No results found</h3>

                    <p>
                        We couldn't find anything matching
                        <strong>
                            "<?= htmlspecialchars($query); ?>"
                        </strong>
                    </p>

                </div>


            <?php else: ?>

                <!-- =========================
                     RESULTS
                ========================== -->

                <div class="search-page-results">

                    <?php foreach ($results as $result): ?>

                        <a
                            href="<?= htmlspecialchars($result['url']); ?>"
                            class="search-page-result"
                        >

                            <!-- ICON -->

                            <div class="search-page-result-icon">

                                <i
                                    class="fa-solid <?= htmlspecialchars($result['icon']); ?>"
                                ></i>

                            </div>


                            <!-- INFORMATION -->

                            <div class="search-page-result-info">

                                <div class="search-page-result-name">

                                    <?= htmlspecialchars(
                                        $result['name']
                                    ); ?>

                                </div>

                                <div class="search-page-result-type">

                                    <?= htmlspecialchars(
                                        $result['type']
                                    ); ?>

                                </div>

                            </div>


                            <!-- ARROW -->

                            <div class="search-page-result-arrow">

                                <i class="fa-solid fa-chevron-right"></i>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>


                <!-- RESULT COUNT -->

                <div class="search-page-result-count">

                    <?= count($results); ?>

                    result<?= count($results) !== 1 ? 's' : ''; ?>

                    found

                </div>

            <?php endif; ?>


        </div>

    </div>

</div>


<!-- =========================
     SEARCH PAGE CSS
========================== -->

<style>

.search-page-body {
    padding: 0;
}


/* =========================
   EMPTY / NO RESULTS
========================= */

.search-page-empty {
    text-align: center;
    padding: 55px 25px;
    color: green;
}

.search-page-empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #f1f3f5;
    color: green;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.search-page-empty h3 {
    margin: 0 0 8px;
    font-size: 18px;
    color: #202938;
}

.search-page-empty p {
    margin: 0;
    font-size: 13px;
    line-height: 1.6;
}

.search-page-empty strong {
    color: #202938;
}


/* =========================
   RESULTS
========================= */

.search-page-results {
    width: 100%;
}


.search-page-result {
    display: flex;
    align-items: center;
    width: 100%;
    box-sizing: border-box;
    padding: 17px 20px;
    border-bottom: 1px solid #eeeeee;
    text-decoration: none;
    color: inherit;
    background: #ffffff;
    transition:
        background 0.15s ease,
        padding-left 0.15s ease;
}


.search-page-result:hover {
    background: #f8f9fa;
    padding-left: 24px;
}


/* =========================
   RESULT ICON
========================= */

.search-page-result-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    border-radius: 9px;
    background: #f1f3f5;
    color: green;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    margin-right: 15px;
}


/* =========================
   RESULT INFORMATION
========================= */

.search-page-result-info {
    flex: 1;
    min-width: 0;
}


.search-page-result-name {
    font-size: 14px;
    font-weight: 600;
    color: #202938;
    margin-bottom: 4px;
}


.search-page-result-type {
    font-size: 12px;
    color: green;
}


/* =========================
   RESULT ARROW
========================= */

.search-page-result-arrow {
    margin-left: 15px;
    color: #aaa;
    font-size: 12px;
}


/* =========================
   RESULT COUNT
========================= */

.search-page-result-count {
    padding: 13px 20px;
    background: #fafafa;
    border-top: 1px solid #eeeeee;
    color: #000000;
    font-size: 12px;
}


/* =========================
   MOBILE
========================= */

@media (max-width: 700px) {

    .search-page-result {
        padding: 14px;
    }

    .search-page-result-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        margin-right: 12px;
    }

}

</style>


<?php require APP_PATH . 'views/layouts/footer.php'; ?>