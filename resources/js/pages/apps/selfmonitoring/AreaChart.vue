<script setup>
import VueApexCharts from 'vue3-apexcharts'
import { useTheme } from 'vuetify'
import { hexToRgb } from '@layouts/utils'


const vuetifyTheme = useTheme()


const colorVariables = (themeColors) => {
  const themeSecondaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['medium-emphasis-opacity']})`
  const themeDisabledTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['disabled-opacity']})`
  const themeBorderColor = `rgba(${hexToRgb(String(themeColors.variables['border-color']))},${themeColors.variables['border-opacity']})`
  const themePrimaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['high-emphasis-opacity']})`

  return { themeSecondaryTextColor, themeDisabledTextColor, themeBorderColor, themePrimaryTextColor }
}



const areaColors = {
  series3: '#A4F8CD',
  series2: '#2BDAC7',

}

const { themeSecondaryTextColor, themeBorderColor, themeDisabledTextColor } = colorVariables(vuetifyTheme.current.value)



const chartConfig = {
  chart: {
    parentHeightOffset: 0,
    toolbar: { show: false },
  },
  tooltip: { shared: false },
  dataLabels: { enabled: false },
  stroke: {
    show: false,
    curve: 'straight',
  },
  legend: {
    position: 'top',
    horizontalAlign: 'left',
    labels: { colors: themeSecondaryTextColor },
    markers: {
      offsetY: 1,
      offsetX: -3,
    },
    itemMargin: {
      vertical: 3,
      horizontal: 10,
    },
  },
  colors: [areaColors.series3, areaColors.series2, areaColors.series1],
  fill: {
    opacity: 1,
    type: 'solid',
  },
  grid: {
    show: true,
    borderColor: themeBorderColor,
    xaxis: {
      lines: { show: true },
    },
  },
  yaxis: {
    labels: {
      style: { colors: themeDisabledTextColor },
    },
  },
  xaxis: {
    axisBorder: { show: false },
    axisTicks: { color: themeBorderColor },
    crosshairs: {
      stroke: { color: themeBorderColor },
    },

    labels: {
      rotate: 0
    },

    categories: [
      ['Локальные акты', 'функциональные' ,'обязанности'],
      ['Рабочая документация', '(программы, планы)'],
      ['Организация', 'социально-профилактической', 'работы'],
      ['Организация индивидуальной', 'профилактической работы'],
      ['Эффективность', 'управленческой деятельности'],
    ],
  },
}







const series = [
  {
    name: 'Набранное количество баллов',
    data: [
      100,
      120,
      90,
      170,
      130,
    ],
  },
  {
    name: 'Максимальное возможное количество баллов',
    data: [
      60,
      80,
      70,
      110,
      80,
    ],
  },

]
</script>

<template>
  <VueApexCharts type="area" height="400" :options="chartConfig" :series="series" />
</template>
