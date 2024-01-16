<script setup>
import VueApexCharts from 'vue3-apexcharts'
import { useTheme } from 'vuetify'
import { hexToRgb } from '@layouts/utils'

const vuetifyTheme = useTheme()




const props = defineProps({

  klasscount:
  {
    type: Array
  },

  series:
  {
    type: Array
  },

  sparam:
  {
    type: String
  },

});



const earningReports = [
  {
    avatarColor: '#7367F0',
    title: '1-4 класс',
  },
  {
    avatarColor: '#28C76F',
    title: '5-9 класс',
  },
  {
    avatarColor: '#F18787',
    title: '10-11 класс',
  },
  {
    avatarColor: '#FEB019',
    title: '1-5 курс',
  },
]

/*

const series = [{
  data: [
    40,
    95,
    60,
    45,
    90,

  ],
}]*/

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
    colors: [
      earningReports[0].avatarColor,
      earningReports[1].avatarColor,
      earningReports[2].avatarColor,
      earningReports[3].avatarColor,


    ],
    fill: {
      opacity: 0.5,
    },
    
    dataLabels: { enabled: false },
    legend: { show: false },
    xaxis: {
      categories: [
        '1-4',
        '5-9',
        '10-11',
        
        '1-5 курс',
      ],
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
  <VCard class="klass-chart">
    <VCardText class="pb-0">
      <VList class="card-list mb-3">
        <VListItem v-for="(report, index) in earningReports" :key="report.title">
          <template #prepend>
            <VAvatar rounded size="34" variant="flat" style="opacity:0.5" :color="report.avatarColor">

            </VAvatar>
          </template>

          <VListItemTitle class="font-weight-medium">
            {{ report.title }}
          </VListItemTitle>
          <template #append>
            <div class="d-flex align-center text-body-2">
              <span class="me-1">{{ props.klasscount[index] }} {{ props.sparam }}</span>
            </div>
          </template>
        </VListItem>
      </VList>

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