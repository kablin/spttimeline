<script setup>
import { useklasCardStore } from "@/views/apps/testresults/klassCardStore"

const klassCardStore = useklasCardStore()
const searchQuery = ref("")
const router = useRouter()

const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)

const refrefId = ref(0)
const refrefFinished = ref(0)
const klassData = ref({})



const classes = ref([])
const fileName = ref("")

const messageShow = ref(false)
const refreshShow = ref(false)
const infoShow = ref(false)
const infoMsg = ref('')
const infoMessage = ref("")

const fetchRows = () => {
  klassCardStore
    .fetchRows({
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
        if (element['spt_kod_so'] === 1) element['spt_kod_so'] = true
        if (element['spt_kod_otkaz'] === 1) element['spt_kod_otkaz'] = true
        if (element['spt_kod_no13'] === 1) element['spt_kod_no13'] = true
        if (element['spt_kod_nopos'] === 1) element['spt_kod_nopos'] = true
        if (element['spt_kod_nouse'] === 1) element['spt_kod_nouse'] = true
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
      klassData.value= response.data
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

watchEffect(() => {
  if (router.currentRoute.value.params.rez_type === "1") {
    fileName.value = "TypeA-130"
  } else if (router.currentRoute.value.params.rez_type === "2") {
    fileName.value = "TypeB-170"
  } else {
    fileName.value = "TypeC-170"
  }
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

const blank = (id) => { 
  router.push({ name: "blank", params: { personid: id } })

}

const open = (id) => {
  router.push({ name: "personrezult", params: { personid: id } })
}

const refresh = (id, finished) => {
  refrefFinished.value = finished
  refrefId.value = id
  refreshShow.value = true
  fetchRows()
}

const refreshdone = () => {
  refreshShow.value = false
  klassCardStore.refreshCode({ spt_not_finished: refrefFinished.value, spt_kod_id: refrefId.value }).then((response) => {
    fetchRows()
    infoShow.value = true
    infoMsg.value = response.data.status
  
  })

}



const soCheckClick = (id, val) => {
  klassCardStore.soCheck({ spt_kod_id: id, check_id: val })
  fetchRows()
}

const no13CheckClick = (id, val) => {
  klassCardStore.no13Check({ spt_kod_id: id, check_id: val })
  fetchRows()
}


const otkCheckClick = (id, val) => {
  klassCardStore.otkCheck({ spt_kod_id: id, check_id: val })
  fetchRows()
}

const nouseCheckClick = (id, val) => {
  klassCardStore.nouseCheck({ spt_kod_id: id, check_id: val })
  fetchRows()
}


const noposCheckClick = (id, val) => {
  klassCardStore.noposCheck({ spt_kod_id: id, check_id: val })
  fetchRows()
}



const addStudent = () => {
  klassCardStore.addStudent({
    spt_klass_id: router.currentRoute.value.params.klassid,
  })
  messageShow.value = false
  fetchRows()
}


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
    <v-dialog v-model="messageShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title>ДОБАВЛЕНИЕ</v-card-title>
        <v-card-text>
          Внимание, подтвердите добавление ученика в класс.
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" variant="flat" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
          <v-btn color="success" variant="flat" class="me-auto" @click="addStudent()">Добавить</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog v-model="refreshShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title>СБРОС</v-card-title>
        <v-card-text>
          Сбросить результаты для повторного прохождения тестирования?
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" variant="flat" class="mx-auto" @click="refreshShow = false">Закрыть</v-btn>
          <v-btn color="error" variant="flat" class="mx-auto" @click="refreshdone">Сбросить</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>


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
              Класс/группа:  {{ klassData['klass_name'] }}
            </p>
            <p>
              Адресс:  {{ klassData['oo_adres'] }}
            </p>
            <p>
              Организация:   {{ klassData['oo_name']}}
            </p>
            <p v-if="klassData['year_name']">
              Год:  {{ klassData['year_name'] }}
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

            <VSpacer style="max-width: 80px" />

            <div class="d-flex align-center justify-end flex-wrap gap-2 ms-auto">
              <!-- 👉 Search  -->

              <!-- 👉 Export button -->
              <VBtn class="" density="compact" color="success" @click="exportId" prepend-icon="tabler-screen-share">
                Экспорт id
              </VBtn>

              <VBtn density="compact" class="">
                <a :href="'/files/' + fileName + '.pdf'" target="_blank" style="color:white"> Бланковый метод</a>
              </VBtn>

              <VBtn density="compact" class="">
                <a :href="'/files/' + fileName + 's_o.pdf'" target="_blank" style="color:white"> Бланковый метод s/o</a>

              </VBtn>

              <VBtn density="compact" class="" color="success" @click="router.push({ name: 'testresults' })">
                Назад
              </VBtn>

              <VBtn icon="tabler-plus" class="" size="small" rounded="0" @click="messageShow = true" density="compact"
                color="success">
              </VBtn>
            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col"></th>
                <th scope="col">П/П</th>
                <!--      <th scope="col">№</th>-->
                <th scope="col">КОД ОБУЧАЮЩЕГОСЯ</th>
                <th scope="col">S/O</th>
                <th scope="col">ОТКАЗ</th>
                <th scope="col">НЕТ 13 ЛЕТ</th>
                <th scope="col">НЕ ВОЗМОЖНО</th>
                <th scope="col">НЕ УЧИТЫВАТЬ</th>

                <th scope="col">ФАКТИЧЕСКАЯ ДАТА ТЕСТИРОВАНИЯ</th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(klass, index) in classes" style="height: 3.75rem" :key="index"
                :class="klass['spt_rezult_id'] ? 'bg-green' : ''" ref="">
                <td>
                  <VBtn density="compact" class="px-1 me-1" @click="blank(klass['spt_kod_kod'])">
                    Бланковый метод
                  </VBtn>
                  <VBtn color="success" v-if="$can('manage', 'sptplus')" class="px-1 me-1" density="compact"
                    @click="open(klass['spt_kod_kod'])">
                    Открыть
                  </VBtn>

                  <VBtn v-if="klass['spt_not_finished']" color="error" class="px-1" density="compact" @click="
                    refresh(klass['spt_kod_id'], klass['spt_not_finished'])
                    ">
                    Сбросить
                    <VTooltip activator="parent" location="bottom">

                      Сброс результатов для повторного прохождения тестирования
                    </VTooltip>
                  </VBtn>
                </td>

                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_npp"] }}</span>
                </td>

                <!--     <td>
                     <span class="text-base font-weight-semibold">{{ klass["spt_kod_id"] }}</span>
                   </td>-->
                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_kod_kod"] }}</span>
                </td>

                <td>
                  <v-checkbox color="success" v-model="klass['spt_kod_so']"
                    @change="soCheckClick(klass['spt_kod_id'], klass['spt_kod_so'])" hide-details></v-checkbox>
                </td>

                <td>
                  <v-checkbox v-model="klass['spt_kod_otkaz']" color="success"
                    :disabled="klass['spt_kod_no13'] || klass['spt_kod_nopos'] || klass['spt_kod_nouse']"
                    @change="otkCheckClick(klass['spt_kod_id'], klass['spt_kod_otkaz'])" hide-details></v-checkbox>
                </td>

                <td>
                  <v-checkbox v-model="klass['spt_kod_no13']" color="success"
                    :disabled="klass['spt_kod_otkaz'] || klass['spt_kod_nopos'] || klass['spt_kod_nouse']" hide-details
                    @change="no13CheckClick(klass['spt_kod_id'], klass['spt_kod_no13'])"></v-checkbox>
                </td>

                <td>
                  <v-checkbox v-model="klass['spt_kod_nopos']" color="success"
                    :disabled="klass['spt_kod_otkaz'] || klass['spt_kod_no13'] || klass['spt_kod_nouse']"
                    @change="noposCheckClick(klass['spt_kod_id'], klass['spt_kod_nopos'])" hide-details></v-checkbox>
                </td>

                <td>
                  <v-checkbox v-model="klass['spt_kod_nouse']" color="success"
                    :disabled="klass['spt_kod_otkaz'] || klass['spt_kod_no13'] || klass['spt_kod_nopos']"
                    @change="nouseCheckClick(klass['spt_kod_id'], klass['spt_kod_nouse'])" hide-details></v-checkbox>
                </td>

                <td>
                  <span class=" text-base font-weight-semibold">{{ klass["spt_rezult_date"] }}</span>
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


