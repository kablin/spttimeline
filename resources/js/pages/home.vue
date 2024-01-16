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
const code = ref('')
const messageShow = ref(false)
const infoMessage = ref('')
const router = useRouter()
const isValidForm = ref(true)

const sendForm = Form => {

  var params = {}

  params['kod'] = code.value.trim()
  testingStore.testCode(params).then(response => {
    if (response.data.kod_status === "1") {
      router.push({ name: 'profile', params: { kod: code.value.trim() } })
    }
    else {

      infoMessage.value = response.data.status
      messageShow.value = true
    }
  }).catch(error => {
    console.error(error)
  })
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
          <VCol cols="12" md="7" class=" py-16 d-flex align-center justify-center">
            <div class="overflow-visible mx-md-16  px-2">
              <v-card-title class="mb-16">Для начала тестирования введите свой код</v-card-title>
              <v-form @submit.prevent="sendForm" min-width="100%" method="post" v-model="isValidForm"
                action="/formAction">
                <VTextField name="code" :rules="[requiredValidator]" clearable label="Введите свой id" variant="outlined"
                  v-model="code" />
                <v-btn color="primary" block variant="flat" type="submit" :disabled="!isValidForm"
                  class="mt-10">Начать</v-btn>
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
  redirectToDashboard: true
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
