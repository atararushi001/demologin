
<?php
session_start();
?>
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="style.css">

<div class="wrapper fadeInDown">
  <div id="formContent">

    <h2 class="active"> Sign Up </h2>
    <h2 class="inactive underlineHover"><a href="index.php">Sign In</a></h2>

    <div class="fadeIn first">
        <h1>Register</h1>
        <?php
        if (isset($_SESSION['error'])) {
            echo '<p style="color: red;">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
        ?>
    </div>

    <form action="include/function.php" method="post">
      <input type="text" id="username" class="fadeIn second" name="username" placeholder="username" required>
      <input type="password" id="password" class="fadeIn third" name="password" placeholder="password">
      <input type="submit" class="fadeIn fourth" name="register" value="Register">
    </form>

    <div id="formFooter">
      <a class="underlineHover" href="index.php">Already have an account? Login</a>
    </div>