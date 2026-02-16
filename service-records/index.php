<?php
require_once '../global-library/database.php';

if (isset($_GET['service-records'])) {
    $view = 'service-records';
} else {
    $view = '';
}

$currentPage = 'Service Records';

switch ($view) {
    case 'service-records':
        $content   = 'service-records.php';
        $pageTitle = 'Service Records';
        break;

    default:
        $content   = 'service-records.php';
        $pageTitle = 'Service Records';
        break;
}

require_once '../include/template.php';

?>