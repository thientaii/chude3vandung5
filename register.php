<?php
$username = '';
$email = '';
$password = '';
$repeat_password = '';
$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $repeat_password = $_POST["repeat-password"] ?? '';

    // Validate username
    if (empty($username)) {
        $errors["username"] = "Vui lòng nhập họ tên.";
    } else {
        $username = htmlspecialchars($username);
    }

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
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }

    // Validate repeat password
    if ($password !== $repeat_password) {
        $errors["repeat-password"] = "Mật khẩu xác nhận không khớp.";
    }

    if (empty($errors)) {
        $success_message = "Đăng ký thành công! Chào mừng " . htmlspecialchars($username) . ".";
        // Clear form
        $username = '';
        $email = '';
        $password = '';
        $repeat_password = '';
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
    <title>Register Page</title>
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
          <h2 class="inactive underline-hover">Đăng nhập</h2>
        </a>
        <a href="register.php">
          <h2 class="active">Đăng ký</h2>
        </a>

        <!-- Icon -->
        <div class="fade-in first">
          <img src="./imgs/avatar.png" id="avatar" alt="User Icon" />
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="success-message fade-in"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <!-- Register Form -->
        <form method="POST" action="register.php">
          <input
            type="text"
            id="username"
            class="fade-in first"
            name="username"
            placeholder="Họ tên"
            value="<?php echo htmlspecialchars($username); ?>"
          />
          <?php if (isset($errors['username'])): ?>
              <span class="error-message fade-in"><?php echo $errors['username']; ?></span>
          <?php endif; ?>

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

          <input
            type="password"
            id="repeat-password"
            class="fade-in fourth"
            name="repeat-password"
            placeholder="Xác nhận mật khẩu"
          />
          <?php if (isset($errors['repeat-password'])): ?>
              <span class="error-message fade-in"><?php echo $errors['repeat-password']; ?></span>
          <?php endif; ?>

          <input type="submit" class="fade-in five" value="Đăng ký" />
        </form>

        <!-- Remind Passowrd -->
        <div id="form-footer">
          <a class="underline-hover" href="#">Quên mật khẩu?</a>
        </div>
      </div>
    </div>
  </body>
</html>
