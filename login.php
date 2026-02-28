<?php

    session_start();

    function isTokenExpired() {
        if(isset($_SESSION['expiration_time']) && $_SESSION['expiration_time'] < time()) {
            return true; // token 已过期
        } else {
            return false; // token 未过期
        }
    }

    if(isset($_SESSION['account']) && isset($_SESSION['token']) && !empty($_SESSION['token'])) {
        if(!isTokenExpired()) {
            header("Location:./information.php");
        }
    }

?>


<!doctype html>
<html lang="zh-Hant-TW">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <title>登入畫面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script type="text/javascript" src="javascript/main.js"></script>
</head>

<body >
    <div class="container-fluid" style="overflow: hidden; display: flex; flex-direction: column; height: 100vh">
        <div class="row d-flex align-items-center" style="background-color:#1E293B; height: 15vh">
            <div class="col">
                  <p class="title px-4 my-0">輔仁大學招生戰情室4.0</p>
            </div>
        </div>
        <div class="row py-5 d-flex justify-content-center align-items-center" style="background-color: #F5F7FA; height: 75vh">
            <div class="col-10 col-sm-10 col-md-6 col-lg-6 col-xl-4" style= "background-color: #CBD5E1; border-radius: 20px;">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <p class="login mt-4">登入</p>
                    </div>
                </div>
                <div class="row mb-4 mt-3" style="font-weight: bold;color: #CBD5E1;font-size: 30px">
                    <div class="col-3 col-sm-3 col-md-3 px-0 d-flex justify-content-end">
                        <label for="account" style="color: #353866">帳號</label>
                    </div>
                    <div class="col-8 d-flex justify-content-start">
                        <input type="text" id="account" class="form-control" placeholder="請輸入帳號">
                    </div>
                </div>
                <div class="row my-4" style="font-weight: bold;color: #B3BAE3;font-size: 30px">
                    <div class="col-3 col-sm-3 col-md-3 px-0 d-flex justify-content-end">
                        <label for="password" style="color: #353866">密碼</label>
                    </div>
                    <div class="col-8 d-flex justify-content-start">
                        <div class="input-group">
                            <input type="password" id="password" class="form-control" placeholder="請輸入密碼">
                            <span class="input-group-text">
                                <i class="fa-solid fa-eye-slash" id="togglePassword" style="cursor:pointer;"></i>
                            </span>
                        </div>

                     </div>
                </div>   
                <div class="row my-4">
                    <div class="col d-flex justify-content-center">
                         <button class="login-button mx-1 px-4 py-1" onclick="login()">登入</button>
                         <button class="signup-button mx-1 px-4 py-1" onclick="forget()">忘記密碼</button>
                    </div>
                </div>
            </div>
         </div>
        <a class="row" href="aboutus4.0.html" style="background-color: #CBD5E1; height: 10vh; text-decoration: none; cursor: pointer">
            <div class="col-12 my-0 d-flex align-items-center justify-content-end">
                <span class="bottomword my-0">製作: 大數據跨領域微學程學員 陳郁雯 曹丞茲 林承信 呂蘋恩 黃子敏 朱宇婕 同學</span>
            </div>
            <div class="col-12 my-0 d-flex align-items-center justify-content-end">
                <span class="bottomword my-0">指導: 大數據跨領域微學程召集人暨統計資訊學系 杜逸寧 副教授</span>
            </div>
        </a>
        <img src="assets/銅像.png" alt="銅像" style="width: 20%; position: absolute; z-index: -1; left: 5%; bottom: 20%"/>
        <img src="assets/校碑.png" alt="校碑" style="width: 20%; position: absolute; z-index: -1; right: 0; bottom: 10%"/>
    </div>
</body>

</html>
