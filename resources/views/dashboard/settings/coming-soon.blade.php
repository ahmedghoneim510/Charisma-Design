<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <link rel="icon" href="{{asset('comming-soon/icon.png')}}" type="image/x-icon">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            /*background-color: #f4f4f4;*/
            {{--background-image: url({{asset('comming-soon/1.png')}});--}}
            background-color: #ffffff;
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        h1 {
            font-size: 3em;
            margin: 0;
            color: #000000;
        }
        p {
            font-size: 1.2em;
            color: #222e45 ;
        }
        .cta {
            margin-top: 20px;
        }
        .cta a {
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1em;
        }
        .cta a:hover {
            background-color: #0056b3;
        }
        .logo {
            max-width: 200px; /* Adjust as needed */
            margin-bottom: 20px; /* Space below the logo */
        }
        .logo-true {
            max-width: 120px;
            margin-bottom: -170px;
            padding: 12px;
            margin-left: -20px;
        }
    </style>
</head>
<body>
<div class="container">
   <div style="    margin-top: -100px;">
       <img src="{{asset('comming-soon/main-logo.png')}}" alt="Your Logo" class="logo">

       <h1>Coming Soon</h1>
       <p>We're working hard to bring you something amazing. Stay tuned!</p>
   </div>
    <img src="{{asset('comming-soon/main-true.png')}}" alt="Your Logo" class="logo-true">
</div>
</body>
</html>
