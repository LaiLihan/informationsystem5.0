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
        if(isTokenExpired()) {
            header("Location:./login.php");
            session_destroy();
            exit();
        }
    }
    else{
        header("Location:./login.php");
        session_destroy();
        exit();
    }

?>


<!doctype html>
<html lang="zh-Hant-TW">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <title>修改密碼</title>
    <!-- ✅ 將 token 輸出成 meta，供 JS 使用 -->
    <meta name="api-token" content="<?php echo $_SESSION['token']; ?>">
    <!-- ✅ 設定 token 進 sessionStorage -->
    <script>
        sessionStorage.setItem("token", "<?php echo $_SESSION['token']; ?>");
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"  crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script type="text/javascript" src="javascript/changepassword.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
</head>

<body>
    <div class="container-fluid" style="overflow: hidden; display: flex; flex-direction: column; height: 100vh">
        <div class="row d-flex align-items-center" style="background-color: #1E293B;height: 15vh">
            <div class="col">
                  <p class="title px-4 my-0">輔仁大學招生戰情室4.0</p>
            </div>
        </div>
        <div class="row py-5 d-flex justify-content-center align-items-center" style="background-color: #F5F7FA; height: 75vh">
            <div class="col-10 col-sm-10 col-md-6 col-lg-6 col-xl-4" style= "background-color: #CBD5E1; border-radius: 20px;">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <p class="login mt-4">修改密碼</p>
                    </div>
                </div>
                <div class="row mb-4 mt-3" style="font-weight: bold;color: #B3BAE3;font-size: 30px">
                    <div class="col-4 px-0 d-flex justify-content-end">
                        <label for="oldPassword" style="color: #353866">舊密碼</label>
                    </div>
                    <div class="col-7 d-flex justify-content-start">
                        <input type="password" id="oldPassword" name="oldPassword" class="form-control" placeholder="請輸入舊密碼">
                    </div>
                </div>
                <div class="row my-4" style="font-weight: bold;color: #B3BAE3;font-size: 30px">
                    <div class="col-4 px-0 d-flex justify-content-end">
                        <label for="newPassword" style="color: #353866">新密碼</label>
                    </div>
                    <div class="col-7 d-flex justify-content-start">
                        <input type="password" id="newPassword" name="newPassword" class="form-control" placeholder="請輸入新密碼">
                     </div>
                </div>
                <div class="row my-4" style="font-weight: bold;color: #B3BAE3;font-size: 27px">
                    <div class="col-4 px-0 d-flex justify-content-end">
                        <label for="confirmPassword" style="color: #353866">確認密碼</label>
                    </div>
                    <div class="col-7 d-flex justify-content-start">
                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="請再次輸入新密碼">
                     </div>
                </div>
                <div class="row my-4">
                    <div class="col d-flex justify-content-center">
                         <button class="signup-button mx-1 px-4 py-1" onclick="changePassword()">送出</button>
                        <button class="login-button mx-1 px-4 py-1" onclick="back()">返回</button>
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
