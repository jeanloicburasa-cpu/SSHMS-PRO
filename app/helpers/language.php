<?php

function currentLanguage()
{
    return $_SESSION['user']['language'] ?? 'English';
}

function t($text)
{
    static $translations = [
        'Kinyarwanda' => [
            'Dashboard' => 'Ikibaho', 'Main' => 'Ibanze', 'Inventory' => 'Ububiko',
            'Purchasing' => 'Kugura', 'Transactions' => 'Ibikorwa', 'Sales' => 'Kugurisha',
            'System' => 'Sisitemu', 'Products' => 'Ibicuruzwa', 'Categories' => 'Ibyiciro',
            'Suppliers' => 'Abatanga ibicuruzwa', 'Purchases' => 'Ibyaguzwe', 'Customers' => 'Abakiriya',
            'Reports' => 'Raporo', 'Users' => 'Abakoresha', 'Settings' => 'Igenamiterere',
            'Logout' => 'Sohoka', 'Login' => 'Injira', 'Username' => 'Izina ukoresha',
            'Password' => 'Ijambobanga', 'Search...' => 'Shakisha...', 'Search' => 'Shakisha',
            'Notifications' => 'Imenyesha', 'Mark all as read' => 'Soma byose',
            'Loading notifications...' => 'Gutegereza imenyesha...', 'No notifications yet.' => 'Nta menyesha riraboneka.',
            'Dashboard' => 'Ikibaho', 'Welcome back' => 'Murakaza neza', 'New Sale' => 'Igurisha rishya',
            "Today's Sales" => "Igurisha ry'uyu munsi", "Today's Revenue" => "Amafaranga y'uyu munsi",
            'Low Stock' => 'Ububiko buke', 'Recent Sales' => 'Ibyagurishijwe vuba',
            'Sale No' => "Nimero y'igurisha", 'Customer' => 'Umukiriya', 'Date' => 'Itariki',
            'Total' => 'Igiteranyo', 'No sales have been recorded yet.' => 'Nta gurisha rirandikwa.',
            'Add Product' => 'Ongeramo igicuruzwa', 'Add Category' => 'Ongeramo icyiciro',
            'Add Supplier' => 'Ongeramo utanga ibicuruzwa', 'Add Customer' => 'Ongeramo umukiriya',
            'Add User' => 'Ongeramo ukoresha', 'Create' => 'Bika', 'Save' => 'Bika',
            'Update' => 'Hindura', 'Edit' => 'Hindura', 'Delete' => 'Siba', 'View' => 'Reba',
            'Print' => 'Capisha', 'Cancel' => 'Hagarika', 'Status' => 'Imiterere',
            'Active' => 'Bikora', 'Inactive' => 'Ntabikora', 'Name' => 'Izina', 'Phone' => 'Telefoni',
            'Email' => 'Imeyili', 'Address' => 'Aderesi', 'Role' => 'Uruhare', 'Language' => 'Ururimi',
            'English' => 'Icyongereza', 'French' => 'Igifaransa', 'Kinyarwanda' => 'Kinyarwanda',
            'Select Language' => 'Hitamo ururimi', 'Language updated successfully.' => 'Ururimi rwahinduwe neza.',
            'Products count' => 'Ibicuruzwa', 'Categories count' => 'Ibyiciro', 'Suppliers count' => 'Abatanga',
            'Customers count' => 'Abakiriya', 'Stock' => 'Ububiko', 'Price' => 'Igiciro',
            'Buying Price' => 'Igiciro cyo kugura', 'Selling Price' => 'Igiciro cyo kugurisha',
            'Quantity' => 'Ingano', 'Minimum Stock' => 'Ububiko ntarengwa', 'Description' => 'Ibisobanuro',
            'Actions' => 'Ibikorwa', 'No.' => 'No.', 'Database ID' => 'ID yo muri database', 'Purchase' => 'Kugura', 'Sale' => 'Igurisha',
            'Report' => 'Raporo', 'Stock Report' => "Raporo y'ububiko", 'Sales Report' => "Raporo y'igurisha",
            'Purchase Report' => "Raporo y'ibyaguzwe", 'Customer Report' => "Raporo y'abakiriya",
            'Supplier Report' => "Raporo y'abatanga ibicuruzwa", 'Business Name' => "Izina ry'ubucuruzi",
            'Currency' => 'Ifaranga', 'Low Stock Limit' => "Umupaka w'ububiko buke",
            'No products found.' => 'Nta bicuruzwa bibonetse.', 'No customers found.' => 'Nta bakiriya babonetse.',
            'No suppliers found.' => 'Nta batanga ibicuruzwa babonetse.', 'No categories found.' => 'Nta byiciro bibonetse.',
            'No users found.' => 'Nta bakoresha babonetse.', 'All rights reserved.' => 'Uburenganzira bwose burabitswe.',
        ],
    ];

    $language = currentLanguage();
    return $translations[$language][$text] ?? $text;
}
