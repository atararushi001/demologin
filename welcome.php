
    <div class="fadeIn first">
        <h1>Login</h1>
        <?php 
        session_start();
        if (isset($_SESSION['user'])) {
            echo '<p>Welcome, ' . $_SESSION['user'] . '!</p>';
        }
        if (isset($_SESSION['message'])) {
            echo '<p style="color: green;">' . $_SESSION['message'] . '</p>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<p style="color: red;">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
      
        ?>
          <a href="logout.php">Logout</a>
    </div>