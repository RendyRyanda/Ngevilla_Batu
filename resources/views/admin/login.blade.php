<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#ddb07b;
}

.login-box{

    width:420px;
    background:white;

    padding:40px;

    border-radius:10px;
}

h2{
    text-align:center;
    margin-bottom:30px;
}

input{

    width:100%;
    padding:15px;

    margin-bottom:15px;

    border:1px solid #ccc;
}

button{

    width:100%;

    padding:15px;

    border:none;

    background:#e6911d;

    color:white;

    font-weight:bold;

    cursor:pointer;
}

.error{
    color:red;
    margin-bottom:15px;
}

</style>

</head>
<body>

<div class="login-box">

    <h2>Admin NgeVilla Batu</h2>

    @if($errors->any())

        <div class="error">
            {{ $errors->first() }}
        </div>

    @endif

    <form method="POST"
          action="{{ route('admin.login.submit') }}">

        @csrf

        <input type="email"
               name="email"
               placeholder="Email">

        <input type="password"
               name="password"
               placeholder="Password">

        <button type="submit">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>