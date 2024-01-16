<script setup>
import { useNavigatorStore } from '@/views/apps/navigator/navigatorStore'
import axios from '@axios'
import {

  requiredValidator,
} from '@validators'


const test_json = {
  "alarm": [],
  "structure": {
    "1": { "group": "1-4 \u043a\u043b\u0430\u0441\u0441\u044b", "num_pupils": 0, "num_events": 0 },
    "2": { "group": "5-9 \u043a\u043b\u0430\u0441\u0441\u044b", "num_pupils": 0, "num_events": 0 },
    "3": { "group": "10-12 \u043a\u043b\u0430\u0441\u0441\u044b", "num_pupils": 0, "num_events": 0 },
    "4": { "group": "1-5 \u043a\u0443\u0440\u0441", "num_pupils": 0, "num_events": 0 },
  },
  "events": {
    "1": { "id_txt": "\u0411\u0440\u0435\u0439\u043d-\u0440\u0438\u043d\u0433", "num": 0 },
    "2": { "id_txt": "\u0414\u0435\u0431\u0430\u0442\u044b", "num": 0 },
    "3": { "id_txt": "\u0414\u0438\u0441\u043a\u0443\u0441\u0441\u0438\u044f", "num": 0 },
    "4": { "id_txt": "\u0418\u0433\u0440\u0430", "num": 0 },
    "5": { "id_txt": "\u041a\u0432\u0435\u0441\u0442", "num": 0 },
    "6": { "id_txt": "\u041a\u0432\u0438\u0437\/\u0412\u0438\u043a\u0442\u043e\u0440\u0438\u043d\u0430", "num": 0 },
    "7": { "id_txt": "\u041a\u043b\u0430\u0441\u0441\u043d\u044b\u0439 \u0447\u0430\u0441", "num": 0 },
    "8": { "id_txt": "\u041a\u043e\u043d\u043a\u0443\u0440\u0441", "num": 0 },
    "9": { "id_txt": "\u041a\u043e\u043d\u0444\u0435\u0440\u0435\u043d\u0446\u0438\u044f", "num": 0 },
    "10": { "id_txt": "\u041a\u0440\u0443\u0433\u043b\u044b\u0439 \u0441\u0442\u043e\u043b", "num": 0 },
    "11": {
      "id_txt": "\u0421\u043e\u0446\u0438\u0430\u043b\u044c\u043d\u0430\u044f \u0440\u0435\u043a\u043b\u0430\u043c\u0430",
      "num": 0,
    },
    "12": { "id_txt": "\u0421\u043f\u0435\u043a\u0442\u0430\u043a\u043b\u044c", "num": 0 },
    "13": { "id_txt": "\u0422\u0440\u0435\u043d\u0438\u043d\u0433", "num": 0 },
    "14": { "id_txt": "\u0424\u0435\u0441\u0442\u0438\u0432\u0430\u043b\u044c", "num": 0 },
    "15": { "id_txt": "\u042d\u043a\u0441\u043a\u0443\u0440\u0441\u0438\u044f", "num": 0 },
    "16": { "id_txt": "\u042d\u0441\u0442\u0430\u0444\u0435\u0442\u0430", "num": 0 },
    "17": { "id_txt": "\u0422\u043e\u043a-\u0448\u043e\u0443", "num": 0 },
  },
  "links": { "link1": "", "link2": "", "link3": "" },
}

const navigatorStore = useNavigatorStore()
const router = useRouter()
const theme = ref([])
const messageShow = ref(false)
const infoMessage = ref('')
const userData = JSON.parse(localStorage.getItem('userData') || 'null')
const rowPerPage = ref(10)
const currentPage = ref(1)
const totalPage = ref(1)
const totalEvents = ref(0)
const acts = ref([])
const isAddNewTestingVisible = ref(false)
const editData = ref([])
const selectRows = ref([])
const searchQuery = ref('')
const links = ref({ ...test_json.links })
const structs = ref({ ...test_json.structure })
const events = ref({ ...test_json.events })
const entryForm = ref()
const planFile = ref('')
const readonly = ref(false)

onBeforeMount(() => {
  const theme_id = router?.currentRoute?.value?.params?.themeid

  axios.get(`/apps/navigator/reportactionslist?theme_id=${theme_id}`).then(({ data }) => {
    links.value = data.links
    structs.value = data.structure
    events.value = data.events
  })
})

editData.value['spt_actions_k'] = []
editData.value['spt_actions_c'] = []


const upfile = ref()

const getTheme = () => {

  navigatorStore.fetchThemes({
    spt_prof_weeks_id: router.currentRoute.value.params.themeid,
  }).then(response => {
    theme.value = response.data[0]

    var today = new Date();
    var endDate = new Date(theme.value['spt_prof_weeks_date2'])

    if (today<=new Date(theme.value['spt_prof_weeks_date1'])) readonly.value = true
    if (today>=new Date(endDate.setDate(endDate.getDate() +  7))) readonly.value = true

  }).catch(error => {
    console.error(error)
  })

}


const getActionTypes = () => {
  navigatorStore.getActionTypes({}).then(response => {
    selectRows.value = response.data

  }).catch(error => {
    console.error(error)
  })

}


const fetchEvents = () => {
  navigatorStore.fetchEvents({
    q: searchQuery.value,
    perPage: rowPerPage.value,
    currentPage: currentPage.value,
    spt_actions_week_id: router.currentRoute.value.params.themeid,
    ooid: userData['ooid'],
  }).then(response => {
    if (response.data.data) {
      acts.value = response.data.data
      totalPage.value = response.data.last_page
      totalEvents.value = response.data.total
    }


  }).catch(error => {
    console.error(error)
  })
}

const handlePageChange = value => {
  currentPage.value = value
  fetchEvents()
}


const getFile = () => {
  navigatorStore.getFile({ theme_id: router.currentRoute.value.params.themeid }).then(response => {
    planFile.value = response.data?.file_link
  }).catch(error => {
    console.error(error)
  })

}

getFile()

watchEffect(getTheme)
watchEffect(getActionTypes)
watchEffect(fetchEvents)
watchEffect(upfile)


watchEffect(() => {
  if (currentPage.value > totalPage.value)
    currentPage.value = totalPage.value
})


// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value)
    currentPage.value = totalPage.value
})

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = acts.value.length ? (currentPage.value - 1) * rowPerPage.value + 1 : 0
  const lastIndex = acts.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalEvents.value}`
})

const uploadFile = () => {

  entryForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {

      const theme_id = router?.currentRoute?.value?.params?.themeid
      axios.post(`/apps/prof/storeThemeFile?theme_id=${theme_id}`,
        upfile.value, { headers: { 'Content-Type': 'multipart/form-data' } },
      ).then(r => {
        infoMessage.value = r.data.ok
        messageShow.value = true

      }).catch(e => {
        console.error(e)
      })
    }
  })

}

const doVisitLink = () => {
  if (theme && theme.value && theme.value['spt_prof_weeks_link1'])
    window.document.location = theme.value['spt_prof_weeks_link1']
}


const saveEvent = () => {
  const theme_id = router?.currentRoute?.value?.params?.themeid
  Object.keys(structs.value).forEach(function (key, index) {
    structs.value[key].num_pupils = +structs.value[key].num_pupils
    structs.value[key].num_events = +structs.value[key].num_events
  });

  Object.keys(events.value).forEach(function (key, index) {
    events.value[key].num = +events.value[key].num
  });


  axios.post(`/apps/navigator/storereportactions?theme_id=${theme_id}`, { structure: { ...structs.value }, events: { ...events.value }, links: { ...links.value } })

    .then(r => {
      infoMessage.value = r.data.ok
      messageShow.value = true

    }).catch(e => {
      console.error(e)
    })



}
</script>

<template>
  <section>
    <VDialog v-model="messageShow" width="auto">
      <DialogCloseBtn @click="messageShow = !messageShow" />
      <VCard class="px-4">
        <VCardTitle />
        <VCardText v-html="infoMessage" />
        <VCardActions>
          <VBtn color="primary" class="me-auto" @click="messageShow = false">
            Закрыть
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>


    <VCard class="mb-10">
      <VCardTitle class="text-primary text-center text-h5">
        {{ theme['spt_prof_themes_name_full'] }}

      </VCardTitle>

      <VCardSubtitle class=" text-center mb-0">
        Название недели профилактики:
      </VCardSubtitle>
      <VCardText class="text-h5 text-center pt-0 text-error">
        {{ theme['spt_prof_weeks_name_short'] }}
      </VCardText>
      <VCardText class=" text-center">
        {{ theme['spt_prof_weeks_name_full'] }} Контингент:
        {{ theme['spt_prof_weeks_for'] }}
      </VCardText>
      <VCardSubtitle class=" text-center">
        Сроки проведения:
      </VCardSubtitle>
      <VCardText class=" text-center">
        {{ new Date(theme['spt_prof_weeks_date1']).toLocaleDateString('ru-Ru') }} –
        {{ new Date(theme['spt_prof_weeks_date2']).toLocaleDateString('ru-Ru') }}
      </VCardText>
      <VCardText class=" text-center">
        <VRow class="  mx-16">
          <VCol align="right">
            <v-form v-if="!readonly" ref="entryForm">
              <VFileInput v-model="upfile" clearable label="Выбрать файл" class="" :show-size=1000
                :rules="[requiredValidator]" flat="true" />
            </v-form>

          </VCol>
          <VCol class="d-flex">

            <VBtn v-if="!readonly" color="primary" class="" @click="uploadFile">
              Прикрепить план недели
            </VBtn>
            <VBtn color="primary" class="mx-3" :href="planFile">
              Скачать план недели
            </VBtn>
            <VBtn color="success" @click="router.push({ name: 'navigator', })">
              К навигатору
            </VBtn>
          </VCol>

        </VRow>
      </VCardText>
      <VCardText class=" text-center">
        <VRow>
          <!--VCol cols="4">
            <VCard flat border class="border-primary border-opacity-100">
              <VCardText class="text-center">
                <h5 class="text-h5 mb-2">
                  ДЛЯ ДЕТЕЙ
                </h5>
              </VCardText>
              <VCardText class=" text-center">
                <span class=" text-caption font-weight-medium mt-1">
                  {{ theme['spt_prof_weeks_for_chn'] }}
                </span>
              </VCardText>
              <VCardActions>
                <VBtn block variant="flat">
                  Перейти
                </VBtn>
              </VCardActions>
            </VCard>
          </VCol>
          <VCol cols="4">
            <VCard flat border class="border-primary border-opacity-100">
              <VCardText class="text-center">
                <h5 class="text-h5 mb-2">
                  ДЛЯ РОДИТЕЛЕЙ
                </h5>
              </VCardText>
              <VCardText class=" text-center">
                <span class="text-caption font-weight-medium mt-1">
                  {{ theme['spt_prof_weeks_for_par'] }}
                </span>
              </VCardText>
              <VCardActions>
                <VBtn block variant="flat">
                  Перейти
                </VBtn>
              </VCardActions>
            </VCard>
          </VCol-->
          <VCol cols="4" class="mx-auto">
            <VCard flat border class="border-primary border-opacity-100">
              <VCardText class="text-center">
                <h5 class="text-h5 mb-2">
                  ДЛЯ ПЕДАГОГОВ
                </h5>
              </VCardText>
              <VCardText class=" text-center">
                <span class=" text-caption font-weight-medium mt-1">
                  {{ theme['spt_prof_weeks_for_ped'] }}
                </span>
              </VCardText>
              <VCardActions>
                <VBtn block variant="flat" @click="doVisitLink">
                  Перейти
                </VBtn>
              </VCardActions>
            </VCard>
          </VCol>
        </VRow>
      </VCardText>
    </VCard>


    <VCard class="mb-10">
      <VCardTitle class="text-primary text-center text-h5">
        Отчет о проведении профилактической недели
        <VBtn v-if="!readonly" variant="flat" @click="saveEvent" class="ms-5">
          Сохранить
        </VBtn>
      </VCardTitle>

      <VDivider />

      <VTable class="text-no-wrap_ mt-4">
        <!-- 👉 table head -->
        <thead>
          <tr>

            <th scope="col">
              УРОВЕНЬ ОБРАЗОВАНИЯ
            </th>
            <th scope="col">
              КОЛИЧЕСТВО ОБУЧАЮЩИХСЯ
            </th>
            <th scope="col">
              КОЛИЧЕСТВО МЕРОПРИЯТИЙ
            </th>
          </tr>
        </thead>
        <!-- 👉 table body -->
        <tbody>
          <tr v-for="(struct, index) in structs" :key="`s-${index}`" style="height: 3.75rem;">
            <td>
              {{ struct['group'] }}
            </td>
            <td>
              <VTextField v-model="struct['num_pupils']" type="number" />
            </td>
            <td>
              <VTextField v-model="struct['num_events']" type="number" />
            </td>
          </tr>
        </tbody>

        <!-- 👉 table footer  -->
        <tfoot v-show="!structs">
          <tr>
            <td colspan="7" class="text-center">
              Нет данных
            </td>
          </tr>
        </tfoot>
      </VTable>
      <VDivider />
      <VTable class="text-no-wrap_">
        <!-- 👉 table head -->
        <thead>
          <tr>
            <th scope="col">
              ФОРМАТ МЕРОПРИЯТИЙ
            </th>
            <th scope="col">
              КОЛИЧЕСТВО МЕРОПРИЯТИЙ
            </th>
          </tr>
        </thead>
        <!-- 👉 table body -->
        <tbody>
          <tr v-for="(event, index) in events" :key="`e-${index}`" style="height: 3.75rem;">
            <td>
              {{ event['id_txt'] }}
            </td>
            <td>
              <VTextField v-model="event['num']" type="number" />
            </td>
          </tr>
        </tbody>

        <!-- 👉 table footer  -->
        <tfoot v-show="!events">
          <tr>
            <td colspan="7" class="text-center">
              Нет данных
            </td>
          </tr>
        </tfoot>
      </VTable>
      <VDivider />
      <VCardTitle class="text-primary text-center text-h5">
        ССЫЛКИ НА САЙТ ИЛИ СОЦИАЛЬНУЮ СЕТЬ
      </VCardTitle>
      <VDivider />
      <VTable class="text-no-wrap_">
        <!-- 👉 table head -->
        <thead>
          <tr>
            <th scope="col">
              ссылка 1
            </th>
            <th scope="col">
              ссылка 2
            </th>
            <th scope="col">
              ссылка 3
            </th>
          </tr>
        </thead>
        <!-- 👉 table body -->
        <tbody>
          <tr style="height: 3.75rem;">
            <td>
              <VTextField v-model="links['link1']" />
            </td>
            <td>
              <VTextField v-model="links['link2']" />
            </td>
            <td>
              <VTextField v-model="links['link3']" />
            </td>
          </tr>
        </tbody>
      </VTable>
      <VDivider />

    </VCard>


    <!--
      h1 class="text-center mt-16">FAQ`s</h1>
      <h6 class="text-center mb-10">Часто задаваемые вопросы</h6>
      <VCard class="my-4">
      <VCardTitle class="">
      Какое количество мероприятий возможно запланировать на одну неделю?
      </VCardTitle>

      <VCardText class="">
      We count all responses submitted through all your forms in a month. If you already received 100 responses this
      month, you won’t be able to receive any more of them until next month when the counter resets.
      </VCardText>
      </VCard>

      <VCard class="my-4">
      <VCardTitle class="">
      Когда открывается возможность вносить информацию по мероприятиям в рамках профилактической недели?
      </VCardTitle>

      <VCardText class="">
      We count all responses submitted through all your forms in a month. If you already received 100 responses this
      month, you won’t be able to receive any more of them until next month when the counter resets.
      </VCardText>
      </VCard
    -->

  </section>
</template>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem;
}

.text-capitalize {
  text-transform: capitalize;
}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
}
</style>

<route lang="yaml">
meta:
action: manage
subject: profilact
</route>
