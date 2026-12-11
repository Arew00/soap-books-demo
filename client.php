/*
Student Name: Arwa Almalki
Student ID: 44109038
*/
<?php
require_once(__DIR__ . '/src/nusoap.php');

// SOAP Server URL
$wsdl = "https://soap-books-demo.ethiodeploy.app/server.php?wsdl";

// Create SOAP Client
$client = new nusoap_client($wsdl, 'wsdl');
$client->setEndpoint('https://soap-books-demo.ethiodeploy.app/server.php');

// Check for errors
$error = $client->getError();
if ($error) {
    die("Client Error: " . $error);
}

// Count books
$count = $client->call('countBooks');

// Search book
$result = "";
if (isset($_POST['title'])) {
    $title = $_POST['title'];
    $result = $client->call('getBookPrice', array('title' => $title));
}

// Get all books
$books = $client->call('getBookList');
$table = $client->call('getBookListAsTable');

?>

<!DOCTYPE html>
<html>
<head>
    <title>SOAP Books Library</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Library</h1>

    <h5 class="text-center mb-4">
        Number of Books: <?php echo htmlspecialchars((string)$count); ?>
    </h5>

    <div class="card p-4 mb-4">

        <h4>Search for a Book</h4>

        <form method="POST">
            <input type="text" name="title" class="form-control mb-3"
                   placeholder="Enter book title" required>

            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </form>

        <?php if ($result !== ""): ?>
            <div class="alert alert-info mt-3">
                <?php echo htmlspecialchars((string)$result); ?>
            </div>
        <?php endif; ?>

    </div>

    <h3 class="mb-3">All Books</h3>

    <?php echo $books; ?>
<h3 class="mt-5 mb-3">Books Table</h3>

<?php echo $table; ?>

</div>

</body>
</html>
