<?php
include 'db.php'; // Including the database connection file

$error = ""; // Storing error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $address = $_POST["address"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT); // Encrypting password
    $user_type = isset($_POST["user_type"]) ? $_POST["user_type"] : null; // نوع المستخدم (متبرع أو محتاج)
    $needs = isset($_POST["needs"]) ? $_POST["needs"] : []; // احتياجات المحتاج (إذا كان موجودًا)

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address, please enter a valid email.";
    }
    // Phone number validation (only numbers allowed)
    elseif (!preg_match("/^[0-9]+$/", $phone)) {
        $error = "Phone number must contain numbers only.";
    }
    // Check if all fields are filled
    elseif (!empty($name) && !empty($email) && !empty($phone) && !empty($password) && !empty($user_type)) {
        // SQL Query to insert user data
        if ($user_type == 'needy' && empty($needs)) {
            $error = "Please select at least one need if you're a needy person.";
        } else {
            // Insert user data into the persone table
            $sql = "INSERT INTO persone (name, email, phone, address, password, user_type) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $name, $email, $phone, $address, $password, $user_type);

            if ($stmt->execute()) {
                // Get the user_id after the successful insertion
                $user_id = $stmt->insert_id; // Correct way to get last inserted ID

                // Insert needs into the needs table for needy users
                if ($user_type == 'needy' && !empty($needs)) {
                    $sql_needs = "INSERT INTO needs (user_id, need) VALUES (?, ?)";
                    $stmt_needs = $conn->prepare($sql_needs);
                    foreach ($needs as $need) {
                        $stmt_needs->bind_param("is", $user_id, $need); // Bind user_id and need
                        if (!$stmt_needs->execute()) {
                            $error = "Failed to insert needs: " . $stmt_needs->error;
                            break; // Stop further execution if there's an error
                        }
                    }
                    $stmt_needs->close();
                }

                // Redirect to login page after successful registration
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration error: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
       @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

body {
    display: flex;
    height: 100vh;
    background: linear-gradient(to right, #14140a,#7e9246);
    align-items: center;
    justify-content: center;
}

.container {
    display: flex;
    width: 900px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.image-section {
    width: 50%;
    background: url('https://images.unsplash.com/photo-1625173617589-770990c4a3f9?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fG9saXZlJTIwdHJlZXxlbnwwfHwwfHx8MA%3D%3Dhttps://images.unsplash.com/photo-1608061443778-8965e07ebcaf?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjN8fG9saXZlJTIwdHJlZXxlbnwwfHwwfHx8MA%3D%3D') center/cover no-repeat;
}

.form-section {
    width: 50%;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.form-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.logo {
    width: 50px;
    height: 50px;
    border-radius: 15%;
}

h2 {
    margin: 0;
    font-size: 24px;
}

form {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: center;
}

form label, form input {
    margin-bottom: 10px;
    width: 80%;
    border: none;
    border-bottom: 1px solid black;
    background-color: transparent;
    outline: none;
    padding: 5px;
    color: #51966A;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 5px;
    background: #2F4F4F;
    color: white;
    font-weight: bold;
    cursor: pointer;
    font-size: 14px;
}

button.apple {
    background: black;
}

.or {
    text-align: center;
    font-weight: bold;
    color: #555;
}


.image-section {
    position: relative;
    width: 50%;
    background: url('https://images.unsplash.com/photo-1705668624980-aa92b32b0c33?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fG9saXZlJTIwdHJlZXxlbnwwfHwwfHx8MA%3D%3D') center/cover no-repeat;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
}

.image-text {
    text-align: center;
    padding: 20px;
    border-radius: 10px;
}

.image-text h1 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* إضافة الظل للنص */
}

.image-text p {
    font-size: 14px;
    font-weight: 300;
    font-style: italic;
    margin: 0;
    text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.5); /* إضافة الظل للنص */
}
    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="image-text">
                <h1>Create your account</h1>
                <p>"Donate your extras and help those in need!"</p>
            </div>
        </div>
        <div class="form-section">
            <div class="form-header">
                <img src="logo.png" alt="Logo" class="logo">
                <h2>Sign up</h2>
            </div>
            <form action="register.php" method="POST">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="text" name="address" placeholder="Address" required>
                <input type="password" name="password" placeholder="Password" required>

                <!-- قائمة منسدلة لاختيار نوع المستخدم -->
                <div>
                    <label for="user_type">Select your role:</label><br>
                    <select name="user_type" id="user_type" required>
                        <option value="">-- Select --</option>
                        <option value="donor">Donor</option>
                        <option value="needy">Needy</option>
                    </select>
                </div>

                <!-- خيارات إضافية للمحتاج -->
                <div id="needy-options" style="display: none;">
                    <label for="needs">What do you need?</label><br>
                    <input type="checkbox" name="needs[]" value="أكل"> أكل<br>
                    <input type="checkbox" name="needs[]" value="ملابس"> ملابس<br>
                    <input type="checkbox" name="needs[]" value="أجهزة">اجهزة<br>
                </div>

                <button type="submit">Join us →</button>

                <!-- Error message will appear below the submit button -->
                <?php
                    if (!empty($error)) {
                        echo "<p class='error'>$error</p>";
                    }
                ?>

                <div class="or">or</div>
                <a href="login.php"><button type="button" class="apple">Go to sign in</button></a>
            </form>

            <script>
                // إظهار الخيارات للمحتاجين عند اختيار "محتاج"
                document.getElementById('user_type').addEventListener('change', function() {
                    const needyOptions = document.getElementById('needy-options');
                    if (this.value === 'needy') {
                        needyOptions.style.display = 'block';
                    } else {
                        needyOptions.style.display = 'none';
                    }
                });
            </script>
        </div>
    </div>
</body>
</html>