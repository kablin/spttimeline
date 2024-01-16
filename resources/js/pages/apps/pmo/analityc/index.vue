<script setup>
import AddNewTesting from "@/pages/apps/testresults/AddNewTesting.vue"
import { usetestResultsStore } from "@/views/apps/testresults/testResultsStore"
import { usePmoStore } from "@/views/apps/pmo/pmoStore"


const testResultsStore = usetestResultsStore()
const pmoStore = usePmoStore()
const searchQuery = ref("")

const router = useRouter()
const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)
const classes = ref([])


const search = ref()
const loadingOO = ref(false)
const OO = ref([])
const Okrug = ref([])

const OO_ = ref([])
const OOfilter = ref()
const okrugFilter = ref()



const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")

const fetchClasses = () => {
  pmoStore
    .getReport({
      q: searchQuery.value,
      ooFilter: OOfilter.value,
      okrugFilter: okrugFilter.value,
      
      perPage: rowPerPage.value,
      currentPage: currentPage.value,
    })
    .then((response) => {
      //console.log(response.data)
      classes.value = response.data.data
      totalPage.value = response.data.last_page
      totalClasses.value = response.data.total
      
    })
    .catch((error) => {
      console.error(error)
    })


}

watchEffect(fetchClasses)

// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = classes.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
    classes.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalClasses.value}`
})



const filterOO = () => {
  if (search.value) {
    loadingOO.value = true
    setTimeout(() => {
      if (search.value.length > 2) {
        OO_.value = []
        var sub = OO.value.filter(
          (v) => v.name.toLowerCase().indexOf(search.value.toLowerCase()) >= 0
        )
        if (sub.length < 30) OO_.value = sub
      } else OO_.value = []

      loadingOO.value = false
    }, 500)
  }
}

const getOOlist = () => {
  testResultsStore
    .getOOlist()
    .then((response) => {
      if (response.data) {
        OO.value = response.data

      }
    })
    .catch((error) => {
      console.error(error)
    })
}
getOOlist()

const getOkruglist = () => {
  testResultsStore
    .getOkruglist()
    .then((response) => {
      if (response.data) {
        Okrug.value = response.data

      }
    })
    .catch((error) => {
      console.error(error)
    })
}

getOkruglist()






const exportData = () => {

const options = {
  headers: {
    Authorization: `Bearer ${localStorage.accessToken}`,
  }
};


fetch('/apps/monitor/getSptReportItogXls', options)
  .then(res => res.blob())
  .then(blob => {
      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = "data.xlsx";
      document.body.appendChild(a); 
      a.click();
      a.remove();

  });

}

const exportDatarisk = () => {

  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  };


  fetch('/apps/monitor/getSptReportItogRisk', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = "data.xlsx";
      document.body.appendChild(a);
      a.click();
      a.remove();

    });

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
        <VCard title="Фильтр">
          <!-- 👉 Filters -->
          <VCardText>
            <VRow  v-if="$can('manage','OO')">
              <!-- 👉 Select Role -->
              <VCol cols="12" sm="4" class="">
                <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="OOfilter" hide-no-data
                  clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
                  v-model:search="search" @update:search="filterOO">
                </v-autocomplete>
              </VCol>
              <VCol cols="12" sm="4" class="">
                <VSelect density="compact" label="Округ" item-title="name" item-value="id" variant="outlined" clearable
                  v-model="okrugFilter" :items="Okrug" />
              </VCol>


            </VRow>
          </VCardText>

          <VDivider />

          <VCardText class="d-flex  py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            

            <div class=" d-flex ms-auto  gap-4">
              <!-- 👉 Search  -->
              <div style="width: 7rem" class="">
                <VTextField v-model="searchQuery" placeholder="Поиск" density="compact" />
              </div>

              <!-- 👉 Export button -->
              <div  class="d-flex  gap-4">
              <VBtn variant="flat" color="success" @click="exportData" prepend-icon="tabler-screen-share">
                Экспорт отчет
              </VBtn>
              <VBtn variant="flat" color="warning" @click="exportDatarisk" prepend-icon="tabler-screen-share">
                Экспорт риск
              </VBtn>
            </div>
     
            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap_ bordered-table">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th rowspan="2">УЧЕБНЫЙ ГОД</th>
                <th rowspan="2">ОКРУГ</th>
                <th rowspan="2">МРСД</th>
                <th rowspan="2">ОО</th>
                <th rowspan="2">АДРЕС</th>
                <th rowspan="2">КЛАСС</th>
                <th rowspan="2">ДАТЫ ПМО </th>
                <th rowspan="2"> ПОДЛЕЖИТ ПМО </th>
                <th colspan="2" rowspan="">ПРИНЯЛИ УЧАСТИЕ (ЧЕЛ)</th>
                <th colspan="2" rowspan="">ОФОРМИЛИ ОТКАЗ (ЧЕЛ)</th>
                <th colspan="2" rowspan="">В ПЛАНЕ (ЧЕЛ)</th>
                <th colspan="3" rowspan="" claSS="text-center">ПРИЧИНА НЕ ТЕСТИРОВАНИЯ</th>
              </tr>

              <tr>
                <th > КОЛ ЧЕЛ</th>
                <th >%</th>

                <th > КОЛ ЧЕЛ</th>
                <th >%</th>

                <th > КОЛ ЧЕЛ</th>
                <th >%</th>

                <th >  ЗАОЧНОЕ ОБУЧЕНИЕ</th>
                <th > ЗА ПРЕДЕЛАМИ РФ  НА МЕДИКАМЕНТОЗНОМ ЛЕЧЕНИИ</th>
                <th > 8 ВИД  НЕТ 13 ЛЕТ  АКАДЕМИЧЕСКИЙ ОТПУСК  ЭКСТЕРН</th>

              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <template v-for="(klass, index) in classes" :key="index">
              <tr style="height: 3.75rem"  :class="[`maincolor${index}${currentPage}`]" >
                <td> {{ klass['F1'] }} </td>
                <td> {{ klass['F2'] }} </td>
                <td> {{ klass['F3'] }} </td>
                <td> {{ klass['F4'] }} </td>
                <td> {{ klass['F5'] }} </td>
                <td> {{ klass['F6'] }} </td>

                <td> {{ klass['F7'] }} </td>
                <td> {{ klass['F8'] }} </td>
                <td> {{ klass['F9'] }} </td>
                <td> {{ klass['F10'] }} </td>
                <td> {{ klass['F11'] }} </td>
                <td> {{ klass['F12'] }} </td>
                <td> {{ klass['F13'] }} </td>
                <td> {{ klass['F14'] }} </td>
                <td> {{ klass['F15'] }} </td>
                <td> {{ klass['F16'] }} </td>
                <td> {{ klass['F17'] }} </td>

              </tr>
            </template>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!classes.length">
              <tr>
                <td colspan="17" class="text-center">Нет данных</td>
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

.maincolor01 {
  background-color: #28c76f
}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity))
}

.bordered-table {

  table th {
    border: 1px solid #e6e6e6;
  }

  table td {
    border: 1px solid #e6e6e6;
  }


  

}
</style>

