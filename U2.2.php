<html>
    <body>
        <form method="post" >
            Enter numbers :
            <input type="text" name="no" >
            <input type="submit" name="btn" value="Sort">
</form>

<?php
if(isset($_POST['btn']))
    {
    $no = explode(",", $_POST['no']);
    sort($no);
    echo "Sorted Numbers : ";
    for($i=0; $i<count($no); $i++)
        {
        echo $no[$i]." ";
        }
    }
?>

</body>
</html>