$(function() {
  /* variables */
  var status = $('.status');
  var percent = $('.percent');
  var bar = $('.bar');
  
  /* submit form with ajax request using jQuery.form plugin */
  $('form').ajaxForm({
    /* set data type json */
    dataType:'json',

    /* reset before submitting */
    beforeSend: function() {
      $('#contenedor_progreso').show();
  		status.fadeOut();
  		bar.width('0%');
  		percent.html('0%');
      $('#loader-icon').show();
    },

    /* progress bar call back*/
    uploadProgress: function(event, position, total, percentComplete) {
  		var pVel = percentComplete + '%';
  		bar.width(pVel);
  		percent.html(pVel);
      if(percentComplete==100){
        percent.html("Un momento por favor ...");
      }
    },

    /* complete call back */
    complete: function(data) {
      data = $.parseJSON(data.responseText);
      if(data.estado==""){
        if(data.count==1){
          status.html(data.count + ' Archivo Subido!').fadeIn();
        }else{
          status.html(data.count + ' Archivos Subidos!').fadeIn();
        }
      }else{
        status.html(data.estado).fadeIn();
      }
      $('#loader-icon').hide();
      $('#contenedor_progreso').hide();
    }

  });
});