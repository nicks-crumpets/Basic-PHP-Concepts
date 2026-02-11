<?php

//$cookie_name = "user";
//$cookie_value = "John Doe";
// Sets cookie for a day
//setcookie($cookie_name, $cookie_value, time() + (86400* 30), "/");

// Define name of cookie
$cookie_name = 'user';

// Clearing the cookies with a link
if (isset($_GET['clear'])) {
    // Sets cookie to time in the past so it's cleared
    setcookie($cookie_name, '', time() - 3600);

    // Redirects to itself so changes are updated, and the cookie shows as not set
    header('Location: '.$_SERVER['PHP_SELF']);

    // Exits
    exit;
}

// If post request sent, and a post variable called guess is set, run
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cookie_value'])) {

    // Should grab cookie value from the form
    $cookie_value = $_POST["cookie_value"];
    // Sets cookie for a day
    setcookie($cookie_name, $cookie_value, time() + (86400* 30));

    header("Location:".$_SERVER['PHP_SELF']);
    // Maybe?
    exit;
}

if (isset($_COOKIE[$cookie_name])) {
    $status = "Cookie is set";
    $status_name = "Cookie name: <b>$cookie_name</b>";
    $status_value = "Cookie value: " . htmlspecialchars($_COOKIE[$cookie_name]);
} else {
    $status = "Cookie is <b>not</b> set";
    $status_name = "Cookie is <b>not</b> set";
    $status_value = "N/A Cookie not set";
}



?>

<html>
<head>
    <title></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/digitallytailored/classless@latest/classless.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<h1>PHP Cookies Demonstration</h1>

<a href = "index.html">< Back to main menu</a></>

     <p>Status: <?= $status ?> <br>
         Cookie value: <?= $status_value ?><br>
     </p>

<form action = "" method="POST">
    <label for="cookie_value_input">Enter value for cookie</label>
    <input type = "text" name="cookie_value" id="cookie_value_input">
    <button type = "submit">Set as cookie</button>
</form>

     <br>

<p><a href="?clear=1">Click me to remove/unset the cookie!</a></p>





</body>
</html>