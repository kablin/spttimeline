<script setup>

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
const klassData = ref([])



const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")

const fetchResults = () => {

  testResultsStore
    .fetchResults({
      spt_klass_id: router.currentRoute.value.params.klassid,
    })
    .then((response) => {
      klassData.value = response.data
    })
    .catch((error) => {
      console.error(error)
    })

}


watchEffect(fetchResults)

const getResultTable = () => {

  testResultsStore
    .getKlassResultTable({
      spt_klass_id: router.currentRoute.value.params.klassid,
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

watchEffect(getResultTable)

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



const getReport = (id) => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/rezult/getSptRezKodeXlsx?'+ new URLSearchParams({
    spt_kod_kod: id,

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
          <VCardTitle class="text-primary">
            РЕЗУЛЬТАТ ТЕСТИРОВАНИЯ ПО КЛАССУ
          </VCardTitle>
          <VCardText>
            <VRow>
              <VCol cols="6" class="">
                <div class="my-3"><span> №ОО – {{ klassData['oo_name'] }}</span></div>
                <div class="my-3"><span>Адрес – {{ klassData['oo_adres'] }}</span></div>
                <div class="my-3"><span>Класс – {{ klassData['klass_name'] }}</span></div>
                <div class="my-3"><span>Учебный год - {{klassData['year_name'] }}</span></div>




              </VCol>
              <VCol cols="3">
                <!--VCard border flat class="rounded-lg">
                  <VCardTitle>
                    Результат
                  </VCardTitle>
                  <VCardText>
                    1. ВРП
                    <sup>?
                      <VTooltip activator="parent" location="top">
                        1. ВРП
                      </VTooltip>
                    </sup>
                  </VCardText>
                  <VCardText>
                    2. Низкая вероятность
                    <sup>?
                      <VTooltip activator="parent" location="top">
                        2. Низкая вероятность
                      </VTooltip>
                    </sup>
                  </VCardText>
                  <VCardText>
                    3. Средняя вероятность
                    <sup>?
                      <VTooltip activator="parent" location="top">
                        3. Средняя вероятность
                      </VTooltip>
                    </sup>
                  </VCardText>
                  <VCardText>
                    4. Высокая вероятность
                    <sup>?
                      <VTooltip activator="parent" location="top">
                        4. Высокая вероятность
                      </VTooltip>
                    </sup>
                  </VCardText>

                </VCard-->

              </VCol>
              <VCol cols="3" class="">
                <!--VBtn variant="outlined" block color="secondary" prepend-icon="tabler-screen-share" class="">
                  Экспорт в xls
                </VBtn>
                <VBtn variant="outlined" block color="secondary" prepend-icon="tabler-screen-share" class="my-3">
                  Экспорт в pdf
                </VBtn-->
                <VBtn variant="flat" block color="success" @click="router.go(-1)">
                  Назад
                </VBtn>

              </VCol>
            </VRow>

          </VCardText>

          <VDivider />

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

          </VCardText>

          <VTable class="text-no-wrap_">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col">П/П</th>
                <th scope="col">ID</th>
                <th scope="col">Пол</th>
                <th scope="col">Возраст</th>

                <th scope="col">Рискогенность</th>
                <th scope="col">Признак</th>
                <th scope="col">Результат</th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(klass, index) in classes" style="height: 3.75rem" :key="index">

                <td>
                  {{ klass['spt_npp'] }}
                </td>
                <td>
                  {{ klass['spt_kod_kod'] }}
                </td>

                <td>
                  {{ klass['spt_rezult_sex']==1 ? "М": 'Ж' }}
                </td>
                <td>
                  {{ klass['spt_rezult_vozrast'] }}
                </td>

                <td>
                  {{ klass['risk'] }}
                </td>
                <td>
                  {{ klass['spt_kod_so']==1 ? "S/O": '' }}
                  {{ klass['spt_kod_no13']==1 ? "Нет 13": '' }}
                  {{ klass['spt_kod_otkaz']==1 ? "Отказ": '' }}
                  {{ klass['spt_kod_nopos']==1 ? "Невозможно": '' }}
                  {{ klass['spt_kod_nouse']==1 ? "Не учитывать": '' }}
                </td>
                <td>
                  <VBtn icon size="x-small" color="default" variant="text" @click="getReport(klass['spt_kod_kod'])">
                    <VIcon size="22" icon="material-symbols:download" />
                  </VBtn>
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

            <VPagination v-if="classes" v-model="currentPage" size="small" :total-visible="5" :length="totalPage" />
          </VCardText>
        </VCard>
      </VCol>
    </VRow>

    <VCard class="mt-12">
      <VCardTitle class="text-primary">

        ИТОГ ПО КЛАССУ
      </VCardTitle>

      <VRow>
        <VCol cols="4" class="px-10 pb-10 pt-6">
          <VTable class="" style="background-color: #F3F2F7;">
            <tbody>
              <tr>
                <td>
                  Обучающихся
                </td>
                <td>
                  {{ klassData['d_count'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Приняли участие
                </td>
                <td>
                  {{ klassData['d_prin'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Оформили отказ
                </td>
                <td>
                  {{ klassData['d_otk'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Нет 13 лет
                </td>
                <td>
                  {{ klassData['d_no13'] }}
                </td>
              </tr>
              <tr>
                <td>
                  В плане
                </td>
                <td>
                  {{ klassData['d_plan'] }}
                </td>
              </tr>
            </tbody>
          </VTable>
        </VCol>

        <VCol cols="4" class="px-10 pb-10 pt-6">
          <VTable class="" style="background-color: #F3F2F7;">
            <tbody>
              <tr>
                <td colspan="2" class="text-primary">
                  Результаты
                </td>

              </tr>
              <tr>
                <td>
                  ВРП
                </td>
                <td>
                  {{ klassData['dr_1'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Низкая вероятность
                </td>
                <td>
                  {{ klassData['dr_2'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Средняя вероятность
                </td>
                <td>
                  {{ klassData['dr_3'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Высокая вероятность
                </td>
                <td>
                  {{ klassData['dr_4'] }}
                </td>
              </tr>
              <tr>
                <td>
                  Высочайшая вероятност
                </td>
                <td>
                  {{ klassData['dr_5'] }}
                </td>
              </tr>


            </tbody>
          </VTable>


        </VCol>

        <VCol cols="4">

        </VCol>


      </VRow>

    </VCard>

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
</style>


<route lang="yaml">
  meta:
    action: manage
    subject: spt
</route>
