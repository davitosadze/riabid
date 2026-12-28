<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8">
</head>

<body>

    <div>
        Hi {{ $email }},
        <br>
        <!--     Welcome to 10x, where we connect crypto enthusiasts in one place to make 10x their coins.
    <br>
    Thank you for creating an account with us. Don't forget to complete your registration! Your journey begins by verifying your code.
    <br> -->
        Please click on the link below or copy it into the address bar of your browser to change your password
        <br>

        <a href="https://api.riabid.com/api/user/change-pass/{{ $token }}">Click here </a>

        <br />
    </div>

</body>

</html>
