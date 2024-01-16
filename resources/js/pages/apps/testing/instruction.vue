<script setup>
import { useTestingStore } from "@/views/apps/testing/useTestingStore"

import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'

const testingStore = useTestingStore()
const messageShow = ref(false)
const infoMessage = ref('')
const router = useRouter()
const kod = ref(router.currentRoute.value.params.kod)




const sendForm = Form => {

  router.push({ name: 'testing', params: { kod: kod.value } })

  /*testingStore.testCode(params).then(response => {
    if (response.data.status)
    {
     infoMessage.value= response.data.status
     messageShow.value = true
    }
  }).catch(error => {
    console.error(error)
  })*/



}




</script>


<template>
  <section class="  h-100 d-flex align-center justify-center">
    <v-dialog v-model="messageShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title></v-card-title>
        <v-card-text class="text-center">
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto " @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>


    <VContainer class="  h-100 d-flex align-center justify-center">
      <VCard class="overflow-visible">
        <v-card-title class="mb-10" align="center" justify="center">Инструкция</v-card-title>
        <v-card-text class="text-center">
          Вам будет предложен ряд утверждений. Внимательно прочитайте их, оценивая каждое утверждение как неверное или
          верное по отношению к вам, используя шкалу от <b>1</b> (утверждение абсолютно неверно) до <b>10</b> (утверждение абсолютно
          верно).
          Вы можете проходить тест с комфортной для себя скоростью. Не стоит торопиться, но и не нужно долго думать над
          ответом на вопрос. Верный ответ тот, который первый «пришел в голову».
        </v-card-text>
        <v-row>
          <v-col align="center" justify="center">
            <v-btn color="primary" @click.prevent="sendForm" variant="flat" type="submit" class="mt-5 mb-5  ">Приступить к
              тестированию</v-btn>
          </v-col>
        </v-row>
      </VCard>
    </VContainer>

  </section>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
</route>


<style lang="scss">
body {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;

}

.v-application {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;

}
</style>
