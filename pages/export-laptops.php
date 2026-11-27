<?php

include("../includes/auth.php");
include("../config/database.php");


/*
 * Get laptop records
 */

$stmt = $conn->query("
    SELECT
        id,
        serial_number,
        manufacturer,
        model,
        processor,
        ram,
        storage,
        graphics,
        operating_system,
        purchase_date,
        warranty_expiry,
        location,
        status,
        remarks
    FROM laptops
    ORDER BY id DESC
");

$laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
 * CSV file name
 */

$filename = "laptop_inventory_report_" . date("Y-m-d") . ".csv";


/*
 * Tell browser this is a downloadable CSV file
 */

header('Content-Type: text/csv; charset=utf-8');

header(
    'Content-Disposition: attachment; filename="' . $filename . '"'
);


/*
 * Open output stream
 */

$output = fopen('php://output', 'w');


/*
 * CSV column headings
 */

fputcsv($output, [
    'ID',
    'Serial Number',
    'Manufacturer',
    'Model',
    'Processor',
    'RAM',
    'Storage',
    'Graphics',
    'Operating System',
    'Purchase Date',
    'Warranty Expiry',
    'Location',
    'Status',
    'Remarks'
]);


/*
 * Add laptop records
 */

foreach ($laptops as $laptop) {

    fputcsv($output, [
        $laptop['id'],
        $laptop['serial_number'],
        $laptop['manufacturer'],
        $laptop['model'],
        $laptop['processor'],
        $laptop['ram'],
        $laptop['storage'],
        $laptop['graphics'],
        $laptop['operating_system'],
        $laptop['purchase_date'],
        $laptop['warranty_expiry'],
        $laptop['location'],
        $laptop['status'],
        $laptop['remarks']
    ]);

}


/*
 * Close file
 */

fclose($output);

exit;