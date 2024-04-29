<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore";

const serviceStore = useServiceStore();
const searchQuery = ref("");

const router = useRouter();

const messageShow = ref(false);
const infoMessage = ref("");
const titleMessage = ref("");
const totalRows = ref(0);
const rowPerPage = ref(30);
const currentPage = ref(1);
const totalPage = ref(1);
const rows = ref([]);

watchEffect(() => {
  if (currentPage.value > totalPage.value) currentPage.value = totalPage.value;
});

// 👉 Computing pagination data
const paginationData = computed(() => {
  const firstIndex = rows.value.length
    ? (currentPage.value - 1) * rowPerPage.value + 1
    : 0;
  const lastIndex = rows.value.length + (currentPage.value - 1) * rowPerPage.value;

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${totalRows.value}`;
});
</script>

<template>
  <section class="page container">
    <v-dialog v-model="messageShow" width="auto">
      <DialogCloseBtn @click="messageShow = !messageShow" />
      <v-card class="px-4">
        <v-card-title>
          {{ titleMessage }}
        </v-card-title>
        <v-card-text v-html="infoMessage"> </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false"
            >Закрыть</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>

    <VRow class="d-flex">
      <VCol cols="8">
        <a href="#" class="fw-700 fs-20"> Skills-сессии с ГППЦ </a>
      </VCol>

      <VCol cols="4" class="d-flex justify-end">
        <a href="#" class="fw-500 fs-18">
          <VIcon size="24" icon="tabler-square-rounded-arrow-left" /> назад
        </a>
        /
        <a href="#" class="fw-500 fs-18">
          далее <VIcon size="24" icon="tabler-square-rounded-arrow-right" />
        </a>
      </VCol>
    </VRow>

    <VRow>
      <VCol cols="8" class="text-h4 lh-34">
        <div>
          Вариативные маршруты обучения детей с расстройствами аутистического спектра:
          различия и преимущества
        </div>
        <div class="d-flex mt-5">
          <div class="gray-color fw-700 fs-20 me-4">
            <VIcon size="24" icon="fa-solid:calendar-alt" color="#7367F0" />
            02-05 апреля 2021 год
          </div>

          <div class="gray-color fw-700 fs-20 me-4">
            <VIcon size="24" icon="tabler-alarm-filled" color="#7367F0" />
            10.00 (МСК)
          </div>

          <div class="gray-color fw-700 fs-20 me-4">
            <VIcon size="24" icon="tabler-map-pin-filled" color="#7367F0" />
            онлайн
          </div>
        </div>
      </VCol>

      <VCol cols="4">
        <div class="d-flex justify-end">
          <ul class="main-nav d-flex gap-5">
            <li>
              <a href="#">
                <VIcon size="24" icon="tabler-share" />
                <VTooltip
                  id="tooltip-share"
                  open-on-click
                  :open-on-hover="false"
                  location="bottom"
                  activator="parent"
                >
                  Поделиться

                  <ul>
                    <li class="my-3">
                      <a href="ya.ru">
                        <VIcon
                          size="24"
                          icon="ic:round-facebook"
                          class="me-2"
                        />FaceBook</a
                      >
                    </li>

                    <li class="my-3">
                      <a href="#">
                        <VIcon
                          size="24"
                          icon="entypo-social:vk-with-circle"
                          class="me-2"
                        />ВКонтакте</a
                      >
                    </li>
                    <li class="my-3">
                      <a href="#">
                        <VIcon size="24" icon="quill:link" class="me-2" />Копировать
                        ссылку</a
                      >
                    </li>
                  </ul>
                </VTooltip>
              </a>
            </li>
            <li>
              <a href="#">
                <VIcon size="24" icon="tabler-bookmark" />
              </a>
            </li>
          </ul>
        </div>
      </VCol>
    </VRow>

    <VRow>
      <VCol cols="8" class="mt-5">
        <v-btn color="success" variant="flat" type="submit" >Зарегистрироваться</v-btn>
       </VCol>
      <VCol cols="4" class=""> 
      </VCol>
    </VRow>
  </section>
</template>

<style lang="scss">
.page {
  .app-user-search-filter {
    inline-size: 31.6rem;
  }

  .text-capitalize {
    text-transform: capitalize;
  }

  .user-list-name:not(:hover) {
    color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
  }

  .gray-color {
    font-family: Montserrat;
    font-size: 20px;
    font-weight: 700;
    line-height: 21px;
    letter-spacing: 0.16px;
    text-align: left;
    color: #999999;
  }
}

#tooltip-share {
  .v-overlay__content {
    pointer-events: initial;
    opacity: 0.8;
    a {
      color: white;
    }
  }
}
</style>
