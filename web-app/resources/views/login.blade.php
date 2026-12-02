<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style type="text/css">
        body {
            font-family: sans-serif;
        }
        h2 {
            text-align: center;
            color: salmon;
            font-weight: bolder;
        }
        .form-login {
            border: 2px solid skyblue;
            width: 30%;
            min-width: 280px;
            border-radius: 30px;
            box-shadow: 5px 8px 3px 2px navy;
            padding: 10px 0;
        }
        .input {
            width: 80%;
            height: 40px;
            border-radius: 20px;
            font-size: 15px;
            color: darkgray;
            padding: 2px;
        }
        .tombol {
            width: 50%;
            height: 50px;
            border-radius: 20px;
            background-color: lightsalmon;
            color: white;
            font-weight: bolder;
        }
        .pesan {
            color: crimson;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <h2 class="judul">Login Users</h2>
    <center>
    <form method="POST" action="/login">
    @csrf
    <div class="form-login">
        @if (session('error'))
            <p class="pesan">{{ session('error') }}</p>
        @endif
        @if (session('sukses'))
            <p style="color: green; font-size: 14px;">{{ session('sukses') }}</p>
        @endif
        <p><input type="text" class="input" name="email" value="{{ old('email') }}" placeholder="Masukan Email"></p>
        <p><input type="password" class="input" name="password" placeholder="Password Anda"></p>
        <p>
            <button class="tombol" type="submit">LOGIN</button>
        </p>
    </div>
    </form>
    </center>

</body>
</html>
