<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>
    <h2>Rectangle Area Calculator</h2>
    
    <?php
    function calculateArea($width,$length){
        return $width * $length;
    }    

    // Example values
    $width = 4;
    $length = 2;
    $area = calculateArea($width, $length);

    ?>

    
    <p><strong>This area of the rectangle width and length of <?php echo $width; ?> and <?php echo $length; ?> is <?php echo $area; ?>.</p>
</body>
</html>