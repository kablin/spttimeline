<script setup>

import { useMonitoringStore } from '@/views/apps/monitoring/monitoringStore'
import ApexChartExpenseRatio from '@/pages/apps/pmo/monitoring/ApexChart.vue'
import AgeChart from '@/pages/apps/pmo/monitoring/AgeChart.vue'
import { usePmoStore } from "@/views/apps/pmo/pmoStore"


const monitoringStore = useMonitoringStore()
const pmoStore = usePmoStore()

const guidesList = ref({})

const data = ref({})
const dataItog = ref([])
const dataTest = ref([])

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


const pers11 = ref(0)
const pers12 = ref(0)
const pers13 = ref(0)
const pers14 = ref(0)
const pers15 = ref(0)


const labelsItog = ['Проведено осмотров', 'Оформили отказ', 'Не запланированы', 'В плане']
const labelsTest= ['Заочное обучение ', ' На медикоментозном..', 'Нет 13 лет', 'Академический отпуск', 'Другие причины не прохождения']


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

      loadingOO.value = false
    }, 500)
  }
}



const fetchData = () => {
  pmoStore.fetchMonitoring({
    ooFilter: ooFilter.value,
    okrugFilter: okrugFilter.value,
    msrdFilter: msrdFilter.value,
    adressFilter: adrFilter.value,

  }).then(response => {
    
    data.value = response.data


    pers1.value = Math.round(data.value.passed * 100 / data.value.itog)
    pers2.value = Math.round(data.value.otkaz * 100 / data.value.itog)
    pers3.value = Math.round(data.value.planned_not * 100 / data.value.itog)
    pers4.value = Math.round(data.value.planned * 100 / data.value.itog)
    //pers5.value = Math.round(data.value.*100/data.value.itog)

    pers11.value = Math.round(data.value.reason_1 * 100 / data.value.r_itog)
    pers12.value = Math.round(data.value.reason_2 * 100 / data.value.r_itog)
    pers13.value = Math.round(data.value.reason_3 * 100 / data.value.r_itog)
    pers14.value = Math.round(data.value.reason_4 * 100 / data.value.r_itog)
    pers15.value = Math.round(data.value.reason_6 * 100 / data.value.r_itog)
    


    dataItog.value.push(data.value.passed)
    dataItog.value.push(data.value.otkaz)
    dataItog.value.push(data.value.planned_not)
    dataItog.value.push(data.value.planned)

    dataTest.value.push(data.value.reason_1)
    dataTest.value.push(data.value.reason_2)
    dataTest.value.push(data.value.reason_3)
    dataTest.value.push(data.value.reason_4)
    dataTest.value.push(data.value.reason_6)


  }).catch(error => {
    console.error(error)
  })



}







watchEffect(fetchData)
watch(ooFilter, fetchData)
watch(okrugFilter, fetchData)
watch(msrdFilter, fetchData)
watch(adrFilter, fetchData)


/*
watchEffect(() => {

  dataItog.value = []
  dataTest.value = []
  pers1.value = Math.round(data.value.passed * 100 / data.value.itog)
  pers2.value = Math.round(data.value.otkaz * 100 / data.value.itog)
  pers3.value = Math.round(data.value.planned_not * 100 / data.value.itog)
  pers4.value = Math.round(data.value.planned * 100 / data.value.itog)
  //pers5.value = Math.round(data.value.*100/data.value.itog)

  pers11.value = Math.round(data.value.passed * 100 / data.value.itog)
  pers12.value = Math.round(data.value.otkaz * 100 / data.value.itog)
  pers13.value = Math.round(data.value.planned_not * 100 / data.value.itog)
  pers14.value = Math.round(data.value.planned * 100 / data.value.itog)
  pers15.value = Math.round(data.value.planned_all*100/data.value.itog)


  dataItog.value.push(data.value.passed)
  dataItog.value.push(data.value.otkaz)
  dataItog.value.push(data.value.planned_not)
  dataItog.value.push(data.value.planned)
  


}
)
*/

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



    <VRow v-if="$can('manage', 'OO')">
      <VCol cols="12">
        <VCard>
          <!-- 👉 Filters -->
          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <VSelect clearable label="ОКРУГ" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="okrugFilter" :items="guidesList['okrug']" />
            <VSelect clearable label="МРСД" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="msrdFilter" :items="guidesList['msrd']" />
            <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="ooFilter" hide-no-data
              clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
              v-model:search="search" @update:search="filterOO">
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
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            Аналитика по организации медицинского профилактического осмотра

          </VCardTitle>

        </VCard>
      </VCol>
    </VRow>


    <VRow>
      <VCol cols="6" xl="4">
        <VCard min-height="617" v-if="dataItog.length == 4">
          <!-- 👉 Filters -->
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            Итог

          </VCardTitle>

          <VCardText>
            <ApexChartExpenseRatio v-model:data="dataItog" v-model:itog="data.itog" v-model:labels="labelsItog" />


            <VList>
              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series1']" />
                </template>

                <VListItemTitle>
                  Проведено осмотров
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
                  Оформлено отказов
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
                  Не запланированы
                </VListItemTitle>
                <span class="text-disabled"> {{ data.planned_not }}</span>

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
                <span class="text-disabled"> {{ data.planned }}</span>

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

            </VList>

          </VCardText>

        </VCard>
      </VCol>

      <VCol cols="6" xl="4" class="d-flex align-stretch">
        <VCard class="w-100">
          <!-- 👉 Filters -->
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            По параллели

          </VCardTitle>
          <VCardText>
            <AgeChart v-model:data="data" />
          </VCardText>

          <VCardText>
            <VRow>
              <VCol cols="6">
                <h4>8 класс</h4>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ data.passed_1 ? parseFloat(100 * (data.passed_1) / data.podl_1).toFixed(2) : '0'}} %</span>
              </VCol>

            </VRow>
            <VRow>
              <VCol cols="6">
                <h4> 10 класс</h4>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ data.passed_2 ? parseFloat(100 * (data.passed_2) / data.podl_2).toFixed(2) : '0' }}%</span>
              </VCol>

            </VRow>

            <VRow>
              <VCol cols="6">
                <h4> 1 курс</h4>
              </VCol>
              <VCol cols="6" class="d-flex">
                <span class="ms-auto">{{ data.passed_3 ? arseFloat(100 * (data.passed_3) / data.podl_3).toFixed(2) : '0' }}%</span>
              </VCol>

            </VRow>

          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="6" xl="4">
        <VCard min-height="617">
          <!-- 👉 Filters -->
          <VCardTitle class="d-flex flex-wrap py-4 gap-4 text-primary">
            Не протестированные

          </VCardTitle>

          <VCardText>

            <ApexChartExpenseRatio v-model:data="dataTest" v-model:itog="data.r_itog" v-model:labels="labelsTest" />


            <VList>
              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series1']" />
                </template>

                <VListItemTitle>
                  Заочное обучение / обучение за пределами РФ
                </VListItemTitle>
                <span class="text-disabled"> {{ data.reason_1 }}</span>

                <template v-if="pers11 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers11" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers11 }}%</span>
                </template>
                <template v-else-if="pers11 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers11" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers11}}%</span>

                </template>
                <template v-else-if="pers11 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers11" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers11}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers11" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers11}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series5']" />
                </template>

                <VListItemTitle>
                  На медикаментозном лечении / 8 вид
                </VListItemTitle>
                <span class="text-disabled"> {{ data.reason_2 }}</span>

                <template v-if="pers12 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers12" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers12 }}%</span>
                </template>
                <template v-else-if="pers12 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers12" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers12}}%</span>

                </template>
                <template v-else-if="pers12 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers12" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers12}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers12" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers12}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series3']" />
                </template>

                <VListItemTitle>
                  Нет 13 лет
                </VListItemTitle>
                <span class="text-disabled"> {{ data.reason_3 }}</span>

                <template v-if="pers13 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers13" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers13 }}%</span>
                </template>
                <template v-else-if="pers13 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers13" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers13}}%</span>

                </template>
                <template v-else-if="pers13 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers13" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers13}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers13" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers13}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series2']" />
                </template>

                <VListItemTitle>
                  Академический отпуск
                </VListItemTitle>
                <span class="text-disabled"> {{ data.reason_4 }}</span>

                <template v-if="pers14 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers14" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers14 }}%</span>
                </template>
                <template v-else-if="pers14 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers14" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers14}}%</span>

                </template>
                <template v-else-if="pers14 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers14" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers14}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers14" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers14}}%</span>
                </template>

              </VListItem>

              <VListItem>
                <template #prepend>
                  <VIcon :size="14" icon="tabler:circle-filled" class="me-3" :color="donutColors['series4']" />
                </template>

                <VListItemTitle>
                  Другие причины не прохождения
                </VListItemTitle>
                <span class="text-disabled"> {{ data.reason_6 }}</span>

                <template v-if="pers15 == 0" #append>
                  <v-progress-linear color="none" style="width:100px" :model-value="pers15" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers15 }}%</span>
                </template>
                <template v-else-if="pers15 <= 85" #append>
                  <v-progress-linear color="error" style="width:100px" :model-value="pers15" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers15}}%</span>

                </template>
                <template v-else-if="pers15 < 100" #append>
                  <v-progress-linear color="warning" style="width:100px" :model-value="pers15" height="5" rounded
                    class=""></v-progress-linear> <span class="text-disabled ms-3"> {{ pers15}}%</span>
                </template>
                <template v-else #append>
                  <v-progress-linear color="success" :model-value="pers15" height="5" rounded
                    class=""></v-progress-linear><span class="text-disabled ms-3"> {{ pers15}}%</span>
                </template>

              </VListItem>

            </VList>

          </VCardText>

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

.cursor-pointer {
  cursor: pointer;
}



.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}
</style>
