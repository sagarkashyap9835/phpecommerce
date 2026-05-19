<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-comm project</title>
    <!-- Latest compiled and minified CSS -->
<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"
integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu"
crossorigin="anonymous">
<script
src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"
crossorigin="anonymous"></script>

   <script
src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"
integrity="sha384-aJ21OjlMXNL5UyIlX/NwQJGa0Pm1Q6vYxW8QbsM8f1Z9E+u6KDAdAm8YGtS+wGGy"
crossorigin="anonymous"></script>
</head>
<body>
    {{View::make("header")}}
@yield("content")
 {{View::make("footer")}}
</body>
<script>
    $(document).ready(function(){
        $("button").click(function(){
            alert("all set")
        })
    })
 </script>
</html>