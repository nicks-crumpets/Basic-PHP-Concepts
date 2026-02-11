<?php

session_start();

?>

<html>
<head>
    <title></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/digitallytailored/classless@latest/classless.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<h1>PHP Sessions Demonstration</h1>

<a href = "index.html">< Back to main menu</a>

<br><br>

<p>Set a session, leave and then load the page again, and the session will still appear,
destroy a session and the page completely drops all sessions and subsequent cookies</p>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['session_value'])) {

    $_SESSION["username"] = $_POST["session_value"];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['destroy_session'])) {
    session_unset();
    session_destroy();
}

// Side note: Sessions are actually so much nicer to work with!

?>

<form action = "" method="POST">
    <label for="session_value_input">Enter value for session</label>
    <input type = "text" name="session_value" id="session_value_input">
    <button type = "submit">Set as session</button>
</form>
<br>
<form action = "" method="POST">
    <button name = "destroy_session" type = "submit"><b>Destroy session</b></button>
</form>

<p>Session set by user: <?php
    if (isset($_SESSION["username"])) {
    echo $_SESSION["username"];
    } else {
        echo "Session <b>not</b> set";
    } ?></p>


</body>
</html>
