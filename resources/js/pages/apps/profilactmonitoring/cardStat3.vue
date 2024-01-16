<script setup>
import VueApexCharts from 'vue3-apexcharts'
import { useTheme } from 'vuetify'
import { hexToRgb } from '@layouts/utils'

const vuetifyTheme = useTheme()


function getRandomColors() {
  var colors = []
  var letters = '0123456789ABCDEF';
  
  props.eventTypes.forEach(element => {
    let color = '#';
    for (var i = 0; i < 6; i++) {
      color += letters[Math.floor(Math.random() * 16)];
    }
    colors.push(color)
  });
  return colors;
}




const props = defineProps({

  series:
  {
    type: Array
  },
  eventTypes:
  {
    type: Array
  },

});


const chartOptions = computed(() => {
  const currentTheme = vuetifyTheme.current.value.colors
  const variableTheme = vuetifyTheme.current.value.variables
  const labelColor = `rgba(${hexToRgb(currentTheme['on-background'])},${variableTheme['disabled-opacity']})`
  const labelPrimaryColor = `rgba(${hexToRgb(currentTheme.primary)},0.1)`

  return {
    chart: {
      type: 'bar',
      toolbar: { show: true },
    },
 
    plotOptions: {
      bar: {
        barHeight: '60%',
        columnWidth: '60%',
        startingShape: 'rounded',
        endingShape: 'rounded',
        borderRadius: 4,
        distributed: true,
      },
    },
    grid: {
      show: false,
      padding: {
        top: -20,
        bottom: 0,
        left: -10,
        right: -10,
      },
    },
    colors: getRandomColors(),
    fill: {
      opacity: 0.5,
    },

    dataLabels: { enabled: false },
    legend: { show: false },
    xaxis: {
      categories: props.eventTypes,
      axisBorder: { show: false },
      axisTicks: { show: false },
      labels: {
        style: {
          colors: labelColor,
          fontSize: '14px',
        },
      },
    },
    yaxis: { labels: { show: false } },
  }
})


</script>

<template>
  <VCard class="klass-chart" title="Типы мероприятий" subtitle="Количество мероприятий распределенных по типам">
    <VCardText class="pb-0">
      <VueApexCharts :options="chartOptions" :series="props.series" :height="245" />
    </VCardText>
  </VCard>
</template>


<style lang="scss">
.klass-chart {

  .v-card-subtitle {
    white-space: inherit;

  }


}
</style>