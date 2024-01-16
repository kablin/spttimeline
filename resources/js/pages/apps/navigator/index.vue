<script setup>
import { useNavigatorStore } from '@/views/apps/navigator/navigatorStore'



const navigatorStore = useNavigatorStore()
const router = useRouter()
const themes = ref([])
const messageShow = ref(false)
const infoMessage = ref('')



const fetchThemes = () => {
  navigatorStore.fetchThemes({
  }).then(response => {

    response.data.forEach(element => {

      if (themes.value.find(o => o.id === element.spt_prof_weeks_theme_id)) {
        themes.value.find(o => o.id === element.spt_prof_weeks_theme_id)['weeks'].push(element)

      }
      else {

        var el = {}
        el['id'] = element['spt_prof_themes_name']
        el['name'] = element['spt_prof_themes_name_full']
        el['weeks'] = []
        el['weeks'].push(element)
        themes.value.push(el)

      }

    })

  }).catch(error => {
    console.error(error)
  })

}

watchEffect(fetchThemes)


const moreInfo = id => {

  router.push({ name: 'navigatortheme', params: { themeid: id } })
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
        Навигатор профилактических недель
      </VCardTitle>
    </VCard>

    <VCard v-for="(theme, index) in themes" class="my-8">
      <VCardSubtitle>
        Темы профилактических недель
      </VCardSubTitle>

      <VCardTitle class="text-primary">
        {{ theme['name'] }}
      </VCardtitle>

      <VCardSubtitle>
        Перечень недель
      </VCardSubTitle>
      <VCardText>
        <VTable class="">
          <!-- 👉 table head -->
          <thead>
            <tr>
              <th scope="col" rowspan="2" class="w-50 border-bug pb-4" justify="end">
                Название
              </th>
              <th scope="col" colspan="2">
                Даты проведения
              </th>
              <th scope="col" rowspan="2" class="border-bug">

              </th>

            </tr>
            <tr>
              <th scope="col">
                С
              </th>
              <th scope="col">
                По
              </th>
            </tr>
          </thead>
          <!-- 👉 table body -->
          <tbody>
            <tr style="height: 3.75rem;" :key="ind" v-for="(week, ind) in theme.weeks">
              <td>
                <span class=" text-base font-weight-semibold">{{ week['spt_prof_weeks_name_short'] }} </span>
              </td>
              <td>
                <span class=" text-base font-weight-semibold text-info">{{ new
                  Date(week['spt_prof_weeks_date1']).toLocaleDateString('ru-Ru') }} </span>
              </td>
              <td>
                <span class=" text-base font-weight-semibold text-info">
                  {{ new Date(week['spt_prof_weeks_date2']).toLocaleDateString('ru-Ru') }}</span>
              </td>
              <td>
                <VBtn density="compact" class="px-1 me-1" @click="moreInfo(week['spt_prof_weeks_id'])">
                  Подробнее
                </VBtn>
              </td>
            </tr>

          </tbody>


        </VTable>
      </VCardText>


    </VCard>




    <VDivider />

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

.border-bug {
  vertical-align: bottom;
  border-bottom: 1px solid rgba(75, 70, 92, 0.12);
}
</style>

<route lang="yaml">
  meta:
    action: manage
    subject: profilact
</route>