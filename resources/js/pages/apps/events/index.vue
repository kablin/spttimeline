<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore"

const serviceStore = useServiceStore()
const searchQuery = ref("")

const router = useRouter()

const messageShow = ref(false)
const infoMessage = ref("")
const titleMessage = ref("")
const totalRows = ref(0)
const rowPerPage = ref(30)
const currentPage = ref(1)
const totalPage = ref(1)
const rows = ref([])


const decodeRezultSave = () => {
  serviceStore.decodeRezultSave()

}


watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value
})

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = rows.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0
  const lastIndex =
  rows.value.length + (currentPage.value - 1) * rowPerPage.value

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalRows.value}`
})





const updateProgress = () => {
  serviceStore.updateProgress()

}
const updateOOKodess = () => {
  serviceStore.updateOOKodess()

}

const updateOOpretabless = () => {
  serviceStore.updateOOpretabless()

}

const updateMonitoringTabless = () => {
  serviceStore.updateMonitoringTabless()
}

const exportData = () => {

  const options = {
    headers: {
      Authorization: `Bearer ${localStorage.accessToken}`,
    }
  };


  fetch('/apps/test/nukeExport', options)
    .then(res => res.blob())
    .then(blob => {
      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = "data.xlsx";
      document.body.appendChild(a);
      a.click();
      a.remove();

    });

}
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

    <VRow>
      <VCol cols="12">
        <VCard title="Сервисные функции">
          <!-- 👉 Filters -->

          <VCardText>
            <VBtn variant="flat" color="success" @click="updateProgress">
              Обновить прогресс выполнения тестов
            </VBtn>
          </VCardText>

          <VCardText>
            <VBtn variant="flat" color="success" @click="updateOOKodess">
              Синхронизация с ЕКИС
            </VBtn>
          </VCardText>

          <VCardText>
            <VBtn variant="flat" color="success" @click="updateOOpretabless">
              Обновление изменений в актуальных ОО из ЕКИС
            </VBtn>
          </VCardText>
          <VCardText>
            <VBtn variant="flat" color="success" @click="updateMonitoringTabless">
              Расчет данных для мониторинга
            </VBtn>
          </VCardText>
          <VCardText>
            <VBtn variant="flat" color="success" @click="decodeRezultSave">
              Расчет новых результатов
            </VBtn>
          </VCardText>
          <VCardText>
            <VBtn variant="flat" color="success" @click="exportData" prepend-icon="tabler-screen-share">
              Отчет о попытках изменений
            </VBtn>
          </VCardText>
        </VCard>
      </VCol>
    </VRow>



  </section>
</template>

<style lang="scss">
.app-user-search-filter {
  inline-size: 31.6rem
}

.text-capitalize {
  text-transform: capitalize
}

.user-list-name:not(:hover) {
  color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity))
}
</style>

