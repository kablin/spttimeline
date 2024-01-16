<script setup>
import { useTestingStore } from "@/views/apps/testing/useTestingStore";
import CryptoJS from 'crypto-js';

const router = useRouter()
const testingStore = useTestingStore()
const kod = ref(router.currentRoute.value.params.kod)
const messageShow = ref(false)
const infoMessage = ref("")
const answer = ref()
const waiting = ref(false)
//const canva = ref()
const images = ref([])

let observer = null
let observerIMG = null
let target = document.getElementById('Q')
let mutationList = {}
let options = {
  subtree: true,
  childList: true,
  attributes: true,
  characterData: true,

}

onMounted(() => {
  observer = new MutationObserver((mutationList, observer) => {
    testcurrent()
  });

  observerIMG = new MutationObserver((mutationList, observer) => {
    testImage()
  });

  observer.observe(document.getElementById('Q'), options)
  observerIMG.observe(document.getElementById('image'), options)

  getImages()

});

onUnmounted(() => observer && observer.disconnect())



const questions = ref([])
const current = ref(0)
const miss_circle = ref(false)
const miss_count = ref(0)
const answered_count = ref(0)
const new_count = ref(0)

const progress = ref(0)

const previos_miss_index = ref(-1)
const next_miss_index = ref(-1)

const time_begin = ref('')
const time_end = ref('')
const globalError = ref(false)

const hackValue = ref(0)
const hackCount = ref(0)


const fetchQuestions = () => {

  var x = ""
  if (localStorage._sytemX13) {
    const tstbytes = CryptoJS.AES.decrypt(localStorage._sytemX13, router.currentRoute.value.params.kod)
    x = tstbytes.toString(CryptoJS.enc.Utf8)
  }


  if (x === router.currentRoute.value.params.kod && localStorage._sytemY15) {
    const oldval = CryptoJS.AES.decrypt(localStorage._sytemY15, router.currentRoute.value.params.kod)
    questions.value = JSON.parse(oldval.toString(CryptoJS.enc.Utf8))
    const tmbytes = CryptoJS.AES.decrypt(localStorage._sytemT13, router.currentRoute.value.params.kod)
    current.value = questions.value.findIndex(x => x.testing_answered === false && x.testing_miss === false)
    if (current.value < 0) current.value = 0
    answer.value = questions.value[current.value]['testing_answer']


  }
  else {
    const bytes = CryptoJS.AES.decrypt(localStorage._sytemX15, router.currentRoute.value.params.kod)
    questions.value = JSON.parse(bytes.toString(CryptoJS.enc.Utf8))

    questions.value.forEach(element => {
      element['testing_answered'] = false
      element['testing_answer'] = 0
      element['testing_miss'] = false
      element['start_date_time'] = ''
      element['end_date_time'] = ''
    })

    time_begin.value = new Date().toLocaleString("ru-RU")
    questions.value[0]['start_date_time'] = new Date().toLocaleString("ru-RU")
  }

  if (questions.value.length === 0) globalError.value = true


  x = CryptoJS.AES.encrypt(kod.value, kod.value).toString()
  localStorage._sytemX13 = x

  x = CryptoJS.AES.encrypt(time_begin.value, kod.value).toString()
  localStorage._sytemT13 = x


}


function getImages() {

  images.value = []
  var cnv = document.createElement('canvas')


  var tCtx = cnv.getContext('2d')
  var container = document.getElementById('cntr').offsetWidth - 50
  cnv.width = container
  if (container > 450)
    cnv.height = 180
  else cnv.height = 250
  questions.value.forEach(element => {
    images.value.push(wrapText(cnv, element.spt_q_text, 20, 40, container, 25))
  })

  cnv.remove()

}


function wrapText(cnv, text, marginLeft, marginTop, maxWidth, lineHeight) {
  var context = cnv.getContext('2d')
  context.clearRect(0, 0, cnv.width, cnv.height)
  context.fillStyle = "rgba(0, 0, 0, 0.8)"
  context.font = "bold 16pt Public Sans"
  var words = text.split(" ")
  var currleft = 0
  var countWords = words.length
  var line = ""
  for (var n = 0; n < countWords; n++) {
    var testLine = line + words[n] + " "
    var testWidth = context.measureText(testLine).width;
    if (testWidth > maxWidth) {
      currleft = Math.floor((maxWidth - context.measureText(line).width) / 2)
      context.fillText(line, currleft, marginTop)
      line = words[n] + " "
      marginTop += lineHeight
    }
    else {
      line = testLine
    }
  }
  currleft = Math.floor((maxWidth - context.measureText(line).width) / 2)
  context.fillText(line, currleft, marginTop)
  return context.canvas.toDataURL()
}



try {
  fetchQuestions()
}
catch
{
  globalError.value = true
}





watchEffect(() => {
  if (questions.value.length)
    miss_count.value = questions.value.filter(v => v.testing_miss === true).length
})

watchEffect(() => {
  if (questions.value.length)
    answered_count.value = questions.value.filter(v => v.testing_answered === true).length
})

watchEffect(() => {

  if (questions.value.length)
    new_count.value = questions.value.filter(v => v.testing_answered === false && v.testing_miss === false).length

})

watchEffect(() => {
  if (questions.value.length)
    progress.value = Math.round((100 / questions.value.length) * answered_count.value)
})


watchEffect(() => {
  if (questions.value.length) {
    const tmp = questions.value.filter((v, index) => v.testing_miss === true && index > current.value)
    if (tmp.length) {
      next_miss_index.value = questions.value.findIndex(x => x.id === tmp[0]['id'])
    }
    else next_miss_index.value = -1
  }
})


watchEffect(() => {
  if (questions.value.length) {
    const tmp = questions.value.filter((v, index) => v.testing_miss === true && index < current.value)
    if (tmp.length) {
      const el = tmp.pop()
      previos_miss_index.value = questions.value.findIndex(x => x.id === el['id'])
    }
    else previos_miss_index.value = -1
  }
})


const testcurrent = () => {

 
  if (document.getElementById('Q') && questions.value[current.value] && (document.getElementById('Q').innerText.toString().trim() !== questions.value[current.value].spt_q_text.toString().trim())) {
    var params = {}

    params['kod'] = kod.value
    params['data']={}
    params['data']['userAgent'] = navigator.userAgent
    params['data']['scripts'] = getScriptList()
    params['bad_text'] = document.getElementById('Q').innerText.toString()
    params['good_text'] = questions.value[current.value].spt_q_text.toString()
    params['id'] = questions.value[current.value].id
    testingStore.sendError(params).then(response => {
      // document.getElementById('Q').innerText = questions.value[current.value].spt_q_text
    }).catch(error => {
      console.error(error)
    })
  }

}



const testImage = () => {
  if (document.getElementById('image') && images.value[current.value] && (document.getElementById('image').src !== images.value[current.value])) {
    var params = {}
    params['kod'] = kod.value
    params['data'] = {}
    params['data']['userAgent'] = navigator.userAgent
    params['bad_text'] = 'IMAGE ALERT'
    params['good_text'] = questions.value[current.value].spt_q_text.toString()
    params['id'] = questions.value[current.value].id
    testingStore.sendError(params).then(response => {
      // document.getElementById('Q').innerText = questions.value[current.value].spt_q_text
    }).catch(error => {
      console.error(error)
    })
  }

}

const getScriptList = () => {
  var s = document.getElementsByTagName('SCRIPT')
  var result={}
  for (var i = 0; i < s.length; i++) {
    if (s.item(i).src) result[i] = s.item(i).src
    else result[i] = s.item(i).text
  }
  return result

}



const missCurrent = () => {



  questions.value[current.value]['testing_miss'] = true

  if (miss_circle.value === true) {
    if (next_miss_index.value >= 0) {
      current.value = next_miss_index.value
      answer.value = questions.value[current.value]['testing_answer']
    }
    else endmissCircle()

  }
  else {
    if (current.value < questions.value.length - 1) current.value++
    answer.value = 0
    if (questions.value[current.value]['testing_answered'] === true)
      answer.value = questions.value[current.value]['testing_answer']
  }

}

const missCircle = () => {
  if (miss_count.value > 0) {
    miss_circle.value = true
    current.value = questions.value.findIndex(x => x.testing_miss === true)
    answer.value = 0
  }
}


const endmissCircle = () => {
  miss_circle.value = false
  answer.value = 0

  if (new_count.value > 0) {
    current.value = (questions.value.findIndex(x => x.testing_miss === false && x.testing_answered === false))
  }

}



const previos = (value) => {

  if (miss_circle.value === true) {
    if (previos_miss_index.value >= 0) {
      current.value = previos_miss_index.value
      answer.value = questions.value[current.value]['testing_answer']
    }
  }
  else {
    current.value--
    answer.value = questions.value[current.value]['testing_answer']
  }
}

const next = (value) => {

  if (!answer.value) return

  if (!questions.value[current.value]['testing_answered']) {
    if (hackValue.value == answer.value) {
      hackCount.value++
    }
    else hackCount.value = 0

    hackValue.value = answer.value
    waiting.value = true
    setTimeout(() => {
      waiting.value = false
    }, 2000)
  }

  if (hackCount.value >= 12) {
    resetAll()
    return
  }

  questions.value[current.value]['testing_miss'] = false
  questions.value[current.value]['testing_answered'] = true
  questions.value[current.value]['testing_answer'] = answer.value
  questions.value[current.value]['end_date_time'] = new Date().toLocaleString("ru-RU")
  answer.value = 0

  if (miss_circle.value === true) {
    if (next_miss_index.value >= 0) {
      current.value = next_miss_index.value
      answer.value = questions.value[current.value]['testing_answer']
    }
    else endmissCircle()

  }
  else {
    if (current.value < questions.value.length - 1)
      current.value++
    if (questions.value[current.value]['testing_answered'] === true)
      answer.value = questions.value[current.value]['testing_answer']
    else questions.value[current.value]['start_date_time'] = new Date().toLocaleString("ru-RU")

    if (current.value === questions.value.length - 1 && miss_count.value > 0) missCircle()

  }

  const x = CryptoJS.AES.encrypt(JSON.stringify(questions.value), kod.value).toString()
  localStorage._sytemY15 = x;


  if (questions.value.filter(v => v.testing_answered === true).length === questions.value.length) sendRezults()
}




const sendRezults = () => {
  time_end.value = new Date().toLocaleString("ru-RU")
  var params = {}
  var rezult_array = []
  questions.value.forEach(element => {
    var rezult = {};
    rezult['id'] = element['id']
    rezult['start_date_time'] = element['start_date_time']
    rezult['end_date_time'] = element['end_date_time']
    rezult['value'] = element['testing_answer']
    rezult['spt_q_text'] = element['spt_q_text']
    rezult_array.push(rezult)
  })

  params['time_begin'] = time_begin.value
  params['time_end'] = time_end.value
  params['kod'] = kod.value
  params['final_rez'] = rezult_array

  testingStore.sendRezult(params).then(response => {
    if (response.data.rez_status) {
      //router.push({ name: 'instruction', params: { kod: kod.value } })
      infoMessage.value = response.data.rez_status;
      messageShow.value = true;
      kod.value = ''
      localStorage._sytemX15 = ''
      localStorage._sytemX13 = ''
      localStorage._sytemT13 = ''
      localStorage._sytemY15 = ''
      questions.value = []
    }
  }).catch(error => {
    console.error(error)
    if (error.response.data.message) {
      infoMessage.value = error.response.data.message;
      messageShow.value = true;
    }
  })

}

const resetAll = () => {

  hackCount.value = 0
  hackValue.value = 0
  current.value = 0
  answer.value = 0

  questions.value.forEach(element => {
    element['testing_answered'] = false
    element['testing_answer'] = 0
    element['testing_miss'] = false
    element['start_date_time'] = ''
    element['end_date_time'] = ''
  })

  time_begin.value = new Date().toLocaleString("ru-RU")
  questions.value[0]['start_date_time'] = new Date().toLocaleString("ru-RU")

  const x = CryptoJS.AES.encrypt(JSON.stringify(questions.value), kod.value).toString()
  localStorage._sytemY15 = x;

  infoMessage.value = "Вы много раз отвечали одинаково на вопросы. Начните тестированрие с начала.";
  messageShow.value = true;


}



</script>


<template>
  <section class="h-100 testing">
    <v-dialog v-model="messageShow" width="auto">
      <v-card class="px-md-4 w-100 w-md-75">
        <v-card-title></v-card-title>
        <v-card-text>
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>


    <VContainer class="h-100 d-flex align-center flex-column  justify-center">
      <VCard v-if="questions.length" max-width="750" class="overflow-visible w-100 w-md-75  mt-12">
        <v-card-subtitle class="d-flex mt-4 justify-space-between">
          <div>Вопрос: № {{ current + 1 }}</div>
          <div>Пропущено вопросов: {{ miss_count }}</div>
        </v-card-subtitle>

        <v-card-text v-if="questions.length" class="d-flex question align-center justify-center" id="cntr">
          <img id='image' class="mt-8" :src="images[current]">


          <p class="font-weight-bold text-high-emphasis text-h6 text-center d-none" id="Q">
            {{ questions[current].spt_q_text }}
          </p>
        </v-card-text>

        <v-card-text>
          <v-radio-group v-model="answer" name="answer" :disabled="waiting" inline class="mx-auto d-flex justify-center">
            <v-radio v-for="i in 10" :key="i" :label="String(i)" :value="i" color="error" class="mb-5"></v-radio>
          </v-radio-group>
        </v-card-text>

        <v-card-text class="d-flex align-center justify-center">
          <VBtn color="success" class="px-1 mx-1" @click.prevent="previos"
            :disabled="current == 0 || (miss_circle && previos_miss_index === -1)"> Назад </VBtn>

          <v-progress-linear color="success" :model-value="progress" height="40" rounded class="mx-3"></v-progress-linear>

          <VBtn color="success" class="px-1 mx-1" @click.prevent="next" :disabled="!answer"> Вперед </VBtn>
        </v-card-text>

        <v-card-text class="d-flex align-center justify-center">
          <VRow>
            <VCol cols="12" md="6">
              <VBtn block variant="outlined" v-if="!miss_circle" @click.prevent="missCircle" class="px-1 mx-1 w-100"
                color="#F2994A">
                Пропущенные вопросы
              </VBtn>
              <VBtn block variant="outlined" v-else @click.prevent="endmissCircle" class="px-1 mx-1 w-100"
                color="#F2994A">
                Продолжить тестирование
              </VBtn>

            </VCol>
            <VCol class="w-100" cols="12" md="6">
              <VBtn variant="outlined" @click.prevent="missCurrent"
                :disabled="(questions.length && questions[current]['testing_answered'])" color="#6F67EC"
                class="px-1 mx-1 w-100">
                Пропустить
              </VBtn>
            </VCol>
          </VRow>
        </v-card-text>
      </VCard>
      <VRow v-else class="d-flex justify-center ">
        <VCol cols="12" class="my-auto">
          <VBtn to="/" max-width="250px" class="mb-12  mx-auto d-flex justify-center mt-12">
            На главную страницу
          </VBtn>
          <h1 class="text-center" v-if="globalError">Ошибка. Вопросы не найдены. Пройдите <a href="/"> регистрацию</a>
          </h1>
        </VCol>
      </VRow>

      <VContainer v-if="kod" class=" ">
        <VRow class="">
          <VCol cols="12" class="">
            <h5 class="text-center">ID: {{ kod }}</h5>
          </VCol>
        </VRow>
      </VContainer>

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

.testing {

  .v-card-title {
    white-space: unset;
  }

  .v-label--clickable {
    position: absolute;
    left: 12px;
    top: -25px;
  }

  .v-label {
    opacity: 1;
    color: black;
  }

  .v-radio .v-icon {
    color: #6f67ec;
  }

  .v-icon {
    border: 4px solid;
  }

  .v-selection-control--dirty .v-icon {
    color: #f06767 !important;
    border: none;
  }

  .question {
    min-height: 250px;
  }

  .v-btn--size-default {
    min-width: 30px;
  }
}
</style>
