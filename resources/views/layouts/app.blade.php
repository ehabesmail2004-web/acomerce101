<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>M&W 3D clothes -home </title>
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
</head>
<body>
    <nav style="background:#1b1b18; padding:15px; color:white;">
        <span>M&W 3D Clothes</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline; float:left;">
            @csrf
            <button type="submit" style="background:red; color:white; border:none; padding:5px 10px; cursor:pointer;">
               log out
            </button>
        </form>
    </nav>

    <div style="text-align:center; margin-top:100px;">
        <h1>hi {{ Auth::user()->name }}! 🎉</h1>
        <p>Welcome in M&W</p>
    </div>
</body>
</html>