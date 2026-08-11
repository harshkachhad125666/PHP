<!DOCTYPE html>
<html>
<head>
    <title>AJAX Navigation</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {

            $(".menu").click(function(e) {
                e.preventDefault();

                var page = $(this).attr("href");

                $("#content").load(page);
            });

        });
    </script>
</head>

<body>

    <h2>My Website</h2>

    <nav>
        <a href="home.php" class="menu">Home</a> |
        <a href="about.php" class="menu">About</a> |
        <a href="product.php" class="menu">Products</a>
    </nav>

    <hr>

    <div id="content">
        <h3>Welcome</h3>
        <p>Click on a menu item.</p>
    </div>

</body>
</html>