import Highcharts from './highcharts';

const parseJson = (value, fallback) => {
  if (!value) {
    return fallback;
  }

  try {
    return JSON.parse(value);
  } catch {
    return fallback;
  }
};

const createColumnChart = ({ categories, values, year, name, color }) => ({
  chart: {
    type: 'column',
  },
  title: {
    text: `Number of ${name} ${year}`,
  },
  xAxis: {
    categories,
    crosshair: true,
    accessibility: {
      description: 'Months',
    },
  },
  yAxis: {
    min: 0,
    title: {
      text: name,
    },
  },
  tooltip: {
    valueSuffix: ` ${name}`,
  },
  plotOptions: {
    column: {
      pointPadding: 0,
      borderWidth: 0,
      pointWidth: 50,
    },
  },
  series: [
    {
      name,
      data: values,
      color,
    },
  ],
});

const getChartConfig = (element) => ({
  categories: parseJson(element.dataset.categories, []),
  values: parseJson(element.dataset.values, []),
  year: element.dataset.year,
});

const initStatsCharts = () => {
  const userElement = document.getElementById('container1');
  const postElement = document.getElementById('container2');

  if (!userElement && !postElement) {
    return;
  }

  Highcharts.setOptions({
    chart: {
      backgroundColor: '#ffffff',
    },
    title: {
      style: {
        color: '#111827',
      },
    },
    subtitle: {
      style: {
        color: '#6b7280',
      },
    },
    xAxis: {
      labels: {
        style: {
          color: '#374151',
        },
      },
      lineColor: '#e5e7eb',
      tickColor: '#e5e7eb',
    },
    yAxis: {
      labels: {
        style: {
          color: '#374151',
        },
      },
      gridLineColor: '#f3f4f6',
    },
    legend: {
      itemStyle: {
        color: '#111827',
      },
    },
  });

  if (userElement) {
    Highcharts.chart(
      userElement,
      createColumnChart({
        ...getChartConfig(userElement),
        name: 'Registered Users',
        color: '#9e9e9e',
      }),
    );
  }

  if (postElement) {
    Highcharts.chart(
      postElement,
      createColumnChart({
        ...getChartConfig(postElement),
        name: 'Posts',
        color: '#fcba03',
      }),
    );
  }
};

const initVisitorsMap = () => {
  const mapElement = document.getElementById('visitors-map');

  if (!mapElement) {
    return;
  }

  const rawData = parseJson(mapElement.dataset.countries, []);

  const mapData = rawData.map((item) => ({
    'hc-key': item.code,
    value: item.visitors,
    name: item.name,
  }));

  Highcharts.mapChart(mapElement, {
    chart: {
      map: 'custom/world',
      backgroundColor: 'transparent',
    },
    title: {
      text: null,
    },
    credits: {
      enabled: false,
    },
    mapNavigation: {
      enabled: true,
      buttonOptions: {
        verticalAlign: 'bottom',
      },
    },
    colorAxis: {
      min: 0,
      stops: [
        [0, '#EFF6FF'],
        [0.5, '#3B82F6'],
        [1, '#1D4ED8'],
      ],
    },
    legend: {
      layout: 'vertical',
      align: 'left',
      verticalAlign: 'middle',
    },
    tooltip: {
      useHTML: true,
      formatter() {
        if (!this.point.value) {
          return `<div style="font-size:13px;"><b>${this.point.name}</b><br><span style="color:#6b7280;">No data</span></div>`;
        }

        return `
          <div style="font-size:13px;">
            <b>${this.point.name}</b><br>
            <span style="color:#6b7280;">Visitors:</span>
            <b>${Highcharts.numberFormat(this.point.value, 0)}</b>
          </div>`;
      },
    },
    series: [
      {
        data: mapData,
        joinBy: 'hc-key',
        name: 'Visitors',
        nullColor: '#F3F4F6',
        borderColor: '#E5E7EB',
        borderWidth: 0.5,
        states: {
          hover: {
            color: '#F59E0B',
          },
        },
        dataLabels: {
          enabled: false,
        },
      },
    ],
  });
};

const initAdminStats = () => {
  initStatsCharts();
  initVisitorsMap();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initAdminStats);
} else {
  initAdminStats();
}
