<?php

/*
|--------------------------------------------------------------------------
| Full Excel Report (one .xlsx file, several sheets)
|--------------------------------------------------------------------------
| Sheets: Summary, Laptops, Users, Assignments, Transfers, Returns,
|         Maintenance
|
| No extra library or PHP extension is needed. The .xlsx file is built
| directly by the helper functions below.
*/

include("../includes/auth.php");
include("../config/database.php");


/* ======================================================================
   Helper functions (build the .xlsx file)
   ====================================================================== */

// 1 -> A, 2 -> B, 27 -> AA
function xlsxColName(int $n): string
{
    $s = '';
    while ($n > 0) {
        $m = ($n - 1) % 26;
        $s = chr(65 + $m) . $s;
        $n = intdiv($n - 1, 26);
    }
    return $s;
}

// Make text safe to put inside the XML
function xlsxClean($v): string
{
    $v = (string)$v;
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);
    return htmlspecialchars($v, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function xlsxLen($v): int
{
    $v = (string)$v;
    return function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);
}

// One cell. Style: 1 = header, 2 = section title, 3 = normal data cell
function xlsxCell(int $col, int $row, $value, int $style): string
{
    $ref = xlsxColName($col) . $row;

    if ($value === null || $value === '') {
        return '<c r="' . $ref . '" s="' . $style . '"/>';
    }

    if (is_int($value) || is_float($value)) {
        return '<c r="' . $ref . '" s="' . $style . '"><v>' . $value . '</v></c>';
    }

    return '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
        . xlsxClean($value) . '</t></is></c>';
}

/*
 | $rows = list of ['type' => 'header' | 'section' | 'data', 'cells' => [...]]
 */
function xlsxSheet(array $rows, bool $freezeHeader = true): array
{
    $styleFor = ['header' => 1, 'section' => 2, 'data' => 3];

    // Column widths from the longest text in each column
    $widths = [];
    foreach ($rows as $r) {
        foreach ($r['cells'] as $i => $v) {
            $len = xlsxLen($v);
            if (!isset($widths[$i]) || $len > $widths[$i]) {
                $widths[$i] = $len;
            }
        }
    }

    $cols = '';
    foreach ($widths as $i => $len) {
        $w = max(12, min(50, $len + 3));
        $n = $i + 1;
        $cols .= '<col min="' . $n . '" max="' . $n . '" width="' . $w . '" customWidth="1"/>';
    }

    $sheetData = '';
    $rowNo = 0;
    $maxCols = 1;

    foreach ($rows as $r) {
        $rowNo++;
        $style = $styleFor[$r['type']] ?? 3;
        $attr = ($r['type'] === 'header') ? ' ht="22" customHeight="1"' : '';

        $cellsXml = '';
        foreach ($r['cells'] as $i => $v) {
            $cellsXml .= xlsxCell($i + 1, $rowNo, $v, $style);
        }

        if (count($r['cells']) > $maxCols) {
            $maxCols = count($r['cells']);
        }

        $sheetData .= '<row r="' . $rowNo . '"' . $attr . '>' . $cellsXml . '</row>';
    }

    $view = '<sheetView workbookViewId="0">';
    if ($freezeHeader) {
        $view .= '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '<selection pane="bottomLeft"/>';
    }
    $view .= '</sheetView>';

    $filter = '';
    $filterRef = '';
    if ($freezeHeader && $rowNo >= 1) {
        $filterRef = 'A1:' . xlsxColName($maxCols) . $rowNo;
        $filter = '<autoFilter ref="' . $filterRef . '"/>';
    }

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<sheetViews>' . $view . '</sheetViews>'
        . '<sheetFormatPr defaultRowHeight="15"/>'
        . '<cols>' . $cols . '</cols>'
        . '<sheetData>' . $sheetData . '</sheetData>'
        . $filter
        . '</worksheet>';

    return [$xml, $filterRef];
}

function xlsxStylesXml(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="3">'
        .   '<font><sz val="11"/><name val="Calibri"/></font>'
        .   '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
        .   '<font><b/><sz val="11"/><name val="Calibri"/></font>'
        . '</fonts>'
        . '<fills count="4">'
        .   '<fill><patternFill patternType="none"/></fill>'
        .   '<fill><patternFill patternType="gray125"/></fill>'
        .   '<fill><patternFill patternType="solid"><fgColor rgb="FF305496"/><bgColor indexed="64"/></patternFill></fill>'
        .   '<fill><patternFill patternType="solid"><fgColor rgb="FFD9E2F3"/><bgColor indexed="64"/></patternFill></fill>'
        . '</fills>'
        . '<borders count="2">'
        .   '<border><left/><right/><top/><bottom/><diagonal/></border>'
        .   '<border>'
        .     '<left style="thin"><color rgb="FFBFBFBF"/></left>'
        .     '<right style="thin"><color rgb="FFBFBFBF"/></right>'
        .     '<top style="thin"><color rgb="FFBFBFBF"/></top>'
        .     '<bottom style="thin"><color rgb="FFBFBFBF"/></bottom>'
        .     '<diagonal/>'
        .   '</border>'
        . '</borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="4">'
        .   '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
        .   '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
        .   '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
        .   '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
        . '</cellXfs>'
        . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
        . '</styleSheet>';
}

// Pack the files into a .zip (an .xlsx file is just a zip of XML files)
function xlsxZip(array $files): string
{
    $data = '';
    $central = '';
    $count = 0;

    $now = time();
    $dosTime = ((int)date('H', $now) << 11) | ((int)date('i', $now) << 5) | (int)(date('s', $now) / 2);
    $dosDate = (((int)date('Y', $now) - 1980) << 9) | ((int)date('n', $now) << 5) | (int)date('j', $now);

    foreach ($files as $name => $content) {
        $crc = crc32($content);
        $size = strlen($content);
        $offset = strlen($data);

        $data .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0x0800, 0, $dosTime, $dosDate, $crc, $size, $size, strlen($name), 0)
            . $name . $content;

        $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0x0800, 0, $dosTime, $dosDate, $crc, $size, $size, strlen($name), 0, 0, 0, 0, 0, $offset)
            . $name;

        $count++;
    }

    $end = pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($central), strlen($data), 0);

    return $data . $central . $end;
}

function xlsxBuild(array $sheets): string
{
    $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';

    $sheetTags = '';
    $wbRels = '';
    $definedNames = '';
    $files = [];
    $n = 0;

    foreach ($sheets as $name => $sheet) {
        $n++;
        $contentTypes .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        $sheetTags .= '<sheet name="' . xlsxClean($name) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
        $wbRels .= '<Relationship Id="rId' . $n . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';

        [$sheetXml, $filterRef] = xlsxSheet($sheet['rows'], $sheet['freeze']);
        $files['xl/worksheets/sheet' . $n . '.xml'] = $sheetXml;

        if ($filterRef !== '') {
            [$from, $to] = explode(':', $filterRef);
            $abs = function ($cell) {
                preg_match('/^([A-Z]+)(\d+)$/', $cell, $m);
                return '$' . $m[1] . '$' . $m[2];
            };
            $definedNames .= '<definedName name="_xlnm._FilterDatabase" localSheetId="' . ($n - 1) . '" hidden="1">'
                . xlsxClean($name) . '!' . $abs($from) . ':' . $abs($to) . '</definedName>';
        }
    }

    $contentTypes .= '</Types>';

    $wbRels .= '<Relationship Id="rId' . ($n + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

    $head = [
        '[Content_Types].xml' => $contentTypes,

        '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>',

        'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetTags . '</sheets>'
            . ($definedNames !== '' ? '<definedNames>' . $definedNames . '</definedNames>' : '')
            . '</workbook>',

        'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $wbRels . '</Relationships>',

        'xl/styles.xml' => xlsxStylesXml(),
    ];

    return xlsxZip($head + $files);
}

// Shortcuts for building sheet rows
function hdr(array $cells): array { return ['type' => 'header',  'cells' => $cells]; }
function sec(array $cells): array { return ['type' => 'section', 'cells' => $cells]; }
function dat(array $cells): array { return ['type' => 'data',    'cells' => $cells]; }


/* ======================================================================
   Collect the data
   ====================================================================== */

try {

    $laptops = $conn->query("
        SELECT id, serial_number, manufacturer, model, processor, ram, storage,
               graphics, operating_system, purchase_date, warranty_expiry,
               location, status, remarks
        FROM laptops
        WHERE deleted_at IS NULL
        ORDER BY id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $users = $conn->query("
        SELECT id, employee_id, employee_name, department, designation, employment_type,
               email, phone, status
        FROM users
        WHERE deleted_at IS NULL
        ORDER BY id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Who holds a laptop right now (the latest assignment of each assigned laptop)
    $current = $conn->query("
        SELECT a.id AS assignment_id, a.laptop_id, a.user_id
        FROM assignments a
        INNER JOIN laptops l ON a.laptop_id = l.id
        WHERE l.status = 'Assigned'
          AND a.id = (
              SELECT MAX(a2.id)
              FROM assignments a2
              WHERE a2.laptop_id = a.laptop_id
          )
    ")->fetchAll(PDO::FETCH_ASSOC);

    $usersById = [];
    foreach ($users as $u) {
        $usersById[$u['id']] = $u;
    }

    $laptopsById = [];
    foreach ($laptops as $l) {
        $laptopsById[$l['id']] = $l;
    }

    $currentAssignmentIds = [];
    $holderOfLaptop = [];
    $laptopsOfUser = [];

    foreach ($current as $c) {
        $currentAssignmentIds[$c['assignment_id']] = true;
        $holderOfLaptop[$c['laptop_id']] = $c['user_id'];
        $laptopsOfUser[$c['user_id']][] = $c['laptop_id'];
    }

    $assignments = $conn->query("
        SELECT a.id, l.serial_number, l.manufacturer, l.model,
               u.employee_id, u.employee_name, a.assigned_date, a.remarks,
               (
                   SELECT MIN(r.return_date)
                   FROM returns r
                   WHERE r.laptop_id = a.laptop_id
                     AND r.user_id = a.user_id
                     AND r.return_date >= a.assigned_date
               ) AS return_date
        FROM assignments a
        LEFT JOIN laptops l ON a.laptop_id = l.id
        LEFT JOIN users u ON a.user_id = u.id
        ORDER BY l.serial_number ASC, a.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $transfers = $conn->query("
        SELECT created_at, description
        FROM activity_logs
        WHERE action = 'Laptop Transferred'
        ORDER BY id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $returns = $conn->query("
        SELECT r.id, l.serial_number, l.manufacturer, l.model,
               u.employee_id, u.employee_name, r.return_date, r.remarks
        FROM returns r
        LEFT JOIN laptops l ON r.laptop_id = l.id
        LEFT JOIN users u ON r.user_id = u.id
        ORDER BY r.id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $maintenance = $conn->query("
        SELECT m.id, l.serial_number, l.manufacturer, l.model,
               m.maintenance_date, m.issue, m.action_taken, m.status, m.remarks
        FROM maintenance m
        LEFT JOIN laptops l ON m.laptop_id = l.id
        ORDER BY m.id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {

    error_log("Export Report Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Could not create the report. Please try again.', 'type' => 'error'];
    header("Location: reports.php");
    exit;
}


/* ======================================================================
   Build each sheet
   ====================================================================== */

// ---- Counts for the Summary sheet ----
$totalLaptops = count($laptops);
$availableCount = $assignedCount = $maintenanceCount = 0;

foreach ($laptops as $l) {
    if ($l['status'] === 'Available')   { $availableCount++; }
    if ($l['status'] === 'Assigned')    { $assignedCount++; }
    if ($l['status'] === 'Maintenance') { $maintenanceCount++; }
}

$totalUsers = count($users);
$usersWithLaptop = count($laptopsOfUser);
$usersWithoutLaptop = $totalUsers - $usersWithLaptop;

$transferCount = count($transfers);

// ---- Summary ----
$summaryRows = [
    hdr(['Item', 'Count']),
    sec(['LAPTOPS', '']),
    dat(['Total laptops in inventory', $totalLaptops]),
    dat(['Available (free, in inventory)', $availableCount]),
    dat(['Assigned (in use)', $assignedCount]),
    dat(['In maintenance', $maintenanceCount]),
    sec(['EMPLOYEES', '']),
    dat(['Total employees', $totalUsers]),
    dat(['Employees having a laptop', $usersWithLaptop]),
    dat(['Employees not having a laptop', $usersWithoutLaptop]),
    sec(['HISTORY RECORDS', '']),
    dat(['Assignment records', count($assignments)]),
    dat(['Transfers', $transferCount]),
    dat(['Returns', count($returns)]),
    dat(['Maintenance records', count($maintenance)]),
    sec(['REPORT DETAILS', '']),
    dat(['Generated on', date('d M Y, h:i A')]),
];

// ---- Laptops ----
$laptopRows = [hdr([
    'S.No', 'Serial Number', 'Manufacturer', 'Model', 'Processor', 'RAM', 'Storage',
    'Graphics', 'Operating System', 'Purchase Date', 'Warranty Expiry', 'Location',
    'Status', 'Assigned To', 'Remarks'
])];

$sr = 1;
foreach ($laptops as $l) {
    $assignedTo = '—';
    if (isset($holderOfLaptop[$l['id']]) && isset($usersById[$holderOfLaptop[$l['id']]])) {
        $holder = $usersById[$holderOfLaptop[$l['id']]];
        $assignedTo = $holder['employee_name'] . ' (' . $holder['employee_id'] . ')';
    }

    $laptopRows[] = dat([
        $sr++, $l['serial_number'], $l['manufacturer'], $l['model'], $l['processor'],
        $l['ram'], $l['storage'], $l['graphics'], $l['operating_system'],
        $l['purchase_date'], $l['warranty_expiry'], $l['location'], $l['status'],
        $assignedTo, $l['remarks']
    ]);
}

// ---- Users ----
$userRows = [hdr([
    'S.No', 'Employee ID', 'Employee Name', 'Department', 'Designation', 'Employment Type', 'Email',
    'Phone', 'Status', 'Has Laptop?', 'Laptop(s) Assigned'
])];

$sr = 1;
foreach ($users as $u) {
    $serials = [];
    foreach ($laptopsOfUser[$u['id']] ?? [] as $laptopId) {
        if (isset($laptopsById[$laptopId])) {
            $serials[] = $laptopsById[$laptopId]['serial_number'];
        }
    }

    $userRows[] = dat([
        $sr++, $u['employee_id'], $u['employee_name'], $u['department'], $u['designation'],
                $u['employment_type'] ?: '—', $u['email'], $u['phone'], $u['status'],
        $serials ? 'Yes' : 'No',
        $serials ? implode(', ', $serials) : '—'
    ]);
}

// ---- Assignments (complete history) ----
$assignmentRows = [hdr([
    'S.No', 'Serial Number', 'Manufacturer', 'Model', 'Employee ID', 'Employee Name',
    'Assigned Date', 'Returned / Transferred On', 'Status', 'Remarks'
])];

$sr = 1;
foreach ($assignments as $a) {
    $assignmentRows[] = dat([
        $sr++, $a['serial_number'], $a['manufacturer'], $a['model'], $a['employee_id'],
        $a['employee_name'], $a['assigned_date'], $a['return_date'] ?: '—',
        isset($currentAssignmentIds[$a['id']]) ? 'Current Holder' : 'Past Holder',
        $a['remarks']
    ]);
}

// ---- Transfers ----
$transferRows = [hdr(['S.No', 'Date & Time', 'Transfer Details'])];

$sr = 1;
foreach ($transfers as $t) {
    $transferRows[] = dat([$sr++, $t['created_at'], $t['description']]);
}

// ---- Returns ----
$returnRows = [hdr([
    'S.No', 'Serial Number', 'Manufacturer', 'Model', 'Employee ID', 'Employee Name',
    'Return Date', 'Type', 'Remarks'
])];

$sr = 1;
foreach ($returns as $r) {
    $isTransfer = strpos((string)$r['remarks'], 'Transferred to another employee') === 0;

    $returnRows[] = dat([
        $sr++, $r['serial_number'], $r['manufacturer'], $r['model'], $r['employee_id'],
        $r['employee_name'], $r['return_date'], $isTransfer ? 'Transfer' : 'Return',
        $r['remarks']
    ]);
}

// ---- Maintenance ----
$maintenanceRows = [hdr([
    'S.No', 'Serial Number', 'Manufacturer', 'Model', 'Maintenance Date', 'Issue',
    'Action Taken', 'Status', 'Days Open', 'Remarks'
])];

$sr = 1;
foreach ($maintenance as $m) {
    $daysOpen = '—';

    if ($m['status'] !== 'Completed' && !empty($m['maintenance_date'])) {
        try {
            $daysOpen = (new DateTime($m['maintenance_date']))->diff(new DateTime('today'))->days;
        } catch (Exception $e) {
            $daysOpen = '—';
        }
    }

    $maintenanceRows[] = dat([
        $sr++, $m['serial_number'], $m['manufacturer'], $m['model'], $m['maintenance_date'],
        $m['issue'], $m['action_taken'], $m['status'], $daysOpen, $m['remarks']
    ]);
}

$sheets = [
    'Summary'     => ['rows' => $summaryRows,     'freeze' => false],
    'Laptops'     => ['rows' => $laptopRows,      'freeze' => true],
    'Users'       => ['rows' => $userRows,        'freeze' => true],
    'Assignments' => ['rows' => $assignmentRows,  'freeze' => true],
    'Transfers'   => ['rows' => $transferRows,    'freeze' => true],
    'Returns'     => ['rows' => $returnRows,      'freeze' => true],
    'Maintenance' => ['rows' => $maintenanceRows, 'freeze' => true],
];


/* ======================================================================
   Send the file to the browser
   ====================================================================== */

$xlsx = xlsxBuild($sheets);

while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Laptop_Inventory_Report_' . date('Y-m-d') . '.xlsx"');
header('Content-Length: ' . strlen($xlsx));
header('Cache-Control: max-age=0');

echo $xlsx;
exit;