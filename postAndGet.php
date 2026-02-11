<h1>POST and GET requests</h1>

<p><a href = "index.html">< Back to main menu</a></p>

<?php

print("<b>Below is all the information in any POST and GET requests sent:</b><br>");

if (isset($_GET)) {
    print('$_GET is set <br>');
    if (empty($_GET)) {
        print('$_GET is empty <br>');
    }
    var_dump($_GET);
    echo "<br>";
}

if (isset($_POST)) {
    print('$_POST is set <br>');
    if (empty($_POST)) {
        print('$_POST is empty <br>');
    }
    var_dump($_POST);
    echo "<br>";
}

?>

<html lang="en">
<head>
    <title>Post & Get</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/digitallytailored/classless@latest/classless.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<hr>

<a href="postAndGet.php">Reset all parameters (no params)</a>

<h2>Link GET</h2>
<a href="postAndGet.php?id=99&name=john">Click me to send a GET request!</a>

<h2>Form POST</h2>

<form action="postAndGet.php" method="POST">

    Name: <input type="text" name="name"><br>
    E-mail: <input type="text" name="email"><br>
    <input type="submit">
</form>

<h2>Form GET</h2>

<form action="postAndGet.php" method="GET">

    Name: <input type="text" name="name"><br>
    E-mail: <input type="text" name="email"><br>
    <input type="submit">
</form>

<h2>Form GET and POST</h2>

<form action="postAndGet.php?id=99" method="POST">

    Name: <input type="text" name="name"><br>
    E-mail: <input type="text" name="email"><br>
    <input type="submit">
    <p><i>This (above) sets id=99 in the URL which is a type of GET parameter, even though the method is post, so it's
            using both GET and POST</i></p>
</form>


</body>
</html>