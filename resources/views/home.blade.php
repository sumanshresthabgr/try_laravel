<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home
    </title>
</head>
<body>
<div style="border: 2px solid black;"> 
    <h1>Register</h1>
    <form action="/register" method="POST">
        @csrf 
        <input name="name" type="text" placeholder="Name">
        <input name="email" type="email" placeholder="Email">
        <input name="password" type="password" placeholder="Password">
        <button>Register
        </button>
    </form>
</div>

    
</body>
</html>