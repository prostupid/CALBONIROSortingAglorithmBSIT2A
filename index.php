<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubble Sort Program</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .container { background: #f5f5f5; padding: 20px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .result { margin-top: 20px; padding: 15px; background: white; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bubble Sort Program</h2>
        <form method="POST" action="bubble_sort.php">
            <div class="form-group">
                <label for="numbers">Enter numbers (comma-separated):</label>
                <input type="text" id="numbers" name="numbers" placeholder="e.g., 9, 2, 7, 4, 3" required>
            </div>
            
            <div class="form-group">
                <label for="order">Sort order:</label>
                <select id="order" name="order" required>
                    <option value="asc">Ascending</option>
                    <option value="desc">Descending</option>
                </select>
            </div>
            
            <button type="submit">Sort Array</button>
        </form>
    </div>
</body>
</html>
<?php

function bubbleSort($arr, $order, &$swapCount) {
    $n = count($arr);
    $swapCount = 0;
    
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
   
            $shouldSwap = false;
            
            if ($order === "asc") {
                $shouldSwap = $arr[$j] > $arr[$j + 1];
            } else { // desc
                $shouldSwap = $arr[$j] < $arr[$j + 1];
            }
            
            if ($shouldSwap) {

                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $swapCount++;
            }
        }
    }
    
    return $arr;
}

function formatArray($arr) {
    return "[" . implode(", ", $arr) . "]";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numbersInput = $_POST["numbers"];
    $order = $_POST["order"];
    
    $originalArray = array_map('intval', explode(',', $numbersInput));

    $swapCount = 0;
    $sortedArray = bubbleSort($originalArray, $order, $swapCount);
    
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Sorting Results</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
            .container { background: #f5f5f5; padding: 20px; border-radius: 8px; }
            .result { background: white; padding: 15px; margin: 10px 0; border-radius: 4px; border-left: 4px solid #007bff; }
            .back-btn { display: inline-block; background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-top: 15px; }
            .back-btn:hover { background: #545b62; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Bubble Sort Results</h2>
            
            <div class='result'>
                <strong>Original Array:</strong> " . formatArray($originalArray) . "
            </div>
            
            <div class='result'>
                <strong>Sorted Array (" . ($order === "asc" ? "Ascending" : "Descending") . "):</strong> " . formatArray($sortedArray) . "
            </div>
            
            <div class='result'>
                <strong>Total Swaps:</strong> " . $swapCount . "
            </div>
            
            <a href='index.html' class='back-btn'>Sort Another Array</a>
        </div>
    </body>
    </html>";
} else {
    header("Location: index.html");
    exit();
}
?>
