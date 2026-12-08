<!DOCTYPE html>
<html lang="<?= currentLanguage() === 'Kinyarwanda' ? 'rw' : (currentLanguage() === 'French' ? 'fr' : 'en'); ?>" data-language="<?= htmlspecialchars(currentLanguage()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSHMS PRO</title>
    <link rel="manifest" href="<?= BASE_URL ?>manifest.json">
    <meta name="theme-color" content="#0b1220">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>public/icons/icon-192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>public/icons/icon-32.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<style>
.install-app-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 12px;
    border: 0;
    border-radius: 8px;
    background: #059669;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}
.install-app-button:hover {
    filter: brightness(0.95);
}
@media (max-width: 700px) {
    .install-app-button span {
        display: none;
    }
    .install-app-button {
        width: 38px;
        padding: 0;
    }
}
</style>
<body>
<?php if (isset($_SESSION['user'])): ?>
    <?php require APP_PATH . 'views/layouts/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <div class="topbar-title">
                <h2><?= htmlspecialchars(t($page_title ?? 'Dashboard')); ?></h2>
                <div class="topbar-datetime">
                    <small><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars(date('l, d F Y')); ?></small>
                    <small class="online-clock" id="onlineClock" data-server-time="<?= time(); ?>" aria-label="Current Rwanda time">
                        <i class="fa-regular fa-clock"></i>
                        <span id="onlineClockText"><?= htmlspecialchars(date('H:i:s')); ?></span>
                    </small>
                </div>
            </div>
            <div class="topbar-right">
                <div class="global-search-wrapper" id="globalSearchWrapper">
                    <form action="<?= BASE_URL ?>index.php" method="GET" class="global-search-form" id="globalSearchForm">
                        <input type="hidden" name="action" value="search">
                        <i class="fa-solid fa-magnifying-glass search-leading-icon"></i>
                        <input type="text" id="globalSearch" name="q" placeholder="<?= htmlspecialchars(t('Search...')); ?>" autocomplete="off">
                        <button type="submit" class="global-search-button" title="<?= htmlspecialchars(t('Search')); ?>"><i class="fa-solid fa-arrow-right"></i></button>
                    </form>
                    <div id="globalSearchDropdown" class="global-search-dropdown" style="display:none;"><div id="globalSearchResults" class="global-search-results"></div></div>
                </div>
                <div class="language-switcher">
                    <form method="POST" action="<?= BASE_URL ?>index.php?action=update_language">
                        <?= csrf_field(); ?>
                        <i class="fa-solid fa-language"></i>
                        <select name="language" onchange="this.form.submit()" aria-label="Language">
                            <option value="English" <?= currentLanguage() === 'English' ? 'selected' : ''; ?>>English</option>
                            <option value="Kinyarwanda" <?= currentLanguage() === 'Kinyarwanda' ? 'selected' : ''; ?>>Kinyarwanda</option>
                            <option value="French" <?= currentLanguage() === 'French' ? 'selected' : ''; ?>>Français</option>
                        </select>
                    </form>
                </div>
                <div class="notification-wrapper" id="notificationWrapper">
                    <button type="button" id="notificationButton" class="notification-button" title="<?= htmlspecialchars(t('Notifications')); ?>" aria-label="<?= htmlspecialchars(t('Notifications')); ?>"><i class="fa-solid fa-bell"></i><span id="notificationBadge" class="notification-badge" style="display:none;">0</span></button>
                    <div id="notificationDropdown" class="notification-dropdown" style="display:none;">
                        <div class="notification-header"><strong><?= t('Notifications'); ?></strong><button type="button" id="markAllNotificationsRead"><?= t('Mark all as read'); ?></button></div>
                        <div id="notificationList" class="notification-list"><div class="notification-empty"><?= t('Loading notifications...'); ?></div></div>
                    </div>
                </div>
                <button type="button" id="installAppButton" class="install-app-button"
                        style="display:none;"
                        title="Install SSHMS PRO"
                        aria-label="Install SSHMS PRO">
                    <i class="fa-solid fa-download"></i>
                    <span>Install App</span>
                </button>
            </div>
        </div>
        <div class="content">

<script>
(function(){
    const lang=document.documentElement.dataset.language || 'English';
    if(lang==='English') return;
    const dict={
      Kinyarwanda:{'Dashboard':'Ikibaho','Main':'Ibanze','Inventory':'Ububiko','Purchasing':'Kugura','Transactions':'Ibikorwa','Sales':'Kugurisha','System':'Sisitemu','Products':'Ibicuruzwa','Categories':'Ibyiciro','Suppliers':'Abatanga ibicuruzwa','Purchases':'Ibyaguzwe','Customers':'Abakiriya','Reports':'Raporo','Users':'Abakoresha','Settings':'Igenamiterere','Logout':'Sohoka','Login':'Injira','Search...':'Shakisha...','Search':'Shakisha','Notifications':'Imenyesha','Mark all as read':'Soma byose','Loading notifications...':'Gutegereza imenyesha...','New Sale':'Igurisha rishya','Recent Sales':'Ibyagurishijwe vuba','Sale No':"Nimero y'igurisha",'Customer':'Umukiriya','Date':'Itariki','Total':'Igiteranyo','View':'Reba','Low Stock':'Ububiko buke','Actions':'Ibikorwa','No.':'No.','Status':'Imiterere','Active':'Bikora','Inactive':'Ntabikora','Name':'Izina','Phone':'Telefoni','Email':'Imeyili','Address':'Aderesi','Role':'Uruhare','Language':'Ururimi','Save':'Bika','Create':'Bika','Update':'Hindura','Edit':'Hindura','Delete':'Siba','Cancel':'Hagarika','Print':'Capisha','Quantity':'Ingano','Stock':'Ububiko','Price':'Igiciro','Description':'Ibisobanuro'},
      French:{'Dashboard':'Tableau de bord','Main':'Principal','Inventory':'Inventaire','Purchasing':'Achats','Sales':'Ventes','System':'Système','Products':'Produits','Categories':'Catégories','Suppliers':'Fournisseurs','Purchases':'Achats','Customers':'Clients','Reports':'Rapports','Users':'Utilisateurs','Settings':'Paramètres','Logout':'Déconnexion','Search...':'Rechercher...','Search':'Rechercher','Notifications':'Notifications','Mark all as read':'Tout marquer comme lu','New Sale':'Nouvelle vente','Recent Sales':'Ventes récentes','Customer':'Client','Date':'Date','Total':'Total','View':'Voir','Low Stock':'Stock faible','Actions':'Actions','No.':'N°','Status':'Statut','Active':'Actif','Inactive':'Inactif','Name':'Nom','Phone':'Téléphone','Email':'E-mail','Address':'Adresse','Role':'Rôle','Language':'Langue','Save':'Enregistrer','Create':'Créer','Update':'Mettre à jour','Edit':'Modifier','Delete':'Supprimer','Cancel':'Annuler','Print':'Imprimer','Quantity':'Quantité','Stock':'Stock','Price':'Prix','Description':'Description'}
    }[lang]||{};
    const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT); const nodes=[]; while(walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach(n=>{const v=n.nodeValue.trim(); if(dict[v]) n.nodeValue=n.nodeValue.replace(v,dict[v]);});
    document.querySelectorAll('input[placeholder]').forEach(el=>{if(dict[el.placeholder]) el.placeholder=dict[el.placeholder];});
    document.querySelectorAll('button[title],a[title]').forEach(el=>{if(dict[el.title]) el.title=dict[el.title];});
})();
</script>

        <!-- =========================
             GLOBAL SEARCH JAVASCRIPT
        ========================== -->

        <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                /*
                 * =========================
                 * GLOBAL SEARCH
                 * =========================
                 */

                const globalSearch =
                    document.getElementById(
                        'globalSearch'
                    );

                const globalSearchWrapper =
                    document.getElementById(
                        'globalSearchWrapper'
                    );

                const globalSearchDropdown =
                    document.getElementById(
                        'globalSearchDropdown'
                    );

                const globalSearchResults =
                    document.getElementById(
                        'globalSearchResults'
                    );

                let searchTimer = null;


                /*
                 * SEARCH FUNCTION
                 */

                function performGlobalSearch(query) {

                    query = query.trim();


                    if (query.length < 2) {

                        globalSearchDropdown.style.display =
                            'none';

                        globalSearchResults.innerHTML =
                            '';

                        return;

                    }


                    globalSearchResults.innerHTML = `
                        <div class="global-search-loading">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            Searching...
                        </div>
                    `;

                    globalSearchDropdown.style.display =
                        'block';


                    fetch(
                        '<?= BASE_URL ?>index.php?action=search_suggestions&q='
                        + encodeURIComponent(query)
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (!data.success) {

                            globalSearchResults.innerHTML = `
                                <div class="global-search-empty">
                                    Search failed.
                                </div>
                            `;

                            return;

                        }


                        renderGlobalSearchResults(
                            data.results || [],
                            query
                        );

                    })

                    .catch(function (error) {

                        console.error(
                            'Global search error:',
                            error
                        );

                        globalSearchResults.innerHTML = `
                            <div class="global-search-empty">
                                Unable to search right now.
                            </div>
                        `;

                    });

                }


                /*
                 * DISPLAY SEARCH RESULTS
                 */

                function renderGlobalSearchResults(
                    results,
                    query
                ) {

                    if (
                        !results ||
                        results.length === 0
                    ) {

                        globalSearchResults.innerHTML = `
                            <div class="global-search-empty">

                                <i class="fa-solid fa-magnifying-glass"></i>

                                <span>
                                    No results found for
                                    "<strong>${escapeHtml(query)}</strong>"
                                </span>

                            </div>
                        `;

                        return;

                    }


                    globalSearchResults.innerHTML = '';


                    results.forEach(
                        function (result) {

                            const link =
                                document.createElement('a');

                            link.className =
                                'global-search-item';

                            link.href =
                                result.url || '#';


                            /*
                             * ICON
                             */

                            const icon =
                                document.createElement('div');

                            icon.className =
                                'global-search-item-icon';

                            const iconElement =
                                document.createElement('i');

                            iconElement.className =
                                'fa-solid ' +
                                (
                                    result.icon ||
                                    'fa-magnifying-glass'
                                );

                            icon.appendChild(
                                iconElement
                            );


                            /*
                             * CONTENT
                             */

                            const content =
                                document.createElement('div');

                            content.className =
                                'global-search-item-content';


                            const name =
                                document.createElement('div');

                            name.className =
                                'global-search-item-name';

                            name.textContent =
                                result.name || '';



                            const type =
                                document.createElement('div');

                            type.className =
                                'global-search-item-type';

                            type.textContent =
                                result.type || '';


                            content.appendChild(name);

                            content.appendChild(type);


                            /*
                             * ARROW
                             */

                            const arrow =
                                document.createElement('div');

                            arrow.className =
                                'global-search-item-arrow';

                            arrow.innerHTML =
                                '<i class="fa-solid fa-chevron-right"></i>';


                            /*
                             * BUILD RESULT
                             */

                            link.appendChild(icon);

                            link.appendChild(content);

                            link.appendChild(arrow);


                            globalSearchResults.appendChild(
                                link
                            );

                        }
                    );


                    /*
                     * VIEW ALL RESULTS
                     */

                    const viewAll =
                        document.createElement('a');

                    viewAll.className =
                        'global-search-view-all';

                    viewAll.href =
                        '<?= BASE_URL ?>index.php?action=search&q='
                        + encodeURIComponent(query);

                    viewAll.innerHTML = `
                        <i class="fa-solid fa-magnifying-glass"></i>
                        View all search results
                    `;


                    globalSearchResults.appendChild(
                        viewAll
                    );

                }


                /*
                 * ESCAPE HTML
                 */

                function escapeHtml(value) {

                    const div =
                        document.createElement('div');

                    div.textContent =
                        value;

                    return div.innerHTML;

                }


                /*
                 * INPUT EVENT
                 */

                if (globalSearch) {

                    globalSearch.addEventListener(
                        'input',
                        function () {

                            clearTimeout(
                                searchTimer
                            );


                            const query =
                                this.value;


                            searchTimer =
                                setTimeout(
                                    function () {

                                        performGlobalSearch(
                                            query
                                        );

                                    },
                                    300
                                );

                        }
                    );


                    /*
                     * OPEN DROPDOWN IF VALUE EXISTS
                     */

                    globalSearch.addEventListener(
                        'focus',
                        function () {

                            if (
                                this.value.trim().length >= 2
                            ) {

                                performGlobalSearch(
                                    this.value
                                );

                            }

                        }
                    );

                }


                /*
                 * PREVENT DROPDOWN CLICK FROM CLOSING
                 */

                if (globalSearchDropdown) {

                    globalSearchDropdown.addEventListener(
                        'click',
                        function (event) {

                            event.stopPropagation();

                        }
                    );

                }


                /*
                 * CLOSE SEARCH WHEN CLICKING OUTSIDE
                 */

                document.addEventListener(
                    'click',
                    function (event) {

                        if (
                            globalSearchWrapper &&
                            !globalSearchWrapper.contains(
                                event.target
                            )
                        ) {

                            globalSearchDropdown.style.display =
                                'none';

                        }

                    }
                );


                /*
                 * ESC KEY CLOSES SEARCH
                 */

                document.addEventListener(
                    'keydown',
                    function (event) {

                        if (
                            event.key === 'Escape'
                        ) {

                            globalSearchDropdown.style.display =
                                'none';

                        }

                    }
                );


                /*
                 * =========================
                 * NOTIFICATIONS
                 * =========================
                 */

                const notificationButton =
                    document.getElementById(
                        'notificationButton'
                    );

                const notificationDropdown =
                    document.getElementById(
                        'notificationDropdown'
                    );

                const notificationBadge =
                    document.getElementById(
                        'notificationBadge'
                    );

                const notificationList =
                    document.getElementById(
                        'notificationList'
                    );

                const markAllButton =
                    document.getElementById(
                        'markAllNotificationsRead'
                    );

                const notificationWrapper =
                    document.getElementById(
                        'notificationWrapper'
                    );


                /*
                 * =========================
                 * LOAD NOTIFICATIONS
                 * =========================
                 */

                function loadNotifications() {

                    fetch(
                        '<?= BASE_URL ?>index.php?action=notification_data'
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (!data.success) {

                            return;

                        }


                        updateBadge(
                            data.unread_count
                        );


                        renderNotifications(
                            data.notifications
                        );

                    })

                    .catch(function (error) {

                        console.error(
                            'Notification error:',
                            error
                        );

                    });

                }


                /*
                 * =========================
                 * UPDATE BADGE
                 * =========================
                 */

                function updateBadge(count) {

                    count =
                        parseInt(count) || 0;


                    if (count > 0) {

                        notificationBadge.textContent =
                            count > 99
                                ? '99+'
                                : count;

                        notificationBadge.style.display =
                            'flex';

                    } else {

                        notificationBadge.style.display =
                            'none';

                    }

                }


                /*
                 * =========================
                 * DISPLAY NOTIFICATIONS
                 * =========================
                 */

                function renderNotifications(
                    notifications
                ) {

                    if (
                        !notifications ||
                        notifications.length === 0
                    ) {

                        notificationList.innerHTML = `
                            <div class="notification-empty">
                                No notifications
                            </div>
                        `;

                        return;

                    }


                    notificationList.innerHTML = '';


                    notifications.forEach(
                        function (notification) {

                            const item =
                                document.createElement(
                                    'div'
                                );


                            item.className =
                                'notification-item';


                            if (
                                parseInt(
                                    notification.is_read
                                ) === 0
                            ) {

                                item.classList.add(
                                    'unread'
                                );

                            }


                            item.dataset.id =
                                notification.id;


                            const title =
                                document.createElement(
                                    'div'
                                );

                            title.className =
                                'notification-item-title';

                            title.textContent =
                                notification.action ||
                                'Notification';


                            const description =
                                document.createElement(
                                    'div'
                                );

                            description.className =
                                'notification-item-description';

                            description.textContent =
                                notification.description ||
                                '';


                            const time =
                                document.createElement(
                                    'div'
                                );

                            time.className =
                                'notification-item-time';

                            time.textContent =
                                notification.created_at ||
                                '';


                            item.appendChild(title);

                            item.appendChild(
                                description
                            );

                            item.appendChild(time);


                            /*
                             * MARK NOTIFICATION
                             * AS READ WHEN CLICKED
                             */

                            item.addEventListener(
                                'click',
                                function () {

                                    markNotificationRead(
                                        notification.id
                                    );

                                }
                            );


                            notificationList.appendChild(
                                item
                            );

                        }
                    );

                }


                /*
                 * =========================
                 * MARK ONE AS READ
                 * =========================
                 */

                function markNotificationRead(id) {

                    const formData =
                        new FormData();


                    formData.append(
                        'id',
                        id
                    );


                    fetch(
                        '<?= BASE_URL ?>index.php?action=mark_notification_read',
                        {
                            method: 'POST',
                            body: formData
                        }
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (data.success) {

                            loadNotifications();

                        }

                    })

                    .catch(function (error) {

                        console.error(
                            'Mark notification error:',
                            error
                        );

                    });

                }


                /*
                 * =========================
                 * MARK ALL AS READ
                 * =========================
                 */

                if (markAllButton) {

                    markAllButton.addEventListener(
                        'click',
                        function (event) {

                            event.stopPropagation();


                            fetch(
                                '<?= BASE_URL ?>index.php?action=mark_notifications_read',
                                {
                                    method: 'POST'
                                }
                            )

                            .then(
                                function (response) {

                                    return response.json();

                                }
                            )

                            .then(function (data) {

                                if (data.success) {

                                    loadNotifications();

                                }

                            })

                            .catch(function (error) {

                                console.error(
                                    'Mark all notifications error:',
                                    error
                                );

                            });

                        }
                    );

                }


                /*
                 * =========================
                 * OPEN / CLOSE NOTIFICATIONS
                 * =========================
                 */

                if (notificationButton) {

                    notificationButton.addEventListener(
                        'click',
                        function (event) {

                            event.stopPropagation();


                            if (
                                notificationDropdown
                                    .style
                                    .display ===
                                'none'
                            ) {

                                notificationDropdown.style.display =
                                    'block';

                                loadNotifications();

                            } else {

                                notificationDropdown.style.display =
                                    'none';

                            }

                        }
                    );

                }


                /*
                 * =========================
                 * PREVENT NOTIFICATION
                 * DROPDOWN CLOSING
                 * =========================
                 */

                if (notificationDropdown) {

                    notificationDropdown.addEventListener(
                        'click',
                        function (event) {

                            event.stopPropagation();

                        }
                    );

                }


                /*
                 * =========================
                 * CLOSE NOTIFICATIONS
                 * OUTSIDE CLICK
                 * =========================
                 */

                document.addEventListener(
                    'click',
                    function (event) {

                        if (
                            notificationWrapper &&
                            !notificationWrapper.contains(
                                event.target
                            )
                        ) {

                            notificationDropdown.style.display =
                                'none';

                        }

                    }
                );


                /*
                 * =========================
                 * INITIAL LOAD
                 * =========================
                 */

                loadNotifications();


                /*
                 * =========================
                 * AUTO REFRESH
                 * Every 30 seconds
                 * =========================
                 */

                setInterval(
                    loadNotifications,
                    30000
                );

            }
        );

        </script>


<?php endif; ?>