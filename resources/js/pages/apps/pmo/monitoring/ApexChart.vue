<script setup>
import VueApexCharts from 'vue3-apexcharts'
import { useTheme } from 'vuetify'
import { hexToRgb } from '@layouts/utils'

const vuetifyTheme = useTheme()



const props = defineProps({

  data: {
    type: Array
  },

  labels: {
    type: Array
  },

  itog: {
    type: Number
  },


})
const series = ref([])



/*
 series.value = [
  4,
  0,
  0,
  471,

  
]
*/


watchEffect(() => {
   series.value = props.data
 
}
) 



const colorVariables = (themeColors) => {
  const themeSecondaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['medium-emphasis-opacity']})`
  const themeDisabledTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['disabled-opacity']})`
  const themeBorderColor = `rgba(${hexToRgb(String(themeColors.variables['border-color']))},${themeColors.variables['border-opacity']})`
  const themePrimaryTextColor = `rgba(${hexToRgb(themeColors.colors['on-surface'])},${themeColors.variables['high-emphasis-opacity']})`

  return { themeSecondaryTextColor, themeDisabledTextColor, themeBorderColor, themePrimaryTextColor }
}



const donutColors = {
  series1: '#fdd835',
  series2: '#00d4bd',
  series3: '#826bf8',
  series4: '#628a0f',
  series5: '#f0a1a1',
}

const { themeSecondaryTextColor, themePrimaryTextColor } = colorVariables(vuetifyTheme.current.value)

const expenseRationChartConfig = {
  chart: {
    toolbar: { show: true },
  },
  stroke: { width: 0 },

  labels: props.labels,
  colors: [donutColors.series1, donutColors.series5, donutColors.series3, donutColors.series2,donutColors.series4],   //, donutColors.series4
  dataLabels: {
    enabled: true,
    formatter: val => `${parseInt(val, 10)}%`,
  },
  legend: {
    show: false,
    position: 'bottom',
    markers: { offsetX: -3 },
    labels: { colors: themeSecondaryTextColor },


    itemMargin: {
      vertical: 3,
      horizontal: 10,
    },
  },
  plotOptions: {
    pie: {
      donut: {
        labels: {
          show: true,
          name: {
            fontSize: '1.5rem',
          },
          value: {
            fontSize: '1.5rem',
            color: themeSecondaryTextColor,
            formatter: val => `${parseInt(val, 10)}`,
          },
          total: {
            show: true,
            fontSize: '1.5rem',
            label: 'Всего',
            formatter: () => props.itog,
            color: themePrimaryTextColor,
          },
        },
      },
    },
  },
  responsive: [
    {
      breakpoint: 992,
      options: {
        chart: {
          height: 380,
        },
        legend: {
          position: 'bottom',
        },
      },
    },
    {
      breakpoint: 576,
      options: {
        chart: {
          height: 320,
        },
        plotOptions: {
          pie: {
            donut: {
              labels: {
                show: true,
                name: {
                  fontSize: '1rem',
                },
                value: {
                  fontSize: '1rem',
                },
                total: {
                  fontSize: '1rem',
                },
              },
            },
          },
        },
      },
    },
  ],
}




</script>

<template>
  <VueApexCharts   type="donut" height="410" :options="expenseRationChartConfig" :series="series" />
</template>


<route lang="yaml">
  meta:
    action: manage
    subject: spt
</route>
