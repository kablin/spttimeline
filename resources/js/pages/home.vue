<script setup>
import VueInlineCalendar from "vue-inline-calendar";
import "vue-inline-calendar/dist/style.css";
import LeftSide from "@/layouts/components/LeftSide.vue";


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





</script>


<template>
  <div class="container  main-page mt-0 ">

   <VRow> 
    <LeftSide></LeftSide>



    <VCol cols="10"></VCol>
   </VRow>

   

  </div>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
  redirectToDashboard: true
  breadcrumb: 
    - title: 'Яркие люди'
    - title: 'Афиша' 
            
</route>


<style lang="scss">


</style>
