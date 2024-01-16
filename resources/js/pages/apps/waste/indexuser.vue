<script setup>

import { useWasteStore } from "@/views/apps/waste/wasteStore"
import { avatarText } from "@core/utils/formatters"
import axios from '@axios'



const wasteStore = useWasteStore()


const router = useRouter()
const rowPerPage = ref(30)
const currentPage = ref(1)
//const totalPage = ref(1)
//const totalRows = ref(0)
const data = ref([])
const dates = ref({})

const adr = ref("")

const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")
const access = ref(0)




const fetchData = () => {
  wasteStore
    .fetchData({
      //perPage: rowPerPage.value,
      //currentPage: currentPage.value,
    })
    .then((response) => {

      data.value = response.data
      //console.log(data.value)
      // totalPage.value = response.data.last_page
      // totalRows.value = response.data.total
      //   console.log(response)
    })
    .catch((error) => {
      console.error(error)
    })

}




watchEffect(fetchData)


const getWatersAdr = () => {
  wasteStore
    .getWatersAdr({

    })
    .then((response) => {
      adr.value = response.data.adres
      access.value = response.data.access
    })
    .catch((error) => {
      console.error(error)
    })

}

getWatersAdr()


/*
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
*/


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



const saveplanDate = (index) => {
  wasteStore
    .saveplanDate({
      FTYPE: data.value[index].FTYPE,
      F4DATE: dates.value[index],
      F4DEL: 0,
    })
    .then((response) => {
      fetchData()
      infoMessage.value = response.data['status']
      messageShow.value = true
    })
    .catch((error) => {
      console.error(error)
    })


}

const delplanDate = (index) => {
  wasteStore
    .saveplanDate({
      FTYPE: data.value[index].FTYPE,
      F4DATE: '',
      F4DEL: 1,
    })
    .then((response) => {
      fetchData()
      infoMessage.value = response.data['status']
      messageShow.value = true
    })
    .catch((error) => {
      console.error(error)
    })

}

const saveLink = (index) => {
  if (data.value[index].F6L)
    wasteStore
      .saveLink({
        F6LINK: data.value[index].F6L,
        FTYPE: data.value[index].FTYPE,
      })
      .then((response) => {
        fetchData()
        infoMessage.value = response.data['status']
        messageShow.value = true
      })
      .catch((error) => {
        console.error(error)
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
        <VCard :title="adr">
          <v-card-text>
            Методист отдела взаимодействия с образовательными организациями<br>
            <br>
            КАЛИНОВА ОЛЬГА ИГОРЕВНА<br>
            8 (916) 621-80-43
          </v-card-text>
        </VCard>
        <VCard>
          <!--VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

          </VCardText-->

          <VDivider />

          <VTable v-if='access' class="text-no-wrap_">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col">Пункт</th>
                <th> Учебный год</th>
                <th scope="col">Критерий</th>
                <th scope="col">План</th>
                <th scope="col">Получены рекомендации</th>
                <th scope="col">Результаты</th>
                <th scope="col">Подтверждение </th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(element, index) in data" style="height: 3.75rem" :key="index">
                <td>
                  <span class="text-base font-weight-semibold">{{ element.F1 }}</span>
                </td>
                <td>
                  <span class="text-base font-weight-semibold">{{ element.F2 }}</span>
                </td>
                <td>
                  <span class="text-base font-weight-semibold">{{ element.F3 }}</span>
                </td>
                <td v-if="element.F4 == 0" class="py-3">

                  <VTextField v-model="dates[index]" type="date" label="Плановая дата" />

                  <VBtn variant="flat" size="small" class="w-100 my-2" color="primary" @click="saveplanDate(index)">
                    Сохранить
                    <br>плановую дату
                  </VBtn>
                </td>
                <td v-else class="py-2">
                  <div class="d-flex">
                    <VChip color="success" size="small" text="" class="center-text  mx-auto py-0">
                      выполнено
                    </VChip>
                  </div>
                  <div class="text-center">план передан:</div>
                  <div class=" text-center" v-if="element.F4D">{{ new Date(element.F4D).toLocaleDateString('ru-Ru') }}
                  </div>

                  <VBtn variant="flat" size="small" class="w-100 my-2" color="error" @click="delplanDate(index)"> Удалить
                    дату </VBtn>
                </td>

                <td>
                  <template v-if="element.F5 == 1">
                    <div class="d-flex">
                      <VChip color="success" size="small" text="" class="center-text  mx-auto py-0">
                        подтверждено 
                      </VChip>
                    </div>
                    <div class="text-center">Дата отметки:</div>
                    <div class=" text-center" v-if="element.F5D">{{ new Date(element.F5D).toLocaleDateString('ru-Ru') }}
                    </div>
                  </template>
                </td>
                <td>
                  <template v-if="element.F5 == 1">
                    <div v-if="element.F4 == 1 && $can('manage', 'all')">

                      <VTextField v-model="element.F6L" label="Ссылка на документ" />

                      <VBtn variant="flat" size="small" class="w-100 my-2" color="primary" @click="saveLink(index)">
                        Сохранить
                      </VBtn>

                    </div>

                    <div class="d-flex" v-if="element.F6D">
                      <VChip color="success" size="small" text="" class="center-text  mx-auto py-0">
                        выполнено
                      </VChip>
                    </div>
                    <div class="text-center" v-if="element.F6D">Дата отметки:</div>
                    <div class=" text-center" v-if="element.F6D">{{ new Date(element.F6D).toLocaleDateString('ru-Ru') }}
                    </div>

                  </template>

                </td>

                <td>
                  <template v-if="element.F7 == 1">
                    <div class="d-flex">
                      <VChip color="success" size="small" text="" class="center-text  mx-auto py-0">
                        подтверждено 
                      </VChip>
                    </div>
                    <div class="text-center">Дата отметки:</div>
                    <div class=" text-center">{{ element.F7D }}</div>
                  </template>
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

          <VCardText v-else>
            <h2>Раздел не доступен</h2>

          </VCardText>
          <VDivider />

          <!--VCaраздел не доступенrdText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
              {{ paginationData }}
            </span>

            <VPagination v-if="data" v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
             />
          </VCardText-->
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

