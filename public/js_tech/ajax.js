$(document).on("click", ".uploadFile", function(e){
    e.preventDefault();

    let id = $(this).attr("id");
    
    $.ajax({
        // Gagamitin natin ang relative path mula sa kasalukuyang technician folder structure
        url: "technician/retrieveUploadData", //format sytax(technician/retrieveUploadData) routes only
        method: "POST",
        data: {
            uploadFileData: id
        },
        dataType: "json",
        success: function(data){
            if (data && data.id) {
                $("#fileUploadId").val(data.id);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + error);
        }
    });
});

$(document).on("click", ".btn-editName", function(e){
 e.preventDefault();

 let id = $(this).attr("id");
 $.ajax({
  url: "retrieve.php",
  method: "POST",
  data:{
  	editNameId: id
  },
  dataType: "json",
  success: function(data){
  	$("#updateName_id").val(data.name_id);
  	$("#update_name").val(data.names);
  }
 });
});

$(document).on("click", ".btn-delName", function(e){
 e.preventDefault();

 let id = $(this).attr("id");
 $.ajax({
  url: "retrieve.php",
  method: "POST",
  data:{
  	delNameId: id
  },
  dataType: "json",
  success: function(data){
  	$("#deleteName_id").val(data.name_id);
  	$("#name").html(data.names);
  }
 });	
});