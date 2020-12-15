$(window).load(function () {
  $('#formulaireco').on('submit', function(e) {
    e.preventDefault();
    let form = $('#formulaireco')

    $.ajax({
      type: 'POST',
      url: form.attr('action'),

      data: form.serialize(),
      // dataType: 'json',
      beforeSend: function() {
        // out btn submit
        console.log('requete')
        $('#subsonnect').css('display','none')

      },
      success: function(response) {
        console.log(response)
        console.log('reussi')
        $('#subconnect').fadeIn(1000)
        if(response.success == true) {
          // form out
          $('#myModal').modal('hide');
          location.reload();
        } else {
          if(response.errors.login != null) {
            $('#error_login').html(response.errors.login)
          }
          if(response.errors.password != null) {
            $('#error_password').html(response.errors.password)
          }
        }
      }
    });
  });
  })
