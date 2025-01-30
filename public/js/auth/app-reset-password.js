
$(document).on('click','.close',function(e){
  $(".alert-danger").addClass('hidden');
});
$(document).on('submit','#form',function(e){
   e.preventDefault();
   let password = $("#password").val();
   let error = '';
   var rule1 =  new RegExp(rules.rule1, "g");
   var rule2 =  new RegExp(rules.rule2, "g");
   var rule3 =  new RegExp(rules.rule3, "g");
   var rule4 =  new RegExp(rules.rule4, "g");

   if (password.length < 8 || password.length > 64) {
    error= "Password should contain between 8 and 64 characters";
   }
   if (!rule1.test(password) && !error) {
      error = "Password should contain special characters"; 
   }
   if (!rule2.test(password) && !error) {
      error = "Password should contain an upper case character"; 
    }
   if (!rule3.test(password)  && !error) {
      error = "Password should contain a lower case character"; 
   }
   if (rule4.test(password)  && !error) {
      error = "Password should be more complex"; 
   }
   if (password != $("#cpassword").val() && !error) {
      error = "Password and Confirm password mismatch"; 
   }
   if (error) {
      $(".flash-msg").html(error);
      $(".alert-danger").removeClass('hidden');
   }else{
    $(".flash-msg").html('');
      $(".alert-danger").addClass('hidden');
      var _this = $(this);
      var formData = new FormData($(this)[0]);
      $.ajax({
        type: "POST",
        url: "/app/store-password",
        data: formData,
        processData: false,
        contentType: false,
        success: function(result){
          if (result.message) {
            $(".flash-msg").html(result.message);
            $(".alert-danger").removeClass('hidden');  
          }else{
            $("#form").addClass('hidden');
            $(".alert-success").removeClass('hidden');  

          }          
        }
      });
   }
});