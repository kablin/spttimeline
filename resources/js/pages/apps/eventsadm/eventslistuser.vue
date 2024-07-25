<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore";
//import rate from 'vue-rate'
//import 'vue-rate/dist/vue-rate.css'

const serviceStore = useServiceStore();


const searchQuery = ref("")
const router = useRouter()

const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)

const rowsdata = ref({})
const loading = ref(true)


const rowMenu = ref([])



const fetchRows = () => {
  rowsdata.value = []
  loading.value=true
  serviceStore
    .listuser({
      q: searchQuery.value,
      perPage: rowPerPage.value,
      currentPage: currentPage.value,
    })
    .then((response) => {
      totalPage.value = response.data.last_page
      totalClasses.value = response.data.total
      rowsdata.value = response.data.data
      loading.value=false
     // console.log(rowsdata.value)
    })
    .catch((error) => {
      console.error(error)
      loading.value=false
    })
}


watchEffect(fetchRows)

// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})




const onAftereRate = (index) => {


  serviceStore
    .markEvent({
     
      mark: rowsdata.value[index].events_users_mark,
      event_id: rowsdata.value[index].events_id,
    })
    .then((response) => {
      
   

    })
    .catch((error) => {
      console.error(error)
     
    })
  }




// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = rowsdata.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
    rowsdata.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalClasses.value}`
})





</script>

<template>
  <section>

    <VRow>
      <VCol cols="12">
        <VCard title="Мои мероприятия">

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            <VSpacer />
            <VTextField v-model="searchQuery" placeholder="Поиск" density="compact" />
          </VCardText>
          <VDivider />

          <VTable class="text-no-wrap ">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col">ДАТА</th>
                <th scope="col">НАЗВАНИЕ</th>
                <th scope="col">ТИП</th>
                <th scope="col">ФОРМАТ</th>
                <th scope="col">ОЦЕНИТЕ МЕРОПРИЯТИЕ
                  <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent"
                      class="tooltip-menu">
                      Оценить можно только прошедшее мероприятие
                    </VTooltip>
                </th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(row, index) in rowsdata" style="height: 3.75rem" :key="index" >
              
                <td>
                  {{  new Date(row['events_dt_start']).toLocaleDateString('ru-Ru') }}
                </td>

                <td>
                  {{ row['events_name'] }}
                </td>

                <td>
                  <VChip color="primary" variant="elevated" rounded="20">
                    {{ row['spr_action_types_name'] }}
                  </VChip>
                </td>

                <td class="d-flex">
                  <VImg max-width="24" v-if="row['events_format'] == 1" src="/images/icons/users.svg" class="invert60 ">
                    <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent"
                      class="tooltip-menu">
                      очное
                    </VTooltip>
                  </VImg>
                  <VImg max-width="24" v-if="row['events_format'] == 2" src="/images/icons/movie.svg" class="invert60 ">
                    <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent"
                      class="tooltip-menu">
                      онлайн
                    </VTooltip>
                  </VImg>
                </td>

                <td>
                  <rate :length="5" v-model="row['events_users_mark']" @after-rate="onAftereRate(index)"/>
                </td>

              

              </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot   v-show="!rowsdata.length && loading">
              <tr>
                <td colspan="5" class="text-center">Загрузка
                  <VProgressCircular indeterminate color="info" />
                </td>
              </tr>
            </tfoot>
          </VTable>

          <VDivider />

          <VCardText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
              {{ paginationData }}
            </span>

            <VPagination v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
              @input="handlePageChange()" />
          </VCardText>
        </VCard>
      </VCol>
    </VRow>
  </section>
</template>

<style lang="scss"></style>


