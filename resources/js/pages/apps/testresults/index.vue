<script setup>
import AddNewTesting from "@/pages/apps/testresults/AddNewTesting.vue"
import { usetestResultsStore } from "@/views/apps/testresults/testResultsStore"
import { avatarText } from "@core/utils/formatters"
import axios from '@axios'



const testResultsStore = usetestResultsStore()
const searchQuery = ref("")

const router = useRouter()
const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const totalClasses = ref(0)
const classes = ref([])
const isAddNewTestingVisible = ref(false)
const selectRows = ref([])
const editData = ref([])
const search = ref()
const loadingOO = ref(false)
const OO = ref([])
const Okrug = ref([])
const OO_ = ref([])
const OOfilter = ref()
const okrugFilter = ref()


const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")
const deleteShow = ref(false)
const deleteId = ref()


const fetchClasses = () => {
  testResultsStore
    .fetchUKlasses({
      q: searchQuery.value,
      ooFilter: OOfilter.value,
      okrugFilter: okrugFilter.value,
      perPage: rowPerPage.value,
      currentPage: currentPage.value,
    })
    .then((response) => {
      classes.value = response.data.data

      totalPage.value = response.data.last_page
      totalClasses.value = response.data.total
    })
    .catch((error) => {
      console.error(error)
    })

}



testResultsStore
  .getOoadr({
  })
  .then((response) => {
    if (response.data) {
      selectRows.value = Object.values(response.data)
    }
  })
  .catch((error) => {
    console.error(error)
  })


watchEffect(fetchClasses)

// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 watching current page
watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = classes.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
    classes.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalClasses.value}`
})

const addNewKlass = (userData) => {
  testResultsStore.addKlass(userData)
  fetchClasses()
}

const editKlass = (userData) => {
  testResultsStore.editKlass(userData)
  fetchClasses()
}

const moreInfo = (id, rez_type) => {
  router.push({ name: "klasscard", params: { klassid: id, rez_type: rez_type } })
}

const getResults = (id) => {
  router.push({ name: "klassresult", params: { klassid: id, } })
}

const showOOdata = (id) => {
  testResultsStore
    .showOOdata({ main: id })
    .then((response) => {
      if (response.data.title) {
        titleMessage.value = response.data.title
        infoMessage.value = response.data.body
        messageShow.value = true
      }
    })
    .catch((error) => {
      console.error(error)
    })
}

const filterOO = () => {
  if (search.value) {
    loadingOO.value = true
    setTimeout(() => {
      if (search.value.length > 2) {
        OO_.value = []
        var sub = OO.value.filter(
          (v) => v.name.toLowerCase().indexOf(search.value.toLowerCase()) >= 0
        )
        if (sub.length < 30) OO_.value = sub
      } else OO_.value = []

      loadingOO.value = false
    }, 500)
  }
}

const getOOlist = () => {
  testResultsStore
    .getOOlist()
    .then((response) => {
      if (response.data) {
        OO.value = response.data

      }
    })
    .catch((error) => {
      console.error(error)
    })
}
getOOlist()

const getOkruglist = () => {
  testResultsStore
    .getOkruglist()
    .then((response) => {
      if (response.data) {
        Okrug.value = response.data

      }
    })
    .catch((error) => {
      console.error(error)
    })
}

getOkruglist()


watch(OOfilter, fetchClasses)
watch(okrugFilter, fetchClasses)



const deleteKlass = (id) => {
  deleteId.value = id
  deleteShow.value = true

}

const refreshKlass = (id) => {
  testResultsStore
    .refreshKlassData({ klass: id })
    .then((response) => {
      fetchClasses()
      messageShow.value = true
      infoMessage.value=response.data.status
   

    })
    .catch((error) => {
      console.error(error)
    })

}

const deleteDone = () => {
  testResultsStore
    .deleteKlass({ spt_klass_id: deleteId.value })
    .then((response) => {
      deleteShow.value = false
      fetchClasses()

    })
    .catch((error) => {
      console.error(error)
    })

}





const downloadReport = () => {

  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  };


  fetch('/apps/prof/testexcel', options)
    .then(res => res.blob())
    .then(blob => {


      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = "data.xlsx";
      document.body.appendChild(a); // we need to append the element to the dom -> otherwise it will not work in firefox
      a.click();
      a.remove();

      /*  let file = new File([blob], 'data.xlsx');
        let exportUrl = URL.createObjectURL(file);
        window.location.assign(exportUrl);
  */

      //var file = window.URL.createObjectURL(blob);
      //window.location.assign(file);
    });

}




const showAddEditModal = (index) => {
  editData.value = []
  editData.value["std_type"] = "1"
  if (index !== -1) {
    editData.value["spt_klass_kolvo"] = classes.value[index]["spt_klass_kolvo"]
    editData.value["spt_klass_num"] = classes.value[index]["spt_klass_num"]
    editData.value["spt_klass_liter"] = classes.value[index]["spt_klass_liter"]
    editData.value["spt_klass_id"] = classes.value[index]["spt_klass_id"]
    editData.value["spt_klass_comment"] =
      classes.value[index]["spt_klass_comment"]
    editData.value["spt_klass_rez_type"] =
      classes.value[index]["spt_klass_rez_type"]
    editData.value["spt_klass_oo_bd_id_adr"] =
      String(classes.value[index]["spt_klass_oo_bd_id_adr"])
    editData.value["spt_klass_oo_bd_id_adr_name"] =
      classes.value[index]["spt_klass_oo_bd_id_adr_name"]
    editData.value["spt_klass_date"] = classes.value[index]["spt_klass_date"]
    editData.value["is_edit"] = true

    if (classes.value[index]["spt_klass_rez_type"] === 3)
      editData.value["std_type"] = "2"
    else editData.value["std_type"] = "1"
  }

  isAddNewTestingVisible.value = true
}



// 👉 List
const userListMeta = [
  {
    icon: "tabler-user",
    color: "primary",
    title: "Session",
    stats: "21,459",
    percentage: +29,
    subtitle: "Total Users",
  },
  {
    icon: "tabler-user-plus",
    color: "error",
    title: "Paid Users",
    stats: "4,567",
    percentage: +18,
    subtitle: "Last week analytics",
  },
  {
    icon: "tabler-user-check",
    color: "success",
    title: "Active Users",
    stats: "19,860",
    percentage: -14,
    subtitle: "Last week analytics",
  },
  {
    icon: "tabler-user-exclamation",
    color: "warning",
    title: "Pending Users",
    stats: "237",
    percentage: +42,
    subtitle: "Last week analytics",
  },
]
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


    <v-dialog v-model="deleteShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title>Удаление</v-card-title>
        <v-card-text>
          Удалить?
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" variant="flat" class="mx-auto" @click="deleteShow = false">Закрыть</v-btn>
          <v-btn color="error" variant="flat" class="mx-auto" @click="deleteDone">Удалить</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>


    <VRow>
      <!--VCol v-for="meta in userListMeta" :key="meta.title" cols="12" sm="6" lg="3">
        <VCard>
          <VCardText class="d-flex justify-space-between">
            <div>
              <span>{{ meta.title }}</span>
              <div class="d-flex align-center gap-2 my-1">
                <h6 class="text-h6">
                  {{ meta.stats }}
                </h6>
                <span :class="meta.percentage > 0 ? 'text-success' : 'text-error'">({{ meta.percentage }}%)</span>
              </div>
              <span>{{ meta.subtitle }}</span>
            </div>

            <VAvatar rounded variant="tonal" :color="meta.color" :icon="meta.icon" />
          </VCardText>
        </VCard>
      </VCol-->

      <VCol cols="12">
        <VCard>
          <v-card-item v-if="$can('manage', 'OO')">
            <VCardTitle>Фильтр</VCardTitle>
          </v-card-item>
          <!-- 👉 Filters -->
          <VCardText>
            <VRow v-if="$can('manage', 'OO')">
              <!-- 👉 Select Role -->
              <VCol cols="12" sm="6" class="">
                <v-autocomplete item-title="name" item-value="id" label="ОО" :items="OO_" v-model="OOfilter" hide-no-data
                  clearable placeholder="Начните вводить название" :loading="loadingOO" hide-details variant="outlined"
                  v-model:search="search" @update:search="filterOO">
                </v-autocomplete>
              </VCol>
              <VCol cols="12" sm="6" class="">
                <VSelect density="compact" label="Округ" item-title="name" item-value="id" variant="outlined" clearable
                  v-model="okrugFilter" :items="Okrug" />

              </VCol>

            </VRow>
          </VCardText>

          <VDivider />

          <VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
              <VSelect v-model="rowPerPage" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            <VSpacer />

            <div class="app-user-search-filter d-flex align-center flex-wrap gap-4">
              <!-- 👉 Search  -->
              <div style="width: 7rem">
                <VTextField v-model="searchQuery" placeholder="Поиск" density="compact" />
              </div>

              <!-- 👉 Export button -->
              <VBtn variant="flat" color="success" @click="downloadReport" prepend-icon="tabler-screen-share">
                Экспорт
              </VBtn>

              <!-- 👉 Add user button -->
              <VBtn prepend-icon="tabler-plus" @click="showAddEditModal(-1)">
                Запланировать
              </VBtn>
            </div>
          </VCardText>

          <VDivider />

          <VTable class="text-no-wrap_">
            <!-- 👉 table head -->
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th></th>
                <th scope="col">Учебный год</th>
                <th scope="col">Округ</th>
                <th scope="col">МРСД</th>
                <th scope="col">ОО</th>
                <th scope="col">Здание</th>
                <th scope="col">Класс/группа</th>
                <th scope="col">Литера</th>
                <th scope="col">Статус</th>
                <th scope="col">Дата</th>
                <th scope="col">Действие</th>
              </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody>
              <tr v-for="(klass, index) in classes" style="height: 3.75rem" :key="index"
              :class="Math.round(klass.spt_klass_progress)==100 ? 'bg-green' : ''" 
              >
                <td>
                  <span class="text-base font-weight-semibold">{{ klass.spt_klass_id }}</span>
                </td>

                <td>
                  <VBtn density="compact" class="px-1 me-1"
                    @click="moreInfo(klass.spt_klass_id, klass.spt_klass_rez_type)">
                    Подробнее
                  </VBtn>

                  <VBtn v-if="$can('manage', 'sptplus')" color="success" class="px-1" density="compact"
                    @click="getResults(klass.spt_klass_id)">
                    Итоги
                  </VBtn>
                </td>
                <td>
                  <span class="text-base font-weight-semibold">{{ klass.spt_year_name }}</span>
                </td>
                <td>
                  <span class="text-base font-weight-semibold">{{ klass.okrug_name }}</span>
                </td>

                <td>
                  <span class="text-base font-weight-semibold">{{ klass.mrsd_num }}</span>
                </td>

                <td>
                  <span class=" text-base font-weight-semibold cursor-pointer text-info"
                    @click="showOOdata(klass.spt_klass_oo_bd_id)">
                    {{ klass.msk_oo_name }}</span>
                </td>

                <td>
                  <span class="text-base font-weight-semibold"> {{ klass.spt_klass_oo_bd_id_adr_name }}</span>
                </td>

                <td>
                  <span class="text-base font-weight-semibold">{{ klass.spt_klass_num }}</span>
                </td>

                <td>
                  <span class="text-base">{{ klass.spt_klass_liter }}</span>
                </td>

                <td>
                  <template v-if="!klass.spt_klass_progress">
                    <v-progress-linear color="none" :model-value="Math.round(klass.spt_klass_progress)" height="5" rounded
                      class=""></v-progress-linear>
                  </template>
                  <template v-else-if="Math.round(klass.spt_klass_progress) <= 85">
                    <v-progress-linear color="error" :model-value="Math.round(klass.spt_klass_progress)" height="5" rounded
                      class=""></v-progress-linear>
                  </template>
                  <template v-else-if="Math.round(klass.spt_klass_progress) < 100">
                    <v-progress-linear color="warning" :model-value="Math.round(klass.spt_klass_progress)" height="5" rounded
                      class=""></v-progress-linear>
                  </template>
                  <template v-else>
                    <v-progress-linear color="success"  :model-value="Math.round(klass.spt_klass_progress)" height="5" rounded
                      class=""></v-progress-linear>
                  </template>

                  <span v-if="klass.spt_klass_progress" class="text-base">{{  Math.round(klass.spt_klass_progress) }} % </span>
                  <span v-else class="text-base">{{ Math.round(klass.spt_klass_progress) }}%</span>
                </td>

                <td>
                  <span class="text-base">{{  new Date(klass.spt_klass_date).toLocaleDateString('ru-Ru')   }}</span>
                </td>

                <td class="text-center" style="width: 5rem">
                  <VBtn icon size="x-small" color="default" variant="text" @click="showAddEditModal(index)"
                    v-if="!klass.stop_edit">
                    <VIcon size="22" icon="tabler-edit" />
                  </VBtn>

                  <VBtn icon size="x-small" color="default" variant="text" v-if="!klass.stop_edit"
                    @click="deleteKlass(klass.spt_klass_id)">
                    <VIcon size="22" icon="tabler-trash" />
                  </VBtn>

                  <VBtn icon size="x-small" color="default" variant="text" @click="refreshKlass(klass.spt_klass_id)">
                    <VIcon size="22" icon="bx:refresh" />
                    <VTooltip activator="parent" location="bottom">
                      Обновить статистику класса
                    </VTooltip>
                  </VBtn>
                </td>
              </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!classes.length">
              <tr>
                <td colspan="7" class="text-center">Нет данных</td>
              </tr>
            </tfoot>
          </VTable>

          <VDivider />

          <VCardText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
              {{ paginationData }}
            </span>

            <VPagination v-if="classes" v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
              @input="handlePageChange()" />
          </VCardText>
        </VCard>
      </VCol>
    </VRow>

    <!-- 👉 Add New User -->
    <AddNewTesting v-model:isDrawerOpen="isAddNewTestingVisible" v-model:selectRows="selectRows"
      v-model:editData="editData" @user-data="addNewKlass" @edit-klass="editKlass" />
  </section>
</template>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem
}

.text-capitalize {
  text-transform: capitalize
}

.bg-green {
  background-color: rgba(166, 240, 166, 0.692);

}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity))
}
</style>

