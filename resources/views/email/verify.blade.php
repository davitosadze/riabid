<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
</head>
<body>

<div>
	<center><h2>Please confirm your email address {{$name}}</h2>
    <!-- Hi {{ $name }}, -->
    <br>
    Thank you for creating an account with us. Don't forget to complete your registration!
    <br>
    Please click on the link below or copy it into the address bar of your browser to confirm your email address:
    <br>
    <br>
    <br>
    <br>

    <a style="padding:20px; background: black; color:white; text-decoration: none; text-align: center;" href="{{ url('api/user/verify', $verification_code)}}">Confirm my email address </a>
</center>
    <br/>
</div>

</body>
</html>