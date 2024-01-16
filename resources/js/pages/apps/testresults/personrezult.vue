<script setup>

import { usepersonRezulStore } from '@/views/apps/testresults/personRezultStore'



const personRezultStore = usepersonRezulStore()
const searchQuery = ref('')
const router = useRouter()
const factors = ref({})



const data = ref([])

const testdata = ref()



const messageShow = ref(false)
const infoMessage = ref('')


const fetchData = () => {
  personRezultStore.fetchData({
    kod: router.currentRoute.value.params.personid,
  }).then(response => {
    data.value = response.data
    if (data.value['decode'])
    for (let i = 1; i < 18; i++) { // выведет 0, затем 1, затем 2
   
      if (data.value['decode'][i]['faktor_name'] && data.value['decode'][i]['faktor_name'] !=='Шкала лжи') {
        if (!factors.value[data.value['decode'][i]['faktor_name']]) factors.value[data.value['decode'][i]['faktor_name']] = []
        const element = []
        element['scale_name'] = data.value['decode'][i]['scale_name']
        element['stan'] = data.value['decode'][i]['stan']
        element['stan_rez_txt'] = data.value['decode'][i]['stan_rez_txt']
        element['scale_name_full'] = data.value['decode'][i]['scale_name_full']
        factors.value[data.value['decode'][i]['faktor_name']].push(element)

      }
    }

  }).catch(error => {
    console.error(error)
  })

}

watchEffect(fetchData)


const downloadResults = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/rezult/getSptQListXlsx?'+ new URLSearchParams({
    kod: router.currentRoute.value.params.personid,

}), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}


const downloadResult = () => {
  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  }
  fetch('/apps/rezult/getResultXlsx?'+ new URLSearchParams({
    kod: router.currentRoute.value.params.personid,

}), options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob)
      var a = document.createElement('a')
      a.href = url
      a.download = "data.xlsx"
      document.body.appendChild(a)
      a.click()
      a.remove()
    })
}



const get_blade = () => {
  personRezultStore.getBlade({
    kod: router.currentRoute.value.params.personid,
  }).then(response => {
    testdata.value = response.data


  }).catch(error => {
    console.error(error)
  })

}

//get_blade()



</script>

<template>
  <section>
    <v-dialog v-model="messageShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title></v-card-title>
        <v-card-text>
          {{ infoMessage }}
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!--div v-html="testdata"></div-->

    <VRow v-if="data['decode']" class="rezult-page">
      <VCol cols="9">
        <VCard>
          <VCardTitle class="d-flex flex-wrap py-4 gap-4">
            РЕЗУЛЬТАТЫ
          </VCardTitle>

          <VDivider />

          <VCardText class="d-flex flex-wrap flex-column py-4 ">
            <p>
              Дата проведения СПТ:  {{ data['year_name'] }}
            </p>
            <p>
             {{ data['oo_name'] }}
            </p>
            <p>
             {{ data['oo_adres'] }}
            </p>
            <p>
              Класс/группа:  {{ data['klass_name'] }}
            </p>
            <p>
              Пол:   {{ data['sex']==1 ? "М": 'Ж' }}
            </p>
            <p>
              Id:  {{ data['tst_kod'] }}
            </p>
          </VCardText>

          <VDivider />
          <VCardText class="d-flex text-h6 flex-wrap py-4 gap-4">
            Вероятность

          </VCardText>
          <VCardText class="">
            <p>{{ data['decode']['common_rezult_prob'] }}</p>
            <p>{{ data['decode']['common_rezult_txt'] }}</p>
          </VCardText>
          <VTable class="text-no-wrap mx-3">
            <tbody>
              <tr style="height: 3.75rem;">
                <td>
                  <span class="text-capitalize text-base font-weight-semibold">ФАКТОР</span>
                </td>
                <td v-for="factor, index in factors" :colspan="factor.length">
                  <span class=" text-base font-weight-semibold">{{ index }}</span>
                </td>
              </tr>

              <tr style="height: 3.75rem;">
                <td>
                  <span class=" text-base font-weight-semibold">Шкала</span>
                </td>
                <template v-for="factor, index in factors">
                  <td v-for="fact, index in factor" class="pa-1 text-center">
                    <span class=" text-base ">{{ fact['scale_name'] }}</span>
                  </td>
                </template>
              </tr>
              <tr style="height: 3.75rem;">
                <td>
                  <span class=" text-base font-weight-semibold">СТЭН</span>
                </td>
                <template v-for="factor, index in factors">
                  <template v-for="fact, index1 in factor">
                    <td v-if="index=='Риска' && fact['stan']> 7" style="background-color:red"  class="pa-1 text-center">
                       <span   class=" text-base  font-weight-semibold ">{{ fact['stan'] }}</span>
                     </td>
                     <td v-else-if="index=='Риска' && fact['stan']< 4" style="background-color:yellow"  class="pa-1 text-center">
                       <span   class=" text-base  font-weight-semibold ">{{ fact['stan'] }}</span>
                     </td>
                     <td v-else-if="index=='Защиты' && fact['stan']< 4" style="background-color:red"  class="pa-1 text-center">
                       <span   class=" text-base  font-weight-semibold ">{{ fact['stan'] }}</span>
                     </td>

                     <td v-else-if="index=='Защиты' && fact['stan']> 7" style="background-color:yellow"  class="pa-1 text-center">
                       <span   class=" text-base  font-weight-semibold ">{{ fact['stan'] }}</span>
                     </td>
                     <td v-else class="pa-1 text-center">
                       <span   class=" text-base  font-weight-semibold ">{{ fact['stan'] }}</span>
                     </td>
                  </template>
                </template>
              </tr>


            </tbody>
          </VTable>


          <VCardText class="d-flex flex-wrap py-4 mt-15 gap-4">

            <VTable class=" mx-auto mt-15 ">
              <tbody>
                <template v-for="factor, index in factors">
                  <tr>
                    <td colspan="2" class="font-weight-semibold text-base text-center">
                      Фактор {{ index }}
                    </td>
                  </tr>
                  <template v-for="fact, index1 in factor">
                    <tr>
                      <td  class="font-weight-semibold text-base ">СТЭН</td>
                      <td  class="font-weight-semibold ">{{ fact['scale_name_full'] }}</td>
                    </tr>
                    <tr>

                      <td v-if="index=='Риска' && fact['stan']> 7" style="background-color:red"  class="font-weight-semibold text-base text-center">
                        {{ fact['stan'] }}
                     </td>
                     <td v-else-if="index=='Риска' && fact['stan']< 4" style="background-color:yellow"  class="font-weight-semibold text-base text-center">
                      {{ fact['stan'] }}
                     </td>
                     <td v-else-if="index=='Защиты' && fact['stan']< 4" style="background-color:red"  class="font-weight-semibold text-base text-center">
                      {{ fact['stan'] }}
                     </td>

                     <td v-else-if="index=='Защиты' && fact['stan']> 7" style="background-color:yellow"  class="font-weight-semibold text-base text-center">
                      {{ fact['stan'] }}
                     </td>
                     <td v-else class="font-weight-semibold text-base text-center">
                      {{ fact['stan'] }}
                     </td>

                      <td class="pa-1 ">
                        <span class=" ">{{ fact['stan_rez_txt'] }}</span>
                      </td>
                    </tr>
                  </template>
                </template>







              </tbody>
            </VTable>

            Индивидуальные результаты не выдаются на руки родителям (законным представителям)
          </VCardText>

        </VCard>
      </VCol>

      <VCol cols="3">
        <VCard class="d-flex flex-column">
          <!-- 👉 Export button -->


          <VBtn class="ma-3" @click="router.go(-1)">
            Назад
          </VBtn>

          <VBtn class="ma-3" color="success"  @click="downloadResult">
            Скачать
          </VBtn>

          <VBtn class=" ma-3" color="secondary">
            Распечатать
          </VBtn>

          <VBtn class=" ma-3" color="success" v-if="$can('manage', 'all')" @click="downloadResults">
            Результаты
          </VBtn>

        </VCard>
      </VCol>

    </VRow>
    <h1 v-else class="text-center mt-16">{{ data['error_txt'] }}</h1>


  </section>
</template>

<style lang="scss">
.rezult-page {
  .app-user-search-filter {
    inline-size: 31.6rem;
  }

  .text-capitalize {
    text-transform: capitalize;
  }

  .user-list-name:not(:hover) {
    color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
  }


  table {
    border: 1px solid #e6e6e6;
  }

  table th {
    border-top: 1px solid #e6e6e6;
  }

  table th+th {
    border-left: 1px solid #e6e6e6;
  }

  table td+td {
    border-left: 1px solid #e6e6e6;
  }

  table td[rowspan]:last-child {
    border-right: 1px solid #e6e6e6;
  }

}
</style>


<route lang="yaml">
  meta:
    action: manage
    subject: spt
</route>