<?php

include("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $serial_number = trim($_POST['serial_number']);
    $manufacturer = trim($_POST['manufacturer']);
    $model = trim($_POST['model']);
    $processor = trim($_POST['processor']);
    $ram = trim($_POST['ram']);
    $storage = trim($_POST['storage']);
    $graphics = trim($_POST['graphics']);
    $operating_system = trim($_POST['operating_system']);
    $purchase_date = $_POST['purchase_date'];
    $warranty_expiry = $_POST['warranty_expiry'];
    $location = trim($_POST['location']);
    $status = $_POST['status'];
    $remarks = trim($_POST['remarks']);

    if (empty($serial_number)) {

        echo "<script>alert('Serial Number is Required');</script>";

    } else {

        $sql = "INSERT INTO laptops
        (serial_number, manufacturer, model, processor, ram, storage, graphics,
        operating_system, purchase_date, warranty_expiry, location, status, remarks)

        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        try {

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
                $remarks
            ]);

            echo "<script>
                    alert('Laptop Added Successfully');
                    window.location='laptops.php';
                  </script>";

        } catch (PDOException $e) {

            echo "<h3>Database Error:</h3>";
            echo $e->getMessage();

        }

    }

}

include("../includes/header.php");

?>
<!-- <?php include("../includes/header.php"); ?> -->

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <!-- Page Title -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Add Laptop</h2>

                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="dashboard.php">Dashboard</a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="laptops.php">Laptops</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Add Laptop
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        <i class="bi bi-laptop"></i>
                        Add New Laptop
                    </h4>

                </div>

                <div class="card-body">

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
                                    placeholder="Enter Serial Number"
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
                                        placeholder="Select or Type Manufacturer">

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
                                    placeholder="Enter Model">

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
                                        placeholder="Intel / AMD">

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
                                    placeholder="8GB / 16GB / 32GB">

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
                                        placeholder="256GB SSD">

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
                                        placeholder="Intel / NVIDIA">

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
                                        placeholder="Windows 11">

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
                                        class="form-control">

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
                                    class="form-control">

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
                                        placeholder="Enter Location">

                            </div>

                            <!-- Status -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Status
                                </label>

                                <select name="status" class="form-select">

                                    <option>Available</option>

                                    <option>Assigned</option>

                                    <option>Maintenance</option>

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
                                    rows="4"
                                    placeholder="Additional Information"></textarea>
                            </div>

                        </div>

                        <div class="text-end">

                            <button type="reset" class="btn btn-secondary">

                                <i class="bi bi-arrow-clockwise"></i>

                                Reset

                            </button>

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-save"></i>

                                Save Laptop

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>