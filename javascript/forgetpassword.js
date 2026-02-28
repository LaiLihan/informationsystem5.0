function forgetpassword() {
    var account = document.getElementById("account").value;
    var email = document.getElementById("email").value;

    if (!account || !email) {
        alert("請輸入帳號和信箱");
        return;
    }

    alert("信件寄件中!");

    const token = sessionStorage.getItem("token");

    $.ajax({
        type: "POST",
        url: "php/forgetpassword.php",
        data: {
            "account": account,
            "email": email
        },
        success: function(data) {
            alert(data);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            let msg = "發生錯誤";
            if (jqXHR.status === 401) {
                msg = "未授權：請重新登入或缺少授權資訊";
            } else if (jqXHR.status === 0) {
                msg = "連線失敗，請檢查網路";
            } else {
                msg = "錯誤狀態：" + jqXHR.status + "\n" + jqXHR.responseText;
            }
            alert(msg);
        }
    });
}

function back() {
    window.location = "login.php";
}

