<?php
$email = '';
$password = '';
$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // Validate email
    if (empty($email)) {
        $errors["email"] = "Vui lòng nhập email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng.";
    } else {
        $email = htmlspecialchars($email);
    }

    // Validate password
    if (empty($password)) {
        $errors["password"] = "Vui lòng nhập mật khẩu.";
    }

    if (empty($errors)) {
        $success_message = "Đăng nhập thành công!";
        // Clear form
        $email = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./reset.css" />
    <link rel="stylesheet" href="./style.css" />
    <title>Login Page</title>
    <style>
      .error-message {
        color: red;
        font-size: 13px;
        text-align: left;
        margin-left: 10%;
        margin-bottom: 5px;
        display: block;
      }
      .success-message {
        color: green;
        font-size: 16px;
        text-align: center;
        margin-bottom: 15px;
        font-weight: bold;
      }
    </style>
  </head>
  <body>
    <div class="wrapper fade-in-down">
      <div id="form-content">
        <!-- Tabs Titles -->
        <a href="login.php">
          <h2 class="active">Đăng nhập</h2>
        </a>
        <a href="register.php">
          <h2 class="inactive underline-hover">Đăng ký</h2>
        </a>

        <!-- Icon -->
        <div class="fade-in first">
          <img src="./imgs/avatar.png" id="avatar" alt="User Icon" />
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="success-message fade-in"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="login.php">
          <input
            type="email"
            id="Email"
            class="fade-in second"
            name="email"
            placeholder="Email"
            value="<?php echo htmlspecialchars($email); ?>"
          />
          <?php if (isset($errors['email'])): ?>
              <span class="error-message fade-in"><?php echo $errors['email']; ?></span>
          <?php endif; ?>

          <input
            type="password"
            id="password"
            class="fade-in third"
            name="password"
            placeholder="Mật khẩu"
          />
          <?php if (isset($errors['password'])): ?>
              <span class="error-message fade-in"><?php echo $errors['password']; ?></span>
          <?php endif; ?>

          <input type="submit" class="fade-in fourth" value="Đăng nhập" />
        </form>

        <!-- Remind Passowrd -->
        <div id="form-footer">
          <a class="underline-hover" href="#">Quên mật khẩu?</a>
        </div>
      </div>
    </div>
  </body>
</html>
