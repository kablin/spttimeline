<script setup>
import VueInlineCalendar from "vue-inline-calendar";
import "vue-inline-calendar/dist/style.css";



import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator,
} from "@validators";
import { VRow } from "vuetify/lib/components/index.mjs";


const code = ref("");
const messageShow = ref(false);
const infoMessage = ref("");
const router = useRouter();
const isValidForm = ref(true);

const itemsPerPage = ref(6);
const page = ref(1);
const sortBy = ref();
const orderBy = ref();
const hideCompleted = ref(false);
const label = ref("All Courses");

const totalCourse = ref(10);

const selectedDate = ref(null);
const dateCalend = ref('')

const menu = ref('')
const month = ref('')



const menuChange = (value) => {
  menu.value = value
}

const background = '/images/data/item.jpg'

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
  if (month.value) selectedDate.value = new Date(new Date().getFullYear() + '-' + month.value + '-01')
  else selectedDate.value = new Date()
})

const globalSearch = () => {
  //router.push({ name: "personrezult", params: { personid: searchID.value } })
}


</script>


<template>
  <div class="container  main-page mt-0 ">
    <p class="colored fs-18 mt-5"> АФИША МЕРОПРИЯТИЙ</p>

    <VRow>
      <VCol cols="12" class="">
        <vue-inline-calendar id="calendar-line" :eventsCount="eventsCount" @update:selected-date="selectedDate = $event"
          :enableMousewheelScroll="true" :show-year="false" locale="ru-RU" class="" :selectedDate="selectedDate" />
      </VCol>
    </VRow>

    <VRow>

      <VCol cols="12" class="d-flex gap-5 justify-space-between">
        <div id="month">
          <VSelect v-model="month" item-color='#602699' base-color='#602699' color='#602699' label="Месяц" class="w-100"
            :items="[{ 'value': '01', 'title': 'Январь' },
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
        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/e.svg" class="mx-auto ">

          </VImg>
          <div class="bage">Экскурсии</div>
        </div>

        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/s.svg" class="mx-auto ">


          </VImg>
          <div class="bage">Спектакли</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/g.svg" class="mx-auto">

          </VImg>
          <div class="bage ">Городские мероприятия</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/f.svg" class="mx-auto ">

          </VImg>
          <div class="bage">Фестивали</div>
        </div>

        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/l.svg" class="mx-auto">

          </VImg>
          <div class="bage">Лекции</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/k.svg" class=" mx-auto">

          </VImg>
          <div class="bage">Концерты</div>
        </div>


        <div class="d-xl-flex fs-18 fw-600 align-center gap-3">
          <VImg min-width="25" max-width="25" src="/images/bages/v.svg" class=" mx-auto">

          </VImg>
          <div class="bage">Выставки</div>
        </div>
        <div class="d-flex fs-18 fw-600 align-center gap-3" id="search">
          <VTextField append-inner-icon="tabler-search" base-color="#602699" v-model="search" color='#602699'
            placeholder="поиск" rounded="0" v-on:keyup.enter="globalSearch" />
        </div>


      </VCol>
    </VRow>


  </div>

   
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
  redirectToDashboard: false
  breadcrumb: 
    - title: 'Яркие люди'
    - title: 'Афиша' 
            
</route>


<style lang="scss"></style>
