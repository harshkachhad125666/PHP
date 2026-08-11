<!DOCTYPE html>
<html>
<head>
    <title>Change Background Color</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $("p, h2, button").css("background-color", "red");
        });
    </script>
</head>

<body>

    <h2>This is Heading</h2>

    <p>This is Paragraph 1</p>
    <p>This is Paragraph 2</p>

    <button>Click Me</button>

</body>
</html>