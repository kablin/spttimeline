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

const menuChange = (value) => {
  menu.value = value
}

const background = '/images/data/item.jpg'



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




</script>


<template>
  <div class="container  main-page mt-0 ">
    <p class="colored fs-18 mt-5"> АФИША МЕРОПРИЯТИЙ</p>


    <VRow>
      <VCol cols="12" class="">
        <vue-inline-calendar id="calendar-line" :eventsCount="eventsCount" @update:selected-date="selectedDate = $event"
          :enableMousewheelScroll="true" :show-year="false" locale="ru-RU" />
      </VCol>
    </VRow>

    <VRow>
     



      <VCol cols="8" lg="10">

     
      </VCol>
    </VRow>



  </div>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
  #redirectToDashboard: true
  breadcrumb: 
    - title: 'Яркие люди'
    - title: 'Афиша' 
            
</route>


<style lang="scss"></style>
