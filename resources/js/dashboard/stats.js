import Highcharts from 'highcharts';

const palette = ['#8b5cf6', '#14b8a6', '#f59e0b', '#38bdf8', '#f43f5e'];

const renderChart = (element) => {
  const raw = element.dataset.chart;

  if (!raw) {
    return;
  }

  let payload;

  try {
    payload = JSON.parse(raw);
  } catch {
    return;
  }

  const styles = window.getComputedStyle(document.body);
  const textColor = styles.getPropertyValue('--muted-foreground').trim() || '#94a3b8';
  const gridColor = styles.getPropertyValue('--border').trim() || '#334155';

  const series = (payload.series || []).map((item, index) => ({
    name: item.name,
    data: item.data || [],
    color: palette[index % palette.length],
    lineWidth: 2,
    marker: {
      enabled: true,
      radius: 3,
      lineWidth: 0,
    },
  }));

  Highcharts.chart(element, {
    chart: {
      type: 'spline',
      backgroundColor: 'transparent',
      height: element.clientHeight || 288,
      spacing: [16, 16, 8, 8],
    },
    title: {
      text: null,
    },
    credits: {
      enabled: false,
    },
    legend: {
      itemStyle: {
        color: textColor,
        fontSize: '12px',
      },
      itemHoverStyle: {
        color: palette[0],
      },
    },
    xAxis: {
      categories: payload.labels || [],
      lineColor: gridColor,
      tickColor: gridColor,
      labels: {
        style: {
          color: textColor,
          fontSize: '11px',
        },
      },
    },
    yAxis: {
      title: {
        text: null,
      },
      min: 0,
      allowDecimals: false,
      gridLineColor: gridColor,
      labels: {
        style: {
          color: textColor,
          fontSize: '11px',
        },
      },
    },
    tooltip: {
      shared: true,
    },
    plotOptions: {
      series: {
        marker: {
          enabled: true,
          radius: 3,
        },
      },
    },
    series,
  });
};

document.querySelectorAll('[data-dashboard-chart]').forEach(renderChart);
