<?php
    session_start();

    // Check the login before printing any HTML: header() only works
    // while no output has been sent to the browser.
    $error = "";
    if (isset($_POST['submit'])) {
        // Fixed values keep this example short. For a real login with a database
        // and password_hash(), see 13-Design-Patterns/02-Login-System.
        $v1 = "FirstUser";
        $v2 = "MyPassword";
        $v3 = $_POST['text'];
        $v4 = $_POST['pwd'];
        if ($v1 === $v3 && $v2 === $v4) {
            session_regenerate_id(true);     // new session id after login
            $_SESSION['luser'] = $v1;
            $_SESSION['start'] = time(); // Taking now logged in time.
            // The session ends 10 seconds after login, so you can see it expire.
            // For 30 minutes use (30 * 60).
            $_SESSION['expire'] = $_SESSION['start'] + (1 * 10);
            header('Location: 02-homepage.php');
            exit;
        }
        $error = "Please enter the username or password again!";
    }
?>

<html>
    <form name="form1" method="post">
        <table>
            <tr>
                <td>Username</td>
                <td><input type="text" name="text"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="pwd"></td>
            </tr>
            <tr>
                <td><input type="submit" value="SignIn" name="submit"></td>
            </tr>
        </table>
    </form>
    <?php if ($error !== "") { echo "<h2 style='color:red'>$error</h2>"; } ?>
</html>
