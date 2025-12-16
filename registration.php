<?php
// --- PHP LOGIC SAME AS BEFORE ---
$name = $email = "";
$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (empty($name)) { $errors['name'] = "Name is required."; }
    
    if (empty($email)) { $errors['email'] = "Email is required."; } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = "Invalid email format."; }

    if (empty($password)) { $errors['password'] = "Password is required."; } 
    elseif (strlen($password) < 8) { $errors['password'] = "Min 8 characters and a special character required."; } 
    elseif (!preg_match('/[\W]/', $password)) { $errors['password'] = "Must contain a special character."; }

    if ($password !== $confirmPassword) { $errors['confirm_password'] = "Passwords do not match."; }

    if (empty($errors)) {
        $file = 'users.json';
        if (file_exists($file)) {
            $currentData = file_get_contents($file);
            $arrayData = json_decode($currentData, true);
            if ($arrayData === null) $arrayData = [];
        } else {
            $arrayData = []; 
        }

        $emailExists = array_filter($arrayData, function ($user) use ($email) {
            return isset($user['email']) && strcasecmp($user['email'], $email) === 0;
        });

        if ($emailExists) {
            $errors['general'] = "An account is already registered with this email.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $newUser = ['name' => $name, 'email' => $email, 'password' => $hashedPassword];
            $arrayData[] = $newUser;
            $jsonData = json_encode($arrayData, JSON_PRETTY_PRINT);

            if (file_put_contents($file, $jsonData)) {
                $successMessage = "Account created successfully!";
                $name = $email = "";
            } else {
                $errors['general'] = "System Error: Could not save data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    
    <div class="image-side">
    </div>

    <div class="form-side">
        <div class="header-text">
            <h2>Create Account</h2>
            <p class="sub-text">Build your design system effortlessly.</p>
        </div>

        <?php if ($successMessage): ?>
            <div class="message success"><?php echo $successMessage; ?></div>
        <?php endif; ?>
        
        <?php if (isset($errors['general'])): ?>
            <div class="message error"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <form action="registration.php" method="POST">
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="e.g. Alex Jordan" value="<?php echo htmlspecialchars($name); ?>">
                <?php if (isset($errors['name'])): ?>
                    <span class="field-error"><?php echo $errors['name']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="alex.jordan@gmail.com" value="<?php echo htmlspecialchars($email); ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?php echo $errors['email']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••">
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?php echo $errors['password']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••">
                <?php if (isset($errors['confirm_password'])): ?>
                    <span class="field-error"><?php echo $errors['confirm_password']; ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary">Sign up</button>
        </form>

        <div class="divider">
            <span>OR</span>
        </div>
        <div class="footer-link">
            Already have an account? <a href="#">Log in</a>
        </div>
    </div>
</div>

</body>
</html>