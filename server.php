<?php
/* Student Name: Arwa Almalki
   Student ID: 44109038
*/

// Books data
$books = [
    [
        'id' => 1,
        'title' => 'Programming PHP',
        'price' => 100,
        'image' => 'php.jpg'
    ],
    [
        'id' => 2,
        'title' => 'Core JAVA',
        'price' => 52,
        'image' => 'java.jpg'
    ],
    [
        'id' => 3,
        'title' => 'Python Programming',
        'price' => 76,
        'image' => 'python.jpg'
    ]
];

// Get all books
function getBookList()
{
    global $books;

    $list = '<div class="row">';

    foreach ($books as $book) {
        $list .= '<div class="col">';
        $list .= '<div class="card">';
        $list .= '<img src="images/' . $book['image'] . '" class="card-img-top">';
        $list .= '<div class="card-body">';
        $list .= '<h5>' . $book['title'] . '</h5>';
        $list .= '<p>ID: ' . $book['id'] . '</p>';
        $list .= '<p>Price: ' . $book['price'] . ' SR</p>';
        $list .= '</div></div></div>';
    }

    $list .= '</div>';

    return $list;
}

// Get book price
function getBookPrice($title)
{
    global $books;

    foreach ($books as $book) {
        if ($book['title'] == $title) {
            return 'Book title: ' . $book['title'] .
       ' | Price: ' . $book['price'];
        }
    }

    return 'Book ' . $title . ' does not exist!';
}

// BONUS: Get book list as table
function getBookListAsTable()
{
    global $books;

    $table = '<table class="table table-striped table-bordered mt-4">';
    $table .= '<thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Price</th>
            <th>Image</th>
        </tr>
    </thead><tbody>';

    foreach ($books as $book) {
        $table .= '<tr>
            <td>'.$book['id'].'</td>
            <td>'.$book['title'].'</td>
            <td>'.$book['price'].' SR</td>
            <td><img src="images/'.$book['image'].'" width="50"></td>
        </tr>';
    }

    $table .= '</tbody></table>';

    return $table;
}
// Count books
function countBooks()
{
    global $books;
    return count($books);
}

// NuSOAP library
require_once(__DIR__ . '/src/nusoap.php');

// Create SOAP server
$server = new soap_server();

$server->configureWSDL('server', 'urn:server');

// Register getBookList
$server->register(
    'getBookList',
    array(),
    array('return' => 'xsd:string'),
    'urn:server',
    'urn:server#booksServer',
    'rpc',
    'encoded',
    'Get book list'
);

// Register getBookPrice
$server->register(
    'getBookPrice',
    array('title' => 'xsd:string'),
    array('return' => 'xsd:string'),
    'urn:server',
    'urn:server#booksServer',
    'rpc',
    'encoded',
    'Get book price'
);

// Register countBooks
$server->register(
    'countBooks',
    array(),
    array('return' => 'xsd:string'),
    'urn:server',
    'urn:server#booksServer',
    'rpc',
    'encoded',
    'Count books'
);

// Run service
$server->register(
    'getBookListAsTable',
    array(),
    array('return' => 'xsd:string'),
    'urn:server',
    'urn:server#booksServer',
    'rpc',
    'encoded',
    'Get book list as table'
);
$server->service(file_get_contents("php://input"));
?>
