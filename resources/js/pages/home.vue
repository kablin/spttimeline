<script setup>
import VueInlineCalendar from "vue-inline-calendar";
import "vue-inline-calendar/dist/style.css";
import EventCard from "@/layouts/components/EventCard.vue";
import 'vue3-carousel/dist/carousel.css'
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel'


import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator,
} from "@validators";
import { VRow } from "vuetify/lib/components/index.mjs";

const router = useRouter()


const totalCourse = ref(10)

const selectedDate = ref(null)
const dateCalend = ref('')


const menu = ref('')
const month = ref(("0" + (new Date().getMonth() + 1)).slice(-2))
const filter = ref('1')


const setSelectedDate = ref(new Date())
const componentKey = ref(0)


const menuChange = (value) => {
  menu.value = value
}

const background = '/images/data/item.jpg'
const background2 = '/images/data/carousel.jpg'

const search = ref('')

const eventsCount = [
  {
    date: "30.06.2024",
    count: "44",
  },

  {
    date: "02.07.2024",
    count: "7",

  },
];

watchEffect(() => {
  if (month.value) setSelectedDate.value = new Date(new Date().getFullYear() + '-' + month.value + '-01')
  else setSelectedDate.value = new Date()

  nextTick().then(() => {
    componentKey.value += 1;

  })



})

watchEffect(() => {
  console.log(selectedDate.value)

})

const globalSearch = () => {
  //router.push({ name: "personrezult", params: { personid: searchID.value } })
}


</script>


<template>
  <div class="courusel-zone mt-6 ">
    <Carousel :items-to-show="1" :wrapAround="true" min-height="490px">
      <slide v-for="slide in 5" :key="slide" class="">


        <a href="#test" :style="{ backgroundImage: 'url(' + background2 + ')' }"
          class=" w-100 h-100 py-12 courusel-img d-none d-sm-block">

          <p class="fs-64 fw-700 text-left">“Будет, что почитать”</p>
          <div class="mt-12 d-flex gap-5">
            <VImg max-width="22" src="/images/icons/users.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                очное
              </VTooltip>
            </VImg>
            <VImg max-width="22" src="/images/icons/movie.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                онлайн
              </VTooltip>
            </VImg>
            <VImg max-width="22" src="/images/icons/age12.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                рекомендованный возраст
              </VTooltip>
            </VImg>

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
        </a>

        <a href="#test" :style="{ backgroundImage: 'url(' + background2 + ')' }"
          class=" w-100 h-100 py-12 courusel-img d-sm-none courusel-img__small">


          <p class="fs-20 fw-600 text-left mb-0"> пн 12 июня 19.00 </p>
          <p class="fw-600 mt-2 mb-0 fs-20 text-left">ПЛАСТИЧЕСКИЙ ТЕАТР</p>

          <p class="fs-25 fw-900 panton-bold  text-left">“Будет, что почитать”</p>
          <div class="mt-5 d-flex gap-5">
            <VImg max-width="22" src="/images/icons/ticket.svg" class=" " />
            <p class="fw-300 fs-30 mb-0 text-left">
              бесплатно
            </p>
          </div>


          <div class=" d-flex gap-5">
            <VImg max-width="22" src="/images/icons/users.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                очное
              </VTooltip>
            </VImg>
            <VImg max-width="22" src="/images/icons/movie.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                онлайн
              </VTooltip>
            </VImg>
            <VImg max-width="22" src="/images/icons/age12.svg" class=" ">
              <VTooltip open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                рекомендованный возраст
              </VTooltip>
            </VImg>

            <VChip color="error" radius="20" variant="elevated" class="fw-600">
              cпектакль
            </VChip>
          </div>

        </a>
      </slide>

      <template #addons>
        <navigation />
        <pagination />
      </template>
    </Carousel>
  </div>






  <p class="colored fs-18 mt-5"> АФИША МЕРОПРИЯТИЙ </p>

  <vue-inline-calendar :key="componentKey" id="calendar-line" :eventsCount="eventsCount"
    @update:selected-date="selectedDate = $event" :enableMousewheelScroll="true" :show-year="false" locale="ru-RU"
    :selectedDate="setSelectedDate" />


  <div class="container  main-page mt-0 ">
    <VRow class="d-none d-sm-block">

      <VCol cols="12" class="d-flex gap-3 justify-space-between">
        <div id="month">
          <VSelect v-model="month" label="Месяц" class="w-100" :items="[{ 'value': '01', 'title': 'Январь' },
          { 'value': '02', 'title': 'Февраль' },
          { 'value': '03', 'title': 'Март' },
          { 'value': '04', 'title': 'Апрель' },
          { 'value': '05', 'title': 'Май' },
          { 'value': '06', 'title': 'Июнь' },
          { 'value': '07', 'title': 'Июль' },
          { 'value': '08', 'title': 'Август' },
          { 'value': '09', 'title': 'Сентябрь' },
          { 'value': '10', 'title': 'Октябрь' },
          { 'value': '11', 'title': 'Ноябрь' },
          { 'value': '12', 'title': 'Декабрь' }
          ]" />
        </div>
        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/e.svg" class="mx-auto ">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Экскурсии
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Экскурсии</div>
        </div>

        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/s.svg" class="mx-auto ">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Спектакли
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Спектакли</div>
        </div>



        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/f.svg" class="mx-auto ">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Фестивали
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Фестивали</div>
        </div>

        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/l.svg" class="mx-auto">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Лекции
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Лекции</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/k.svg" class=" mx-auto">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Концерты
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Концерты</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer">
          <VImg min-width="25" max-width="25" src="/images/bages/v.svg" class=" mx-auto">
            <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
              activator="parent">
              Выставки
            </VTooltip>
          </VImg>
          <div class="bage d-none d-lg-block">Выставки</div>
        </div>
        <div class="d-flex fs-18 fw-600 align-center gap-3" id="search">
          <VTextField append-inner-icon="tabler-search" base-color="#602699" v-model="search" color='#602699'
            placeholder="поиск" rounded="0" v-on:keyup.enter="globalSearch" />
        </div>


      </VCol>
    </VRow>

    <VRow class="d-sm-none">

      <VCol cols="6" class="">
        <div id="month">
          <VSelect v-model="month" label="Месяц" class="w-100" :items="[{ 'value': '01', 'title': 'Январь' },
          { 'value': '02', 'title': 'Февраль' },
          { 'value': '03', 'title': 'Март' },
          { 'value': '04', 'title': 'Апрель' },
          { 'value': '05', 'title': 'Май' },
          { 'value': '06', 'title': 'Июнь' },
          { 'value': '07', 'title': 'Июль' },
          { 'value': '08', 'title': 'Август' },
          { 'value': '09', 'title': 'Сентябрь' },
          { 'value': '10', 'title': 'Октябрь' },
          { 'value': '11', 'title': 'Ноябрь' },
          { 'value': '12', 'title': 'Декабрь' }
          ]" />
        </div>
      </VCol>
      <VCol cols="6">
        <div id="filter">
          <VSelect v-model="filter" label="Тип мероприятия" class="w-100" :items="[{ 'value': '1', 'title': 'Все мероприятия' },
          { 'Экскурсии': '2', 'title': 'Экскурсии' },
          { 'value': '3', 'title': 'Спектакли' },
          { 'value': '4', 'title': 'Фестивали' },
          { 'value': '5', 'title': 'Лекции' },
          { 'value': '6', 'title': 'Концерты' },
          { 'value': '7', 'title': 'Выставки' },
          ]" />
        </div>
      </VCol>
    </VRow>

    <VRow class="mt-0 px-2">
      <VCol cols="6" class="toppin"></VCol>
      <VCol cols="6" class="modalpin toppin"></VCol>
    </VRow>



    <VRow>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>

      <VCol cols="12" lg="4" xl="3" md="6" class=" ">
        <EventCard />
      </VCol>




    </VRow>


  </div>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
  variant: 'outer'
  redirectToDashboard: false
  breadcrumb: 
    - title: 'Яркие люди'
    - title: 'Афиша' 
            
</route>


<style lang="scss"></style>
