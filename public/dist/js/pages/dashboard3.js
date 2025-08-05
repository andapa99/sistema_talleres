$(function () {
  'use strict';

  const ticksStyle = {
    fontColor: '#495057',
    fontStyle: 'bold'
  };

  const mode = 'index';
  const intersect = true;

  // === GRÁFICO DE PAGOS POR MES ===
  const pagosCtx = document.getElementById('pagos-chart');
  if (pagosCtx) {
    new Chart(pagosCtx, {
      type: 'line',
      data: {
        labels: window.pagosPorMes.labels,
        datasets: [{
          label: 'Total Pagado',
          data: window.pagosPorMes.data,
          backgroundColor: 'rgba(0, 123, 255, 0.2)',
          borderColor: '#007bff',
          pointBackgroundColor: '#007bff',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          yAxes: [{
            ticks: { beginAtZero: true },
            gridLines: { color: 'rgba(0,0,0,0.1)' }
          }],
          xAxes: [{ gridLines: { display: false } }]
        },
        legend: { display: false },
        tooltips: {
          mode: 'index',
          intersect: false,
          callbacks: {
            label: function (tooltipItem) {
              return 'S/ ' + tooltipItem.yLabel.toFixed(2);
            }
          }
        }
      }
    });
  }

  // === GRÁFICO DE INSCRITOS POR TALLER DINÁMICO ===
  function cargarInscritosPorTaller(anio) {
    fetch(`../controllers/dashboard/inscritosController.php?anio=${anio}`)
      .then(response => response.json())
      .then(data => {
        if (window.salesChart) {
          window.salesChart.destroy();
        }

        const ctx = document.getElementById('sales-chart').getContext('2d');
        window.salesChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: data.labels,
            datasets: [{
              backgroundColor: '#007bff',
              borderColor: '#007bff',
              data: data.data
            }]
          },
          options: {
            maintainAspectRatio: false,
            responsive: true,
            tooltips: { mode, intersect },
            hover: { mode, intersect },
            legend: { display: false },
            scales: {
              yAxes: [{
                gridLines: {
                  display: true,
                  lineWidth: '4px',
                  color: 'rgba(0, 0, 0, .2)',
                  zeroLineColor: 'transparent'
                },
                ticks: { beginAtZero: true, stepSize: 1 }
              }],
              xAxes: [{
                gridLines: { display: false },
                ticks: ticksStyle
              }]
            }
          }
        });
      });
  }

  // === EVENTO SELECT DE AÑO ===
  const selectAnio = document.getElementById('filtroAnioInscritos');
  if (selectAnio) {
    cargarInscritosPorTaller(selectAnio.value); // Carga inicial
    selectAnio.addEventListener('change', function () {
      cargarInscritosPorTaller(this.value); // Carga dinámica al cambiar año
    });
  }
});
