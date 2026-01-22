jQuery(document).ready(function ($) {
    // Login AJAX
    $(".acessar").on("click", function (e) {
        e.preventDefault();
        var data = {
            action: "ajax_login",
            security: ajax_auth_object.nonce,
            username: $("#username").val(),
            password: $("#password").val(),
        };

        $.post(ajax_auth_object.ajaxurl, data, function (response) {
            var result = JSON.parse(response);
            if (result.loggedin) {
                $(".login p.status.success").html("Login com sucesso!").fadeIn();
                $(".login p.status.danger").css("display", "none");
                window.location.replace(ajax_auth_object.minha_conta);
            } else {
                $(".login p.status.danger")
                    .html("Usuário ou senha incorretos")
                    .fadeIn();
            }
        });
    });

    //Reset senha
    $(".reset-senha").on("click", function (e) {
        var data = {
            action: "ajaxforgotpassword",
            // wc_reset_password: true,
            user_login: $("#user_login").val(),
            security: $("#forgotsecurity").val(),
            // "woocommerce-lost-password-nonce": $("#forgotsecurity").val(),
        };

        $.post(ajax_auth_object.ajaxurl, data, function (response) {
            var result = JSON.parse(response);
            if (result.loggedin) {
                $(".recuperar-senha .reset-success").html(result.message).fadeIn();
                $(".recuperar-senha .reset-error").css("display", "none");
            } else {
                $(".recuperar-senha .reset-error").html(result.message).fadeIn();
            }
        });

        e.preventDefault();
        return false;
    });

    // Register AJAX
    function Login() {
        $("#id03").css("display", "none");
        $("#id01").css("display", "block");
    }
    $(".cadastrar").on("click", function (e) {
        var data = {
            action: "ajax_register",
            security: ajax_auth_object.nonce,
            username: $("#register-username").val(),
            email: $("#register-email").val(),
            password: $("#senha").val(),
        };

        $.post(ajax_auth_object.ajaxurl, data, function (response) {
            var result = JSON.parse(response);
            if (result.registered) {
                $(".cadastro .cad-success").html(result.message).fadeIn();
                $(".cadastro .cad-error").css("display", "none");
                setTimeout(Login, 3000);
            } else {
                $(".cadastro .cad-error").html(result.message).fadeIn();
            }
        });
        e.preventDefault();
    });
});
