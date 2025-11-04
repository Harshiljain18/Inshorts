
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="php_project.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inshorts - Stay Informed</title>
    <style>
        * {margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif;}
        body{background-color: #fff; text-align: center; padding: 20px; }
        /* Header */
        .header{display: flex; justify-content: space-between; align-items: center; padding: 15px 12%;}
        .logo img{height: 200px;}
        .nav a{text-decoration: none; color: rgb(143, 143, 143); margin-left: 20px; font-size: 14px;}
        .nav a:hover{color: black;}

        /* Main Content */
        .main{ display: flex; justify-content: space-between; align-items: center; padding: 30px 18%;}
        .phone img{ height: 400px;}
        .text{ text-align: left; margin-left: 50px; max-width: 400px; }
        .text h2{ font-size: 28px; color: #6096ff; margin-bottom: 10px;}
        .text p{ font-size: 16px; color: gray; line-height: 1.5;}

        /* App Buttons */
        .buttons{ margin-top: 20px;}
        .buttons img{ height: 50px; margin-right: 10px; cursor: pointer;}

        /* Responsive */
        @media (max-width: 768px){
            .main{flex-direction: column; text-align: center;}
            .text{margin-left: 0; margin-top: 20px;}
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">
            <img src="inshorts.jpg" alt="Inshorts Logo">
        </div>
        <div class="nav">
            <a href="/inshorts/login.php">Read Now</a>
            <a href="/inshorts/blog.php">Blog</a>
        </div>
    </div>

    <div class="main">
        <div class="phone">
            <img src="inshorts-ss.png" alt="Inshorts Mobile UI">
        </div>
        <div class="text">
            <h2>Stay informed in 60 words.</h2>
            <p>We understand you don’t have time to go through long news articles every day. So we cut the clutter and deliver them in 60-word shorts. Short news for the mobile generation.</p>
            <div class="buttons">
                <a href="https://apps.apple.com/us/app/inshorts/id892146527"><img src="appstore.png" alt="App Store" height="80px" ></a>
                <a href="https://play.google.com/store/apps/details?id=com.nis.app&hl=en_IN&pli=1"><img src="googleplay.png" alt="Google Play"></a>
            </div>
        </div>
    </div>
    <a href="./login.php" class="login-btn">Login</a>
    <a href="./signup.php" class="login-btn">Signup</a>
</body>
</html>