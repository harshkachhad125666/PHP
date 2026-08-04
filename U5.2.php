<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XMLHttpRequest Example</title>
</head>
<body>
    <h1>XMLHttpRequest Example</h1>
    <button onclick="loadData()">Load Data</button>
  <p id="demo"></p>

    <script>
        function loadData() 
        {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    myfunction(this);
                }
            };
            xhttp.open('GET', 'data.txt', true);
            xhttp.send();
        }
        function myfunction(xhttp){
            document.getElementById("demo").innerHTML = xhttp.responseText;
        }
        {
            xhttp.send();
        }
    </script>   
     