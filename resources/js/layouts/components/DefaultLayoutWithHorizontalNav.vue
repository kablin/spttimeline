<script setup>
import navItems from "@/navigation/horizontal";
import { useThemeConfig } from "@core/composable/useThemeConfig";
import { themeConfig } from "@themeConfig";
import { VContainer } from 'vuetify/components'
import axios from '@axios'


// Components
import Footer from "@/layouts/components/Footer.vue";
import NavBarI18n from "@/layouts/components/NavBarI18n.vue";
import NavBarNotifications from "@/layouts/components/NavBarNotifications.vue";
import NavbarShortcuts from "@/layouts/components/NavbarShortcuts.vue";
import NavbarThemeSwitcher from "@/layouts/components/NavbarThemeSwitcher.vue";
import NavSearchBar from "@/layouts/components/NavSearchBar.vue";
import UserProfile from "@/layouts/components/UserProfile.vue";
import { HorizontalNavLayout } from "@layouts";
import { VNodeRenderer } from "@layouts/components/VNodeRenderer";
import { isUserLoggedIn } from '@/router/utils'
import { useRouter } from 'vue-router'

const mainMenu = ref(false)
const mainMenusmall = ref(false)
const search = ref('')


import { ref, onMounted, onUnmounted } from 'vue'

axios.defaults.headers.common = {
  Authorization: `Bearer ${localStorage.accessToken}`,

}


const bottom = ref(false)
const windowWidth = ref(window.innerWidth)

const onScroll = (event) => {
  if (window.scrollY > 110)
    bottom.value = true

  else {
    bottom.value = false
    mainMenu.value = false
  }

}

onMounted(() => {
  window.addEventListener('scroll', onScroll);
})

onUnmounted(() => {
  window.removeEventListener('scroll', onScroll);
})




const { appRouteTransition } = useThemeConfig();
const userData = JSON.parse(localStorage.getItem('userData') || 'null')
const breadCrumbs = ref([])
const router = useRouter()
const route = useRoute()
const dateCalend = ref('')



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


const globalSearch = () => {

}


watchEffect(getBreadcrumbs)



</script>

<template>
  <HorizontalNavLayout :nav-items="isUserLoggedIn() ? navItems : null" :class="{ 'layout-small': bottom }"
    class="container ">

    <!-- 👉 navbar -->
    <template #navbar>

      <div class="navbar-content-container d-none d-sm-flex">
        <VMenu v-model="mainMenu" transition="slide-y-transition">
          <template #activator="{ props }">
            <VBtn v-bind="props" :class="{ 'hidden': !bottom }" icon variant="text" color="default" class="menu-button"
              size="small">
              <VImg min-width="24" src="/images/icons/menu.svg" class="cursor-pointer " />
            </VBtn>
          </template>
          <v-list>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />О проекте
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />О нас
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />
                Сотрудничество
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />Написать
                письмо
              </a>
            </v-list-item>
          </v-list>
        </VMenu>

        <RouterLink :class="{ 'logo-small': bottom }" to="/" class="app-logo d-flex align-center gap-x-10 ">
          <VImg min-width="155" max-width="155" min-height="90" src="/images/logolight.svg"
            class="auth-illustration mb-2" />
        </RouterLink>

        <VContainer> </VContainer>
        <VSpacer />

        <!--NavSearchBar trigger-btn-class="ms-lg-n3" /-->
        <!--NavBarI18n />
      <NavbarThemeSwitcher />
      <NavbarShortcuts />
      <NavBarNotifications class="me-2" /-->

        <template v-if="isUserLoggedIn()">
          <div class="gap-4 d-flex align-center me-5">
            <RouterLink  :to="{name:'apps-logs-list'}" >
            <VImg min-width="24" src="/images/icons/user.svg" class="cursor-pointer "  />
            </RouterLink>
            <VImg min-width="24" src="/images/icons/beach.svg" class="cursor-pointer " />
            <RouterLink  :to="{name:'editevent',params:{event:'1'}}" >
                <VImg min-width="24" src="/images/icons/calendar.svg" class="cursor-pointer " />
            </RouterLink>
          </div>
          <UserProfile class="" />
        </template>
        <template v-else>
          <VBtn href="/login" variant="outlined" base-color="#602699"  color='#602699' rounded="0" class="ms-1 ">
            Войти
          </VBtn>
        </template>
      </div>



      <div class="navbar-content-container px-0 d-sm-none" id="logo-mobile">
        <VMenu  transition="slide-y-transition">
          <template #activator="{ props }">
            <VBtn v-bind="props"  icon variant="text" color="default" class="menu-button"
              size="small">
              <VImg min-width="24" src="/images/icons/menu.svg" class="cursor-pointer " />
             
            </VBtn>
          </template>
          <v-list>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />О проекте
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />О нас
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />
                Сотрудничество
              </a>
            </v-list-item>
            <v-list-item>
              <a href="ya.ru" class="d-flex">
                <VImg max-width="24px" min-width="24px" src="/images/icons/arrow-up-right.svg" class="me-2 " />Написать
                письмо
              </a>
            </v-list-item>
          </v-list>
        </VMenu>


        <RouterLink to="/" class="app-logo d-flex align-center mx-auto gap-x-10 ">
          <VImg min-width="99" max-width="99" min-height="90" src="/images/logolight.svg"
            class="auth-illustration " />
        </RouterLink>

        

        <!--NavSearchBar trigger-btn-class="ms-lg-n3" /-->
        <!--NavBarI18n />
      <NavbarThemeSwitcher />
      <NavbarShortcuts />
      <NavBarNotifications class="me-2" /-->
      
        <div class="d-flex fs-18 fw-600 align-center gap-3" id="search">
          <VTextField append-inner-icon="tabler-search" base-color="#602699" v-model="search" color='#602699'
            placeholder="поиск" rounded="0" v-on:keyup.enter="globalSearch" />
        </div>

        <template v-if="isUserLoggedIn()">
          <div class="gap-4 d-flex align-center ">
            <VImg min-width="24" src="/images/icons/user.svg" class="cursor-pointer " />
            <VImg min-width="24" src="/images/icons/beach.svg" class="cursor-pointer " />
            <VImg min-width="24" src="/images/icons/calendar.svg" class="cursor-pointer " />
          </div>
          <UserProfile class="" />
        </template>
        <template v-else>
          <VBtn href="/login" variant="text"  class="ms-3 px-0 login-btn">
            <VImg min-width="24" src="/images/icons/door-enter.svg" class="cursor-pointer " />
          </VBtn>
        </template>
      </div>
    </template>


    <div class="layout-header d-none d-sm-block" >

      <div class="d-flex justify-space-between border-menu ">
        <div>


        </div>
        <div class=" border-left">
          <RouterLink to="#" class="colored fs-18 fw-600 d-flex mb-2 ps-3">
            <p class="mt-5  mb-0"> О проекте</p>
            <VImg min-width="24px" src="/images/icons/arrow-up-right.svg" class="align-self-start ms-5" />
          </RouterLink>
        </div>
        <div>
          <RouterLink to="#" class="colored fs-18 fw-600 mb-2 d-flex">
            <p class="mt-5 mb-0"> О нас</p>
            <VImg min-width="24px" src="/images/icons/arrow-up-right.svg" class="align-self-start ms-5" />
          </RouterLink>

        </div>
        <div>
          <RouterLink to="#" class="colored fs-18 fw-600 mb-2 d-flex">
            <p class="mt-5 mb-0">Сотрудничество</p>
            <VImg min-width="24px" src="/images/icons/arrow-up-right.svg" class="align-self-start ms-5" />
          </RouterLink>

        </div>
        <div>
          <RouterLink to="#" class="colored fs-18 fw-600 mb-2 d-flex">
            <p class="mt-5 mb-0">Написать пиьмо</p>
            <VImg min-width="24px" src="/images/icons/arrow-up-right.svg" class="align-self-start ms-5" />
          </RouterLink>

        </div>
      </div>

      <div class="w-100  pinnots   ">


      </div>

      <VRow>
        <VCol cols="12" md="8">
          <div class="d-flex ">
            <div class="d-flex">
              <div>
                <div class="ms-10 d-flex flex-column gap-5">
                  <VImg max-width="22" min-width="22" min-height="22" src="/images/icons/telegramm.svg" class=" " />

                  <VImg max-width="22" src="/images/icons/watsup.svg" class=" " />
                  <VImg max-width="22" src="/images/icons/youtube.svg" class=" " />
                  <VImg max-width="22" src="/images/icons/vk.svg" class=" " />
                </div>
              </div>
              <div class="d-flex flex-column  ms-5  align-center">
                <p class="fw-600 vertical colored"> ПОДПИШИТЕСЬ</p>
                <hr class=" colored mt-3">
              </div>

            </div>

            <div class=" ps-15">
              <div class="fw-700 size-800 fs-100 colored" style="line-height:80px">Кoнтекст-клуб</div>
              <div class="fw-600 ps-1 mt-12 mb-3 fs-30 colored">ПОЛЕ НОВЫХ СМЫСЛОВ</div>
            </div>
          </div>
        </VCol>
        <VCol cols="12" md="4" class="mt-auto  ps-15 ps-md-0">
          <div class=" pb-0 pe-0 ps-15 ps-md-0">

            <p class="mt-auto fs-18 pe-5 ps-15 ps-md-5 colored text-480">Проект “Контекст-клуб” - масштабная творческая лаборатория и
              сообщество созидателей</p>


          </div>
        </Vcol>
      </VRow>





    </div>





    <div>

      <!--v-breadcrumbs :items="breadCrumbs" class="fs-15 fw-400 back-red my-2">
        <VImg max-width="22" src="/images/icons/home.svg" class=" " />
        <template v-slot:divider>
          <v-icon icon="tabler:chevron-right" color="white"></v-icon>
        </template>
      </v-breadcrumbs-->

    </div>
    <!-- 👉 Pages -->
    <RouterView v-slot="{ Component }">

    </RouterView>


    <template #navigate>
      <div class="back-red color-white d-flex justify-center align-center gap-10 py-3 cursor-pointer">
        <div class="fs-18 fw-600 ">загрузить еще</div>      {{ windowWidth }}
        <VImg max-width="80px" src="/images/icons/arrow-right.svg" class=" " />
      </div>

    </template>

    <!-- 👉 Footer -->
    <template #footer>
      <Footer />
    </template>

    <!-- 👉 Customizer -->
    <!--TheCustomizer /-->
  </HorizontalNavLayout>
</template>

<style lang="scss">
.active {
  background: #7367f0;
  border-radius: 5px;
}

.login-item {
  display: flex;
  align-items: center;
}

.v-btn--rounded.v-btn--icon {
  border-radius: 6px;
}

.main-nav li {

  display: inline;
}
</style>
