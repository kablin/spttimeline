<script setup>
import { VForm } from 'vuetify/components'
import { useAppAbility } from '@/plugins/casl/useAppAbility'
import AuthProvider from '@/views/pages/authentication/AuthProvider.vue'
import axios from '@axios'
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import { VNodeRenderer } from '@layouts/components/VNodeRenderer'
import { themeConfig } from '@themeConfig'
import {
  emailValidator,
  requiredValidator,
} from '@validators'
import authV2LoginIllustrationBorderedDark from '@images/pages/auth-v2-login-illustration-bordered-dark.png'
import authV2LoginIllustrationBorderedLight from '@images/pages/auth-v2-login-illustration-bordered-light.png'
import authV2LoginIllustrationDark from '@images/pages/auth-v2-login-illustration-dark.png'
import authV2LoginIllustrationLight from '@images/pages/auth-v2-login-illustration-light.png'
import authV2MaskDark from '@images/pages/misc-mask-dark.png'
import authV2MaskLight from '@images/pages/misc-mask-light.png'
import Footer from '@/layouts/components/Footer.vue'
import CryptoJS from 'crypto-js';

const authThemeImg = useGenerateImageVariant(authV2LoginIllustrationLight, authV2LoginIllustrationDark, authV2LoginIllustrationBorderedLight, authV2LoginIllustrationBorderedDark, true)
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark)
const isPasswordVisible = ref(false)
const route = useRoute()
const router = useRouter()
const ability = useAppAbility()

const errors = ref({
  email: undefined,
  password: undefined,
})


route.query.to ? router.replace(route.query.to) : null



const refVForm = ref()
const email = ref('')
const password = ref('')
const rememberMe = ref(false)

const login = () => {
  axios.post('/api/auth/login', {
    email: email.value.toLowerCase(),
    password: password.value,
  }).then(r => {

    const { accessToken, } = r.data
    const userData_ = {
      name: r.data.access_array['name'],
      rolename: r.data.access_array['a_type'],
      ooid: r.data.access_array['ooid'],
      ooid_name : r.data.access_array['ooid_name']
    }
    //  const userAbilities = [{"action": "manage", "subject": "all"}]

   
    const userAbilities = [
     {
            action: 'manage',
            subject: 'register',
      },  
    {
      action: 'read',
      subject: 'Auth',
    },
    {
      action: 'read',
      subject: 'Testing',
    },]



    if (r.data.access_array['s1']>1) {
      if (r.data.access_array['s1']>2) userAbilities.push({ action: "manage", subject: "waste" })
      if (r.data.access_array['s1']==4) userAbilities.push({ action: "manage", subject: "wasteadmin" })

    }

    if (r.data.access_array['s2']>1) {
      userAbilities.push({ action: "manage", subject: "spt" })
      userAbilities.push({ action: "manage", subject: "sptplus" })
      userAbilities.push({ action: "manage", subject: "scoolreport" })  

    }

    if (r.data.access_array['s3']>1) {
      userAbilities.push({ action: "manage", subject: "spt" })
      userAbilities.push({ action: "manage", subject: "globalSearch" })      

    }

    if (r.data.access_array['s4']>1) {
      userAbilities.push({ action: "manage", subject: "pmo" })

    }

    if (r.data.access_array['s5']>1) {

    }

    if (r.data.access_array['s6']>1) {
      userAbilities.push({ action: "manage", subject: "instruction" })
    }


    if (r.data.access_array['s7']>1) {

    }


    if (r.data.access_array['s8']>1) {
      userAbilities.push({ action: "manage", subject: "all" })
    }

//tetst
    if (r.data.access_array['s9']>1) {
      userAbilities.push({ action: "manage", subject: "requests" })
      userAbilities.push({ action: "manage", subject: "selfmonitoring" })
      userAbilities.push({ action: "manage", subject: "realisation" })
      userAbilities.push({ action: "manage", subject: "fullreport" })
    }

    if (r.data.access_array['s10']>1) {
      userAbilities.push({ action: "manage", subject: "profilact" })
    }

    if (r.data.access_array['s11']>1) {
      userAbilities.push({ action: "manage", subject: "OO" })
      userAbilities.push({ action: "manage", subject: "globalSearch" })
    }


    //userAbilities.push({ action: "manage", subject: "all" })




    localStorage.setItem('accessToken', accessToken)

    axios.defaults.headers.common = {
      Authorization: `Bearer ${accessToken}`,
    }

    localStorage.setItem('userAbilities', CryptoJS.AES.encrypt(JSON.stringify(userAbilities), accessToken).toString())

    //localStorage.setItem('userAbilities',JSON.stringify(userAbilities))


    ability.update(userAbilities)
    localStorage.setItem('userData', JSON.stringify(userData_))

    // Redirect to `to` query if exist or redirect to index route
    router.replace(route.query.to ? String(route.query.to) : '/apps/access/index')

  }).catch(e => {
    const { errors: formErrors } = e.response.data
    errors.value = formErrors
    console.error(e.response.data)
  })
}

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid)
      login()
  })
}
</script>

<template>
  <VRow no-gutters class="auth-wrapper ">
    <VCol lg="7" class="d-none d-lg-flex">
      <div class="position-relative  rounded-lg lauth-bg  w-100 ma-8 me-0">
        <div class="d-flex align-center justify-center w-100 h-100">
          <VImg max-width="371" src="/images/login.png" class="auth-illustration  mb-2" />
        </div>


      </div>
    </VCol>

    <VCol cols="12" lg="5" class="d-flex align-center justify-center">
      <VCard flat :max-width="500" class="mt-12 mt-sm-0 pa-4 ">
        <VCardText>
          <div class="d-flex  w-100 ">
            <RouterLink class="text-primary ms-2 mb-1" :to="{ name: 'home' }">
         
              <VImg v-if="themeConfig.app.light" max-width="182" min-width="182" min-height="182"
                src="/images/logolight.svg" class="auth-illustration  mb-2" />
              <VImg v-else max-width="182" min-width="182" min-height="182" src="/images/logo-m.svg"
                class="auth-illustration  mb-2" />
                
            </RouterLink>

          </div>

          <h5 class="text-h5  font-weight-semibold mb-1 ">
            Авторизация
          </h5>
          <p class="mb-0 ">
            Добро пожаловать, пожалуйста авторизуйтесь
          </p>
        </VCardText>

        <VCardText>
          <VForm ref="refVForm" @submit.prevent="onSubmit">
            <VRow>
              <!-- email -->
              <VCol cols="12">
                <VTextField v-model="email" label="Логин (адрес электронной почты)" type="email"
                  placeholder="fio@edu.mos.ru" :rules="[requiredValidator, emailValidator]"
                  :error-messages="errors.email" />
              </VCol>

              <!-- password -->
              <VCol cols="12">
                <VTextField v-model="password" label="Пароль" :rules="[requiredValidator]"
                  :type="isPasswordVisible ? 'text' : 'password'" :error-messages="errors.password"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible" />

                <div class="d-flex align-center flex-wrap justify-space-between mt-2 mb-4">
                  <VCheckbox v-model="rememberMe" label="Запомнить меня" />
                  <RouterLink class="text-primary ms-2 mb-1" :to="{ name: 'forgot-password' }">
                    Забыли пароль?
                  </RouterLink>
                </div>

                <VBtn block type="submit">
                  Войти
                </VBtn>
              </VCol>

              <!-- create account -->
              <VCol cols="12" class="text-center">
                <span>Впервые? </span>
                <RouterLink class="text-primary ms-2" :to="{ name: 'register' }">
                  Получить доступ
                </RouterLink>
              </VCol>

            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>



    <v-footer class="d-flex align-end">
      &copy; &nbsp; || 2019-
      {{ new Date().getFullYear() }}

    </v-footer>


  </VRow>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth.scss";
</style>

<route lang="yaml">
meta:
  layout: blank
  action: read
  subject: Auth
  redirectIfLoggedIn: true
</route>
