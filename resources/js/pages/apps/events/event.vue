<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore";

const serviceStore = useServiceStore();
const searchQuery = ref("");

const router = useRouter();
const background2 = '/images/data/carousel.png'

const breadCrumbs = ref([])

const route = useRoute()

const getBreadcrumbs = () => {
  breadCrumbs.value = []
  if (route.meta.breadcrumb) {
    route.meta.breadcrumb.forEach(element => {
      const item = element
      item['to'] = router.resolve({
        name: element['name']
      }).path
      breadCrumbs.value.push(item)
    })
  }
}



watchEffect(getBreadcrumbs)


</script>

<template>
  <section class="page event-page container">


    <div class="courusel-zone">
      <div :style="{ backgroundImage: 'url(' + background2 + ')' }" class=" w-100 h-100 pe-10 py-12 courusel-img">
        <VRow>
          <VCol cols="12" lg="6" xl="7" md="12" class=" ">

            <p class="fs-64 fw-700 text-left">“Будет, что почитать”</p>
            <div class="mt-12 d-flex gap-5">
              <VImg max-width="22" src="/images/icons/users.svg" class=" " />
              <VImg max-width="22" src="/images/icons/movie.svg" class=" " />
              <VImg max-width="22" src="/images/icons/age12.svg" class=" " />

              <VChip color="error" radius="20" variant="elevated" class="fw-600">
                cпектакль
              </VChip>
            </div>

            <div class="mt-5 d-flex gap-5">
              <VImg max-width="22" src="/images/icons/ticket.svg" class=" " />
              <p class="fw-300 fs-30 mb-0 text-left">
                бесплатно
              </p>
            </div>

            <p class="fw-300 mt-5 mb-0 fs-30 text-left">ПЛАСТИЧЕСКИЙ ТЕАТР</p>
            <p class="fs-17 mt-5 fw-600 text-left" style="max-width:660px">Мультижанровый спектакль «Будет что почитать»
              с участием поэтессы
              Тины Бем и «ЭТО» русской компании современного танца Александра Могилева при участии композитора
              Александра Муравьева.</p>
          </VCol>

          <VCol cols="6" lg="4" xl="3" md="6" class=" ">

            <div class="register pa-5 mt-10">
              <p class="fs-24 gray-color ">
                Дата и время
              </p>
              <p class="fs-18 gray-color ">
                пн 12 июня 2024 года в 19.00
              </p>
              <div class=" d-flex gap-4 align-center">
                <p class="fs-18 colored mb-0"> Добавить в календарь</p>
                <VImg max-width="24" src="/images/icons/circle-plus.svg" class=" " />
              </div>

              <v-btn color="#602699" block variant="flat" class=" mx-0 mt-5 w-50 fw-600 fs-17 ">
                Зарегистрироваться
              </v-btn>

              <RouterLink to="#" class=" mt-5 d-flex ">
                <p class="gray-color2 fs-16 fw-300 mx-auto"> правила посещения</p>

              </RouterLink>
            </div>




          </VCol>

          <VCol cols="6" lg="2" xl="2" md="6" class="d-flex ">

            <div class="ms-auto cursor-pointer" style="max-height: 24px;">
              <VIcon size="24" icon="tabler-share" class="invert" />
              <VTooltip id="tooltip-share" open-on-click :open-on-hover="false" location="bottom" activator="parent">
                Поделиться

                <ul>
                  <li class="my-3">
                    <a href="ya.ru">
                      <VIcon size="24" icon="ic:round-facebook" class="me-2" />FaceBook
                    </a>
                  </li>

                  <li class="my-3">
                    <a href="#">
                      <VIcon size="24" icon="entypo-social:vk-with-circle" class="me-2" />ВКонтакте
                    </a>
                  </li>
                  <li class="my-3">
                    <a href="#">
                      <VIcon size="24" icon="quill:link" class="me-2" />Копировать
                      ссылку
                    </a>
                  </li>
                </ul>
              </VTooltip>
            </div>
          </VCol>
        </VRow>
      </div>
    </div>



    <v-breadcrumbs :items="breadCrumbs" class="fs-15 fw-600 colored  my-2">
      <template v-slot:prepend>
        <RouterLink to="/">
        <VImg max-width="22"  min-width="22"  src="/images/icons/home.svg" class=" "   to="/"/>
        </RouterLink>
        <v-icon icon="tabler:chevron-right" class="colored"></v-icon>
      </template>


      <template v-slot:divider>
        <v-icon icon="tabler:chevron-right" class="colored"></v-icon>
      </template>
    </v-breadcrumbs>


  </section>
</template>

<style lang="scss">
/*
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

  .shadow {
    box-shadow: 20px 20px 0 #f1f1f1, 20px -20px 0 0 #f1f1f1, 0px 4px 20px 0px #0000000d;
    margin-top: 20px;
    margin-bottom: 40px;
  }
}
*/
#tooltip-share {
  .v-overlay__content {
    pointer-events: initial;
    //opacity: 0.8;
    background-color: #626262;

    a {
      color: white;
    }
  }
}
</style>
