<script setup>
import VueInlineCalendar from "vue-inline-calendar";
import "vue-inline-calendar/dist/style.css";
import EventCard from "@/layouts/components/EventCard.vue";
import 'vue3-carousel/dist/carousel.css'
import { useServiceStore } from "@/views/apps/service/serviceStore";
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel'

import { login } from "@/views/apps/helpers";
import { register } from "@/views/apps/helpers";

import { useAppAbility } from '@/plugins/casl/useAppAbility'


import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator,
  confirmedValidator,
} from "@validators";
import { VBtn, VRow } from "vuetify/lib/components/index.mjs";

const serviceStore = useServiceStore();
const router = useRouter()


const selectedDate = ref(new Date())
const guidesList = ref({})

const month = ref(("0" + (new Date().getMonth() + 1)).slice(-2))
const filter = ref('1')
const rowsdata = ref({})

const setSelectedDate = ref(new Date())
const componentKey = ref(0)

const eventtype = ref('')
const eventformat = ref('')

const currentPage = ref(1)
const currentManualPage = ref(1)


const totalPage = ref(1)
const totalClasses = ref(0)

const eventsCount = ref()
const ability = useAppAbility()

const background2 = '/images/data/carousel.jpg'



const loginShow = ref(false);
const registerShow = ref(false);
const refLoginForm = ref()
const refRegisterForm = ref()
const email = ref('')
const password = ref('')
const rememberMe = ref(false)
const isPasswordVisible = ref(false)
const errors = ref({
  email: undefined,
  password: undefined,
})

const selected_event = ref(0)

const messageShow = ref(false);
const infoMessage = ref("");



const username = ref('')
const emailreg = ref('')
const passwordreg = ref('')
const password_ = ref('')
const phone = ref('')
const privacyPolicies = ref(false)
const mailSending = ref(false)
const rules = ref(false)




const onSubmitlogin = () => {

  refLoginForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {

      login(email.value, password.value).then(res => {
        errors.value = res.errors
        if (res.success) {
          ability.update(res.abilities)
          if (!isNaN(selected_event.value))
            router.push({ name: 'registerevent', params: { event: selected_event.value } })
          else w_open(selected_event.value)
        }
      })


    }
  })
}


const onSubmitregister = () => {

  refRegisterForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {


      register(phone.value, emailreg.value, username.value, passwordreg.value, password_.value,
        privacyPolicies.value, mailSending.value, rules.value).then(res => {
          errors.value = res.errors

          console.log(res)
          if (res.success) {

            registerShow.value = false
            infoMessage.value = res.message
            phone.value = ''
            emailreg.value = ''
            username.value = ''
            privacyPolicies.value = false
            mailSending.value = false
            rules.value = false
            messageShow.value = true

            refRegisterForm.value.reset()

            ability.update(res.abilities)
          
          }
        })



    }
  })
}




const search = ref('')


const w_open = (url) => {
  // window.location.href = 'https://www.google.com';
  window.open(url, '_blank');
}


const loadmore = () => {
  currentManualPage.value++
  fetchRowsManual()

}


const fetchRows = () => {

  if (selectedDate.value)
    serviceStore
      .fetchRows({
        datebegin: selectedDate.value.toLocaleDateString("en-US"),
        eventtype: eventtype.value,
        eventformat: eventformat.value,
        perPage: '8',
        currentPage: currentPage.value,

      })
      .then((response) => {
        rowsdata.value = response.data.data
        totalPage.value = response.data.last_page
        console.log(rowsdata.value)
      })
      .catch((error) => {
        console.error(error)
      })
}


const fetchRowsManual = () => {
  if (selectedDate.value && currentManualPage.value > 1)
    serviceStore
      .fetchRows({
        datebegin: selectedDate.value.toLocaleDateString("en-US"),
        eventtype: eventtype.value,
        eventformat: eventformat.value,

        perPage: '8',
        currentPage: currentManualPage.value,

      })
      .then((response) => {
        rowsdata.value = [...new Set([...rowsdata.value, ...response.data.data])];

      })
      .catch((error) => {
        console.error(error)
      })
}




watchEffect(fetchRows)

watch(search, (newValue, oldValue) => {
  if (newValue != oldValue) {
    currentPage.value = 1
    currentManualPage.value = 1
  }
});

watch(selectedDate, (newValue, oldValue) => {
  if (newValue != oldValue) {
    currentPage.value = 1
    currentManualPage.value = 1
  }
});

watch(eventformat, (newValue, oldValue) => {
  if (newValue != oldValue) {
    currentPage.value = 1
    currentManualPage.value = 1
  }
});

watch(eventtype, (newValue, oldValue) => {
  if (newValue != oldValue) {
    currentPage.value = 1
    currentManualPage.value = 1
  }
});


watchEffect(() => {
  if (month.value != ("0" + (new Date().getMonth() + 1)).slice(-2)) setSelectedDate.value = new Date(new Date().getFullYear() + '-' + month.value + '-01')
  else setSelectedDate.value = new Date()
  selectedDate.value = setSelectedDate.value

  nextTick().then(() => {
    componentKey.value += 1;
  })
})


watchEffect(() => {
  //  console.log(selectedDate.value)

})

const globalSearch = () => {
  //router.push({ name: "personrezult", params: { personid: searchID.value } })
}


const filtertype = (index) => {
  eventtype.value = index

}



const fetchGuides = () => {
  serviceStore.getFormatsList({}).then(response => {
    guidesList.value['formats'] = response.data
  }).catch(error => {
    console.error(error)
  })
  serviceStore.getTypesList({}).then(response => {
    guidesList.value['types'] = response.data
  }).catch(error => {
    console.error(error)
  })
  serviceStore.getAgesList({}).then(response => {
    guidesList.value['ages'] = response.data
  }).catch(error => {
    console.error(error)
  })

  serviceStore.getcountperDay({}).then(response => {

    eventsCount.value = response.data
  }).catch(error => {
    console.error(error)
  })

}


fetchGuides()


const openlogin = (val) => {
  selected_event.value = val
  loginShow.value = true
}




</script>


<template>
  <v-dialog v-model="messageShow" width="auto">
    <DialogCloseBtn @click="messageShow = !messageShow" />
    <v-card class="px-4">
      <v-card-title>

      </v-card-title>
      <v-card-text v-html="infoMessage"> </v-card-text>
      <v-card-actions>
        <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>




  <v-dialog v-model="registerShow" class="h-100">
    <DialogCloseBtn @click="registerShow = !registerShow" />


    <VForm ref="refRegisterForm" @submit.prevent="onSubmitregister" class="register-form">

      <v-card class="px-4">

        <v-card-title class="px-4">
          Для регистрации на мероприятие необходимо войти в систему.
        </v-card-title>
        <v-card-text>
          <VRow>
            <!-- Username -->
            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">Ваше имя </p>
              <VTextField v-model="username" :rules="[requiredValidator, russianValidator]" label="Ваше имя"
                class="no-border" />
            </VCol>

            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">МОБИЛЬНЫЙ ТЕЛЕФОН </p>
              <VTextField pattern="[1-4]{5}" v-model="phone" :rules="[requiredValidator]" label="МОБИЛЬНЫЙ ТЕЛЕФОН"
                class="no-border" />
            </VCol>

            <!-- email -->
            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">ЭЛЕКТРОННАЯ ПОЧТА </p>
              <VTextField v-model="emailreg" :rules="[requiredValidator, emailValidator]" label="ЭЛЕКТРОННАЯ ПОЧТА"
                class="no-border" type="email" />
            </VCol>

            <!-- password -->
            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">ПАРОЛЬ </p>
              <VTextField v-model="passwordreg" :rules="[requiredValidator]" label="Пароль" class="no-border"
                :type="isPasswordVisible ? 'text' : 'password'"
                :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                @click:append-inner="isPasswordVisible = !isPasswordVisible" />
            </VCol>

            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">Повторить пароль </p>
              <VTextField v-model="password_" :rules="[requiredValidator, confirmedValidator(password_, passwordreg)]"
                class="no-border" label="Повторить пароль" :type="isPasswordVisible ? 'text' : 'password'"
                :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                @click:append-inner="isPasswordVisible = !isPasswordVisible" />
            </VCol>


            <VCol cols="12">
              <VCheckbox label="Даю согласие на обработку моих персональных данных" id="privacy-policy"
                v-model="privacyPolicies" :rules="[requiredValidator]" />
              <VCheckbox label="Подписаться на рассылки" id="mailSending" v-model="mailSending" />
              <VCheckbox label="Правила посещения" id="rules" v-model="rules" />

              <div class="w-100 d-flex">
                <VBtn type="submit" class="mt-5 fw-16 fs-700 mx-auto px-15" color="#602699" rounded="0">
                  Отправить
                </VBtn>
              </div>
            </VCol>

            <!-- create account -->
            <VCol cols="12" class="text-center text-base  d-block d-lg-none">
              <span>У вас есть аккаунт? </span>
              <a @click="registerShow = false ; loginShow=true" class="cursor-pointer">
                Войти
              </a>
            </VCol>
          </VRow>

        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="registerShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </VForm>

  </v-dialog>

  <v-dialog v-model="loginShow" class="h-100">
    <DialogCloseBtn @click="loginShow = !loginShow" />


    <VForm ref="refLoginForm" @submit.prevent="onSubmitlogin" class="register-form">
      <v-card class="px-4">

        <v-card-title class="px-4">
          Для регистрации на мероприятие необходимо войти в систему.
        </v-card-title>
        <v-card-text>

          <VRow>
            <!-- email -->
            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">Логин (адрес электронной почты) </p>
              <VTextField v-model="email" label="Логин (адрес электронной почты)" type="email" class="no-border"
                placeholder="fio@mail.u" :rules="[requiredValidator, emailValidator]" :error-messages="errors.email" />
            </VCol>

            <!-- password -->
            <VCol cols="12">
              <p class="color-black fs-16 fw-700 text-uppercase">Пароль </p>
              <VTextField v-model="password" label="Пароль" :rules="[requiredValidator]"
                :type="isPasswordVisible ? 'text' : 'password'" :error-messages="errors.password"
                :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'" class="no-border"
                @click:append-inner="isPasswordVisible = !isPasswordVisible" />

              <div class="d-flex align-center flex-wrap justify-space-between mt-2 mb-4">
                <VCheckbox v-model="rememberMe" label="Запомнить меня" />
                <a class="text-primary ms-2 mb-1" href="/forgot-password">
                  Забыли пароль?
                </a>
              </div>

              <VBtn block type="submit" color="#602699" rounded="0">
                Войти
              </VBtn>
            </VCol>

            <!-- create account -->
            <VCol cols="12" class="text-center">
              <span>Впервые? </span>
              <a @click=" loginShow=false; registerShow = true ;" class="cursor-pointer">
                Получить доступ
              </a>
            </VCol>

          </VRow>
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="loginShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </VForm>



  </v-dialog>





  <div class="px-3">
    <div class="courusel-zone mt-6  ">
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

          <template v-for="(event, index) in  guidesList['types']" :key="index">
            <div class="d-xl-flex fs-18 fw-600 align-center gap-3 cursor-pointer" @click="filtertype(event.id)">
              <div :class="eventtype == event.id ? 'active' : ''" @click="filtertype(event.id)"
                class="mx-auto round-type text-center d-flex align-center justify-center color-white fs-13 fw-600"
                :style="{ backgroundColor: event.color }">
                {{ event.name.charAt(0).toUpperCase() }}
                <VTooltip class="tooltip-menu d-lg-none" open-on-click :open-on-hover="true" location="bottom"
                  activator="parent">
                  {{ event.name }}
                </VTooltip>

              </div>
              <div class="bage d-none d-lg-block" @click="filtertype(event.id)"> {{ event.name }}</div>
            </div>


          </template>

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
            <VSelect v-model="eventtype" label="Тип мероприятия" class="w-100" :items="guidesList['types']"
              item-value="id" item-title="name" />
          </div>
        </VCol>
      </VRow>

      <VRow class="mt-0 px-2 d-sm-none">
        <VCol cols="6" class="toppin"></VCol>
        <VCol cols="6" class="modalpin toppin"></VCol>
      </VRow>



      <VRow v-if="rowsdata.length > 0">
        <VCol v-for="event in rowsdata" cols="12" lg="4" xl="3" md="6" class=" ">
          <EventCard :event="event" @openlogin="openlogin" />
        </VCol>


      </VRow>


      <VRow v-else>
        <VCol cols="12">
          <p class="fs-64 text-center mb-5"> Мероприятий не найдено </p>
        </VCol>
      </VRow>

    </div>
    <div class="d-flex justify-center mb-5 gap-4">

      <div @click="loadmore()" max-width="180px"
        class="back-red d-flex loadmore color-white  justify-center align-center gap-2 py-2 px-2 cursor-pointer">
        <div class="fs-18 fw-600 ">загрузить еще</div>
        <VImg max-width="50px" min-width="50px" src="/images/icons/arrow-right.svg" class=" " />


      </div>

      <VPagination v-model="currentPage" size="small" :total-visible="5" :length="totalPage"
        @input="handlePageChange()" />
    </div>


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
