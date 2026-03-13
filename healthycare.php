<?php
require_once 'config.php';


$tab = isset($_GET['tab']) ? $_GET['tab'] : 'consultations';

if (isset($_POST['add_patient'])) {
    $full_name = trim($_POST['full_name']);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact_number = trim($_POST['contact_number']);

    if ($full_name && $age && $gender && $contact_number) {
        $stmt = $healthycare_hospital->prepare("INSERT INTO patients (full_name, age, gender, contact_number) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $age, $gender, $contact_number]);
        $success_patient = "Patient added successfully!";
    } else {
        $error_patient = "All fields are required!";
    }
}

if (isset($_POST['update_patient'])) {
    $patient_id = $_POST['patient_id'];
    $full_name = trim($_POST['full_name']);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact_number = trim($_POST['contact_number']);

    $stmt = $healthycare_hospital->prepare("UPDATE patients SET full_name=?, age=?, gender=?, contact_number=? WHERE patient_id=?");
    $stmt->execute([$full_name, $age, $gender, $contact_number, $patient_id]);
    header("Location: healthycare.php?tab=patients");
    exit;
}


if (isset($_POST['add_consultation'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_name = trim($_POST['doctor_name']);
    $consultation_date = $_POST['consultation_date'];
    $diagnosis = trim($_POST['diagnosis']);
    $treatment = trim($_POST['treatment']);

    if ($patient_id && $doctor_name && $consultation_date && $diagnosis && $treatment) {
        $stmt = $healthycare_hospital->prepare("INSERT INTO consultations (patient_id, doctor_name, consultation_date, diagnosis, treatment) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment]);
        $success_consult = "Consultation recorded successfully!";
    } else {
        $error_consult = "All fields are required!";
    }
}


if (isset($_POST['update_consultation'])) {
    $consultation_id = $_POST['consultation_id'];
    $patient_id = $_POST['patient_id'];
    $doctor_name = trim($_POST['doctor_name']);
    $consultation_date = $_POST['consultation_date'];
    $diagnosis = trim($_POST['diagnosis']);
    $treatment = trim($_POST['treatment']);

    $stmt = $healthycare_hospital->prepare("UPDATE consultations SET patient_id=?, doctor_name=?, consultation_date=?, diagnosis=?, treatment=? WHERE consultation_id=?");
    $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment, $consultation_id]);
    header("Location: healthycare.php?tab=consultations");
    exit;
}




if (isset($_GET['delete_patient'])) {
    $patient_id = $_GET['delete_patient'];
    $stmt = $healthycare_hospital->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    header("Location: healthycare.php?tab=patients");
    exit;
}


if (isset($_GET['delete_consultation'])) {
    $consultation_id = $_GET['delete_consultation'];
    $stmt = $healthycare_hospital->prepare("DELETE FROM consultations WHERE consultation_id = ?");
    $stmt->execute([$consultation_id]);
    header("Location: healthycare.php?tab=consultations");
    exit;
}




$patients_list = $healthycare_hospital->query("SELECT patient_id, full_name FROM patients ORDER BY full_name")->fetchAll();


$patients = $healthycare_hospital->query("SELECT * FROM patients ORDER BY patient_id DESC")->fetchAll();


$consultations = $healthycare_hospital->query("
    SELECT c.*, p.full_name as patient_name
    FROM consultations c
    INNER JOIN patients p ON c.patient_id = p.patient_id
    ORDER BY c.consultation_id DESC
")->fetchAll();


$edit_patient = null;
if (isset($_GET['edit_patient'])) {
    $stmt = $healthycare_hospital->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->execute([$_GET['edit_patient']]);
    $edit_patient = $stmt->fetch();
}


$edit_consultation = null;
if (isset($_GET['edit_consultation'])) {
    $stmt = $healthycare_hospital->prepare("SELECT * FROM consultations WHERE consultation_id = ?");
    $stmt->execute([$_GET['edit_consultation']]);
    $edit_consultation = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthyCare Hospital Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .nav-tabs .nav-link { color: #495057; font-weight: 500; border: none; }
        .nav-tabs .nav-link.active { border-bottom: 3px solid #159410; color: #07a32e; background: transparent; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .btn-edit { color: #0d6efd; text-decoration: none; margin-right: 10px; }
        .btn-delete { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>

<div class="container py-4">
    <h2 class="mb-4"></i> HealthyCare Hospital Manager </h2>


    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?= $tab == 'consultations' ? 'active' : '' ?>" href="?tab=consultations">Consultations</a>
        </li>
        <li class="nav-item">   
            <a class="nav-link <?= $tab == 'patients' ? 'active' : '' ?>" href="?tab=patients">Patients</a>
        </li>
    </ul>


    <?php if ($tab == 'consultations'): ?>
        <div>

            <?php if (isset($error_consult)): ?>
                <div class="alert alert-danger"><?= $error_consult ?></div>
            <?php elseif (isset($success_consult)): ?>
                <div class="alert alert-success"><?= $success_consult ?></div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <?php if ($edit_consultation): ?>
                    <input type="hidden" name="consultation_id" value="<?= $edit_consultation['consultation_id'] ?>">
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select" required>
                        <option value="">Select Patient</option>
                        <?php foreach ($patients_list as $p): ?>
                            <option value="<?= $p['patient_id'] ?>" 
                                <?= ($edit_consultation && $edit_consultation['patient_id'] == $p['patient_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Doctor Name</label>
                    <input type="text" name="doctor_name" class="form-control" 
                           value="<?= $edit_consultation ? htmlspecialchars($edit_consultation['doctor_name']) : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date</label>
                    <input type="date" name="consultation_date" class="form-control" 
                           value="<?= $edit_consultation ? $edit_consultation['consultation_date'] : date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Diagnosis</label>
                    <input type="text" name="diagnosis" class="form-control" 
                           value="<?= $edit_consultation ? htmlspecialchars($edit_consultation['diagnosis']) : '' ?>" required>
                </div>
                <div>
                    <label class="form-label">Treatment</label>
                    <input type="text" name="treatment" class="form-control" 
                           value="<?= $edit_consultation ? htmlspecialchars($edit_consultation['treatment']) : '' ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="<?= $edit_consultation ? 'update_consultation' : 'add_consultation' ?>" class="btn btn-primary w-100">
                        <?= $edit_consultation ? 'Update' : 'Save' ?>
                    </button>
                    <?php if ($edit_consultation): ?>
                        <a href="?tab=consultations" class="btn btn-outline-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
<br><br>
        <div>
            <h5 >Consultation List</h5>
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Diagnosis</th>
                        <th>Treatment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultations as $c): ?>
                    <tr>
                        <td>#<?= $c['consultation_id'] ?></td>
                        <td><?= htmlspecialchars($c['patient_name']) ?></td>
                        <td><?= htmlspecialchars($c['doctor_name']) ?></td>
                        <td><?= date('M d, Y', strtotime($c['consultation_date'])) ?></td>
                        <td><?= htmlspecialchars($c['diagnosis']) ?></td>
                        <td><?= htmlspecialchars($c['treatment']) ?></td>
                        <td>
                            
                            <td><a href="?tab=menu&update_item=<?= $m['consultation_id'] ?>" class="btn-edit" onclick="return confirm('Update this item?')">Edit</a>
                            <a href="?tab=menu&delete_item=<?= $m['consultation_id'] ?>" class="btn-delete" onclick="return confirm('Delete item?')">Delete</a></td>
                    </tr>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- PATIENTS TAB -->
    <?php if ($tab == 'patients'): ?>
        <div >
            <h5 class="mb-3"><?= $edit_patient ? 'Edit Patient' : 'Add New Patient' ?></h5>

            <?php if (isset($error_patient)): ?>
                <div class="alert alert-danger"><?= $error_patient ?></div>
            <?php elseif (isset($success_patient)): ?>
                <div class="alert alert-success"><?= $success_patient ?></div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <?php if ($edit_patient): ?>
                    <input type="hidden" name="patient_id" value="<?= $edit_patient['patient_id'] ?>">
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" 
                           value="<?= $edit_patient ? htmlspecialchars($edit_patient['full_name']) : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" 
                           value="<?= $edit_patient ? $edit_patient['age'] : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select</option>
                        <option value="Male" <?= ($edit_patient && $edit_patient['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($edit_patient && $edit_patient['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= ($edit_patient && $edit_patient['gender'] == 'Other') ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" 
                           value="<?= $edit_patient ? htmlspecialchars($edit_patient['contact_number']) : '' ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="<?= $edit_patient ? 'update_patient' : 'add_patient' ?>" class="btn btn-primary w-100">
                        <?= $edit_patient ? 'Update' : 'Add' ?>
                    </button>
                    <?php if ($edit_patient): ?>
                        <a href="?tab=patients" class="btn btn-outline-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <br> <br>
        <div>
            <h5 class="mb-3">Patient List</h5>
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $p): ?>
                    <tr>
                        <td>#<?= $p['patient_id'] ?></td>
                        <td><?= htmlspecialchars($p['full_name']) ?></td>
                        <td><?= $p['age'] ?></td>
                        <td><?= $p['gender'] ?></td>
                        <td><?= htmlspecialchars($p['contact_number']) ?></td>
                        <td>
                            
                            <td><a href="?tab=menu&update_item=<?= $m['patient_id'] ?>" class="btn-edit" onclick="return confirm('Update this item?')">Edit</a>
                            <a href="?tab=menu&delete_item=<?= $m['patient_id'] ?>" class="btn-delete" onclick="return confirm('Delete item?')">Delete</a></td>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>