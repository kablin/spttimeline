<script setup>

import { useMonitoringStore } from '@/views/apps/monitoring/monitoringStore'
import ApexChartExpenseRatio from '@/pages/apps/monitoring/ApexChart.vue'
import tabArea from '@/pages/apps/monitoring/tabArea.vue'
import AgeChart from '@/pages/apps/monitoring/AgeChart.vue'


const monitoringStore = useMonitoringStore()
const searchQuery = ref('')
const router = useRouter()
const guidesList = ref({})
const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)

const paginationData = ref([])
const tab = ref()

const data = ref({})
const tableData = ref({})
const downData = ref({})



const cols1 = ref(['№ П/П', 'ОКРУГ', 'МСРД', 'ОО', 'КОНТИНГЕНТ', 'ЗАПЛАНИРОВАНО', '%', 'OO_ID', 'OO_EKIS_ID'])
const cols2 = ref(['№ П/П', 'ОКРУГ', 'МСРД', 'ОО', 'ПОДЛЕЖИТ', 'ПРИНЯЛИ УЧАСТИЕ', '%', 'OO_ID', 'OO_EKIS_ID'])
const cols3 = ref(['№ П/П', 'ОКРУГ', 'МСРД', 'ОО', 'ПОДЛЕЖИТ', 'ОТКАЗ', '%', 'OO_ID', 'OO_EKIS_ID'])
const cols4 = ref(['№ П/П', 'ОКРУГ', 'МСРД', 'ОО', 'ПОДЛЕЖИТ', 'РНДО', '%', 'OO_ID', 'OO_EKIS_ID'])

const okrugFilter = ref()
const msrdFilter = ref()
const ooFilter = ref()
const adrFilter = ref()
const OO_ = ref([])
const loadingOO = ref(false)
const search = ref()

const messageShow = ref(false)
const infoMessage = ref('')


const pers1 = ref(0)
const pers2 = ref(0)
const pers3 = ref(0)
const pers4 = ref(0)
const pers5 = ref(0)

const donutColors = {
  series1: '#fdd835',
  series2: '#00d4bd',
  series3: '#826bf8',
  series4: '#628a0f',
  series5: '#f0a1a1',
}

const filterOO = () => {
  if (search.value) {
    loadingOO.value = true
    setTimeout(() => {
      if (search.value.length > 2) {
        OO_.value = []
        var sub = guidesList.value['oo'].filter(
          (v) => v.name.toLowerCase().indexOf(search.value.toLowerCase()) >= 0
        )

        if (sub.length < 30) OO_.value = sub
      } else OO_.value = []
      if (ooFilter.value)
        ooFilter.value.forEach(element => {
          OO_.value.push(guidesList.value['oo'].find(e => e.id === element))
        });

      loadingOO.value = false
    }, 500)
  }
}



const report3_4 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ3_1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}



const report2_4 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ2_1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report1_4 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ1_1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}


const report1_1 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ1_red1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report1_2 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ1_red2xlsx?' + new URLSearchParams({
    n_min_pl: downData.value['n_min_pl'],

  })
    , options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report1_3 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ1_green1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a');
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}
//---------------------------

const report2_1 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ2_red1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report2_2 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ2_red2xlsx?' + new URLSearchParams({
    n_min_p: downData.value['n_min_p'],

  }), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report2_3 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ2_green1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}
//------------------------------

const report3_1 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ3_red1xlsx', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report3_2 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ3_red2xlsx?' + new URLSearchParams({
    n_max_o: downData.value['n_max_o'],

  }), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}

const report3_3 = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getJ3_green1xlsx?' + new URLSearchParams({
    n_min_o: downData.value['n_min_o'],

  }), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}


const initPagination = () => {

  paginationData.value['tab1'] = []
  paginationData.value['tab1']['rowPerPage'] = 10
  paginationData.value['tab1']['currentPage'] = 1
  paginationData.value['tab1']['totalPage'] = 1
  paginationData.value['tab1']['total'] = 0

  paginationData.value['tab2'] = []
  paginationData.value['tab2']['rowPerPage'] = 10
  paginationData.value['tab2']['currentPage'] = 1
  paginationData.value['tab2']['totalPage'] = 1
  paginationData.value['tab2']['total'] = 0

  paginationData.value['tab3'] = []
  paginationData.value['tab3']['rowPerPage'] = 10
  paginationData.value['tab3']['currentPage'] = 1
  paginationData.value['tab3']['totalPage'] = 1
  paginationData.value['tab3']['total'] = 0

  paginationData.value['tab4'] = []
  paginationData.value['tab4']['rowPerPage'] = 10
  paginationData.value['tab4']['currentPage'] = 1
  paginationData.value['tab4']['totalPage'] = 1
  paginationData.value['tab4']['total'] = 0

}
initPagination()

const fetchData = () => {
  monitoringStore.fetchData({
    ooFilter: ooFilter.value,
    okrugFilter: okrugFilter.value,
    msrdFilter: msrdFilter.value,
    adressFilter: adrFilter.value,

  }).then(response => {
    data.value = response.data
  }).catch(error => {
    console.error(error)
  })



  monitoringStore.getDownTable({
    ooFilter: ooFilter.value,
    okrugFilter: okrugFilter.value,
    msrdFilter: msrdFilter.value,
    adressFilter: adrFilter.value,

  }).then(response => {
    downData.value = response.data
  }).catch(error => {
    console.error(error)
  })


}







watchEffect(fetchData)
watch(ooFilter, fetchData)
watch(okrugFilter, fetchData)
watch(msrdFilter, fetchData)
watch(adrFilter, fetchData)



watchEffect(() => {

  pers1.value = Math.round(data.value.passed * 100 / data.value.itog)
  pers2.value = Math.round(data.value.otkaz * 100 / data.value.itog)
  pers3.value = Math.round((data.value.no13 + data.value.nopos) * 100 / data.value.itog)
  pers4.value = Math.round(data.value.planned_all * 100 / data.value.itog)
  //pers5.value = Math.round(data.value.*100/data.value.itog)


}
)


const fetchGuides = () => {
  monitoringStore.fetchMsrd({

  }).then(response => {
    guidesList.value['msrd'] = response.data


  }).catch(error => {
    console.error(error)
  })


  monitoringStore.fetchOkrug({

  }).then(response => {
    guidesList.value['okrug'] = response.data



  }).catch(error => {
    console.error(error)
  })

  monitoringStore.fetchOO({

  }).then(response => {
    guidesList.value['oo'] = response.data

  }).catch(error => {
    console.error(error)
  })


  monitoringStore.fetchAdr({

  }).then(response => {
    guidesList.value['adr'] = response.data
  }).catch(error => {
    console.error(error)
  })

}


fetchGuides()


const loadAttestat = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getSptReportAttXls?' + new URLSearchParams({
    x1: ooFilter.value ? ooFilter.value : '',
    x2: okrugFilter.value ? okrugFilter.value : '',
    x3: msrdFilter.value ? msrdFilter.value : '',
    x4: adrFilter.value ? adrFilter.value : ''

  }), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })

}


</script>

<template v-if="data">
  <section>
    <v-dialog v-model="messageShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title></v-card-title>
        <v-card-text>
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <VRow>
      <VCol cols="4">
        <VCard>
          <VCardText class="d-flex justify-space-between">
            <div>
              <span>Контингент</span>
              <div class="d-flex align-center gap-2 my-1">
                <h6 class="text-h6">
                  {{ data.kontingent }}
                </h6>
                <!--span class="text-success">(10%)</span-->
              </div>

            </div>

            <VAvatar rounded variant="tonal" icon="ph:user-bold" />
          </VCardText>
        </VCard>
      </VCol>
      <VCol cols="4">
        <VCard>
          <VCardText class="d-flex justify-space-between">
            <div>
              <span>Прошли (% от подлежащих)</span>
              <sup style="color:red">?
                <VTooltip activator="parent" location="top">
                  Данные, которые публикуются в Справку директора. Данные публикуются по принципу: данные текущего учебного года публикуются в справку следующего календарного года (пример: данные СПТ с 01.09.23 по 31.12.23 публикуются в справку следующего календарного года с 01.01.24 по 31.12.24 и т.д.)
                </VTooltip>
              </sup>

              <div class="d-flex align-center gap-2 my-1">
                <h6 class="text-h6">
                  {{ parseFloat(100 * data.passed / data.to_test).toFixed(2) }}
                </h6>
                <!--span class="text-success">(10%)</span-->
              </div>

            </div>

            <VAvatar rounded variant="tonal" icon="ph:user-bold" />
          </VCardText>
        </VCard>
      </VCol>
    </VRow>

    <VRow v-if="$can('manage', 'OO')">
      <VCol cols="12">
        <VCard>
          <!-- 👉 Filters -->
          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <VSelect clearable label="ОКРУГ" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="okrugFilter" :items="guidesList['okrug']" />
            <VSelect clearable label="МРСД" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="msrdFilter" :items="guidesList['msrd']" />
            <v-autocomplete item-title="name" item-value="id" item-text="name" label="ОО" :items="OO_" v-model="ooFilter"
              hide-no-data clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details
              variant="outlined" multiple v-model:search="search" @update:search="filterOO">
            </v-autocomplete>
            <VSelect clearable label="ЗДАНИЕ" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="adrFilter" :items="guidesList['adr']" />

          </VCardText>

        </VCard>
      </VCol>
    </VRow>



    <VRow class="my-5">
      <VCol cols="12">
        <VCard>
          <!-- 👉 Filters -->
          <VCardText class="d-flex flex-wrap py-4 gap-4 text-primary">
            Статистика по организации социально-психологического тестирования

          </VCardText>

        </VCard>
      </VCol>
    </VRow>


    <VRow>
      <VCol cols="6">
        <VCard min-height="617">
          <!-- 👉 Filters -->
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            По обучающимся

          </VCardTitle>

          <VCardText>
            <ApexChartExpenseRatio v-model:data="data" />



            <VList>
              <VListItem>
                <template #prepend>
                </template>
                <template #append>
                  (от контингента)
                </template>
              </VListItem>
              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series1']" />
                </template>

                <VListItemTitle>
                  Прошли тестирование
                </VListItemTitle>
                <span class="text-disabled"> {{ data.passed }}</span>

                <template v-if="pers1 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers1" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers1 }}%</span>
                </template>
                <template v-else-if="pers1 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers1" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers1}}%</span>

                </template>
                <template v-else-if="pers1 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers1" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers1}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers1" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers1}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series5']" />
                </template>

                <VListItemTitle>
                  Оформили отказ
                </VListItemTitle>
                <span class="text-disabled"> {{ data.otkaz }}</span>

                <template v-if="pers2 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers2" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers2 }}%</span>
                </template>
                <template v-else-if="pers2 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers2" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers2}}%</span>

                </template>
                <template v-else-if="pers2 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers2" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers2}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers2" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers2}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series3']" />
                </template>

                <VListItemTitle>
                  Невозможно, Нет 13
                </VListItemTitle>
                <span class="text-disabled"> {{ data.no13 + data.nopos }}</span>

                <template v-if="pers3 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers3" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers3 }}%</span>
                </template>
                <template v-else-if="pers3 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers3" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers3}}%</span>

                </template>
                <template v-else-if="pers3 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers3" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers3}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers3" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers3}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series2']" />
                </template>

                <VListItemTitle>
                  В плане
                </VListItemTitle>
                <span class="text-disabled"> {{ data.planned_all }}</span>

                <template v-if="pers4 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers4" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers4 }}%</span>
                </template>
                <template v-else-if="pers4 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers4" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers4}}%</span>

                </template>
                <template v-else-if="pers4 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers4" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers4}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers4" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers4}}%</span>
                </template>

              </VListItem>

              <!--VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series5']" />
                </template>

                <VListItemTitle>
                  Не запланировано
                </VListItemTitle>
                <span class="text-disabled"> 4375657</span>

                <template v-if="pers5 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers5" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3">  {{ pers5}}%</span>
                </template>
                <template v-else-if="pers5 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers5" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3">  {{ pers5}}%</span>

                </template>
                <template v-else-if="pers5 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers5" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3">  {{ pers5}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers5" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3">  {{ pers5}}%</span>
                </template>

              </VListItem-->



            </VList>

          </VCardText>

        </VCard>
      </VCol>

      <VCol cols="6" class="d-flex align-stretch">
        <VCard class="w-100">
          <!-- 👉 Filters -->
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            По типу теста (возрасту)

          </VCardTitle>
          <VCardText>
            <AgeChart v-model:data="data" />
          </VCardText>

          <VCardText>
            <VRow>
              <VCol cols="6">

              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">(% обработанных от подлежащих)</span>
              </VCol>

            </VRow>
            <VRow>
              <VCol cols="6">
                <h4>А-130 (7-9 класс)</h4>
                <span class="text-disabled">Подлежит {{ data.podl_1 }} </span>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ parseFloat(100 * (data.otkaz_1 + data.passed_1) / data.podl_1).toFixed(2)
                }}%</span>
              </VCol>

            </VRow>
            <VRow>
              <VCol cols="6">
                <h4> В-170 (10-12 класс)</h4>
                <span class="text-disabled">Подлежит {{ data.podl_2 }}</span>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ parseFloat(100 * (data.otkaz_2 + data.passed_2) / data.podl_2).toFixed(2)
                }}%</span>
              </VCol>

            </VRow>

            <VRow>
              <VCol cols="6">
                <h4> С-170 (1-5 курсы)</h4>
                <span class="text-disabled">Подлежит {{ data.podl_3 }}</span>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ parseFloat(100 * (data.otkaz_3 + data.passed_3) / data.podl_3).toFixed(2)
                }}%</span>
              </VCol>

            </VRow>

          </VCardText>
        </VCard>
      </VCol>
    </VRow>


    <VRow class="my-5" v-if="$can('manage', 'realisation')">
      <VCol cols="12">
        <VCard>

          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            РЕАЛИЗАЦИЯ ПРОЕКТА 2023-2024 учебный год

          </VCardTitle>

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <VAlert class="pa-2" color="primary">
              <VRow>
                <VCol>
                  <p class="text-h4 white-text text-center"> {{ data.oo_count_all }}</p>
                  <p class=" text-center">Всего</p>
                </VCol>
                <VCol>
                  <p class="text-h4 white-text text-center"> {{ data.oo_count }}</p>
                  <p class=" text-center">Участники</p>
                </VCol>
              </VRow>

              <p class=" text-center">Образовательных организаций</p>
            </VAlert>
            <VAlert color="success" @click="loadAttestat" class="pa-2 cursor-pointer">
              <p class="text-h4 white-text text-center">XLS</p>
              <p class=" text-center">Аттестационная справка</p>
            </VAlert>


          </VCardText>


          <VCardText class="d-flex flex-wrap py-4 gap-4">

            <VAlert color="primary" class="pa-2">
              <p class="text-h4 white-text text-center">{{ data.to_test }}</p>
              <p class=" text-center">Подлежит тестированию</p>
            </VAlert>
            <VAlert color="primary" class="pa-2">
              <p class="text-h4 white-text text-center">{{ Math.round(data.otkaz * 100 / data.to_test) }}% <span
                  class="text-body-2 white-text">{{ data.otkaz }}</span></p>
              <p class=" text-center">Оформили отказы</p>
            </VAlert>
            <VAlert color="primary" class="pa-2">
              <p class="text-h4 white-text text-center">{{ Math.round(data.passed * 100 / data.to_test) }}% <span
                  class="text-body-2 white-text">{{ data.passed }}</span></p>
              <p class=" text-center">Прошли тестирование</p>
            </VAlert>
            <VAlert color="primary" cclass="pa-2">
              <p class="text-h4 white-text text-center">{{ Math.round(data.planned_all * 100 / data.to_test) }}% <span
                  class="text-body-2 white-text">{{ data.planned_all }}</span></p>
              <p class=" text-center"> Не приступили к тестированию</p>
            </VAlert>

          </VCardText>

        </VCard>
      </VCol>
    </VRow>





    <VCard v-if="$can('manage', 'realisation')">

      <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary" color="primary">
        ВЫПОЛНЕНИЕ ДОРОЖНОЙ КАРТЫ 2023-2024 учебный год
      </VCardTitle>

      <v-tabs v-model="tab">
        <v-tab value="one">ПЛАНИРОВАНИЕ</v-tab>
        <v-tab value="two">ПРИНЯВШИХ УЧАСТИЕ</v-tab>
        <v-tab value="three">ОТКАЗЫ</v-tab>
        <v-tab value="four">ШКАЛА ЛЖИ</v-tab>
      </v-tabs>

      <v-card-text>
        <v-window v-model="tab">
          <v-window-item value="one">
            <tabArea v-model:paginationData="paginationData['tab1']" v-model:columnNames="cols1"
              v-model:sum1Data="downData.j1_1" v-model:sum2Data="downData.j1_2" v-model:sum3Data="downData.j1_3"
              v-model:selectRows="downData.J1" @report1="report1_1" @report2="report1_2" @report3="report1_3"
              @report4="report1_4" tabId="1" />
          </v-window-item>

          <v-window-item value="two">
            <tabArea v-model:paginationData="paginationData['tab2']" v-model:columnNames="cols2"
              v-model:sum1Data="downData.j2_1" v-model:sum2Data="downData.j2_2" v-model:sum3Data="downData.j2_3"
              v-model:selectRows="downData.J2" @report1="report2_1" @report2="report2_2" @report3="report2_3"
              @report4="report2_4" tabId="2" />
          </v-window-item>

          <v-window-item value="three">
            <tabArea v-model:paginationData="paginationData['tab3']" v-model:columnNames="cols3"
              v-model:sum1Data="downData.j3_1" v-model:sum2Data="downData.j3_2" v-model:sum3Data="downData.j3_3"
              v-model:selectRows="downData.J3" @report1="report3_1" @report2="report3_2" @report3="report3_3"
              @report4="report3_4" tabId="3" />
          </v-window-item>


          <v-window-item value="four">
            <tabArea v-model:paginationData="paginationData['tab4']" v-model:columnNames="cols4"
              v-model:sum1Data="downData.j3_1" v-model:sum2Data="downData.j3_2" v-model:sum3Data="downData.j3_3"
              v-model:selectRows="downData.J3" tabId="4" />
          </v-window-item>


        </v-window>
      </v-card-text>

    </VCard>





  </section>
</template>

<route lang="yaml">
  meta:
    action: manage
    subject: spt
</route>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem;
}

.text-capitalize {
  text-transform: capitalize;
}

.fs-small {

  font-size: 10px;
}

.white-text {
  color: white;

}

.cursor-pointer {
  cursor: pointer;
}



.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}</style>
