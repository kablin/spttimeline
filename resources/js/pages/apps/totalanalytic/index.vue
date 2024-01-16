<script setup>
import AddNewTesting from "@/pages/apps/testresults/AddNewTesting.vue"
import { usetestResultsStore } from "@/views/apps/testresults/testResultsStore"
import { avatarText } from "@core/utils/formatters"

const testResultsStore = usetestResultsStore()
const searchQuery = ref("")

const router = useRouter()
const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)
const classes = ref([])


const loadingOO = ref(false)
const OO = ref([])
const Okrug = ref([])
const OO_ = ref([])
const OOfilter = ref()
const search = ref()
const okrugFilter = ref()
const checkFilter = ref()


const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")

const fetchClasses = () => {
  testResultsStore
    .fullReport({

      ooFilter: OOfilter.value,
      okrugFilter: okrugFilter.value,
      checkFilter: checkFilter.value,
      perPage: rowPerPage.value,
      currentPage: currentPage.value,
    })
    .then((response) => {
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



watch(OOfilter, fetchClasses)
watch(okrugFilter, fetchClasses)
watch(checkFilter, fetchClasses)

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
            <VRow >
              <VCol cols="12" sm="2" class="">
                <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
              </VCol>
              <!-- 👉 Select Role -->
              <VCol cols="12" sm="4" class="" v-if="$can('manage', 'OO')"> 
                <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="OOfilter" hide-no-data
                  clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
                  v-model:search="search" @update:search="filterOO">
                </v-autocomplete>
              </VCol>
              <VCol cols="12" sm="3" class="" v-if="$can('manage', 'OO')">
                <VSelect density="compact" label="Округ" item-title="name" item-value="id" variant="outlined" clearable
                  v-model="okrugFilter" :items="Okrug" />
              </VCol>
              <VCol cols="12" sm="3" class="">
                <VSelect density="compact" label="Блоки чек листа" variant="outlined" clearable v-model="checkFilter"
                  :items="['блок1', 'блок2']" />
              </VCol>




            </VRow>


          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap_ bordered-table">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th >ID</th>
                <th>№ П/П</th>
                <th >ОКРУГ</th>
                <th >ОО</th>
                <th >БЛОКИ ЧЕК ЛИСТА</th>
                <th  >ОБЩЕЕ КОЛИЧЕСТВО БАЛЛОВ</th>
                <th  >%</th>
                <th  >ВЫВОД (ПО КАТЕГОРИЯМ)</th>
                <th  >ДЕЙСТВИЕ</th>

              </tr>

           
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(klass, index) in classes" style="height: 3.75rem" :key="index">

              </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!classes.length">
              <tr>
                <td colspan="30" class="text-center">Нет данных</td>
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

