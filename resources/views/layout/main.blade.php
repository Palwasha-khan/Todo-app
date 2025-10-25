<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> TODO App </title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    @yield("style")
    <style>
        .container{
            max-width: 700px;
            justify-content:center;
            margin: 0 auto;
           
        }
        #layout{
            margin-top: 20px;
            padding: 30px;
            border-width: 3px;
            background-color: beige;
            
        }
        
            
    </style>
</head>
<body>
 @include("include.header") 
@yield("content")
@include("include.footer")  
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>