import './highmaps';
import './highcharts-exporting';
import './highcharts-accessibility';

const Highcharts = window.Highcharts || window._Highcharts;

window.Highcharts = Highcharts;

export default Highcharts;
