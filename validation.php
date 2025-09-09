<?php
// Initialize
$errors = ["", "", "", "", ""];
$fields = ["", "", "", "", ""];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Choose fields
    if (isset($_POST["generate"])) {
        for ($i = 0; $i < 5; $i++) {
            if (isset($_POST["field".$i])) {
                $fields[$i] = $_POST["field".$i];
            }
        }
    }

    // Step 2: Validate submission
    if (isset($_POST["submit_form"])) {
        for ($i = 0; $i < 5; $i++) {
            if (isset($_POST["field".$i])) {
                $fields[$i] = $_POST["field".$i];
            }
            $value = isset($_POST["input".$i]) ? $_POST["input".$i] : "";

            switch ($fields[$i]) {
                case "text":
                    if ($value == "") { $errors[$i] = "Text cannot be empty"; }
                    break;

                case "email":
                    if ($value == "") {
                        $errors[$i] = "Email required";
                    } else if (!(strpos($value,"@") && strpos($value,"."))) {
                        $errors[$i] = "Invalid Email format";
                    }
                    break;

                case "password":
                    if ($value == "") {
                        $errors[$i] = "Password required";
                    } else if (strlen($value) < 6) {
                        $errors[$i] = "Min 6 characters";
                    }
                    break;

                case "mobile":
                    if ($value == "") {
                        $errors[$i] = "Mobile required";
                    } else if (strlen($value) != 10) {
                        $errors[$i] = "Must be 10 digits";
                    } else {
                        $only_digits = true;
                        for ($j = 0; $j < strlen($value); $j++) {
                            if (!($value[$j] >= "0" && $value[$j] <= "9")) {
                                $only_digits = false;
                                break;
                            }
                        }
                        if (!$only_digits) {
                            $errors[$i] = "Only digits allowed";
                        }
                    }
                    break;

                case "dropdown":
                    if ($value == "") { $errors[$i] = "Select an option"; }
                    break;

                case "checkbox":
                    if ($value == "") { $errors[$i] = "Checkbox must be checked"; }
                    break;
            }
        }

        // Check if all errors empty
        $allClear = true;
        for ($i = 0; $i < 5; $i++) {
            if ($errors[$i] != "") {
                $allClear = false;
                break;
            }
        }

        if ($allClear) {
            $success = "✅ Form submitted successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Form Generator</title>
    <style>
        body { font-family: Arial; background:#f0f0f0; display:flex; justify-content:center; padding-top:30px; }
        .box { background:#fff; padding:20px; border-radius:10px; width:500px; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
        h2 { text-align:center; color:#333; }
        label { display:block; margin-top:10px; font-weight:bold; }
        select, input[type=text], input[type=password] { 
            width:95%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px;
        }
        .error { color:red; font-size:13px; }
        .success { color:green; font-weight:bold; margin-top:15px; text-align:center; }
        input[type=submit] { margin-top:15px; padding:10px; width:100%; background:#007BFF; color:white; border:none; border-radius:5px; cursor:pointer; }
        input[type=submit]:hover { background:#0056b3; }
    </style>
</head>
<body>
<div class="box">
    <h2>Dynamic Form Generator</h2>

    <!-- Step 1: Choose Fields -->
    <form method="post">
        <?php for ($i=0; $i<5; $i++) { ?>
            <label>Choose Field <?php echo ($i+1); ?>:</label>
            <select name="field<?php echo $i; ?>">
                <option value="">--None--</option>
                <option value="text">Text</option>
                <option value="email">Email</option>
                <option value="password">Password</option>
                <option value="mobile">Mobile</option>
                <option value="dropdown">Dropdown</option>
                <option value="checkbox">Checkbox</option>
            </select>
        <?php } ?>
        <input type="submit" name="generate" value="Generate Form">
    </form>

    <hr>

    <!-- Step 2: Generated Form -->
    <?php 
    $generated = false;
    for ($i=0; $i<5; $i++) { if ($fields[$i] != "" && isset($_POST["generate"])) $generated = true; }
    if ($generated) { ?>
        <form method="post">
            <?php for ($i=0; $i<5; $i++) { 
                if ($fields[$i] != "") { ?>
                    <label>Enter <?php echo ucfirst($fields[$i]); ?>:</label>
                    <?php 
                    if ($fields[$i]=="dropdown") {
                        echo '<select name="input'.$i.'"><option value="">--Select--</option><option value="Option1">Option 1</option><option value="Option2">Option 2</option></select>';
                    } else if ($fields[$i]=="checkbox") {
                        echo '<input type="checkbox" name="input'.$i.'" value="checked"> Accept Terms';
                    } else {
                        echo '<input type="'.($fields[$i]=="mobile"?"text":$fields[$i]).'" name="input'.$i.'">';
                    }
                    ?>
                    <div class="error"><?php echo $errors[$i]; ?></div>
                    <input type="hidden" name="field<?php echo $i; ?>" value="<?php echo $fields[$i]; ?>">
            <?php } } ?>
            <input type="submit" name="submit_form" value="Submit Form">
        </form>
    <?php } ?>

    <!-- Step 3: Success Message -->
    <div class="success"><?php echo $success; ?></div>
</div>
</body>
</html>
