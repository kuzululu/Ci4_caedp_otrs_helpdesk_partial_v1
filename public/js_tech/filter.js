$(document).on("keyup", "#filterComplete", function(e){
    e.preventDefault();
    let filter = $(this).val();

    $.ajax({
        url: BASE_URL + "technician/filterCompleteRecords",
        method: "GET",
        data: { query: filter },
        success: function(response){
            // ✅ Direct HTML na ang response — table rows lang
            $("table tbody").html(response);
            $("#pageNav").hide();
            $(".print").show();
            $(".printAll").hide();
        }
    });
});