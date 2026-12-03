 
<?php
include("includes/header.php");
include("includes/db.php");

$success = "";
$error = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $message = trim($_POST['message']);

    // Check volunteers table columns
    $result = mysqli_query($conn, "SHOW COLUMNS FROM volunteers");

    if (!$result) {
        $error = "Volunteers table not found. Please check database.";
    } else {

        $columns = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $columns[] = $row['Field'];
        }

        // Select correct name column
        $nameColumn = in_array('full_name', $columns)
            ? 'full_name'
            : (in_array('name', $columns) ? 'name' : '');

        $data = [];

        if ($nameColumn != '') {
            $data[$nameColumn] = $name;
        }

        if (in_array('email', $columns)) {
            $data['email'] = $email;
        }

        if (in_array('phone', $columns)) {
            $data['phone'] = $phone;
        }

        if (in_array('address', $columns)) {
            $data['address'] = $address;
        }

        if (in_array('message', $columns)) {
            $data['message'] = $message;
        }

        if ($nameColumn == '' || !isset($data['email'])) {
            $error = "Required database columns are missing.";
        } else {

            $fieldNames = array_keys($data);
            $placeholders = array_fill(0, count($data), '?');

            $sql = "INSERT INTO volunteers (`" .
                implode("`, `", $fieldNames) .
                "`) VALUES (" .
                implode(", ", $placeholders) . ")";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {

                $values = array_values($data);
                $types = str_repeat("s", count($values));

                $params = [];
                $params[] = $types;

                foreach ($values as $key => $value) {
                    $params[] = &$values[$key];
                }

                call_user_func_array(
                    [$stmt, 'bind_param'],
                    $params
                );

                if (mysqli_stmt_execute($stmt)) {
                    $success = "Thank you! Your volunteer registration was successful.";
                } else {
                    $error = "Registration failed: " .
                        mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);

            } else {
                $error = "Database query error: " .
                    mysqli_error($conn);
            }
        }
    }
}
?>

<div class="section">

    <h1 align="center">Become a Volunteer</h1>

    <p align="center">
        Join Navjivan Udaan and help us make a positive difference
        in the lives of people in need.
    </p>

</div>

<div class="section">

    <h2 align="center">Volunteer Registration</h2>

    <?php if ($success != "") { ?>
        <p class="success" align="center">
            <?php echo htmlspecialchars($success); ?>
        </p>
    <?php } ?>

    <?php if ($error != "") { ?>
        <p class="error" align="center">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="post">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            placeholder="Enter your full name"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required
        >

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            placeholder="Enter your phone number"
            required
        >

        <label>Address</label>

        <textarea
            name="address"
            rows="4"
            placeholder="Enter your address"
            required
        ></textarea>

        <label>Why do you want to volunteer?</label>

        <textarea
            name="message"
            rows="5"
            placeholder="Write your message"
            required
        ></textarea>

        <div align="center">

            <input
                type="submit"
                name="submit"
                value="Register as Volunteer"
            >

        </div>

    </form>

</div>

<?php
include("includes/footer.php");
?>
                            
