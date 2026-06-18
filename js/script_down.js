function descargar(pagina, carpeta, variables, nombre_campos) {
    var percent = $('.percent');
    var bar = $('.bar');
    var cp = "";

    if(variables!=""){
      mat_var=variables.split(";");
      mat_nom=nombre_campos.split(";");
      
      cp = "";
      for(i=0;i<mat_var.length;i++){
        var nom_cam = '#' + mat_var[i];
        if($(nom_cam).length>0){
          var per=document.getElementById(mat_var[i]).value;
          if((per=="0")||(per=="")){
            alert('Seleccione un elemento de la lista : ' + mat_nom[i]);
            document.getElementById(mat_var[i]).focus();
            return;
          }else{
            cp = cp + per + ";";
          }
        }
      }
    }
    $.ajax({
      type:"POST",
      url:carpeta + pagina,
      data:"cp=" + cp,
      dataType:"json",
      beforeSend: function() {
          $('#contenedor_progreso').css('display', 'flex');
          bar.width('0%');
          percent.html('0%');
          $('#loader-icon').show();
        },
      xhr: function() {
            var xhr = $.ajaxSettings.xhr();
            xhr.upload.onprogress = function(e) {
                var percentComplete = e.loaded / e.total * 100;
                var pVel = percentComplete + '%';
                //Do something with download progress
                bar.width(pVel);
                percent.html(pVel);
                if(percentComplete==100){
                  percent.html("Un momento por favor ...");
                }
            };
            return xhr;
        },
      success: function(response) {
        $('#loader-icon').hide();
        $('#contenedor_progreso').hide();
        var dato = response.file;
        window.location.href = dato;
        //alert(dato);
      },
      error: function(xhr, status, error) {
        $('#contenedor_progreso').hide();
        alert(error);
      }
    });
}


