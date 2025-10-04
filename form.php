<html>
<head>
<title>hello</title>
</head>
<body>
<form>
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    <input type="submit" value="Submit">
</form>

<?php
    $a = $_GET['name'];
    $b = $_GET['email'];
    echo "Welcome " . $a . ", hello " . $b;
}
?>
</body>
</html>
