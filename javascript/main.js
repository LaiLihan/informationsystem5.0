// ✅ 工具函數：取得 header，自動加 token
function getAuthHeader() {
    const token = sessionStorage.getItem('api_token');
    return token ? { 'Authorization': 'Bearer ' + token } : {};
}
// console.log("token 測試：", sessionStorage.getItem('api_token'));

// 🧿 切換眼睛按鈕
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("password");
    const toggleIcon = document.getElementById("togglePassword");

    if (passwordInput && toggleIcon) {
        toggleIcon.addEventListener("click", function () {
            const type = passwordInput.type === "password" ? "text" : "password";
            passwordInput.type = type;
            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });
    }
});

// ✅ 登入功能，並存入 token
function login() {
    const account = document.getElementById("account").value;
    const password = document.getElementById("password").value;

    $.ajax({
        type: "POST",
        url: "php/authlogin.php",
        data: { account, password },
        success: function (data) {
            try {
                const response = typeof data === "string" ? JSON.parse(data) : data;
                alert(response.message);

                if (response.success) {
                    sessionStorage.setItem('api_token', response.token);

                    // ✅ 測試印出 token（你可以加這行）
                    console.log("登入成功！API Token 已儲存：", response.token);

                    // ✅ 跳轉頁面
                    window.location = "information.php";
                }
            } catch (e) {
                console.error("資料格式錯誤:", e);
                alert("登入失敗，請稍後再試");
            }
        },
        error: function (xhr, status, error) {
            alert("錯誤：" + xhr.status + " - " + error);
        }
    });
}

// 🔁 忘記密碼
function forget() {
    window.location = "forgetpassword.php";
}

// 📄 跳轉頁面
function redirectToPage(title) {
    window.location.href = "informationdetail.php?title=" + encodeURIComponent(title);
}
