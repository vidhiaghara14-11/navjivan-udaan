
<?php
include("includes/db.php");

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_name = trim($_POST["patient_name"] ?? "");
    $blood_group = trim($_POST["blood_group"] ?? "");
    $hospital = trim($_POST["hospital"] ?? "");
    $units_required = trim($_POST["units_required"] ?? "");
    $contact_number = trim($_POST["contact_number"] ?? "");
    $city = trim($_POST["city"] ?? "");

    if (
        $patient_name == "" ||
        $blood_group == "" ||
        $hospital == "" ||
        $units_required == "" ||
        $contact_number == ""
    ) {
        $error = "Please fill all required fields.";
    } elseif (!ctype_digit($units_required) || (int)$units_required < 1) {
        $error = "Please enter a valid number of units.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $contact_number)) {
        $error = "Please enter a valid contact number.";
    } else {

        $check = $conn->query("SHOW COLUMNS FROM blood_requests");

        if (!$check) {
            $error = "Blood requests table not found. Please check your database.";
        } else {

            $columns = [];

            while ($row = $check->fetch_assoc()) {
                $columns[] = $row["Field"];
            }

            $data = [
                "patient_name" => $patient_name,
                "blood_group" => $blood_group,
                "hospital" => $hospital,
                "units_required" => (int)$units_required,
                "contact_number" => $contact_number,
                "city" => $city
            ];

            $insertData = [];

            foreach ($data as $column => $value) {
                if (in_array($column, $columns)) {
                    $insertData[$column] = $value;
                }
            }

            $requiredColumns = [
                "patient_name",
                "blood_group",
                "hospital",
                "units_required",
                "contact_number"
            ];

            $missing = [];

            foreach ($requiredColumns as $column) {
                if (!in_array($column, $columns)) {
                    $missing[] = $column;
                }
            }

            if (!empty($missing)) {
                $error = "Database columns do not match the form. Missing: " .
                         implode(", ", $missing);
            } else {

                $columnNames = array_keys($insertData);
                $columnList = "`" . implode("`,`", $columnNames) . "`";
                $placeholders = implode(",", array_fill(0, count($columnNames), "?"));

                $sql = "INSERT INTO blood_requests ($columnList)
                        VALUES ($placeholders)";

                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $values = array_values($insertData);
                    $types = str_repeat("s", count($values));

                    $bindValues = [];
                    $bindValues[] = $types;

                    foreach ($values as $key => $value) {
                        $bindValues[] = &$values[$key];
                    }

                    call_user_func_array(
                        [$stmt, "bind_param"],
                        $bindValues
                    );

                    if ($stmt->execute()) {
                        $success = "Your blood request has been submitted successfully!";
                    } else {
                        $error = "Unable to submit request: " . $stmt->error;
                    }

                    $stmt->close();

                } else {
                    $error = "Database query error: " . $conn->error;
                }
            }
        }
    }
}

include("includes/header.php");
?>

<section class="blood-request-section">

    <div class="blood-request-container">

        <div class="blood-request-heading">

            <span class="section-label">NAVJIVAN UDAAN NGO</span>

            <h1>Request Blood</h1>

            <div class="section-line center-line"></div>

            <p>
                If you or someone you know needs blood,
                please fill out the form below.
            </p>

        </div>

        <?php if ($success != "") { ?>
            <div class="request-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="request-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="" class="blood-request-form">

            <div class="request-form-group">
                <label>Patient Name *</label>
                <input
                    type="text"
                    name="patient_name"
                    placeholder="Enter patient name"
                    value="<?php echo htmlspecialchars($_POST['patient_name'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="request-form-group">
                <label>Blood Group *</label>

                <select name="blood_group" required>
                    <option value="">Select Blood Group</option>

                    <?php
                    $groups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];

                    foreach ($groups as $group) {
                        $selected = (($_POST['blood_group'] ?? '') == $group)
                            ? "selected" : "";

                        echo "<option value='$group' $selected>$group</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="request-form-group">
                <label>Hospital Name *</label>
                <input
                    type="text"
                    name="hospital"
                    placeholder="Enter hospital name"
                    value="<?php echo htmlspecialchars($_POST['hospital'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="request-form-group">
                <label>Required Units *</label>
                <input
                    type="number"
                    name="units_required"
                    min="1"
                    placeholder="Enter required units"
                    value="<?php echo htmlspecialchars($_POST['units_required'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="request-form-group">
                <label>Contact Number *</label>
                <input
                    type="tel"
                    name="contact_number"
                    pattern="[0-9]{10,15}"
                    maxlength="15"
                    placeholder="Enter contact number"
                    value="<?php echo htmlspecialchars($_POST['contact_number'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="request-form-group">
                <label>City</label>
                <input
                    type="text"
                    name="city"
                    placeholder="Enter city"
                    value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>"
                >
            </div>

            <button type="submit" class="request-submit-btn">
                Submit Blood Request
            </button>

        </form>

    </div>

</section>

<style>
.blood-request-section {
    padding: 60px 20px;
    background: #f7f9fc;
}

.blood-request-container {
    max-width: 750px;
    margin: auto;
    padding: 35px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.blood-request-heading {
    text-align: center;
    margin-bottom: 30px;
}

.blood-request-heading h1 {
    margin: 12px 0;
    color: #222;
}

.blood-request-heading p {
    color: #666;
    line-height: 1.6;
}

.blood-request-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.request-form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.request-form-group label {
    font-weight: 600;
    color: #333;
}

.request-form-group input,
.request-form-group select {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 15px;
    box-sizing: border-box;
}

.request-form-group input:focus,
.request-form-group select:focus {
    outline: none;
    border-color: #c62828;
}

.request-submit-btn {
    grid-column: 1 / -1;
    padding: 14px;
    background: #c62828;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.request-submit-btn:hover {
    background: #a51d1d;
}

.request-success,
.request-error {
    padding: 14px;
    margin-bottom: 20px;
    border-radius: 6px;
    text-align: center;
}

.request-success {
    background: #e8f5e9;
    color: #207333;
}

.request-error {
    background: #ffebee;
    color: #b71c1c;
}

@media (max-width: 600px) {
    .blood-request-form {
        grid-template-columns: 1fr;
    }

    .blood-request-container {
        padding: 22px;
    }
}
</style>

<?php
include("includes/footer.php");
?>
