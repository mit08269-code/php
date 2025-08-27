<?php
// Start session to store patients
session_start();
if (!isset($_SESSION['patients'])) {
    $_SESSION['patients'] = [];
}

// Handle Add Patient
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == "add") {
    $name = htmlspecialchars($_POST['name']);
    $age = intval($_POST['age']);
    $gender = htmlspecialchars($_POST['gender']);
    $disease = htmlspecialchars($_POST['disease']);

    if ($name && $age && $gender && $disease) {
        $_SESSION['patients'][] = [
            'id' => time() . rand(100,999), // unique ID
            'name' => $name,
            'age' => $age,
            'gender' => $gender,
            'disease' => $disease
        ];
    }
}

// Handle Delete Patient
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    foreach ($_SESSION['patients'] as $key => $p) {
        if ($p['id'] == $id) {
            unset($_SESSION['patients'][$key]);
            $_SESSION['patients'] = array_values($_SESSION['patients']); // reindex
            break;
        }
    }
}

// Handle Edit Patient
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == "edit") {
    $id = $_POST['id'];
    foreach ($_SESSION['patients'] as $key => $p) {
        if ($p['id'] == $id) {
            $_SESSION['patients'][$key]['name'] = htmlspecialchars($_POST['name']);
            $_SESSION['patients'][$key]['age'] = intval($_POST['age']);
            $_SESSION['patients'][$key]['gender'] = htmlspecialchars($_POST['gender']);
            $_SESSION['patients'][$key]['disease'] = htmlspecialchars($_POST['disease']);
            break;
        }
    }
}

// If editing, get patient info
$editPatient = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    foreach ($_SESSION['patients'] as $p) {
        if ($p['id'] == $id) {
            $editPatient = $p;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hospital Management System</title>
<style>
    /* CSS Styling */
    body {
        font-family: Arial, sans-serif;
        background-color: #eef2f3;
        margin: 0;
        padding: 0;
    }
    header {
        background: #2c3e50;
        color: white;
        padding: 20px;
        text-align: center;
    }
    main {
        padding: 20px;
        max-width: 1000px;
        margin: auto;
    }
    form {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0px 0px 10px #ccc;
    }
    form input, form select, form button {
        padding: 10px;
        margin: 5px 0;
        width: 100%;
        font-size: 14px;
    }
    form button {
        background-color: #3498db;
        color: white;
        border: none;
        cursor: pointer;
    }
    form button:hover {
        background-color: #2980b9;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 0px 10px #ccc;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #3498db;
        color: white;
    }
    .action-btn {
        padding: 5px 10px;
        margin: 2px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .edit-btn {
        background-color: #f1c40f;
        color: white;
    }
    .delete-btn {
        background-color: #e74c3c;
        color: white;
    }
    #msg {
        text-align: center;
        margin-bottom: 15px;
        font-weight: bold;
        color: green;
    }
</style>
</head>
<body>

<header>
    <h1>Hospital Management System</h1>
</header>

<main>
    <div id="msg"></div>

    <!-- Patient Form -->
    <form id="patientForm" method="post" action="">
        <input type="hidden" name="action" value="<?php echo $editPatient ? 'edit' : 'add'; ?>">
        <?php if ($editPatient): ?>
            <input type="hidden" name="id" value="<?php echo $editPatient['id']; ?>">
        <?php endif; ?>
        <input type="text" name="name" placeholder="Patient Name" value="<?php echo $editPatient ? $editPatient['name'] : ''; ?>" required>
        <input type="number" name="age" placeholder="Age" value="<?php echo $editPatient ? $editPatient['age'] : ''; ?>" required>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php echo $editPatient && $editPatient['gender']=='Male' ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo $editPatient && $editPatient['gender']=='Female' ? 'selected' : ''; ?>>Female</option>
        </select>
        <input type="text" name="disease" placeholder="Disease/Condition" value="<?php echo $editPatient ? $editPatient['disease'] : ''; ?>" required>
        <button type="submit"><?php echo $editPatient ? 'Update Patient' : 'Add Patient'; ?></button>
    </form>

    <!-- Patients Table -->
    <?php if (!empty($_SESSION['patients'])): ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Disease</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($_SESSION['patients'] as $p): ?>
        <tr>
            <td><?php echo $p['name']; ?></td>
            <td><?php echo $p['age']; ?></td>
            <td><?php echo $p['gender']; ?></td>
            <td><?php echo $p['disease']; ?></td>
            <td>
                <a href="?edit=<?php echo $p['id']; ?>"><button class="action-btn edit-btn">Edit</button></a>
                <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure?')"><button class="action-btn delete-btn">Delete</button></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

</main>

<script>
    // JS: Show message on add or edit
    const msgDiv = document.getElementById('msg');
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('edit')) {
        msgDiv.textContent = "You can edit the patient details.";
    } else if (urlParams.has('delete')) {
        msgDiv.textContent = "Patient deleted successfully.";
    } else if (<?php echo $editPatient ? 'true' : 'false'; ?>) {
        msgDiv.textContent = "Patient updated successfully.";
    } else if (<?php echo (!empty($_SESSION['patients']) && !isset($_GET['edit']) && !isset($_GET['delete'])) ? 'true' : 'false'; ?>) {
        msgDiv.textContent = "Patient added successfully.";
    }
    setTimeout(() => { msgDiv.textContent = ""; }, 4000);
</script>

</body>
</html>
