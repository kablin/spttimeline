<script setup>
import { useSelfHealthStore } from '@/views/apps/selfhealth/selfhealthStore'



const selfhealthStore = useSelfHealthStore()
const router = useRouter()

const messageShow = ref(false)
const infoMessage = ref('')

const listData = ref([])
const resultData = ref({})

const guideList = ref([])

const activeSection = ref('')





const loadGuide = (url) => {
  selfhealthStore.getGuide(url).then(response => {
    guideList.value.find(o => o.q_sel_type === url)['items'] = response.data
  }).catch(error => {
    console.error(error)
  })

}



const getData = () => {
  selfhealthStore.getData({
  }).then(response => {

    response.data.forEach(element => {


      if (element.q_type === "select" && !guideList.value.find(o => o.q_sel_type === element.q_sel_type)) {
        var el = {}
        el['q_sel_type'] = element.q_sel_type
        el['items'] = []
        guideList.value.push(el)

        loadGuide(element.q_sel_type)
      }


      if (listData.value.find(o => o.section === element.section)) {

        if (element.q_type === 'checkbox') {
          listData.value.find(o => (o.section === element.section))['elements'].find(o => (o.checkbox_id === element.checkbox_id))['checkboxes'].push(element)
        }
        else {
          listData.value.find(o => o.section === element.section)['elements'].push(element)

          if (element.q_type === 'checkboxname') {
            listData.value.find(o => (o.section === element.section))['elements'].find(o => (o.checkbox_id === element.checkbox_id))['checkboxes'] = []
          }
        }

      }
      else {
        var el = {}
        el['section'] = element['section']
        el['section_name'] = element['section_name']
        el['q_number'] = element['q_number']
        el['elements'] = []
        // el['elements'].push(element)
        listData.value.push(el)
      }
    })

    activeSection.value = listData.value[0]['section_name']

  }).catch(error => {
    console.error(error)
  })


  selfhealthStore.getInfo().then(response => {
    resultData.value = JSON.parse(response.data.spt_prof_check_list_json)
  }).catch(error => {
    console.error(error)
  })


}

watchEffect(getData)


const saveData = () => {
  selfhealthStore.saveData(resultData.value).then(response => {
    infoMessage.value = response.data.ok
    messageShow.value = true
  }).catch(error => {
    console.error(error)
  })

}



function getGreenClass(element) {

  let greenResult = "success_background"
  if (element.q_type === 'select') {
    if (!resultData.value[element.id]) return ""
  }

  if (element.date_add_id) {
    if (!resultData.value[element.date_add_id]) return ""
  }
  if (element.txt_add_id) {
    if (!resultData.value[element.txt_add_id]) return ""
  }

  if (element.q_type === 'checkboxname') {
    greenResult = ''
    element.checkboxes.forEach(element => {

      if (resultData.value[element.id]) greenResult = 'success_background'

    })
  }
  return greenResult
}


function testElVisible(element) {
  if ((!resultData.value[33] || resultData.value[33]==2) && (element.id==34 || element.id==39 || element.id==40)) return false
  return true
}


</script>

<template>
  <section>
    <v-dialog v-model="messageShow" width="auto">
      <DialogCloseBtn @click="messageShow = !messageShow" />
      <v-card class="px-4">
        <v-card-title>

        </v-card-title>
        <v-card-text v-html="infoMessage">

        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>


    <VCard class="mb-10">
      <VCardTitle class="text-primary text-center">
        Чек-лист самообследования профилактической работы
      </VCardTitle>
    </VCard>


    <VCard class="mb-10">
      <VRow>
        <VCol cols="3">
        </VCol>
        <VCol cols="9">
        </VCol>
      </VRow>

      <VRow>
        <VCol cols="12" md="4">
          <VTabs v-model="activeSection" direction="vertical" class="v-tabs-pill self-health">
            <VTab v-for="(item, index) in listData" :key="index" :value="item.section_name" href="#" class="my-3 py-4">

              <span class="text-wrap">{{ item.section_name }}</span>

            </VTab>
          </VTabs>

        </VCol>

        <VCol cols="12" md="8" style="border-left: solid 2px #12564515;">
          <VWindow v-model="activeSection" class="disable-tab-transition">
            <VWindowItem v-for="(item, index) in listData" :key="index" :value="item.section_name">
              <VCard variant="flat" >
                <template v-for="(element, subindex) in item.elements" :key="subindex">
                  <div :class="getGreenClass(element)" v-if="testElVisible(element)">
                    <VCardText class="self-health">
                      <span> {{ element.q_number }} {{ element.q_name }}</span>
                    </VCardText>

                    <VCardText v-if="element.q_type === 'select'">
                      <VSelect class="" item-title="name" item-value="id" label="Выберите из списка"
                        :items="guideList.find(o => o.q_sel_type === element.q_sel_type).items"
                        v-model="resultData[element.id]" variant="outlined"></VSelect>
                    </VCardText>

                    <VCardText v-if="element.date_add_id">
                      <VTextField v-model="resultData[element.date_add_id]" type="date" :label="element.date_field" />
                    </VCardText>

                    <VCardText v-if="element.q_type === 'checkboxname'">
                      <template v-for="(check, ind) in element.checkboxes" :key="ind">
                        <v-checkbox v-model="resultData[check.id]" :label="check.q_name"></v-checkbox>
                      </template>
                    </VCardText>

                    <VCardText v-if="element.txt_add_id">
                      <VTextField v-model="resultData[element.txt_add_id]" :label="element.txt_field" />
                    </VCardText>

                  </div>
                </template>

                <VCardActions>

                  <VBtn type="" variant="flat" color="success" @click="saveData" class="ma-3"> Сохранить </VBtn>
                </VCardActions>
              </VCard>
            </VWindowItem>
          </VWindow>
        </VCol>
      </VRow>



    </VCard>




    <VDivider />

  </section>
</template>

<style lang="scss">
.self-health {
  .v-btn {
    text-transform: none;
  }

  .v-tab.v-tab.v-tab {
    height: unset;
  }

}
.success_background {
    background-color: rgb(195, 233, 195)
  }
</style>

<route lang="yaml">
  meta:
    action: manage
    subject: profilact
</route>