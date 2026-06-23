<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de carpetas · ALZATE MEJÍA ANA MARCELA</title>
  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- jQuery (siempre antes de nuestros scripts) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <!-- DataTables y exportación (para PDF / Excel) -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      background: #f4f7fc;
      font-family: 'Inter', sans-serif;
      padding: 30px 20px;
      color: #1e293b;
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 28px;
      box-shadow: 0 20px 40px -12px rgba(0,0,0,0.08);
      padding: 30px 28px 40px;
      transition: all 0.2s ease;
    }
    /* encabezado */
    .header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 28px;
      border-bottom: 1px solid #e9edf4;
      padding-bottom: 20px;
    }
    .header-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .header-left i {
      font-size: 28px;
      color: #2563eb;
      background: #e6eefa;
      padding: 12px;
      border-radius: 16px;
    }
    .header-left h1 {
      font-weight: 600;
      font-size: 22px;
      letter-spacing: -0.3px;
      color: #0b1e3a;
    }
    .header-left small {
      display: block;
      font-weight: 400;
      font-size: 14px;
      color: #64748b;
      margin-top: 2px;
    }
    .badge-marcela {
      background: #eef2ff;
      border-radius: 40px;
      padding: 6px 16px;
      font-size: 14px;
      font-weight: 500;
      color: #1e4b8a;
      border: 1px solid #d0ddf5;
    }
    /* filtros rápidos */
    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px 20px;
      background: #f8fafd;
      padding: 14px 20px;
      border-radius: 60px;
      margin-bottom: 28px;
      border: 1px solid #eef2f6;
    }
    .filter-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .filter-item i {
      color: #5b6f8b;
      font-size: 14px;
      width: 18px;
    }
    .filter-item input,
    .filter-item select {
      border: 1px solid #dce2ec;
      border-radius: 40px;
      padding: 8px 18px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      background: white;
      transition: 0.2s;
      min-width: 160px;
      outline: none;
      color: #1e293b;
    }
    .filter-item input:focus,
    .filter-item select:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }
    .filter-item input::placeholder {
      color: #8b9bb5;
      font-weight: 400;
    }
    .btn-primary-soft {
      background: #2563eb;
      border: none;
      color: white;
      padding: 8px 22px;
      border-radius: 40px;
      font-weight: 500;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: 0.15s;
      border: 1px solid #2563eb;
    }
    .btn-primary-soft:hover {
      background: #1d4ed8;
      transform: scale(0.98);
    }
    .btn-outline {
      background: transparent;
      border: 1px solid #d0d9e8;
      color: #2c3e5c;
      padding: 8px 18px;
      border-radius: 40px;
      font-weight: 500;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: 0.15s;
    }
    .btn-outline:hover {
      background: #f1f5f9;
      border-color: #b2c2da;
    }
    .table-wrapper {
      overflow-x: auto;
      border-radius: 20px;
      border: 1px solid #eef2f6;
      background: white;
      padding: 2px 0 0 0;
    }
    #tablaCarpetas {
      width: 100% !important;
      border-collapse: collapse;
      font-size: 14px;
    }
    #tablaCarpetas thead th {
      background: #f9fbfe;
      color: #1d3a5c;
      font-weight: 600;
      padding: 16px 12px;
      border-bottom: 2px solid #e6ecf5;
      white-space: nowrap;
    }
    #tablaCarpetas tbody td {
      padding: 14px 12px;
      border-bottom: 1px solid #ecf0f7;
      vertical-align: middle;
      color: #1e293b;
    }
    #tablaCarpetas tbody tr:hover {
      background: #f6f9ff;
      transition: 0.1s;
    }
    .status-badge {
      display: inline-block;
      background: #dff0d8;
      color: #1d6b2d;
      padding: 3px 12px;
      border-radius: 40px;
      font-size: 12px;
      font-weight: 600;
    }
    .user-tag {
      background: #e6edf8;
      border-radius: 30px;
      padding: 3px 12px;
      font-size: 12px;
      font-weight: 500;
      color: #1e4b8a;
    }
    .empty-message {
      text-align: center;
      color: #6b7f99;
      padding: 40px 10px;
      font-style: italic;
    }
    .dt-buttons {
      margin-bottom: 12px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .dt-buttons button {
      background: #f1f4fa !important;
      border: 1px solid #d5deec !important;
      border-radius: 30px !important;
      padding: 6px 18px !important;
      font-weight: 500 !important;
      font-size: 13px !important;
      color: #1e3d64 !important;
      box-shadow: none !important;
    }
    .dt-buttons button:hover {
      background: #e2eaf5 !important;
      border-color: #b8cae0 !important;
    }
    .dataTables_filter {
      display: none; /* ocultamos el buscador nativo, usamos el nuestro */
    }
    .dataTables_info, .dataTables_paginate {
      padding: 14px 10px 8px 10px;
      font-size: 14px;
      color: #2d405b;
    }
    .paginate_button {
      border-radius: 40px !important;
      background: white !important;
      border: 1px solid #d5deec !important;
      margin: 0 3px !important;
    }
    .paginate_button.current {
      background: #2563eb !important;
      color: white !important;
      border-color: #2563eb !important;
    }
    /* responsivo */
    @media (max-width: 700px) {
      .container { padding: 18px 14px; }
      .filter-bar { flex-direction: column; align-items: stretch; border-radius: 28px; gap: 12px; }
      .filter-item { flex-wrap: wrap; }
      .filter-item input, .filter-item select { flex: 1; min-width: 120px; }
      .header { flex-direction: column; align-items: start; gap: 12px; }
    }
  </style>
</head>
<body>
<div class="container">
  <!-- encabezado -->
  <div class="header">
    <div class="header-left">
      <i class="fas fa-folder-tree"></i>
      <div>
        <h1>ALZATE MEJÍA ANA MARCELA <span style="font-weight: 400; font-size: 16px; color: #3d5f8a;">· Gestión de carpetas</span></h1>
        <small><i class="fas fa-database" style="margin-right: 6px;"></i> m64t · empleados, carpetas y archivos</small>
      </div>
    </div>
    <div class="badge-marcela">
      <i class="fas fa-user-graduate"></i> E · M · P
    </div>
  </div>

  <!-- barra de filtros AJAX + botones -->
  <div class="filter-bar">
    <div class="filter-item">
      <i class="fas fa-id-card"></i>
      <input type="text" id="filtroDocumento" placeholder="Documento (ej: 12345)" />
    </div>
    <div class="filter-item">
      <i class="fas fa-user-tag"></i>
      <select id="filtroTipo">
        <option value="">Todos los tipos</option>
        <option value="E">Estudiante (E)</option>
        <option value="M">Maestro (M)</option>
        <option value="P">Personal (P)</option>
      </select>
    </div>
    <div class="filter-item">
      <i class="fas fa-folder"></i>
      <input type="text" id="filtroCarpeta" placeholder="Carpeta exacta" />
    </div>
    <div class="filter-item">
      <i class="fas fa-file"></i>
      <input type="text" id="filtroArchivo" placeholder="Archivo (ej: contrato)" />
    </div>
    <button class="btn-primary-soft" id="btnAplicarFiltros"><i class="fas fa-sliders-h"></i> Filtrar</button>
    <button class="btn-outline" id="btnLimpiar"><i class="fas fa-undo-alt"></i> Limpiar</button>
  </div>

  <!-- tabla -->
  <div class="table-wrapper">
    <table id="tablaCarpetas" class="display" style="width:100%">
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Documento</th>
          <th>Carpeta</th>
          <th>Archivo</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <!-- los datos se cargan vía AJAX y DataTables -->
      </tbody>
    </table>
  </div>
  <div style="margin-top: 18px; font-size: 13px; color: #566b8a; display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
    <span><i class="fas fa-circle" style="color: #2563eb; font-size: 8px;"></i> Los filtros se aplican en tiempo real con AJAX</span>
    <span><i class="fas fa-file-excel"></i> Exportar a Excel / PDF desde los botones de la tabla</span>
  </div>
</div>

<script>
  (function($) {
    "use strict";

    // ---------- DATOS DE EJEMPLO (simulamos m64t) ----------
    // En producción estos datos vendrían de un endpoint PHP vía AJAX.
    // Pero para demostración usamos dataset local.
    const dataSet = [
      { tip: 'E', num_doc: '1001', nom_car: 'Contratos', nom_arc: 'Contrato_2026.pdf', est: 1 },
      { tip: 'E', num_doc: '1001', nom_car: 'Contratos', nom_arc: 'Anexo_2026.pdf', est: 1 },
      { tip: 'M', num_doc: '2045', nom_car: 'Proyectos', nom_arc: 'Plan_estudio.pdf', est: 1 },
      { tip: 'M', num_doc: '2045', nom_car: 'Certificados', nom_arc: 'EJEMPLO_CERTIFICACIONES.pdf', est: 1 },
      { tip: 'P', num_doc: '3892', nom_car: 'Administrativo', nom_arc: 'contrato.jpg', est: 1 },
      { tip: 'P', num_doc: '3892', nom_car: 'Administrativo', nom_arc: 'nomina_2026.xlsx', est: 1 },
      { tip: 'E', num_doc: '4512', nom_car: 'Tesis', nom_arc: 'borrador_tesis.docx', est: 1 },
      { tip: 'E', num_doc: '4512', nom_car: 'Tesis', nom_arc: 'anexos.pdf', est: 1 },
      { tip: 'M', num_doc: '6701', nom_car: 'Contratos', nom_arc: 'Contrato_2025.pdf', est: 1 },
      { tip: 'M', num_doc: '6701', nom_car: 'Contratos', nom_arc: 'Renovacion.pdf', est: 1 },
      { tip: 'P', num_doc: '5510', nom_car: 'Recursos', nom_arc: 'inventario.xls', est: 1 },
      { tip: 'E', num_doc: '3320', nom_car: 'Portafolio', nom_arc: 'proyecto_final.pdf', est: 1 },
      { tip: 'E', num_doc: '3320', nom_car: 'Portafolio', nom_arc: 'contrato_servicios.pdf', est: 1 },
      { tip: 'M', num_doc: '8823', nom_car: 'Evaluaciones', nom_arc: 'rubrica_eval.pdf', est: 1 },
    ];

    // ---------- FUNCIÓN QUE SIMULA CONSULTA AJAX (con filtros) ----------
    function obtenerDatosFiltrados(filtros) {
      // filtros: { documento, tipo, carpeta, archivo }
      const doc = filtros.documento ? filtros.documento.trim().toLowerCase() : '';
      const tipo = filtros.tipo || '';
      const carp = filtros.carpeta ? filtros.carpeta.trim().toLowerCase() : '';
      const arch = filtros.archivo ? filtros.archivo.trim().toLowerCase() : '';

      let resultado = dataSet.filter(item => {
        // estado activo siempre (est=1)
        if (item.est !== 1) return false;

        // filtro documento
        if (doc && !item.num_doc.toLowerCase().includes(doc)) return false;
        // filtro tipo
        if (tipo && item.tip !== tipo) return false;
        // filtro carpeta (nombre exacto o parcial? usamos includes por flexibilidad)
        if (carp && !item.nom_car.toLowerCase().includes(carp)) return false;
        // filtro archivo: sin importar extensión (buscamos en el nombre base)
        if (arch) {
          const nombreBase = item.nom_arc.toLowerCase();
          if (!nombreBase.includes(arch)) return false;
        }
        return true;
      });
      return resultado;
    }

    // ---------- INICIALIZAR DATATABLES ----------
    let table = null;

    function initDataTable(data) {
      if (table) {
        table.clear().rows.add(data).draw();
        return;
      }
      table = $('#tablaCarpetas').DataTable({
        data: data,
        columns: [
          { 
            data: 'tip',
            render: function(data) {
              let label = '';
              if (data === 'E') label = 'Estudiante';
              else if (data === 'M') label = 'Maestro';
              else if (data === 'P') label = 'Personal';
              return `<span class="user-tag">${data} · ${label}</span>`;
            }
          },
          { data: 'num_doc' },
          { data: 'nom_car' },
          { 
            data: 'nom_arc',
            render: function(data) {
              return `<i class="far fa-file" style="margin-right:6px;color:#3b6eb0;"></i> ${data}`;
            }
          },
          { 
            data: 'est',
            render: function(data) {
              return data === 1 ? '<span class="status-badge"><i class="fas fa-check-circle" style="margin-right:4px;"></i> Activo</span>' : 'Inactivo';
            }
          }
        ],
        dom: '<"dt-buttons"B>frtip',
        buttons: [
          { extend: 'excelHtml5', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn-outline' },
          { extend: 'pdfHtml5', text: '<i class="fas fa-file-pdf"></i> PDF', className: 'btn-outline' },
          { extend: 'print', text: '<i class="fas fa-print"></i> Imprimir', className: 'btn-outline' }
        ],
        language: {
          emptyTable: "No se encontraron registros con los filtros aplicados",
          info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
          infoEmpty: "Mostrando 0 a 0 de 0 registros",
          paginate: { previous: "<", next: ">" }
        },
        pageLength: 15,
        responsive: true,
        order: [[1, 'asc']]
      });
    }

    // ---------- CARGA INICIAL ----------
    function cargarTablaConFiltros() {
      const documento = $('#filtroDocumento').val();
      const tipo = $('#filtroTipo').val();
      const carpeta = $('#filtroCarpeta').val();
      const archivo = $('#filtroArchivo').val();

      const filtros = {
        documento: documento,
        tipo: tipo,
        carpeta: carpeta,
        archivo: archivo
      };

      // Simulamos llamada AJAX con setTimeout (en producción sería $.ajax)
      const datosFiltrados = obtenerDatosFiltrados(filtros);
      
      if (!table) {
        initDataTable(datosFiltrados);
      } else {
        table.clear().rows.add(datosFiltrados).draw();
      }
    }

    // ---------- EVENTOS ----------
    $(document).ready(function() {
      // Carga inicial
      cargarTablaConFiltros();

      // Botón aplicar filtros
      $('#btnAplicarFiltros').on('click', function(e) {
        e.preventDefault();
        cargarTablaConFiltros();
      });

      // Limpiar filtros
      $('#btnLimpiar').on('click', function(e) {
        e.preventDefault();
        $('#filtroDocumento').val('');
        $('#filtroTipo').val('');
        $('#filtroCarpeta').val('');
        $('#filtroArchivo').val('');
        cargarTablaConFiltros();
      });

      // Enter en campos de filtro
      $('.filter-item input, .filter-item select').on('keyup change', function(e) {
        if (e.type === 'keyup' && e.key !== 'Enter') return;
        cargarTablaConFiltros();
      });
      // para select también se dispara con change
      $('#filtroTipo').on('change', function() {
        cargarTablaConFiltros();
      });
    });

  })(jQuery);
</script>
<!-- Nota: para entornos reales, reemplazar dataSet por llamada AJAX a PHP 
     que consulte la tabla m64t, con filtros aplicados desde el backend.
     El código está preparado para ser fácilmente adaptado.
-->
</body>
</html>