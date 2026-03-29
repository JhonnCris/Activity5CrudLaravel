<!DOCTYPE html>
<html>
<head>
    <title>My BlogApp</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
        }

        .container{
            width:800px;
            margin:auto;
            background-color: #ccc;
            padding:30px;
            margin-top:40px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h1.page-title{
            color:#333;
            font-size:24px;
            margin-bottom:20px; /* spacing between title and content */
        }

        a{
            text-decoration:none;
            color:white;
            background:#3490dc;
            padding:8px 12px;
            border-radius:5px;
        }

        a:hover{
            background:#2779bd;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            background:#38c172;
            border:none;
            padding:10px 15px;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#2d995b;
        }

        .delete-btn{
            background:#e3342f;
        }

        .delete-btn:hover{
            background:#cc1f1a;
        }

        .post{
            border-bottom:1px solid #ddd;
            padding:15px 0;
        }

        .success{
            background:#d4edda;
            padding:10px;
            border-radius:5px;
            color:#155724;
            margin-bottom:15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1 class="page-title">Laravel 12 with Tailwind CSS</h1>

    @yield('content')

</div>

</body>
</html>