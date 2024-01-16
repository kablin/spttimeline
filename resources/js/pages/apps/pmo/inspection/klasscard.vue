<script setup>
import { useklasCardStore } from "@/views/apps/testresults/klassCardStore"
import { usePmoStore } from "@/views/apps/pmo/pmoStore"



const pmoStore = usePmoStore()
const klassCardStore = useklasCardStore()
const searchQuery = ref("")
const router = useRouter()

const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)
const klassData = ref({})
const listDenied = ref([])
const classes = ref([])




const infoShow = ref(false)
const infoMsg = ref('')


const fetchRows = () => {
  pmoStore
    .getKlass({
      q: searchQuery.value,
      spt_klass_id: router.currentRoute.value.params.klassid,
      perPage: rowPerPage.value,
      currentPage: currentPage.value,
    })
    .then((response) => {
      totalPage.value = response.data.last_page
      totalClasses.value = response.data.total
      classes.value = response.data.data
      classes.value.forEach(element => {
        if (element['spt_kod_m_status'] === 1) element['spt_kod_m_status'] = true
        element['spt_kod_m_otkaz'] = String(element['spt_kod_m_otkaz'])

      })

    })
    .catch((error) => {
      console.error(error)
    })
}

const getKlassRezultP = () => {
  klassCardStore
    .getKlassRezultP({
      spt_klass_id: router.currentRoute.value.params.klassid,
    })
    .then((response) => {
      klassData.value = response.data
    })
    .catch((error) => {
      console.error(error)
    })


  pmoStore
    .getListDenied({

    })
    .then((response) => {
      listDenied.value = response.data
    })
    .catch((error) => {
      console.error(error)
    })


}

getKlassRezultP()

watchEffect(fetchRows)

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



const soCheckClick = (id, val) => {
  pmoStore.sendCheck({ spt_kod_id: id, check_id: val }).then((response) => {
    fetchRows()
    })  
 
}


const setDenied = ($event, id) => {
  pmoStore.sendDenied({ spt_kod_id: id, check_id: $event })
  fetchRows()
};



const exportId = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    },

  };
  fetch('/apps/test/idtoexcel?class_id=' + router.currentRoute.value.params.klassid, options)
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
}




</script>

<template>
  <section>

    <v-dialog v-model="infoShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title></v-card-title>
        <v-card-text>
          {{ infoMsg }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" variant="flat" class="mx-auto" @click="infoShow = false">Закрыть</v-btn>

        </v-card-actions>
      </v-card>
    </v-dialog>




    <VRow>
      <VCol cols="12">
        <VCard title="Карточка класса">


          <VCardText class="d-flex flex-wrap flex-column py-4 ">
            <p>
              Класс/группа: {{ klassData['klass_name'] }}
            </p>
            <p>
              Адресс: {{ klassData['oo_adres'] }}
            </p>
            <p>
              Организация: {{ klassData['oo_name'] }}
            </p>
            <p v-if="klassData['year_name']">
              Год: {{ klassData['year_name'] }}
            </p>
          </VCardText>


          <!-- 👉 Filters -->
          <VCardText>
            <VRow>
              <!-- 👉 Select Role -->
              <VCol cols="12" sm="4"> </VCol>
              <!-- 👉 Select Plan -->
              <VCol cols="12" sm="4"> </VCol>
              <!-- 👉 Select Status -->
              <VCol cols="12" sm="4"> </VCol>
            </VRow>
          </VCardText>

          <VDivider />

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            <div style="width: 7rem">
              <VTextField v-model="searchQuery" placeholder="Поиск" density="compact" />
            </div>



            <div class="d-flex ms-auto  gap-4">
              <!-- 👉 Search  -->

              <!-- 👉 Export button -->
              <VBtn class="" density="compact" color="success" @click="exportId" prepend-icon="tabler-screen-share">
                Экспорт id
              </VBtn>

              <VBtn density="compact" class="" color="success" @click="router.push({ name: 'pmoinspection' })">
                Назад
              </VBtn>

            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col">П/П</th>

                <th scope="col">КОД ОБУЧАЮЩЕГОСЯ</th>
                <th scope="col">СТАТУС СПТ</th>
                <th scope="col">ОСМОТР ПРОЙДЕН</th>
                <th scope="col" style="min-width:480px">ПРИЧИНА НЕ ПРОХОЖДЕНИ ПМО</th>
                <th scope="col">ФАКТИЧЕСКАЯ ДАТА ПМО</th>
                <th scope="col">№</th>


              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(klass, index) in classes" style="height: 3.75rem" :key="index"
                :class="klass['spt_rezult_id'] ? 'bg-green' : ''" ref="">

                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_npp"] }}</span>
                </td>
                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_kod_kod"] }}</span>
                </td>
                <td>
                  <span class=" text-base font-weight-semibold"></span>
                </td>



                <td>
                  <v-checkbox v-if="klass['spt_kod_m_otkaz']==='0'" color="success" v-model="klass['spt_kod_m_status']"
                    @change="soCheckClick(klass['spt_kod_id'], klass['spt_kod_m_status'])" hide-details></v-checkbox>
                </td>

                <td  >
                  <VSelect v-if="!klass['spt_kod_m_status']"  item-title="name" item-text="name" item-value="id" label="Выберите причину"
                    :items="listDenied" variant="outlined" v-model="klass['spt_kod_m_otkaz']"
                    @update:modelValue="setDenied($event, klass['spt_kod_id'])"> </VSelect>


                </td>

                <td>
                  <span class=" text-base font-weight-semibold"> {{ klass.spt_kod_m_date ? new
                    Date(klass.spt_kod_m_date).toLocaleDateString('ru-Ru') : '' }} </span>
                </td>
                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_kod_id"] }}</span>
                </td>
              </tr>
            </tbody>

            <!-- 👉 table footer  -->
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

            <VPagination v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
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

.bg-green {
  background-color: rgba(166, 240, 166, 0.692);

}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity))
}
</style>


