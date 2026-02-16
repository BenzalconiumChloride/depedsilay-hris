<?php
require_once '../global-library/database.php';

$view = $_GET['view'] ?? 'employees';

$currentPage = 'Employees';

switch ($view) {

    case 'employees':
        $content   = 'employees.php';
        $pageTitle = 'Employees';
        break;

    case 'view-employee':
        $content   = 'view-employee.php';
        $pageTitle = 'View Employee';
        break;

    default:
        $content   = 'employees.php';
        $pageTitle = 'Employees';
        break;
}

require_once '../include/template.php';
?>