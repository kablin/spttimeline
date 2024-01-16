<script setup>

import { useSelfMonitoringStore } from '@/views/apps/selfmonitoring/selfmonitoringStore'
import Chart from '@/pages/apps/selfmonitoring/AreaChart.vue'



const selfmonitoringStore = useSelfMonitoringStore()

const router = useRouter()

const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)


const data = ref({})




const messageShow = ref(false)
const infoMessage = ref('')



const fetchData = () => {
  selfmonitoringStore.fetchData({

  }).then(response => {
    data.value = response.data

  }).catch(error => {
    console.error(error)
  })

}


//watchEffect(fetchData)



</script>

<template >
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


    <VCard min-height="617">
      <VCardTitle class="">
        Результаты заполнения чек-листа самообследования
      </VCardTitle>
      <VCardSubtitle class="">
        Результаты представлены по блокам
      </VCardSubtitle>
      <VCardText>
        <Chart />
      </VCardText>
      <VCardText>
        <p class="text-h6"> 4 группа: от 2 до 45 баллов </p>
        критический уровень организации профилактической работы. В школе не выстроена система профилактической работы.
        Требуется организационно-методическая помощь и кризисное управление
      </VCardText>

    </VCard>



    <VCard class="mt-10">

      <VCardText class="d-flex">
        <VBtn class="ms-auto" color="success">Скачать чек-лист</VBtn>
      </VCardText>
      <VCardText>

        <VTable class="text-no-wrap">
          <!-- 👉 table head -->
          <thead>
            <tr>
              <th>Блок </th>
              <th>Набрано </th>
              <th>Прогресс заполнения </th>
            </tr>
          </thead>
          <!-- 👉 table body -->
          <tbody>
            <tr>
              <td>
                <span class="">Локальные акты, функциональные обязанности</span>
                <p class="text-disabled">max- 51 баллов</p>
              </td>

              <td>
                <span class="">43</span>
              </td>

              <td>
                <template v-if="10 == 0">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="none"  height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 <= 85">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="error" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 < 100">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="warning" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else>
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="success" height="5" rounded class=""></v-progress-linear>
                </template>
              </td>
            </tr>
            <tr>
              <td>
                <span class="">Рабочая документация (программы, планы)</span>
                <p class="text-disabled">max- 38 баллов</p>
              </td>

              <td>
                <span class="">24</span>
              </td>

              <td>
                <template v-if="10 == 0">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="none"  height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 <= 85">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="error" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 < 100">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="warning" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else>
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="success" height="5" rounded class=""></v-progress-linear>
                </template>
              </td>
            </tr>

            <tr>
              <td>
                <span class="">Организация социально-профилактической работы </span>
                <p class="text-disabled">max- 14 баллов</p>
              </td>

              <td>
                <span class="">12</span>
              </td>

              <td>
                <template v-if="10 == 0">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="none"  height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 <= 85">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="error" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 < 100">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="warning" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else>
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="success" height="5" rounded class=""></v-progress-linear>
                </template>
              </td>
            </tr>

            <tr>
              <td>
                <span class="">Организация индивидуальной профилактической работы </span>
                <p class="text-disabled">max- 30 баллов</p>
              </td>

              <td>
                <span class="">34</span>
              </td>

              <td>
                <template v-if="10 == 0">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="none"  height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 <= 85">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="error" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 < 100">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="warning" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else>
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="success" height="5" rounded class=""></v-progress-linear>
                </template>
              </td>
            </tr>

            <tr>
              <td>
                <span class="">Эффективность управленческой деятельности</span>
                <p class="text-disabled">max- 5 баллов</p>
              </td>

              <td>
                <span class="">2</span>
              </td>

              <td>
                <template v-if="10 == 0">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="none"  height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 <= 85">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="error" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else-if="10 < 100">
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="warning" height="5" rounded class=""></v-progress-linear>
                </template>
                <template v-else>
                  <span class="text-disabled ms-3"> 10%</span>
                  <v-progress-linear color="success" height="5" rounded class=""></v-progress-linear>
                </template>
              </td>
            </tr>

          </tbody>

        </VTable>


      </VCardText>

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



.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}
</style>
