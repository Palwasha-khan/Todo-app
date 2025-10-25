<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> TODO App </title>
    <link rel="stylesheet" href="{{ asset('include/style.css') }}">
    
    <!-- <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    @yield("style")
    <style>
        body{
            background-color: #F0EAD6 ;
        }
        .container{
            border-radius: 25px;
            /* justify-content: center; */
             margin: 70px auto;
             max-width: 500px;
             padding: 30px;
             transition: transform 0.3s, box-shadow 0.3s;
             background-color: white;
        }
        h1{

            margin: 10px;
            margin-bottom: 15px;
            text-align: center;
        }
        .switch{

             
            text-align: center;
        }
    </style>
</head>
<body>
 
@yield("content")
 
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>