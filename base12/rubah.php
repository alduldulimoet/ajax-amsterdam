<!DOCTYPE html>
<html>
<head>
    <title>Rubah Sayur - Wild West</title>
    <style>
        /* CSS Bertema Cowboy */
        @import url('https://fonts.googleapis.com/css2?family=Rye&family=Special+Elite&display=swap');

        /* Ini yang bikin background tidak putih lagi */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        .cowboy-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Perpaduan warna langit senja dan tanah gurun */
            background: linear-gradient(to bottom, #ff9d5c 0%, #ffcd94 40%, #d2b48c 40%, #8b4513 100%);
            background-attachment: fixed;
        }

        .poster-container {
            background-color: #f5deb3;
            padding: 40px;
            text-align: center;
            width: 400px;
            border: 15px solid #5d4037;
            outline: 5px solid #3e2723;
            box-shadow: 20px 20px 50px rgba(0,0,0,0.5);
            font-family: 'Special+Elite', serif;
        }

        h1 { font-family: 'Rye', cursive; color: #3e2723; margin: 0; }
        h2 { color: #b71c1c; text-transform: uppercase; font-size: 14px; margin-bottom: 20px; }

        .cowboy-form input[type="text"] {
            padding: 10px;
            width: 80%;
            border: 2px solid #5d4037;
            background: #fff9c4;
            margin-bottom: 15px;
        }

        .btn-rubah {
            background: #8b4513;
            color: white;
            font-family: 'Rye', cursive;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            box-shadow: 4px 4px 0px #3e2723;
        }
    </style>
</head>
<body>

<div class="cowboy-page"> <div class="poster-container">
        <h1>WANTED</h1>
        <h2>Rubah Sayur Sekarang Juga!</h2>

        <form action="" method="POST" class="cowboy-form">
            <label>Nama Sayur:</label><br>
            <input type="text" name="sayur" value="bayem">
            <br>
            <button type="submit" class="btn-rubah">RUBAH!!!</button>
        </form>

        <br>
        <a href="index.php" style="color: #5d4037; text-decoration: none;">← Kembali ke Kota</a>
    </div>
</div>

</body>
</html>