<script setup>

import { useWasteStore } from "@/views/apps/waste/wasteStore"
import { avatarText } from "@core/utils/formatters"
import { useMonitoringStore } from '@/views/apps/monitoring/monitoringStore'
import axios from '@axios'




const wasteStore = useWasteStore()
const monitoringStore = useMonitoringStore()


//const router = useRouter()
const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const totalRows = ref(0)
const data = ref([])

const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")
const linkcheckData = ref([])
const recomendationcheckData = ref([])

const okrugFilter = ref()
const msrdFilter = ref()
const statusFilter = ref()
const ooFilter = ref()
const OO_ = ref([])
const loadingOO = ref(false)
const search = ref()
const guidesList = ref({})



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
  wasteStore
    .getWatersAdmin({
      ooFilter: ooFilter.value,
      okrugFilter: okrugFilter.value,
      mrsdFilter: msrdFilter.value,
      statusFilter: statusFilter.value,
       perPage: rowPerPage.value,
       currentPage: currentPage.value,
    })
    .then((response) => {
      
      totalPage.value = response.data.last_page
      totalRows.value = response.data.total

      data.value = response.data.data

      data.value.forEach((el, index) => {
           if (!el.F6 ) recomendationcheckData.value[index] = false
           else recomendationcheckData.value[index] = true
           if (!el.F8 ) linkcheckData.value[index] = false
           else linkcheckData.value[index] = true
      })

  
    })
    .catch((error) => {
      console.error(error)
    })

}




const fetchGuides = () => {
  monitoringStore.fetchMsrd({

  }).then(response => {
    guidesList.value['mrsd'] = response.data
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


  wasteStore.fetchStatus({
  }).then(response => {

    guidesList.value['status'] = response.data
/*
    guidesList.value['status']=[]

    response.data.forEach((el, index) => {
           let e = {}
           e.id = el.id
           e.name = el.name
           guidesList.value['status'].push(e)
      })*/

  }).catch(error => {
   console.error(error)
 })



}


fetchGuides()



watchEffect(fetchData)
/*watch(ooFilter, fetchData)
watch(okrugFilter, fetchData)
watch(msrdFilter, fetchData)
watch(statusFilter, fetchData)*/

const recomendationGet = (status,index) => {
  wasteStore.recomendationGet({
    check_id:status,
    FTYPE:data.value[index].F4i
    })
    .then((response) => {
      fetchData()
    })
    .catch((error) => {
      console.error(error)
    })

}

const linkAprove = (status,index) => {
  wasteStore.linkAprove({
    check_id:status,
    FTYPE:data.value[index].F4i
    })
    .then((response) => {
      fetchData()
    })
    .catch((error) => {
      console.error(error)
    })

}




// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = data.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
    data.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalRows.value}`
})



const downloadReport = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  };
  /* fetch('/apps/prof/testexcel', options)
     .then(res => res.blob())
     .then(blob => {
       var url = window.URL.createObjectURL(blob);
       var a = document.createElement('a');
       a.href = url;
       a.download = "data.xlsx";
       document.body.appendChild(a); // we need to append the element to the dom -> otherwise it will not work in firefox
       a.click();
       a.remove();
 
     });
 */
}



</script>

<template>
  <section>
    <v-dialog v-model="messageShow" width="auto">
      <DialogCloseBtn @click="messageShow = !messageShow" />
      <v-card class="px-4">
        <v-card-title>
          {{ titleMessage }}
        </v-card-title>
        <v-card-text v-html="infoMessage"> </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>



    <VRow>
      <VCol cols="12">
        <VCard>

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <VSelect clearable label="ОКРУГ" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="okrugFilter" :items="guidesList['okrug']" />
            <VSelect clearable label="МРСД" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="msrdFilter" :items="guidesList['mrsd']" />
            <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="ooFilter" hide-no-data
              clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
              v-model:search="search" @update:search="filterOO">
            </v-autocomplete>
            <VSelect clearable label="Статус" density="compact" variant="outlined" item-title="name" item-value="id"
              v-model="statusFilter" :items="guidesList['status']" />
          </VCardText>


          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            <VSpacer />

            <div class="app-user-search-filter d-flex align-center flex-wrap gap-4 ms-auto">

              <!-- 👉 Export button -->
              <VBtn class="ms-auto" variant="flat" color="success" @click="downloadReport"
                prepend-icon="tabler-screen-share">
                Экспорт
              </VBtn>
            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap_">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col" rowspan="2">№ П/П</th>
                <th rowspan="2"> Округ</th>
                <th scope="col" rowspan="2">МСРД</th>
                <th scope="col" rowspan="2">ОО</th>
                <th scope="col" rowspan="2">Адрес</th>
                <th scope="col" rowspan="2">План отправлен</th>
                <th scope="col" rowspan="2">Выданы рекомендации</th>
                <th scope="col" rowspan="2">Ссылка на результат</th>
                <th scope="col" rowspan="2">Ссылка подтверждена</th>
                <th scope="col" colspan="5">Контрольные точки</th>
                <th scope="col" rowspan="2">Выполнено</th>
                <th scope="col" rowspan="2">Статус</th>
                <!--th scope="col" rowspan="2">Действие</th-->
              </tr>
              <tr>
                <th scope="col" class="text-center">1</th>
                <th scope="col" class="text-center">2</th>
                <th scope="col" class="text-center">3</th>
                <th scope="col" class="text-center">4</th>
                <th scope="col" class="text-center">5</th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(element, index) in data" style="height: 3.75rem" :key="index">
                <td>
                  <span class="text-base font-weight-semibold">{{ element.F1 }}</span>
                </td>
                <td>
                  <span class="text-base ">{{ element.F2 }}</span>
                </td>
                <td>
                  <span class="text-base">{{ element.F3 }}</span>
                </td>
                <td>
                  <span class="text-base ">{{ element.F4 }}</span>
                </td>
                <td>
                  <span class="text-base ">{{ element.F42 }}</span>
                </td>
                <td>
                  <span class="text-base" v-if="element.F5">{{ new Date(element.F5).toLocaleDateString('ru-Ru') }}</span>
                </td>
                <td>
                  <div class="d-flex flex-column">
                  <v-checkbox v-if="element.F5" color="success"  class="mx-auto "
                    @change="recomendationGet(recomendationcheckData[index],index)"  v-model="recomendationcheckData[index]"  hide-details></v-checkbox>
                  <span class="text-base  text-center " v-if="element.F6">{{ new Date(element.F6).toLocaleDateString('ru-Ru') }}</span>
                  </div>
                </td>
                <td>
                  <a v-if="element.F7" class="text-base font-weight-semibold" :href="element.F7">открыть</a>
                  <span class="text-base">{{ element.F7D }}</span>
                </td>
                <td>
                  <div class="d-flex flex-column">
                  <v-checkbox color="success" v-if="element.F5" class="mx-auto "
                    @change="linkAprove(linkcheckData[index],index)"  v-model="linkcheckData[index]"  hide-details></v-checkbox>
                  <span class="text-base text-center " v-if="element.F8">{{ new Date(element.F8).toLocaleDateString('ru-Ru') }}</span>
                  </div>
                </td>

                <td>
                  <VAvatar size="small" icon="ic:baseline-plus" :color="element.FK1==0 ? 'secondary'  : (element.FK1==1 ?  'warning': 'success' )"  variant="tonal" />
                </td>
                <td>
                  <VAvatar size="small" icon="ic:baseline-plus" :color="element.FK2==0 ? 'secondary'  : (element.FK2==1 ?  'warning': 'success' )"  variant="tonal" />
                </td>
                <td>
                  <VAvatar size="small" icon="ic:baseline-plus" :color="element.FK3==0 ? 'secondary'  : (element.FK3==1 ?  'warning': 'success' )"  variant="tonal" />
                </td>
                <td>
                  <VAvatar size="small" icon="ic:baseline-plus" :color="element.FK4==0 ? 'secondary'  : (element.FK4==1 ?  'warning': 'success' )"  variant="tonal" />
                </td>
                <td>
                  <VAvatar size="small" icon="ic:baseline-plus" :color="element.FK5==0 ? 'secondary'  : (element.FK5==1 ?  'warning': 'success' )"  variant="tonal" />
                </td>


                <td >
                  <VChip class="w-100 text-center"  :color="element.FV<2 ? 'secondary'  : (element.FV<4 ?  'warning': 'success' )"  variant="elevated" >
                    <span class="text-center w-100">{{ element.FV }}/{{ element.FV2 }}</span>
                  </VChip>
                </td>
                <td>
                  <span class=" ">{{ element.FS }}</span>
                </td>
              </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!data.length">
              <tr>
                <td colspan="16" class="text-center">Нет данных</td>
              </tr>
            </tfoot>
          </VTable>

          <VDivider />

          <VCardText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
              {{ paginationData }}
            </span>

            <VPagination v-if="data" v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
             />
          </VCardText>
        </VCard>
      </VCol>
    </VRow>
  </section>
</template>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem
}

.text-capitalize {
  text-transform: capitalize
}

.bg-green {
  background-color: rgba(166, 240, 166, 0.692);

}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity))
}
</style>

