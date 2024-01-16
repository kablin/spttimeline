<script setup>
import { useklasCardStore } from "@/views/apps/testresults/klassCardStore";

import {
  alphaDashValidator,
  ageValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'

const klassCardStore = useklasCardStore()
const router = useRouter()
const infoShow = ref(false)
const infoMsg = ref("")
const rezult_array = ref([])
const questions = ref([])
const sex = ref("1")
const age = ref()
const refVForm = ref()
const method = ref(1)

const fetchQuestions = () => {
  klassCardStore
    .getQuestions({
      kod: router.currentRoute.value.params.personid,
    })
    .then((response) => {
      //console.log(response.data)
      questions.value = response.data.data

      if (!questions.value.status) {
        questions.value.forEach((element) => {
          var rezult = {}
          if (element["spt_q_id_txt"])
            rezult["id"] = element["spt_q_id_txt"]
          else
            rezult["id"] = element["id"]
          rezult["start_date_time"] = ""
          rezult["end_date_time"] = ""
          rezult["value"] = element['value']
          rezult["spt_q_text"] = element["spt_q_text"]
          rezult_array.value.push(rezult)
        })

        age.value = response.data.anketa['vozrast']
        method.value = response.data.anketa['metod']
        response.data.anketa['sex'] === null ? sex.value = '1' : sex.value = response.data.anketa['sex']

      }
    })
    .catch((error) => {
      console.error(error)
      if (error.response.data.message) {
        infoMsg.value = error.response.data.message
        infoShow.value = true
      }
    })
}

fetchQuestions()

watchEffect(() => {
  questions.value
})

const saveData = () => {
  var finished = true
  var error = false
  rezult_array.value.forEach((element) => {
    if (!element.value) finished = false
    if (!element.id) error = true
    element.end_date_time = new Date().toLocaleString("ru-RU")
    element.start_date_time = new Date().toLocaleString("ru-RU")
  })

  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {
      var params = {}

      params['time_begin'] = new Date().toLocaleString("ru-RU")
      params['time_end'] = new Date().toLocaleString("ru-RU")
      params['kod'] = router.currentRoute.value.params.personid
      params['final_rez'] = rezult_array.value
      params['finished'] = finished

      params['anketa'] = {}
      params['anketa']['age'] = age.value
      params['anketa']['sex'] = sex.value

      if (!error)
        klassCardStore.sendRezult(params).then(response => {
          if (response.data.rez_status) {
            infoMsg.value = response.data.rez_status
            infoShow.value = true;
          }

        }).catch(error => {
          console.error(error)
          if (error.response.data.message) {
            infoMsg.value = error.response.data.message
            infoShow.value = true
          }
        })
      else {
        infoMsg.value = "Ошибка сохранения результата"
        infoShow.value = true

      }

    }

  })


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
      <VCol cols="9">
        <VCard>
          <VCardTitle v-if="questions.status">
            {{ questions.status }}
          </VCardTitle>


          <!--VCardText class="d-flex flex-wrap flex-column py-4">
            <p>Дата проведения СПТ:</p>
          </VCardText-->

          <VCardText class="px-10">
            <VForm @submit.prevent="onSubmit" ref="refVForm">
              <VTextField name="age" :rules="[requiredValidator, ageValidator]" clearable label="Укажите свой возраст"
                variant="outlined" v-model="age" />

              <v-radio-group v-model="sex" name="sex" inline label="Пол" class="mt-5">
                <v-radio label="Мужской" value="1"></v-radio>
                <v-radio label="Женский" value="2"></v-radio>
              </v-radio-group>
            </VForm>

          </VCardText>
          <VCardText class="d-flex flex-wrap py-4 mt-15 gap-4 blank" v-if="!questions.status">
            <VTable class="text-no-wrap">
              <!-- 👉 table head -->
              <thead>
                <tr>
                  <th scope="col">№ П/П</th>
                  <th scope="col">Вопросы</th>
                  <th scope="col" class="">1</th>
                  <th scope="col">2</th>
                  <th scope="col">3</th>
                  <th scope="col">4</th>
                  <th scope="col" class="">5</th>
                  <th scope="col">6</th>
                  <th scope="col" class="">7</th>
                  <th scope="col">8</th>
                  <th scope="col" class="">9</th>
                  <th scope="col" class="">10</th>
                </tr>
              </thead>
              <!-- 👉 table body -->
              <tbody>
                <tr v-for="(question, index) in questions" style="height: 3.75rem" :key="index" ref="">
                  <td>{{ index + 1 }}</td>

                  <td>
                    <p style="white-space: break-spaces">
                      {{ question["spt_q_text"] }}
                    </p>
                  </td>

                  <td colspan="10" class="px-0">
                    <v-radio-group :readonly="!rezult_array[index]['id']" v-model="rezult_array[index]['value']"
                      name="answer" inline class="">
                      <v-radio v-for="i in 10" :key="i" :value="i" color="error" class="ms-1 me-0"></v-radio>
                    </v-radio-group>
                  </td>
                </tr>
              </tbody>
            </VTable>
          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="3">
        <VCard class="d-flex flex-column">
          <!-- 👉 Export button -->

          <VBtn class="ma-3" @click="router.go(-1)"> Назад </VBtn>

          <VBtn class="ma-3" color="secondary"> Скачать </VBtn>

          <VBtn class="ma-3" color="secondary"> Распечатать </VBtn>
          <VBtn class="ma-3" color="success" @click="saveData" v-if="!questions.status && method != 1"> Сохранить </VBtn>
        </VCard>
      </VCol>
    </VRow>
  </section>
</template>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem;
}

.text-capitalize {
  text-transform: capitalize;
}

.bg-green {
  background-color: rgba(166, 240, 166, 0.692);
}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}

.blank {
  .v-radio .v-icon {
    color: #6f67ec;
  }

  .v-icon {
    border: 4px solid;
  }

  .th {
    padding: 0px !important;
  }

  .v-selection-control--dirty .v-icon {
    color: #f06767 !important;
    border: none;
  }
}
</style>
