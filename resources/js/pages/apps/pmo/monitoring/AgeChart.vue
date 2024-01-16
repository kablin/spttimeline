<script setup>
import VueApexCharts from 'vue3-apexcharts'
import { useTheme } from 'vuetify'
import { hexToRgb } from '@layouts/utils'
import { watchEffect } from 'vue'

const vuetifyTheme = useTheme()


const props = defineProps({

  data: {
    type: Object
  },



})
const series = ref([])

watchEffect(() => {

  series.value = [
  {
    name: 'Пройден',
    data: [
    Object.keys(props.data).length? props.data.passed_1 : 0,
    Object.keys(props.data).length? props.data.passed_2 : 0,
    Object.keys(props.data).length?  props.data.passed_3 : 0,

    ],
  },
  {
    name: 'В плане',
    data: [
    Object.keys(props.data).length?  props.data.planned_1 : 0,
    Object.keys(props.data).length?   props.data.planned_2 : 0,
    Object.keys(props.data).length?   props.data.planned_3 : 0,

    ],
  },
    {
      name: 'Не запланированы',
      data: [
        Object.keys(props.data).length?  props.data.planned_1o : 0,
        Object.keys(props.data).length?   props.data.planned_2o : 0,
        Object.keys(props.data).length?   props.data.planned_3o : 0,

      ],
    },
  {
    name: 'Отказ',
    data: [
    Object.keys(props.data).length?  props.data.otkaz_1 : 0,
    Object.keys(props.data).length?   props.data.otkaz_2 : 0,
    Object.keys(props.data).length?   props.data.otkaz_3 : 0,


    ],

  },
]


})






const columnColors = {
  series3: '#FEB019',
  series1: '#008FFB',
  series2: '#00E396',
  series4: '#EEF510',
  bg: '#ffffff',
}


const colorVariables = themeColors => {
  const themeSecondaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['medium-emphasis-opacity']})`
  const themeDisabledTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['disabled-opacity']})`
  const themeBorderColor = `rgba(${hexToRgb(String(themeColors.variables['border-color']))},${themeColors.variables['border-opacity']})`
  const themePrimaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['high-emphasis-opacity']})`

  return { themeSecondaryTextColor, themeDisabledTextColor, themeBorderColor, themePrimaryTextColor }
}


const { themeSecondaryTextColor, themeBorderColor, themeDisabledTextColor } = colorVariables(vuetifyTheme.current.value)

const chartConfig = {
  chart: {
    stacked: true,
    stackType: "100%",
    toolbar: { show: true },
  },
  fill: { opacity: 1 },
  colors: [columnColors.series1, columnColors.series2, columnColors.series3, columnColors.series4],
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
  stroke: {
    show: true,
    colors: ['transparent'],
  },
  plotOptions: {
    bar: {
      columnWidth: '50%',
      colors: {
        backgroundBarRadius: 0,
        backgroundBarColors: [columnColors.bg, columnColors.bg, columnColors.bg],
      },
    },
  },
  grid: {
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
    categories: ['А-130', 'В-170', 'С-170'],
    crosshairs: {
      stroke: { color: themeBorderColor },
    },
    labels: {
      style: { colors: themeDisabledTextColor },
    },
  },
  responsive: [
    {
      breakpoint: 600,
      options: {
        plotOptions: {
          bar: {
            columnWidth: '35%',
          },
        },
      },
    },
  ],
}



</script>

<template>
  <VueApexCharts  v-if="props.data" type="bar" height="400" :options="chartConfig" :series="series" />
</template>


<route lang="yaml">
  meta:
    action: manage
    subject: spt
</route>
