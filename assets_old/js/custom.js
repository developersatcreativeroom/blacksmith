$(document).ready(function () {
    // INPUT PHONE VALIDATION
    $(document).on("input", "#phone", function () {
        let value = this.value.replace(/\D/g, "");
        let error = $("#phone-error");

        if (value.length > 0 && parseInt(value.charAt(0)) < 6) {
            this.value = "";
            error.removeClass("d-none");
        } else {
            this.value = value.substring(0, 10);
            error.addClass("d-none");
        }
    });

    /* =====================================================
        COMMON FIELD VALIDATION
    ===================================================== */
    function validateField(field, type = "text") {
        let value = field.val().trim();
        let errorDiv = field.siblings(".invalid-feedback");

        // Ensure error div exists
        if (!errorDiv.length) {
            field.after('<div class="invalid-feedback"></div>');
            errorDiv = field.siblings(".invalid-feedback");
        }

        // Empty check
        if (value === "") {
            field.addClass("is-invalid");
            errorDiv.text("This field is required").show();
            return false;
        }

        // Email validation
        if (type === "email" && !validateEmail(value)) {
            field.addClass("is-invalid");
            errorDiv.text("Please enter a valid email address").show();
            return false;
        }

        // Valid
        field.removeClass("is-invalid");
        errorDiv.hide();
        return true;
    }

    /* =====================================================
        SIMPLE EMAIL VALIDATION
    ===================================================== */
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    /* =====================================================
        LOGIN FORM VALIDATION
    ===================================================== */
    $("#email, #password").on("blur", function () {
        validateField($(this));
    });

    $("#formAuthentication").on("submit", function (e) {
        e.preventDefault();

        let validEmail = validateField($("#email"));
        let validPassword = validateField($("#password"));

        if (validEmail && validPassword) {
            this.submit();
        }
    });

    /* =====================================================
        FORGOT PASSWORD FORM VALIDATION
    ===================================================== */
    $("#formForgotPassword #email").on("blur", function () {
        validateField($(this), "email");
    });

    $("#formForgotPassword").on("submit", function (e) {
        e.preventDefault();

        let validEmail = validateField(
            $("#formForgotPassword #email"),
            "email"
        );

        if (validEmail) {
            this.submit();
        }
    });

    /* =====================================================
        LOGOUT CONFIRMATION
    ===================================================== */
    $(".logout-btn").on("click", function (e) {
        e.preventDefault();

        Swal.fire({
            title: "Are you sure?",
            text: "You will be logged out.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, logout",
            allowOutsideClick: false,
        }).then((result) => {
            if (result.isConfirmed) {
                $("#logout-form").submit();
            }
        });
    });


    /* =====================================================
        DELETE CONFIRMATION
    ===================================================== */
    $(document).on("submit", ".js-delete", function (e) {
        e.preventDefault();

        const $form = $(this);

        Swal.fire({
            title: "Are you sure?",
            text: "This action cannot be undone.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Delete",
        }).then((res) => {
            if (!res.isConfirmed) return;

            $.post($form.attr("action"), {
                _token: $form.find('input[name="_token"]').val(),
                _method: "DELETE",
            })
                .done(() => {
                    Swal.fire("Deleted!", "Success", "success");
                    $form.closest("tr").fadeOut(200, function () {
                        $(this).remove();
                    });
                })
                .fail(() => {
                    Swal.fire("Error", "Something went wrong", "error");
                });
        });
    });

    // TOGGLE STATUS
    $(document).on("click", ".js-status-toggle", function () {
        const $badge = $(this);
        const url = $badge.data("url");

        // Prevent double click
        if ($badge.data("loading")) return;
        $badge.data("loading", true);

        $.post(url, {
            _token: $('meta[name="csrf-token"]').attr("content"),
        })
            .done(() => {
                const isActive = $badge.hasClass("bg-label-success");

                if (isActive) {
                    $badge
                        .removeClass("bg-label-success")
                        .addClass("bg-label-danger")
                        .text("Inactive");
                } else {
                    $badge
                        .removeClass("bg-label-danger")
                        .addClass("bg-label-success")
                        .text("Active");
                }
            })
            .fail(() => {
                alert("Status update failed");
            })
            .always(() => {
                $badge.data("loading", false);
            });
    });


    $('#title').on('input', function () {
    $('input[name="slug"]').val(
        this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
    );
});
});

// PREVIEW IMAGE
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById("profilePreview").src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
