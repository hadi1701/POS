
$(function (){
    $("#btn-daftar").on("click", function (){
        const username = $("#username").val().trim();
        const password = $("#password").val();
        const password2 = $("#password2").val();

        if(username === "" || password === "" || password2 === "") {
            alert("Semua Field Wajib Diisi!");
            return;
        }

        if(password !== password2){
            alert("Password Tidak Sama! Ulangi Kembali");
            return;
        }

        $.ajax({
            url: base_URL + "/module/crud/crudProduct.php",
            type: "POST",
            dataType: "json",
            data: {
                action: "register",
                username: username,
                password: password
            },
        })

        .done(function(result){
            if(result.response === 1){
                alert("Registrasi Berhasil! Silakan Login")
                window.location.href = base_URL + "login.php";
            } else {
                alert("Registrasi Gagal: " + result.data);
            }
        })

        .fail(function(XHR, status, error) {
            console.log(error);
            alert("Terjadi Error.");
        });
    })
})