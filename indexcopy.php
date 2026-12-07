<script>
    function submit(){
      
      window.location="adminlogin.php";
  }
$(document).ready(function(){
    $(".cancel-btn").click(function(){
        var patientId = $(this).data("id");
        var row = $(this).closest("tr");

        if(confirm("Are you sure you want to delete this appointment?")) {
            $.ajax({
                url: "",
                type: "POST",
                data: { delete_id: patientId },
                success: function(response) {
                    var data = JSON.parse(response);
                    if(data.status === "success") {
                        row.remove();
                    } else {
                        alert("Failed to delete appointment.");
                    }
                }
            });
        }
    });
});
</script>