<!DOCTYPE html>
<html>
<head>
    <title>Pustaka Mall POS System</title>

    <style>
        body { background: #ea698b; font-family: Georgia, serif; padding: 20px }
        table { background: rgb(237, 197, 244); border: 2px solid #3b0063 }
        th { background: rgb(148, 115, 154); border: 1px solid #3b0063; padding: 5px }
        td { border: 1px solid #3b0063; padding: 5px }
        input[ type = submit ] { background : pink }
        h1 { color: white; text-align: center }
        h3 { color: pink }
        h4 { color: white }
        
        
    </style>
</head>

<body>
<?php
    // include array data
    include "data.php";
    // reused same arrays for search and table - redux integration 

    $found = null; //start as null ( no search yet )
?>

<h1>
Pustaka Mall<br>
Bukit Beruntung Branch
</h1>

<!-- task 4 -->
 <form method="post" action ="">
<!-- <form> -> creates a form for user input 
    action ="" -> empty means the form submits to the same file its currently in -->

    <input type = "text" name = "search" placeholder = "Enter Book Code" 
            value = "<?php if (isset($_REQUEST['search'])) echo $_REQUEST ['search']; ?>" required> <!-- sticky form -->
    <!-- required -> user cannot submit if the box is empty -->
    <input type = "submit" value = "search">
</form>
<br>

<!-- search function -->
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $code = strtoupper(trim($_POST["search"])); // make input uppercase 
        /* $_POST["search"] -> gets what user typed in the search box
            trim() -> removes extra spaces from start and end */

        $found = false;

        // loop to find the book code
        for ($i = 0; $i < count($bookCode); $i++)
        {
            if ($bookCode[$i] == $code)
            // if found a match , change $found to true
                {
                    echo "<h3><b>Search Result</b></h3>";
                    echo "<p><b>Book Title :</b> {$bookTitle[$i]}<br>
                            <b>Unit Price :</b> RM {$bookPrice[$i]}<br>
                            <b>Available Stock :</b> {$bookStock[$i]} Units</p>";
                    $found = true;
                    break;
                }
        }
    }

    // message if code not found
    if ($found === false ) 
    {
        echo "<p style = 'color:yellow;'>Book code not found</p>";
    }        
?>

<!-- task 2 & 3 -->
<table>
    <tr>
        <th>Code</th>
        <th>Book Title</th>  
        <th>Unit Price (RM)</th>
        <th>Available Stock</th>
        <th>Total Value (RM)</th>
    </tr>

<?php
    $totalBooks = 0;
    $totalValue = 0;

    //loop through all books and print each row
    for ( $i = 0; $i < count($bookCode); $i++ )
    {
        $bookTotal = $bookPrice[$i] * $bookStock[$i];

        echo "<tr>
                <td style = 'text-align:center;'>{$bookCode[$i]}</td>
                <td>{$bookTitle[$i]}</td>
                <td style = 'text-align:center;'>{$bookPrice[$i]}</td>
                <td style = 'text-align:center;'>{$bookStock[$i]}</td>
                <td style = 'text-align:center; background: rgb(148, 115, 154);'>" . $bookTotal . "</td>
            </tr>";

        //totals
        $totalBooks += $bookStock[$i];
        $totalValue += $bookTotal;
    } 
?>
</table>

<h4><b> Total number of books in stock = <?= $totalBooks; ?> Units</b></h4>
<h4><b> Total Value of all books in stock = RM <?= $totalValue; ?> </b></h4>
</body>

</html>