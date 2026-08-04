<?php

include("../config/database.php");

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("Laptop ID not found.");
}

$id = $_GET['id'];

// Fetch laptop details
$stmt = $conn->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->execute([$id]);

$laptop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$laptop) {
    die("Laptop not found.");
}

// Update laptop
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $serial_number    = trim($_POST['serial_number']);
    $manufacturer     = trim($_POST['manufacturer']);
    $model            = trim($_POST['model']);
    $processor        = trim($_POST['processor']);
    $ram              = trim($_POST['ram']);
    $storage          = trim($_POST['storage']);
    $graphics         = trim($_POST['graphics']);
    $operating_system = trim($_POST['operating_system']);
    $purchase_date    = $_POST['purchase_date'];
    $warranty_expiry  = $_POST['warranty_expiry'];
    $location         = trim($_POST['location']);
    $status           = $_POST['status'];
    $remarks          = trim($_POST['remarks']);

    $sql = "UPDATE laptops SET
        serial_number=?,
        manufacturer=?,
        model=?,
        processor=?,
        ram=?,
        storage=?,
        graphics=?,
        operating_system=?,
        purchase_date=?,
        warranty_expiry=?,
        location=?,
        status=?,
        remarks=?
        WHERE id=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $serial_number,
        $manufacturer,
        $model,
        $processor,
        $ram,
        $storage,
        $graphics,
        $operating_system,
        $purchase_date,
        $warranty_expiry,
        $location,
        $status,
        $remarks,
        $id
    ]);

    echo "<script>
            alert('Laptop Updated Successfully');
            window.location='laptops.php';
          </script>";
}

include("../includes/header.php");

?>
<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h2 class="fw-bold">Edit Laptop</h2>

                    <nav>

                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a href="dashboard.php">Dashboard</a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="laptops.php">Laptops</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Edit Laptop
                            </li>

                        </ol>

                    </nav>

                </div>

            </div>
<form method="POST" action="">

                        <div class="row">

                            <!-- Serial Number -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Serial Number <span class="text-danger">*</span>
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Enter Serial Number"
                                    required> -->
                                <input
    type="text"
    name="serial_number"
    class="form-control"
    value="<?= htmlspecialchars($laptop['serial_number']) ?>"
    required>
                            </div>

                            <!-- Manufacturer -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Manufacturer
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    list="manufacturerList"
                                    placeholder="Select or Type Manufacturer"> -->

                                   <input
    type="text"
    name="manufacturer"
    class="form-control"
    list="manufacturerList"
    value="<?= htmlspecialchars($laptop['manufacturer']) ?>">

                                <datalist id="manufacturerList">

                                    <option value="Dell">
                                    <option value="HP">
                                    <option value="Lenovo">
                                    <option value="ASUS">
                                    <option value="Acer">
                                    <option value="Apple">

                                </datalist>

                            </div>

                            <!-- Model -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Model
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Enter Model"> -->

                                 <input
    type="text"
    name="model"
    class="form-control"
    value="<?= htmlspecialchars($laptop['model']) ?>">

                            </div>

                            <!-- Processor -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Processor
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Intel / AMD"> -->

                                    <input
    type="text"
    name="processor"
    class="form-control"
    value="<?= htmlspecialchars($laptop['processor']) ?>">

                            </div>

                            <!-- RAM -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    RAM
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="8GB / 16GB / 32GB"> -->

                                    <input
    type="text"
    name="ram"
    class="form-control"
    value="<?= htmlspecialchars($laptop['ram']) ?>">

                            </div>

                            <!-- Storage -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Storage
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="256GB SSD"> -->

                                    <input
    type="text"
    name="storage"
    class="form-control"
    value="<?= htmlspecialchars($laptop['storage']) ?>">

                            </div>

                            <!-- Graphics -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Graphics Card
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Intel / NVIDIA"> -->

                                    <input
    type="text"
    name="graphics"
    class="form-control"
    value="<?= htmlspecialchars($laptop['graphics']) ?>">

                            </div>

                            <!-- Operating System -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Operating System
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Windows 11"> -->

                                    <input
    type="text"
    name="operating_system"
    class="form-control"
    value="<?= htmlspecialchars($laptop['operating_system']) ?>">

                            </div>

                            <!-- Purchase Date -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Purchase Date
                                </label>

                                <!-- <input
                                    type="date"
                                    class="form-control"> -->

                                    <input
    type="date"
    name="purchase_date"
    class="form-control"
    value="<?= $laptop['purchase_date'] ?>">

                            </div>

                            <!-- Warranty -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Warranty Expiry
                                </label>

                                <!-- <input
                                    type="date"
                                    class="form-control"> -->

                                    <input
    type="date"
    name="warranty_expiry"
    class="form-control"
    value="<?= $laptop['warranty_expiry'] ?>">

                            </div>

                            <!-- Location -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Location
                                </label>

                                <!-- <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Enter Location"> -->

                                    <input
    type="text"
    name="location"
    class="form-control"
    value="<?= htmlspecialchars($laptop['location']) ?>">
                            </div>

                            <!-- Status -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Status
                                </label>

                               <select name="status" class="form-select">

    <option value="Available" <?= $laptop['status']=="Available" ? "selected" : "" ?>>
        Available
    </option>

    <option value="Assigned" <?= $laptop['status']=="Assigned" ? "selected" : "" ?>>
        Assigned
    </option>

    <option value="Maintenance" <?= $laptop['status']=="Maintenance" ? "selected" : "" ?>>
        Maintenance
    </option>

</select>

                            </div>

                            <!-- Remarks -->

                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Remarks
                                </label>

                                <!-- <textarea
                                    class="form-control"
                                    rows="4"
                                    placeholder="Additional Information"></textarea> -->

                                    <textarea
name="remarks"
class="form-control"
rows="4"><?= htmlspecialchars($laptop['remarks']) ?></textarea>
                            </div>

                        </div>

                        <div class="text-end">

                            <button type="reset" class="btn btn-secondary">

                                <i class="bi bi-arrow-clockwise"></i>

                                Reset

                            </button>

                            <button type="submit" class="btn btn-primary">

    <i class="bi bi-pencil-square"></i>

    Update Laptop

</button>

                        </div>

                    </form>
                            </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>