<?php include("../includes/auth.php"); ?>
<?php require_role(['Administrator']); ?>
<?php

require_once '../config/database.php';
require_once '../includes/csrf.php';
csrf_verify();

$message = "";

/* Save system setting */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $setting = trim($_POST['setting']);
    $value = trim($_POST['value']);

    if ($setting !== '' && $value !== '') {

        $stmt = $conn->prepare("
            INSERT INTO system_settings
                (setting_key, setting_value)
            VALUES
                (:setting, :value)
            ON DUPLICATE KEY UPDATE
                setting_value = :value
        ");

        $stmt->execute([
            ':setting' => $setting,
            ':value' => $value
        ]);

        $_SESSION['flash'] = ['message' => 'Setting updated successfully.', 'type' => 'success'];
        header("Location: settings.php");
        exit;

    }
}

require_once '../includes/header.php';

?>

<?php include("../includes/sidebar.php"); ?>

<div class="main-content">

    <?php include("../includes/navbar.php"); ?>

    <div class="container-fluid mt-4">

                        <h2 class="fw-bold mb-4">Settings</h2>

        <?php if ($message): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <div class="card">

            <div class="card-header">
                <strong>System Settings</strong>
            </div>

            <div class="card-body">

                <form method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">

                        <label class="form-label">
                            Setting
                        </label>

                        <select
                            name="setting"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Setting
                            </option>

                            <option value="system_name">
                                System Name
                            </option>

                            <option value="default_location">
                                Default Location
                            </option>

                            <option value="items_per_page">
                                Items Per Page
                            </option>

                        </select>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Value
                        </label>

                        <input
                            type="text"
                            name="value"
                            class="form-control"
                            placeholder="Enter value"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save Setting
                    </button>

                </form>

            </div>

        </div>


        <div class="card mt-4">

            <div class="card-header">
                <strong>Current Settings</strong>
            </div>

            <div class="card-body">

                <?php

$stmt = $conn->query("
    SELECT setting_key, setting_value, updated_at
    FROM system_settings
    ORDER BY setting_key ASC
");

$settings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if (!empty($settings)): ?>

    <table class="table table-bordered table-hover">

        <thead>

            <tr>

                <th>Setting</th>

                <th>Value</th>

                <th>Last Updated</th>

            </tr>

        </thead>

        <tbody>

            <?php foreach ($settings as $setting): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($setting['setting_key']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($setting['setting_value']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($setting['updated_at']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php else: ?>

    <div class="alert alert-secondary">
        No settings configured yet.
    </div>

<?php endif; ?>


            </div>

        </div>

    </div>

</div>