$(window).load(function () {
  $('#switch').click(function (e) {
    e.preventDefault();
    $('#inscript').trigger('click');
  });
  $('#switch2').click(function (e) {
    e.preventDefault();
    $('#connect').trigger('click');
  });
  $('#switch3').click(function (e) {
    e.preventDefault();
    $('#motdp').trigger('click');
  });
  $('#formulaireco').on('submit', function (e) {
    e.preventDefault();
    let form = $('#formulaireco')

    $.ajax({
      type: 'POST',
      url: form.attr('action'),

      data: form.serialize(),
      // dataType: 'json',
      beforeSend: function () {
        // out btn submit
        console.log('requete')
        $('#subconnect').css('display', 'none')

      },
      success: function (response) {
        console.log(response)
        console.log('reussi')
        $('#subconnect').fadeIn(1000)
        if (response.success == true) {
          // form out
          $('#myModal').modal('hide');
          location.reload();
        } else {
          if (response.errors.login != null) {
            $('#error_login').html(response.errors.login)
          }
          if (response.errors.password != null) {
            $('#error_password').html(response.errors.password)
          }
        }
      }
    });
  });
  $('#forminscription').on('submit', function (e) {
    e.preventDefault();
    let form = $('#forminscription')

    $.ajax({
      type: 'POST',
      url: form.attr('action'),

      data: form.serialize(),
      // dataType: 'json',
      beforeSend: function () {
        // out btn submit
        console.log('requete')
        $('#subinscription').css('display', 'none')

      },
      success: function (response) {
        console.log(response)
        console.log('reussi')
        $('#subinscription').fadeIn(1000)
        if (response.success == true) {
          // form out
          $('#myModal').modal('hide');
          location.reload();
        } else {
          if (response.errors.pseudo != null) {
            $('.error_pseudo').html(response.errors.pseudo)
          }
          if (response.errors.email != null) {
            $('.error_email').html(response.errors.email)
          }
          if (response.errors.password != null) {
            $('.error_password').html(response.errors.password)
          }
          if (response.errors.password2 != null) {
            $('.error_password2').html(response.errors.password2)
          }
        }
      }
    });
  });
  $('#formmdp').on('submit', function (e) {
    e.preventDefault();
    let form = $('#formmdp')

    $.ajax({
      type: 'POST',
      url: form.attr('action'),

      data: form.serialize(),
      // dataType: 'json',
      beforeSend: function () {
        // out btn submit
        console.log('requete')
        $('#submdp').css('display', 'none')

      },
      success: function (response) {
        console.log(response)
        console.log('reussi')
        $('#submdp').fadeIn(1000)
        if (response.success == true) {
          // form out
          $('#myModal').modal('hide');
          location.reload();
        } else {
          if (response.errors.email != null) {
            $('.error_emailverif').html(response.errors.email)
          }
        }
      }
    });
  });
  
})
