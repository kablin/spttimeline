<script setup>
const router = useRouter()

const props = defineProps({
  /*title: {
    type: String,
    required: false,
  },
  usercount: {
    type: String,
    required: false,
  },

  date: {
    type: Date,
    required: true,
  },

  time: {
    type: String,
    required: true,
  },

  color: {
    type: String,
    required: false,
    default: "none",
  },

  about: {
    type: String,
    required: false,
  },

  who: {
    type: String,
    required: false,
  },

  bt_type: {
    type: String,
    required: false,
  },*/
});


function uRouter() {
  router.push({ name: 'MyComponent', query: { p: myArr[i], r: rangeInput.value } });
}



</script>



<template>
    <div class="event-item my-2 mx-2 mx-sm-2">
          <div>
            <div class="d-flex align-center">
              <div>
                <p class="fs-20 fw-600 mb-0">ПЛАСТИЧЕСКИЙ ТЕАТР</p>
                <p class="fs-25 fw-900 panton-bold mb-0">“Будет, что почитать”</p>
              </div>
              <div class="ms-auto">
                <VImg min-width="50px" src="/images/icons/arrow-up-circle.svg" class="  " />
              </div>
            </div>
            <div class="  mt-3 align-center ">
              <p class="fs-15 mb-0 fw-700">пн 12 июня 19.00</p>
              <div class="d-flex gap-3 align-center">
                <VImg max-width="18" max-height="18" src="/images/icons/users.svg" class=" invert " >
                  <VTooltip  open-on-click :open-on-hover="true" location="bottom" activator="parent" class="tooltip-menu">
                       очное
                 </VTooltip>
                </VImg>
                <VImg max-width="18" max-height="18" src="/images/icons/movie.svg" class=" invert" >
                  <VTooltip class="tooltip-menu" open-on-click :open-on-hover="true" location="bottom" activator="parent">
                       онлайн
                 </VTooltip>

                </VImg>
                <VImg max-width="18" max-height="18" src="/images/icons/age12.svg" class=" invert" >
                  <VTooltip class="tooltip-menu"  open-on-click :open-on-hover="true" location="bottom" activator="parent">
                       рекомендованный возраст
                 </VTooltip>

                </VImg>
                <div class="d-flex align-center gap-3 ">
                  <VImg min-width="25" max-width="25" src="/images/bages/f.svg" class="mx-auto " />
                  <div class="">Фестивали</div>
                </div>
              </div>
              <div class="d-flex align-center gap-3 ">
                <VImg max-width="18" max-height="18" src="/images/icons/ticket.svg" class=" invert " />
                от 2400 ₽
              </div>
              <p class="fs-17 mt-4 fw-400">Мы познакомимся со святынями Покровского собора. Это настоящий музей
                древнерусской иконописи! Побываем на уникальной выставке в Христорождественском соборе и в других
                интерьерах.</p>
            </div>

          </div>
          <VImg src="/images/data/item.jpg" class="  " />
          <p class="fs-17 mt-2 fw-600">
            Музей Михаила Афанасьевича Булгакова
            Большая Садовая улица, 10
          </p>
          <div>
            <v-btn color="white" rounded="0" variant="flat"  @click="router.push({ name: 'event', params: { event: '1' } })"
              class=" mx-0 w-50 fw-600 fs-17 ">
              Подробнее
            </v-btn>
            <v-btn color="#602699" rounded="0" variant="flat" 
              class=" mx-0  w-50 fw-600 fs-17 ">
              Регистрация
            </v-btn>

          </div>


        </div>
</template>





<style lang="scss">

</style>
