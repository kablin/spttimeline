<script setup>
import { useTestingStore } from "@/views/apps/testing/useTestingStore"
import CryptoJS from 'crypto-js';

import {
  alphaDashValidator,
  ageValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'

const testingStore = useTestingStore()
const messageShow = ref(false)
const infoMessage = ref('')
const sex = ref("1")
const age = ref()
const isValidForm = ref(true)
const router = useRouter()
const rezult_array = ref([])
const kod = ref(router.currentRoute.value.params.kod)
const questions = ref([])


const fetchQuestions = () => {
  testingStore
    .getQuestions({
      type: 1,
      kod: kod.value,
    })
    .then((response) => {
      questions.value = shuffle(response.data);
      questions.value.forEach(element => {
        var rezult = {};
        rezult['id'] = element['spt_q_id_txt']
        rezult['start_date_time'] =''
        rezult['end_date_time'] =''
        rezult['value'] =0
        rezult['spt_q_text'] =element['spt_q_text']
        rezult_array.value.push(rezult)
      });

    })
    .catch((error) => {
      console.error(error);
      if (error.response.data.message) {
        infoMessage.value = error.response.data.message;
        messageShow.value = true;
      }
    });
};


fetchQuestions();



const sendForm = Form => {
  var x =  CryptoJS.AES.encrypt(JSON.stringify(rezult_array.value),kod.value).toString()
  localStorage._sytemX15 = x

  var params = {}

  params['sex'] = sex.value
  params['age'] = age.value
  params['kod'] = kod.value
  params['config_rez'] = rezult_array.value

  testingStore.sendProfile(params).then(response => {
    if (response.data.status) {
      router.push({ name: 'instruction', params: { kod: kod.value } })
    }
  }).catch(error => {
    console.error(error)
    if (error.response.data.message) {
      infoMessage.value = error.response.data.message;
      messageShow.value = true;
    }
  })

}


function shuffle(array) {
  let currentIndex = array.length, randomIndex;

  // While there remain elements to shuffle.
  while (currentIndex != 0) {

    // Pick a remaining element.
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;

    // And swap it with the current element.
    [array[currentIndex], array[randomIndex]] = [
      array[randomIndex], array[currentIndex]];
  }

  return array;
}


</script>


<template>
  <section class="  h-100 d-flex align-center justify-center">
    <v-dialog v-model="messageShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title></v-card-title>
        <v-card-text>
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto " @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <VContainer class="  h-100 d-flex align-center justify-center testing-process">
      <VCard class="overflow-visible">
        <VRow class="mx-0 ">
          <VCol cols="12" md="5" class="py-16 d-flex align-center justify-center">
            <VImg min-width="220" max-width="220" src="/images/anketa.png" class=" " />
          </VCol>
          <VCol cols="12" md="7" class=" py-16  d-flex align-center justify-center">
            <div class="overflow-visible mx-md-6  px-md-5">
              <v-card-title class="mb-10">Анкета участника</v-card-title>
              <v-form @submit.prevent="sendForm" class="mb-3" method="post" v-model="isValidForm" action="/formAction">
                <VTextField name="age" :rules="[requiredValidator, ageValidator]" clearable
                  label="Укажите свой возраст" variant="outlined" v-model="age" />

                <v-radio-group v-model="sex" name="sex" inline label="Пол" class="mt-5">
                  <v-radio label="Мужской" value="1"></v-radio>
                  <v-radio label="Женский" value="2"></v-radio>
                </v-radio-group>

                <v-btn color="primary" block variant="flat" type="submit" :disabled="!isValidForm"
                  class="mt-10">Продолжить</v-btn>
              </v-form>
            </div>
          </VCol>
        </VRow>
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


.testing-process {
  .v-card-title {
    white-space: unset;
  }
}



body {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;

}

.v-application {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;

}
</style>
