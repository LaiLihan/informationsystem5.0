function changePassword() {
    var oldPassword = document.getElementById("oldPassword").value;
    var newPassword = document.getElementById("newPassword").value;
    var confirmPassword = document.getElementById("confirmPassword").value;

    if (oldPassword === newPassword) {
        alert("新密碼不能與舊密碼一致!");
        return;
    }

    if (newPassword !== confirmPassword) {
        alert("新密碼與確認密碼不一致!");
        return;
    }

    if (!validatePassword(newPassword)) {
        alert("密碼需同時包含英數字，且長度需介於8碼至12碼之間。");
        return;
    }

    // ✅ 取出 token（由頁面 PHP 注入到 sessionStorage）
    const token = sessionStorage.getItem("token");

    // 發送 Ajax 請求
    $.ajax({
        type: "POST",
        url: "php/changepassword.php",
        data: {
            "oldPassword": oldPassword,
            "newPassword": newPassword,
        },
        beforeSend: function(xhr) {
            if (token) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            }
        },
        xhrFields: {
            withCredentials: true
        },
        success: function (data) {
            alert(data);
            if (data === "密碼修改成功!請重新登入") {
                window.location = "./login.php";
            }
        },
        error: function (jqXHR) {
            let msg = "發生錯誤";
            if (jqXHR.status === 401) {
                msg = "未授權：請重新登入或確認Token是否有效";
            } else if (jqXHR.status === 0) {
                msg = "無法連接伺服器，請檢查網路";
            } else {
                msg = "錯誤狀態：" + jqXHR.status + "\n" + jqXHR.responseText;
            }
            alert(msg);
        }
    });
}

function validatePassword(input) {
    const containsEnglish = /[a-zA-Z]/.test(input);
    const containsNumber = /\d/.test(input);
    const isCorrectLength = input.length >= 8 && input.length <= 12;
    return containsEnglish && containsNumber && isCorrectLength;
}

function back() {
    window.location = "information.php";
}