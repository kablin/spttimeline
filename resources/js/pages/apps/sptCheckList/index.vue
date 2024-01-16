<script setup>
import AddNewTesting from "@/pages/apps/testresults/AddNewTesting.vue"
import { usesptCheckListStore } from "@/views/apps/sptCheckList/sptCheckListStore"
import { avatarText } from "@core/utils/formatters"

const checkListStore = usesptCheckListStore()


const router = useRouter()

const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")
const listData = ref({})
const resultData = ref({})

const fetchData = () => {
  checkListStore
    .getList({
    })
    .then((response) => {
      listData.value = response.data
      response.data.answers.forEach(element => {
        if (element.spt_check_status=='1')
        resultData.value[element.spt_check_question] = true
      });
    })
    .catch((error) => {
      console.error(error)
    })


}

watchEffect(fetchData)


const saveData = () => {
  checkListStore.storeList(resultData.value).then(response => {
    infoMessage.value = "Данные сохранены"
    messageShow.value = true
    fetchData()
  }).catch(error => {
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
        <VCard>

          <VTable class=" bordered-table">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th>№</th>
                <th>Контрольная дата</th>
                <th>Вопрос</th>
                <th>Ответ</th>
                <th>Дата ответа</th>

              </tr>

            </thead>
            <!-- 👉 table body -->
            <tbody v-if="listData.questions">
              <tr v-for="(data, index) in listData.questions" style="height: 3.75rem" :key="index">
                <td> {{ data['spt_check_question_npp'] }} </td>
                <td> {{ data['spt_check_question_control_date'] }} </td>
                <td> {{ data['spt_check_question_main'] }} </td>
                <td> <v-checkbox v-model="resultData[data.spt_check_question_id]"></v-checkbox> </td>

                <td>  {{ listData.answers?.find(o => o['spt_check_question'] === Number(data.spt_check_question_id))?.spt_check_date  }}  </td>
              </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!listData?.questions?.length">
              <tr>
                <td colspan="30" class="text-center">Нет данных</td>
              </tr>
            </tfoot>
          </VTable>

          <VCardActions>
            <VBtn type="" variant="flat" color="success" @click="saveData" class="ma-3 mt-10 me-10 ms-auto"> Сохранить </VBtn>
          </VCardActions>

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

