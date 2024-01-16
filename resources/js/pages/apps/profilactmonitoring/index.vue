<script setup>

import { useProfilactMonitoringStore } from '@/views/apps/profilactmonitoring/profilactMonitoringStore'
import CardStatistics from '@/pages/apps/profilactmonitoring/cardStat.vue'
import CardStatKlass from '@/pages/apps/profilactmonitoring/cardStat2.vue'
import CardStatEvent from '@/pages/apps/profilactmonitoring/cardStat3.vue'


const profilactMonitoringStore = useProfilactMonitoringStore()
const router = useRouter()

const searchQuery = ref("")
const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)
const classes = ref([])
const guidesList = ref({})

const okrugFilter = ref()
const themeFilter = ref()
const weekFilter = ref()

const ooFilter = ref()

const OO_ = ref([])
const loadingOO = ref(false)
const search = ref()
const data = ref()


const data1 = ref({})
const data2 = ref({})

const klasscount1 = ref([])
const klasscount2 = ref([])

const klassdata1 = ref([])
const klassdata2 = ref([])
const eventdata = ref([])

const sparam1 = ref("обучающихся")
const sparam2 = ref("мероприятий")


const messageShow = ref(false)
const infoMessage = ref('')

const donutColors = {
  series1: '#fdd835',
  series2: '#00d4bd',
  series3: '#826bf8',
  series4: '#628a0f',
  series5: '#f0a1a1',
}




const eventtypes = ref([])


const paginationData = computed(() => {
  const firstIndex = classes.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
    classes.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalClasses.value}`
})

const handlePageChange = (value) => {
  currentPage.value = value
  fetchData()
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

      loadingOO.value = false
    }, 500)
  }
}


const fetchData = () => {
  profilactMonitoringStore.fetchData({
    q: searchQuery.value,
    ooFilter: ooFilter.value,
    okrugFilter: okrugFilter.value,
    weekFilter: weekFilter.value,
    themeFilter: themeFilter.value,
  }).then(response => {

    data.value = response.data
   // console.log(data.value)

  }).catch(error => {
    console.error(error)
  })

}

const fetchGuides = () => {

  /* profilactMonitoringStore.fetchNapr({
   }).then(response => {
     guidesList.value['napr'] = response.data
   }).catch(error => {
     console.error(error)
   })*/
 
   profilactMonitoringStore.fetchWeek({
   }).then(response => {
     guidesList.value['week'] = response.data
   }).catch(error => {
     console.error(error)
   })
 
  profilactMonitoringStore.fetchOkrug({
  }).then(response => {
    guidesList.value['okrug'] = response.data
  }).catch(error => {
    console.error(error)
  })

  profilactMonitoringStore.fetchOO({
  }).then(response => {
    guidesList.value['oo'] = response.data
  }).catch(error => {
    console.error(error)
  })

  profilactMonitoringStore.fetchEventType({
  }).then(response => {
    guidesList.value['eventType'] = response.data
  }).catch(error => {
    console.error(error)
  })


}
fetchGuides()

watchEffect(fetchData)
/*
watch(ooFilter, fetchData)
watch(okrugFilter, fetchData)
watch(themeFilter, fetchData)

*/

watchEffect(() => {
  if (data.value) {
    var tmp = {}

    klasscount2.value = [data.value['1e'], data.value['2e'], data.value['3e'], data.value['4e']]
    klasscount1.value = [data.value['1p'], data.value['2p'], data.value['3p'], data.value['4p']]
    eventtypes.value = []
    klassdata1.value = []
    klassdata2.value = []

    tmp = {}
    tmp['data'] = []
    tmp['name'] = "Мероприятия"
    tmp['data'].push(data.value['1e'])
    tmp['data'].push(data.value['2e'])
    tmp['data'].push(data.value['3e'])
    tmp['data'].push(data.value['4e'])


    klassdata2.value.push(tmp)
    tmp = {}
    tmp['data'] = []
    tmp['name'] = "Обучающиеся"
    tmp['data'].push(data.value['1p'])
    tmp['data'].push(data.value['2p'])
    tmp['data'].push(data.value['3p'])
    tmp['data'].push(data.value['4p'])


    klassdata1.value.push(tmp)


    data1.value =
    {
      title: 'Охват обучающихся',
      amount: data.value['pupils_common'],
    }
    data2.value =
    {
      title: 'Количество мероприятий',
      amount: data.value['events_common'],
    }

    eventdata.value = []
    tmp = {}
    tmp['data'] = []
    tmp['name'] = "Количество"

    Object.entries(data.value?.tab[0]).forEach(([key, value]) => {
      eventtypes.value.push(value.name)
      tmp['data'].push(value.num)
    })

    eventdata.value.push(tmp)
  }
})


const downloadTable = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/monitor/getSptProfMonitoringXlsx ', options)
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

<template>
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



    <VCard v-if="$can('manage', 'OO')">
      <!-- 👉 Filters -->
      <VCardText class="d-flex flex-wrap py-4 gap-4">
        <VSelect clearable label="ОКРУГ" density="compact" variant="outlined" item-title="name" item-value="id"
          v-model="okrugFilter" :items="guidesList['okrug']" />
        <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="ooFilter" hide-no-data
          clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
          v-model:search="search" @update:search="filterOO">
        </v-autocomplete>
        <!--VSelect clearable label="Тип мероприятия" density="compact" variant="outlined" item-title="name" item-value="id"
          v-model="themeFilter" :items="guidesList['eventType']" /-->

        <VSelect clearable label="Неделя" density="compact" variant="outlined" item-title="name" item-value="id"
          v-model="weekFilter" :items="guidesList['week']" />




      </VCardText>

    </VCard>


    <VRow class="my-5">
      <VCol cols="6">
        <CardStatistics v-model:data="data1" />
      </VCol>
      <VCol cols="6">
        <CardStatistics v-model:data="data2" />
      </VCol>
    </VRow>

    <VRow v-if="data">
      <VCol cols="6">
        <CardStatKlass v-model:klasscount="klasscount1" v-model:series="klassdata1" v-model:sparam="sparam1"
          title="По обучающимся"
          subtitle="Данные по внесенным обучающимся в мероприятиях с распределением по классам/группам" />
      </VCol>

      <VCol cols="6" class="d-flex align-stretch">
        <CardStatKlass v-model:klasscount="klasscount2" v-model:series="klassdata2" title="Количество мероприятий"
          subtitle="Количество запланированных мероприятий с распределением участников в классах/группах"
          v-model:sparam="sparam2" />
      </VCol>
    </VRow>


    <VRow>
      <VCol cols="12">
        <CardStatEvent v-if="eventtypes.length" v-model:series="eventdata" v-model:eventTypes="eventtypes" />
      </VCol>

    </VRow>


    <VRow>
      <VCol cols="12">

        <VCard>
          <VCardText>

            <VBtn density="compact" class="mx-auto d-flex" align="center" color="success" @click="downloadTable">
              Скачать
            </VBtn>
          </VCardText>

          <!--VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            <div style="width: 7rem">
              <VTextField v-model="searchQuery" placeholder="Поиск" density="compact" />
            </div>

            <div class="d-flex align-center justify-end flex-wrap gap-2 ms-auto">
              <VBtn density="compact" class="" color="success">
                Скачать
              </VBtn>
            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap">
          
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">ОКРУГ</th>
                <th scope="col">OO</th>
                <th scope="col">ДЕЙСТВИЯ</th>

              </tr>
            </thead>
          
            <tbody>
              <tr style="height: 3.75rem">

                <td>
                  <span class=""></span>
                </td>

                <td>
                  <span class=""></span>
                </td>
                <td>
                  <span class=""></span>
                </td>

                <td>
                  <span class=""></span>
                </td>

              </tr>
            </tbody>

            <tfoot v-show="!classes.length">
              <tr>
                <td colspan="7" class="text-center">Нет данных</td>
              </tr>
            </tfoot>
          </VTable>

          <VDivider />

          <VCardText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
              {{ paginationData }}
            </span>

            <VPagination v-if="classes" v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
              @input="handlePageChange()" />
          </VCardText!-->
        </VCard>
      </VCol>

    </VRow>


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



.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}
</style>
