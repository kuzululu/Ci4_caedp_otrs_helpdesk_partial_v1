setInterval(function () {
    $.ajax({
        // Tinuro sa relative path ng technician section kung nasaan ang complete_records mo ngayon
        url: BASE_URL + "caedp_otrs_helpdesk/checkSession", 
        method: "GET",
        dataType: "json",
        success: function(data) {
            // Dito titingnan kung expired na ang session status mula sa controller response
            if (data && data.status === "expired") {
                Swal.fire({
                    title: "Session Expired",
                    text: "Please login again.",
                    position: "top-end",
                    icon: "warning",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                });

                // Maghihintay ng 2 segundo bago i-redirect sa logout URL ng CI4
                setTimeout(() => {
                    window.location.href = BASE_URL + "caedp_otrs_helpdesk/logout";
                }, 2000);
            }
        },
        error: function(xhr, status, error) {
            console.error("Session Check Error: " + error);
        }
    });
}, 5000); // Tatakbo tuwing 5 segundo