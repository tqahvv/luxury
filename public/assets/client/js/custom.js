$(document).ready(function () {
    $("#register-form").submit(function (e) {
        let name = $('input[name="name"]').val();
        let email = $('input[name="email"]').val();
        let password = $('input[name="password"]').val();
        let confirmPassword = $('input[name="confirmPassword"]').val();

        let errorMessage = "";

        if (name.length < 3) {
            errorMessage += "Họ và tên tối thiểu lớn hơn 3 ký tự. <br>";
        }

        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errorMessage += "Email không hợp lệ. <br>";
        }

        if (password.length < 6) {
            errorMessage += "Mật khẩu phải có ít nhất 6 ký tự. <br>";
        }

        if (password != confirmPassword) {
            errorMessage += "Mật khẩu nhập lại không khớp. <br>";
        }

        if (errorMessage != "") {
            toastr.error(errorMessage, "Lỗi");

            e.preventDefault();
        }
    });

    $("#login-form").submit(function (e) {
        toastr.clear();

        let email = $('input[name="email"]').val();
        let password = $('input[name="password"]').val();

        let errorMessage = "";

        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errorMessage += "Email không hợp lệ. <br>";
        }

        if (password.length < 6) {
            errorMessage += "Mật khẩu tối thiểu 6 ký tự. <br>";
        }

        if (errorMessage != "") {
            toastr.error(errorMessage, "Lỗi");
            e.preventDefault();
        }
    });

    let currentPage = 1;
    $(document).on("click", ".pagination-link", function (e) {
        e.preventDefault();
        let pageUrl = $(this).attr("href");
        let page = pageUrl.split("page=")[1];
        currentPage = page;
        // fetchProduct();
    });

    $("#reviewer-form").submit(function (e) {
        e.preventDefault();
        let productId = $(this).data("id");
        let content = $("#reviewer-text").val();

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            url: "/review",
            type: "POST",
            data: {
                product_id: productId,
                comment: content,
            },
            success: function (response) {
                $("#reviewer-text").val("");
                toastr.success(response.message);

                loadReviews(productId);
            },
            error: function (xhr) {
                alert(xhr.responseJSON.error);
                console.log(xhr.responseJSON);
            },
        });
    });

    function loadReviews(productId) {
        $.ajax({
            url: "/review/" + productId,
            type: "GET",
            success: function (response) {
                $(".list-unstyled").html(response);
            },
        });
    }
});
