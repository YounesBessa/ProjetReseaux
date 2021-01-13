$(document).ready(function () {
  $('#logs').click(function (e) {
    e.preventDefault()
    $.ajax({
      type: 'GET',
      url: 'https://floriandoyen.fr/resources/frames.php',
      data: {
      },
      // dataType: 'json',
      beforeSend: function () {
        // out btn submit
        console.log('requete')
        $('#logs').css('display', 'none')

      },
      success: function (response) {
        console.log(response)
        console.log('ok')
        $.ajax({
          type: 'POST',
          url: 'ajax/logs.php',
          data: { 'trames': response },
          beforeSend: function () {
            // out btn submit
            console.log('requete2')
          },
          success: function (response) {
            console.log(response)
            console.log(response.trame)

           
          
            
            // pour les charts
            var nomprotocol = 20;

            var ctx = document.getElementById('myChart1').getContext('2d');
            var myDoughnutChart = new Chart(ctx, {
              type: 'doughnut',

              // The data for our dataset
              data: {
                labels: ['ICMP', 'UDP', 'TLSv1.2', 'TCP'],
                datasets: [{
                  label: 'Nombre de trames par type de requête',
                  backgroundColor: [
                    'rgb(255,99,71)',
                    'rgb(0,128,0)',
                    'rgb(255,140,0)',
                    'rgb(0,0,255)',
                  ],
                  borderColor: 'rgb(255, 99, 132)',
                  
                  data: [nomprotocol, 15, 25, 35]
                }]
              },

              // Configuration options go here
              options: {}
            });

            var ctx = document.getElementById('myChart2').getContext('2d');
            var myDoughnutChart = new Chart(ctx, {
              type: 'bar',

              // The data for our dataset
              data: {
                labels: ['Requête 1', 'Requête 2', 'Requête 3', 'Requête 4', 'Requête 5', 'Requête 6', 'Requête 7', 'Requête 8', 'Requête 9', 'Requête 10', 'Requête 11', 'Requête 12', 'Requête 13', 'Requête 14', 'Requête 15', 'Requête 16'],
                datasets: [{
                  label: 'Nombre de TTL perdu total',
                  backgroundColor: 'rgb(254, 99, 132)',
                  borderColor: 'rgb(255, 99, 132)',
                  data: [127, 127, 127, 127, 127, 127, 127, 156, 127, 134, 138, 127, 127, 127, 127, 138]
                }]
              },

              // Configuration options go here
              options: {}
            });


            var ctx = document.getElementById('myChart3').getContext('2d');
            var myPieChart = new Chart(ctx, {
              // The type of chart we want to create
              type: 'pie',

              // The data for our dataset
              data: {
                labels: ['Disabled', 'Timeout', 'Good'],
                datasets: [{
                  label: 'Nombre de requêtes par status',
                  backgroundColor: [
                    'rgb(128,128,128)',
                    'rgb(255,0,0)',
                    'rgb(0,128,0)',
                  ],
                  borderColor: 'rgb(255, 99, 132)',
                  data: [8, 2, 6]
                }]
              },

              // Configuration options go here
              options: {}
            });
            // unix timestamp

            const hexToIpv4 = (ip) => {
              ip.replace(/\r\n/g, '\n');
              var lines = ip.split('\n');

              var output = '';
              for (var i = 0; i < lines.length; i++) {
                var line = lines[i];
                var line = line.replace(/0x/gi, '');

                var match = /([0-f]+)/i.exec(line);
                if (match) {
                  var matchText = parseInt(match[1], 16);
                  var converted = ((matchText >> 24) & 0xff) + '.' +
                    ((matchText >> 16) & 0xff) + '.' +
                    ((matchText >> 8) & 0xff) + '.' +
                    (matchText & 0xff);
                  output += converted;
                }
                else {
                  output += line;
                }
                output += '\n';
              }
              return output;
            }


            // console.log(total)

            for (let index = 0; index < response.trame.length; index++) {
              var ts = response.trame[index].date;

              // convert unix timestamp to milliseconds
              var ts_ms = ts * 1000;

              // initialize new Date object
              var date_ob = new Date(ts_ms);

              // year as 4 digits (YYYY)
              var year = date_ob.getFullYear();

              // month as 2 digits (MM)
              var month = ("0" + (date_ob.getMonth() + 1)).slice(-2);

              // date as 2 digits (DD)
              var date = ("0" + date_ob.getDate()).slice(-2);

              // hours as 2 digits (hh)
              var hours = ("0" + date_ob.getHours()).slice(-2);

              // minutes as 2 digits (mm)
              var minutes = ("0" + date_ob.getMinutes()).slice(-2);

              // seconds as 2 digits (ss)
              var seconds = ("0" + date_ob.getSeconds()).slice(-2);
              var ip_from = hexToIpv4(response.trame[index].ip_from)
              var ip_dest = hexToIpv4(response.trame[index].ip_dest)
              var date = year + "-" + month + "-" + date + " " + hours + ":" + minutes + ":" + seconds;

              let log = '<tr><td>' + date + '</td><td>' + response.trame[index].protocol_name + '</td><td>' + response.trame[index].protocol_checksum_status + '</td><td>' + ip_from + '</td><td>' + ip_dest + '</td></tr>';
              $('#log').append(log + '<br>');

            }
          },
        })
      },
      error: function (response) {
        console.log(response)
        console.log('ko')
      },
    })
  })
})

var myCarousel = document.querySelector('#myCarousel')
var carousel = new bootstrap.Carousel(myCarousel, {
  interval: 4000,
  wrap: true
})

$(document).ready(function () {
  $('#switch').click(function (e) {
    e.preventDefault();
    $('#inscript').trigger('click');
  });
  $('#switch2').click(function (e) {
    e.preventDefault();
    $('#connect').trigger('click');
  });
  $('#btnconnect').click(function (e) {
    e.preventDefault();
    $('#btnNav').trigger('click');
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


