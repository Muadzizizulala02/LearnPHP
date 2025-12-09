<?php
// work the file directory 
$root = __DIR__; //the folder where this PHP file is located.
$database = $root .  "/data/data.sqlite";
$dsn = "sqlite:" . $database; // $dsn is the “connection string” for PDO.

// Get the post ID
if (isset($_GET['post_id']))
{
    $postId = $_GET['post_id'];
}
else
{
    // So we always have a post ID var defined
    $postId = 0;
}

// now we connect to the db, run the query and handle errors
// PDO is a built-in PHP class used to connect to databases
// $pdo becomes your “database connection”.
$pdo = new PDO($dsn);
// prepare the query
//$pdo->prepare() → returns a statement object
$stmt = $pdo->prepare('SELECT title, created_at, body 
                        FROM post 
                        WHERE id = :id'); // placeholder for id

if ($stmt === false) {
    throw new Exception("There was error preparing the query");
}

// execute the query
// But PHP doesn’t automatically give you the data — you have to fetch it.
$result = $stmt->execute(
    array('id' => $postId,)
);

if ($result === false) {
    throw new Exception("There was error running the query");
}

// To fetch a row in this case : id = 1
// will return all the info after the stmt run
$row = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A blog application | <?php echo $row['title'] ?> </title>
</head>

<body>
    <?php require 'templates/title.php' ?>
    <h2><?php echo $row['title'] ?></h2>
    <div>
        <?php echo $row['created_at'] ?>
    </div>
    <p>
        <?php echo $row['body'] ?>
    </p>
</body>

</html>