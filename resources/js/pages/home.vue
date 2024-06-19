<script setup>
import VueInlineCalendar from "vue-inline-calendar";
import "vue-inline-calendar/dist/style.css";
import EventCard from "@/layouts/components/EventCard.vue";


import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator,
} from "@validators";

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


const eventsCount = [
  {
    date: "18.05.2024",
    count: "44",
  },

  {
    date: "22.05.2024",
    count: "7",

  },
];





const courses = [
  {
    tags: "Web",
    rating: "4.4",
    ratingCount: "5",
    completedTasks: "4",
    tutorImg: "https://lipsum.app/640x480",
    totalTasks: "6",
    courseTitle: '"Эклеромания1111"',
    desc: "это новый курс, благодаря которому вы приручите капризное заварное тесто, научитесь готовить 9 разных видов эклеров. В каждом уроке - новые техники, глазури, кремы, начинки. Настоящая феерия вкусов!",
  },

  {
    tags: "Art",
    rating: "5.4",
    ratingCount: "5",
    completedTasks: "4",
    tutorImg: "https://lipsum.app/640x480",
    totalTasks: "6",
    courseTitle: '"Следопыт"',
    desc: "Испытание представляет собой умение ориентироваться на местности для преодоления определенного маршрута с препятствиями.",
  },
];

const resolveChipColor = (tags) => {
  if (tags === "Web") return "primary";
  if (tags === "Art") return "success";
  if (tags === "UI/UX") return "error";
  if (tags === "Psychology") return "warning";
  if (tags === "Design") return "info";
};
</script>


<template>
  <div class="container mx-4 main-page mt-0">



   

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



.main-page {
  .app-picker-field {

    width: 50%;
  }
}

.flat-picker-custom-style {
  padding-block: 10px;

  &.active {
    background: none;
  }

}

#calendar-line {


  .inline-calendar__dates {
    padding-top: 20px;


  }


  .inline-calendar__date {
    border: none !important;
    height: 80px !important;
    width: 70px !important;
    padding: 5px;
    position: relative;

    .date-item__day {
      font-size: 17px;
      font-weight: 700;
      line-height: 21.84px;
      letter-spacing: 0.1599999964237213px;
      text-align: center;
    }


    &.active {
      background-color: #28C76F !important;
      color: white !important;

      .date-item__day {
        color: white !important;
      }
    }

    .date-item__count {
      border-radius: 20px;
      height: 25px;
      width: 25px;
      position: absolute;
      background: #EA5455;
      color: white;
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 0.08555514365434647px;
      text-align: center;
      padding: 3px;
      left: 60px;
      top: -10px;


    }

    &.today {
      background: #F6EAEA;
      color: black;

    }
  }
}
</style>
