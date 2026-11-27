<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laptop Inventory Management System</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Common CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet" href="../assets/css/dark-mode.css">

        <style>
        #toastContainer {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
}

        .app-toast {
            min-width: 280px;
            max-width: 360px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 14px 18px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 5px solid #198754;
            animation: toastSlideIn 0.35s ease-out;
            font-size: 14px;
        }

        .app-toast.error {
            border-left-color: #dc3545;
        }

        .app-toast.fade-out {
            animation: toastSlideOut 0.35s ease-in forwards;
        }

        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes toastSlideOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(40px); }
        }

        .confirm-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}

.confirm-modal-overlay.show {
    display: flex;
}

.confirm-modal-box {
    background: white;
    border-radius: 14px;
    padding: 28px;
    max-width: 360px;
    width: 90%;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    animation: modalPopIn 0.25s ease-out;
}

@keyframes modalPopIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

.confirm-modal-icon {
    font-size: 36px;
    margin-bottom: 10px;
}

.confirm-modal-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
}

    </style>


</head>


<body>

<div id="toastContainer"></div>
<!-- Confirm Delete Modal -->
<div id="confirmModalOverlay" class="confirm-modal-overlay">
    <div class="confirm-modal-box">
        <div class="confirm-modal-icon">🗑️</div>
        <h5 id="confirmModalTitle">Are you sure?</h5>
        <p id="confirmModalText" class="text-muted">This action cannot be undone.</p>
        <div class="confirm-modal-buttons">
            <button type="button" class="btn btn-secondary" id="confirmModalCancel">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmModalOk">Delete</button>
        </div>
    </div>
</div>

<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = 'app-toast ' + (type === 'error' ? 'error' : '');

    const icon = type === 'error' ? '⚠️' : '✅';
    toast.innerHTML = '<span>' + icon + '</span><span>' + message + '</span>';

    container.appendChild(toast);

    setTimeout(function () {
        toast.classList.add('fade-out');
        setTimeout(function () { toast.remove(); }, 350);
    }, 3000);
}

<?php if (isset($_SESSION['flash'])): ?>
    document.addEventListener('DOMContentLoaded', function () {
        showToast(<?= json_encode($_SESSION['flash']['message']) ?>, <?= json_encode($_SESSION['flash']['type']) ?>);
    });
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

document.addEventListener("submit", function (e) {
    if (e.defaultPrevented) return;
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.classList.add("btn-loading");
    }
});

let pendingDeleteForm = null;

function confirmDelete(button, message) {
    pendingDeleteForm = button.closest('form');
    document.getElementById('confirmModalText').textContent = message || 'This action cannot be undone.';
    document.getElementById('confirmModalOverlay').classList.add('show');
    return false;
}

document.getElementById('confirmModalCancel').addEventListener('click', function () {
    pendingDeleteForm = null;
    document.getElementById('confirmModalOverlay').classList.remove('show');
});

document.getElementById('confirmModalOk').addEventListener('click', function () {
    document.getElementById('confirmModalOverlay').classList.remove('show');
    if (pendingDeleteForm) {
        const delBtn = pendingDeleteForm.querySelector('button[type="submit"]');
        if (delBtn) { delBtn.classList.add('btn-loading'); }
        pendingDeleteForm.submit();
    }
});
</script>